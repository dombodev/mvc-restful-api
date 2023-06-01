<?php
namespace Classes;

// Uses Class|Namespace 
use ApiSimulatedURI\Classes\Database;
use ApiSimulatedURI\Classes\JWTCodec;
use Classes\Environment;
use Classes\Traits\SessionHandlerTrait;
class Login
{
    use SessionHandlerTrait;

    private $username;
    private $email;
    private $password;
    private $apiKey;
    private $created_at;
    private $database;
    private $environment;
    private $databaseConnection;
    private $jwtCodec;
    public function __construct()
    {
        $environment = new Environment();
        $env = $environment->getEnvAsArray();

        $database = new Database($env['DB_HOST'], $env['DB_DATABASE'], $env['DB_USERNAME'], $env['DB_PASSWORD']);
        $this->databaseConnection = $database->getConnection();

        $this->jwtCodec = new JWTCodec($env['SECRET_KEY']);
    }

    /**
     * Get login user based on api_token and email
     * @return int
     */
    public function apiTokenCompare($apiToken, $email): int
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
     * Check if email is registered
     * @return mixed
     */
    public function checkUser()
    {
        $password = htmlspecialchars($_POST['password'], ENT_QUOTES);
        $email = htmlspecialchars($_POST['email'], ENT_QUOTES);

        // Verify email and get the user information
        $registered = $this->checkEmail($email);
        $registered = $registered[0];

        if (!is_null($registered)) {
            if (password_verify($password, $registered['password'])) {
                // echo 'Password verified';
                $userSession = $this->checkUserSession($registered);
                // no session
                if (!$userSession) {
                    $this->initUserSession($registered); // session handle
                }

                // Refresh token validation 
                $userTokenValidation = $this->createJWToken($registered);

                if ($userTokenValidation === false) {
                    return (int) -1;
                }
                // var_dump($userTokenValidation);
                return $userTokenValidation;
                // return true;
            }else{
                // echo 'Password not verified';
                return false;
            }
        }else{
            // no user
            return null;
        }
    }

    /**
     * Check if email is registered
     * @return array|null|false
     */
    public function checkEmail(string $email)
    {
        $email = filter_var($email, FILTER_VALIDATE_EMAIL);
        // Not valid email address
        if ($email === false) {
            return false;
        }

        $sql = "SELECT * FROM login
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
     */
    public function save()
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
        
        $JWTokenRefreshPayload = [
            'sub' => $lastRecord['id'],
            'exp' => time() + 180 //? 3 mins for testing purposes
        ];
    
        $JWTokenRefresh = $this->jwtCodec->encode($JWTokenRefreshPayload);
        
        // Store the refresh token only in the  database
        $updateJWT = $this->updateJWT($lastRecord['id'], $JWTokenRefresh);
        
        if ($updateJWT) {
            // $lastRecord['jwt_token_refresh'] = $JWTokenRefresh;
            // $this->initUserSession($lastRecord); // init user session with the token added

            // return $lastRecord;
            return true;
        }

        // db save failed
        // return $result;       
        return false;       
    }

    /**
     * Create a new Bearer token for the current user
     * @param array $registeredUser
     * @return array
     */
    private function createBearerToken($registeredUser): array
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
     * Create a new JWT token for the current user
     * @param array $registeredUser
     * @return bool
     */
    private function createJWToken(array $registeredUser): bool
    {
        // * Refresh token check with testing purposes
        // * Here according to the needs can be implemented what/where the app to proceed if the token is expired
        // * Currently only return fail and update the refresh token with new encoded data, the user is logged out from the return
        $registeredUserRefreshToken = $this->jwtCodec->decode($registeredUser['jwt_token_refresh']);
        
        // For simplicity, we combine the refresh token issues and return false. Can be improved if needed.
        if ($registeredUserRefreshToken === 'Signature mismatch' ||
             $registeredUserRefreshToken === 'Signature expired' ) {
            // Update the user refresh token and then return false, so it only fails once
            $JWTokenRefreshPayload = [
                'sub' => $registeredUser['id'],
                'exp' => time() + 180 // 5 days == 43200
            ];

            $JWTokenRefresh = $this->jwtCodec->encode($JWTokenRefreshPayload);
            
            // Update the user refresh token in database
            $this->updateJWT($registeredUser['id'], $JWTokenRefresh);
            
            return false; // mismatched|wrong|expired token
        }        

        // Refresh token is valid & not expired
        $JWTokenPayload = [
            'sub' => $registeredUser['id'],
            'email' => $registeredUser['email'],
            'exp' => time() + 120
        ];

        // JWT Token
        $JWToken = $this->jwtCodec->encode($JWTokenPayload);
        
        // Update user session with new JWT token
        $this->setUserSession('jwt_token', $JWToken);
        $this->setUserSession('jwt_token_expire', $JWTokenPayload['exp']);

        return true;
    }

    /**
     * Update record based on the id
     * @param string $id, @param string $JWTokenRefresh
     * @return ?bool
     */
    private function updateJWT(string $id, string $JWTokenRefresh): ?bool
    {
        $sql = "UPDATE login
                SET jwt_token_refresh=:jwt_token_refresh
                WHERE id=:id
                ";
        $stmt = $this->databaseConnection->prepare($sql);
        $stmt->bindValue(':jwt_token_refresh', $JWTokenRefresh, \PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);

        $stmt->execute();

        return true;
    }

    /**
     * Get last record in the login table
     * @return ?array
     */
    private function getLastRow(): ?array
    {
        $sql = "SELECT * FROM login
            ORDER BY id DESC 
            LIMIT 1
        ";
        $stmt = $this->databaseConnection->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

}