<?php

namespace Classes;

use ApiSimulatedURI\Classes\Database;
use ApiSimulatedURI\Classes\JWTCodec;
use Classes\Traits\SessionHandlerTrait;

class Login
{
    use SessionHandlerTrait;

    private \PDO $databaseConnection;
    private JWTCodec $jwtCodec;
    public function __construct()
    {
        $database = new Database($_ENV['DB_HOST'], $_ENV['DB_DATABASE'], $_ENV['DB_USER'], $_ENV['DB_PASSWORD']);
        $this->databaseConnection = $database->getConnection();

        $this->jwtCodec = new JWTCodec($_ENV['SECRET_KEY']);

        // if (!is_null($id)) {

        // }
    }

    /**
     * Get login user based on api_token and email
     * @param string $apiToken
     * @param string $email
     * @return int
     */
    public function apiTokenCompare(string $apiToken, string $email): int
    {
        $sql = "SELECT id FROM login
                WHERE api_key=:api_key
                AND email=:email
                LIMIT 1
                ";
        $stmt = $this->databaseConnection->prepare($sql);
        $stmt->bindValue(':api_key', $apiToken, \PDO::PARAM_STR);
        $stmt->bindValue(':email', $email, \PDO::PARAM_STR);
        $stmt->execute();

        $result = $stmt->rowCount();
        return $result;
    }

     /**
     * Check if user email is registered, and credentials are valid
     * @return bool|null|int
     */
    public function checkUser(): bool|null|int
    {
        $password = htmlspecialchars($_POST['password'], ENT_QUOTES);
        $email = htmlspecialchars($_POST['email'], ENT_QUOTES);

        // Verify email and get the user information
        $registered = $this->checkEmail($email);
        $registered = $registered[0] ?? null;

        if (!is_null($registered)) {
            if (password_verify($password, $registered['password'])) {
                // echo 'Password verified';
                $userSession = $this->checkUserSession($registered); // user session for the logged/registered user

                // no session
                if (!$userSession) {
                    // generate new jwt token and add it to the registered user dataset
                    $jwtToken = $this->generateUserJWT($registered); // token + token expiration time
                    $registered['jwt_token'] = $jwtToken['jwt_token'];
                    $registered['jwt_token_expire'] = $jwtToken['jwt_token_expire'];

                    // Check if the refresh token has expired and if so regenerate the token
                    $JWTRefreshToken = $this->checkRefreshToken($registered, true);

                    // Bad token
                    if ($JWTRefreshToken === -1) {
                        return -1;
                    }

                    if ($JWTRefreshToken === false) {
                        $this->initUserSession($registered); // session with not expired token
                        return true;
                    }

                    $this->initUserSession($JWTRefreshToken); // session with new refresh token
                    return true;
                }

                // We have user session
                return true;
            } else {
                // echo 'Password not verified';
                return false;
            }
        } else {
            // no user
            return null;
        }
    }

    /**
     * Check if email is registered
     * @param string $email
     * @return array<mixed>|null|false
     */
    public function checkEmail(string $email): array|null|false
    {
        $email = filter_var($email, FILTER_VALIDATE_EMAIL);
        // Not valid email address
        if ($email === false) {
            return false;
        }

        $sql = "SELECT id, email, password, jwt_token_refresh, created_at
                FROM login
                WHERE email=:email
                LIMIT 1
                ";

        $stmt = $this->databaseConnection->prepare($sql);
        $stmt->bindValue(':email', $email, \PDO::PARAM_STR);
        $stmt->execute();

        $result = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return empty($result) ? null : $result;
    }

    /**
     * Save registered user to login table
     * @return bool
     */
    public function save(): bool
    {
        $sql = "INSERT INTO login (username, email, password, api_key, created_at)
            VALUES (:username, :email, :password, :api_key, :created_at)";

        $stmt = $this->databaseConnection->prepare($sql);

        $password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT); // Generate password hash
        $api_key = bin2hex(random_bytes(16)); // Generate API key

        $date = new \DateTime("now", new \DateTimeZone('Europe/Sofia'));
        $date = $date->format("Y-m-d H:i:s");

        $stmt->bindValue(":username", $_POST["username"], \PDO::PARAM_STR);
        $stmt->bindValue(":email", $_POST["email"], \PDO::PARAM_STR);
        $stmt->bindValue(":password", $password_hash, \PDO::PARAM_STR);
        $stmt->bindValue(":api_key", $api_key, \PDO::PARAM_STR);
        $stmt->bindValue(":created_at", $date, \PDO::PARAM_STR);

        $stmt->execute(); // save the user

        // Refresh token db update , and session update for the last db record
        $lastRecord = $this->getLastRow(); // get the last record
        $lastRecord = $lastRecord[0];

        $JWTokenRefresh = $this->generateUserJWTRefresh($lastRecord);

