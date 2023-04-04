<?php
namespace Classes;
class View
{
    protected string $viewDirectory;

    public function __construct()
    {
        $this->viewDirectory = $_SERVER["DOCUMENT_ROOT"].'/api2/views/'; // adjust accordingly yo server configuration
    }

    /**
     * Render a view
     * @param string $view, @param array $args
     * @return mixed View template
     */
    public function render(string $view, array $args=[])
    {
        switch ($view) {
            case 'home':
                try{
                    // TODO: refactor
                    if(!file_exists($this->viewDirectory.'header.php') ||
                        !file_exists($this->viewDirectory.'content.php') ||
                        !file_exists($this->viewDirectory.'footer.php')
                        )
                    {
                        throw new \Exception("Template: $view, was not found");
                    }
                    require($this->viewDirectory.'header.php');
                    require($this->viewDirectory.'content.php');
                    require($this->viewDirectory.'footer.php');
                }catch(\Exception $ex){
                    echo $ex->getMessage();
                }
            break;
            // default: '':
            // break;
        }
    }

    protected function checkFileExist()
    {

    }
}


