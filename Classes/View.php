<?php
namespace Classes;
class View
{
    private string $viewDirectory;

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
            case 'error':
                require($this->viewDirectory.'/error/header.php');
                require($this->viewDirectory.'/error/error.php');
                require($this->viewDirectory.'/error/footer.php');

            break;

            // default: '':
            // break;
        }
    }

    // protected function checkFileExist()
    // {

    // }

    public function renderTemplate($template, $data = [])
    {   
        // var_dump($data); exit;
        // echo $resource;//
        // Pass the data to the template?
        require($this->viewDirectory.'table/header.php');
        require($this->viewDirectory.'table/table.php');
        require($this->viewDirectory.'table/footer.php');
    }
}