        // Store the refresh token only in the  database
        $updateJWT = $this->updateJWT($lastRecord['id'], $JWTokenRefresh);

        if ($updateJWT) {
            return true;
        }

        // db save failed
        return false;
    }

    /**
     * Create a new Bearer token for the current user
     * @param array<mixed> $registeredUser
     * @return array<mixed>
     */
    private function createBearerToken(array $registeredUser): array
    {
        $tokenPayload = [
            'id' => $registeredUser['id'],
            'email' => $registeredUser['email'],
            'api_key' => $registeredUser['api_key']
        ];

        // Creating the token  based on the token payload parameters
        $bearer_token = base64_encode(json_encode($tokenPayload));
        $registeredUser['bearer_token'] = $bearer_token;

        return $registeredUser;
    }

    /**
     * Update login user jwt_refresh_token based on the id
     * @param int $id
     * @param string $JWTokenRefresh
     * @return bool
     * @throws \Exception
     */
    private function updateJWT(int $id, string $JWTokenRefresh): bool
    {
        $sql = "UPDATE login
                SET jwt_token_refresh=:jwt_token_refresh
                WHERE id=:id
                ";
        $stmt = $this->databaseConnection->prepare($sql);
        $stmt->bindValue(':jwt_token_refresh', $JWTokenRefresh, \PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);

        $result = $stmt->execute();

        return $result;
    }

    /**
     * Get last record id from the login table
     * @return array{id: int}[]
     * @throws \Exception
     */
    private function getLastRow(): array
    {
        $sql = "SELECT id
                FROM login
                ORDER BY id DESC
                LIMIT 1
        ";
        $stmt = $this->databaseConnection->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Generate the JWT token for registered user
     * @param array<mixed> $user
     * @return array{jwt_token: string, jwt_token_expire: int}
     */
    public function generateUserJWT(array $user): array
    {
        $JWTokenPayload = [
            'sub' => $user['id'],
            'email' => $user['email'],
            'exp' => time() + 300
        ];

        // JWT Token and exp timestamp
        $JWToken['jwt_token'] = $this->jwtCodec->encode($JWTokenPayload);
        $JWToken['jwt_token_expire'] = $JWTokenPayload['exp'];

        return $JWToken;
    }

    /**
     * Generate the JWT refresh token for registered user
     * @param array<mixed> $user
     * @return string
     */
    public function generateUserJWTRefresh(array $user): string
    {
        // Update the user refresh token and then return false, so it only fails once
        $JWTokenRefreshPayload = [
            'sub' => $user['id'],
            'exp' => time() + 1800 // 30 mins, must outlive the 5 min access token
        ];

        $JWTokenRefresh = $this->jwtCodec->encode($JWTokenRefreshPayload);

        return $JWTokenRefresh;
    }

    /**
     * Get login user based on id
     * @param string $id
     * @return array{id: int, email: string, jwt_token_refresh: string}
     * @throws \Exception
     */
    public function getUser(string $id): array
    {
        $sql = "SELECT id, email, jwt_token_refresh
                FROM login
                WHERE id=:id
                LIMIT 1";

        $stmt = $this->databaseConnection->prepare($sql);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Check the user refresh token status
     * @param array<mixed> $registeredUser
     * @param bool $regenerate, whether to regenerate the refresh token
     * @return array<mixed>bool|int
     */
    public function checkRefreshToken(array $registeredUser, bool $regenerate = false): array|bool|int
    {
        // An account without a refresh token yet (the seeded demo user) gets one like an expired one does
        $registeredUserRefreshToken = $registeredUser['jwt_token_refresh'] === null
            ? 'Signature expired'
            : $this->jwtCodec->decode($registeredUser['jwt_token_refresh']);

        // No valid refresh token
        if ($registeredUserRefreshToken === 'Signature mismatch') {
            return -1;
        }

        if ($registeredUserRefreshToken === 'Signature expired' && $regenerate !== null) {
            $JWTokenRefresh = $this->generateUserJWTRefresh($registeredUser); // new refresh token

            // Update the user refresh token in database
            $this->updateJWT($registeredUser['id'], $JWTokenRefresh);

            $registeredUser['jwt_token_refresh'] = $JWTokenRefresh;
            return $registeredUser;
        }

        return false; // valid jwt refresh token || without regenerating the existing token
    }

    /**
     * Get login user based on id
     * @param int $id
     * @return array{id: int, email: string, jwt_token_refresh: string}
     * @throws \Exception
     */
    public function get(int $id): array
    {
        $sql = "SELECT id, email, jwt_token_refresh
                FROM login
                WHERE id=:id
                LIMIT 1";

        $stmt = $this->databaseConnection->prepare($sql);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Work with the JWCodec directly or refactor the refresh token methods
     * @return JWTCodec
     */
    public function getJWC(): JWTCodec
    {
        return $this->jwtCodec;
    }
}
