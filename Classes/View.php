<?php

namespace Classes;

use ApiSimulatedURI\Classes\Validator;

class View
{
    private string $viewDirectory;

    public function __construct()
    {
        $this->viewDirectory = __DIR__ . '/../resources/views/';
    }

    /**
     * Render a view inside the shared layout
     * @param string $view
     * @param array<mixed> $data
     * @return void View template
     */
    public function render(string $view, array $data = []): void
    {
        switch ($view) {
            case 'home':
                $title = 'Send a request';
                $scripts = ['functions.js'];
                break;
            case 'response':
                $title = 'API response';
                $scripts = [];
                break;
            case 'token':
                $title = 'Your access token';
                $scripts = ['login.js'];
                break;
            case 'account':
                $title = 'Log in or create an account';
                $scripts = ['account.js'];
                break;
            case 'error':
                $title = 'Request not sent';
                $scripts = [];
                break;
            default:
                http_response_code(204);
                return;
        }

        // The layout requires $template and reads $title, $scripts, $user, $csrfToken and $data
        $user = $_SESSION['user'] ?? null;
        $csrfToken = $user === null ? '' : Validator::setCSRFToken(); // for the logout form
        $template = $this->viewDirectory . $view . '.php';
        require($this->viewDirectory . 'layout.php');
    }

    /**
     * Escape a value for HTML text and quoted attributes
     */
    public function escape(string|int|null $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES);
    }
}
