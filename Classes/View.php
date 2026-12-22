<?php

namespace Classes;

class View
{
    private string $viewDirectory;

    public function __construct()
    {
        $this->viewDirectory = __DIR__ . '/../resources/views/';
    }

    /**
     * Render a view
     * @param string $view
     * @param array<mixed> $data
     * @return void View template
     */
    public function render(string $view, array $data = []): void
    {
        switch ($view) {
            case 'home':
                require($this->viewDirectory . 'header.html');
                require($this->viewDirectory . 'content.php');
                require($this->viewDirectory . 'footer.html');
                break;
            case 'response':
                require($this->viewDirectory . 'response/header.html');
                require($this->viewDirectory . 'response/response.php');
                require($this->viewDirectory . 'response/footer.html');
                break;
            case 'error':
                require($this->viewDirectory . 'error/header.html');
                require($this->viewDirectory . 'error/error.html');
                require($this->viewDirectory . 'error/footer.html');
                break;
            default:
                http_response_code(204);
                break;
        }
    }
}
