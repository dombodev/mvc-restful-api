<?php

namespace Classes;

use Classes\View;
use Classes\Request;
use ApiSimulatedURI\Classes\Validator;

// session_start(); // session
class AppController
{
    private View $view;
    private Request $request;
    public function __construct()
    {
        $this->view = new View();
        $this->request = new Request();

        Validator::setCSRFToken();
    }

    /**
     * Handle the incoming form request and processing it to the API
     * @return void
     */

    public function handleRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit']) && $_POST['submit'] == 'submit') {
            // Validate the form before sending to the API
            $validatedForm = Validator::validateForm($_POST);
            if (!isset($validatedForm['rest_form_method'], $validatedForm['rest_form_resource'])) {
                http_response_code(400);
                $this->view->render('error');
                return;
            }

            ### API request to ApiSimulatedURI/index, {Request object} => then use the ApiController for routing
            // The credentials come from the session, never from the form
            $apiResponse = $this->request->execute($validatedForm + [
                'rest_form_resource_id' => null,
                'api_key' => $_SESSION['user']['api_key'] ?? '',
                'email' => $_SESSION['user']['email'] ?? '',
                'jwt_token' => $_SESSION['user']['jwt_token'] ?? '',
            ]);

            // Render the view with the request and the API's answer to it
            $this->view->render('response', [
                'console' => new ResponseConsole(
                    $validatedForm['rest_form_method'],
                    $validatedForm['rest_form_resource'],
                    $validatedForm['rest_form_resource_id'] ?? null,
                    is_string($apiResponse) ? $apiResponse : false
                ),
            ]);
        } else {
            $this->view->render('home');
        }
    }
}
