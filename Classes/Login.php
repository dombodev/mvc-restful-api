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

        $registered = $this->checkEmail($email);

        if (!is_null($registered)) {
            if (password_verify($password, $registered[0]['password'])) { // indexed
                // echo 'Password verified';
                // Add Bearer token generated from user data payload body and set to the user session
                // $registeredUserWithBearer = $this->createBearerToken($registered[0]); // #1 token

                $registeredUserWithJWT = $this->createJWToken($registered[0]); // #2 jwt token
                if ($registeredUserWithJWT === false) {
                    // n/a to update login information about the token
                    return 'token_issue';
                    exit();
                }
                $this->initUserSession($registeredUserWithJWT); // session handle
                return true;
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
        
        // Set the session
        $user = [
            'id' => $_POST['id'] ?? null,
            'username' => $_POST["username"],
            'email' => $_POST["email"],
            'api_key' => $api_key,
            'created_at' => $date
        ];

        // Add Bearer token generated from user data payload body and set to the user session
        $registeredUserWithBearer = $this->createBearerToken($user);
        
        $this->initUserSession($registeredUserWithBearer); // handle session

        $result = $stmt->execute();

        return $result;       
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
     * //@param array $registeredUser
     * // @return array
     */
    private function createJWToken($registeredUser)
    {
        $JWTokenPayload = [
            'sub' => $registeredUser['id'],
            'email' => $registeredUser['email'],
            'exp' => time() + 120
        ];

        // Token
        $JWToken = $this->jwtCodec->encode($JWTokenPayload);

        $JWTokenRefreshPayload = [
            'sub' => $registeredUser['id'],
            'exp' => time() + 43200 // 5 days
        ];

        $registeredUser['jwt_token'] = $JWToken;
        $registeredUser['jwt_token_expire'] = $JWTokenPayload['exp'];

        return $registeredUser;

        //TODO:  Refresh token
        $JWTokenRefresh = $this->jwtCodec->encode($JWTokenRefreshPayload);

        //Store the refresh token only in the  database
        $updateJWT = $this->updateJWT($registeredUser['id'], $JWTokenRefresh);

        // We got updated the user token
        if ($updateJWT === 1) {
            $registeredUser['jwt_token'] = $JWToken;
            $registeredUser['jwt_token_expire'] = $JWTokenPayload['exp'] - time();
            // $registeredUser['JWTokenRefresh'] = $JWTokenRefresh;
            return $registeredUser;

            // return json_encode([
            //     'JWToken' => $JWToken,
            //     'JWTokenRefresh' => $JWTokenRefresh
            // ]);
        }

        return false;
    }

    /**
     * Update record based on the id
     */
    private function updateJWT($id, $JWTokenRefresh)
    {
        $sql = "UPDATE login
                SET jwt_token_refresh=:jwt_token_refresh
                WHERE id=:id
                ";
        $stmt = $this->databaseConnection->prepare($sql);
        $stmt->bindValue(':jwt_token_refresh', $JWTokenRefresh, \PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->rowCount();
    }

}