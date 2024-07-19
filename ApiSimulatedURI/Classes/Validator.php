<?php

namespace ApiSimulatedURI\Classes;

class Validator
{
    /**
     * Validate the request form
     * @param array<mixed> $request
     * @return array<mixed>|null
     * @throws \Exception
    */
    public static function validateForm(array $request): ?array
    {
        unset($request['submit']);
        $validated = [];

        foreach ($request as $input => $value) {
            $value = htmlspecialchars($value);

            try {
                if ($input == 'rest_form_method') {
                    $legalMethod = in_array($value, ['GET', 'POST', 'PUT', 'DELETE']);
                    if (!$legalMethod) {
                        throw new \Exception("Invalid value for $input");
                    }

                    $validated[$input] = $value;
                } elseif ($input == 'rest_form_resource') {
                    $legalResource = in_array($value, ['users', 'movies']);
                    if (!$legalResource) {
                        throw new \Exception("Invalid value for $input");
                    }

                    $validated[$input] = $value;
                } elseif ($input == 'rest_form_resource_id') {
                    if ($value == '') {
                        $validated[$input] = null;
                    } else {
                        $legalResourceId = filter_var($value, FILTER_VALIDATE_INT);
                        if (!$legalResourceId) {
                            throw new \Exception("Invalid value for $input");
                        }

                        $validated[$input] = $value;
                    }
                } elseif ($input == 'csrf_token') {
                    $legalCSRFToken = self::checkCSRFToken($value);
                    if (!$legalCSRFToken) {
                        throw new \Exception("Invalid value for $input");
                    }

                    $validated[$input] = $value;
                } elseif (
                    $input == 'api_key' ||
                    $input == 'email' ||
                    $input == 'bearer_token' ||
                    $input == 'jwt_token'
                ) { // the hidden fields for authentication, based on the SESSION
                    $validated[$input] = $value;
                }
            } catch (\Exception $ex) {
                echo $ex->getMessage();
                return null;
            }

            // $validated[$input] = $value;
        }

        return $validated;
    }

    /**
     * Set the csrf bin2hex token value for the current user session
     * @return mixed
     */
    public static function setCSRFToken()
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Check the CSRF token validity
     * @param string $token
     * @return bool|string
     */
    public static function checkCSRFToken($token): bool|string
    {
        if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            return false;
        }

        return $_SESSION['csrf_token'];
    }
}
