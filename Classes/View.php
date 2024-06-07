<?php
namespace Classes;

use Classes\Environment;
class View
{
    private string $viewDirectory;

    private Environment $environment;

    public function __construct()
    {
        $this->environment = new Environment();
        $env = $this->environment->getEnvAsArray();
        // $this->viewDirectory = $_SERVER["DOCUMENT_ROOT"].'/api2/views/'; // adjust accordingly yo server configuration
        $this->viewDirectory = $env['VIEWS_ROOT_DIR']; // adjust accordingly yo server configuration
    }

    /**
     * Render a view
     * @param string $view, @param array $args
     * @return mixed View template
     */
    public function render(string $view, array $data=[])
    {
        switch ($view) {
            case 'home':
                require($this->viewDirectory.'header.php');
                require($this->viewDirectory.'content.php');
                require($this->viewDirectory.'footer.php');
                break;
            case 'response':
                require($this->viewDirectory.'/response/header.php');
                require($this->viewDirectory.'/response/response.php');
                require($this->viewDirectory.'/response/footer.php');
                break;
            case 'error':
                require($this->viewDirectory.'/error/header.php');
                require($this->viewDirectory.'/error/error.php');
                require($this->viewDirectory.'/error/footer.php');
                break;
            default :
                http_response_code(204);
            break;
        }
    }
}


