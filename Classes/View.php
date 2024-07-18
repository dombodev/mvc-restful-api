<?php

namespace Classes;

class View
{
    private string $viewDirectory;

    public function __construct()
    {
        $this->viewDirectory = $_ENV['VIEWS_ROOT_DIR']; // adjust accordingly yo server configuration
    }

    /**
     * Render a view
     * @param string $view, @param array $args
     * @return mixed View template
     */
    public function render(string $view, array $data = [])
    {
        switch ($view) {
            case 'home':
                require($this->viewDirectory . 'header.php');
                require($this->viewDirectory . 'content.php');
                require($this->viewDirectory . 'footer.html');
                break;
            case 'response':
                require($this->viewDirectory . '/response/header.html');
                require($this->viewDirectory . '/response/response.html');
                require($this->viewDirectory . '/response/footer.html');
                break;
            case 'error':
                require($this->viewDirectory . '/error/header.html');
                require($this->viewDirectory . '/error/error.html');
                require($this->viewDirectory . '/error/footer.html');
                break;
            default:
                http_response_code(204);
                break;
        }
    }
}
