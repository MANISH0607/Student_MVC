<?php

class App {

    // Default controller
    protected $controller = 'StudentController';

    // Default method
    protected $method = 'index';

    // Extra parameters (ID wagaira)
    protected $params = [];

    // Jab new App() call hota hai tab ye constructor run hota hai
    public function __construct() {

        // URL fetch kiya ja raha hai
        $url = $this->getUrl();

        // --- CONTROLLER CHECK START ---

        // Agar URL me jo controller likha hai wo file exist karti hai
        if(isset($url[0]) && file_exists("../app/controllers/" . $url[0] . ".php")) {

            // To default controller ko overwrite kar denge
            $this->controller = $url[0];

            // Used part URL array se hata do
            unset($url[0]);
        }

        // Controller file include karo
        require "./app/controllers/" . $this->controller . ".php";

        // Controller ka object banao
        $this->controller = new $this->controller;

        // --- METHOD CHECK START ---

        // Agar URL me method exist hai (like create, delete)
        if(isset($url[1])) {

            // Agar controller ke andar wo method exist karta hai
            if(method_exists($this->controller, $url[1])) {

                // To method update kar do
                $this->method = $url[1];
            }

            unset($url[1]);
        }

        // Remaining URL parts ko parameter bana do
        $this->params = $url ? array_values($url) : [];

        // Final method ko call karna — dynamic function call
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    // URL ko clean aur breakdown karne ka function
    public function getUrl() {
        if(isset($_GET['url'])) {

            // Trailing slash remove + filter + explode
            return explode("/", filter_var(rtrim($_GET['url'], "/"), FILTER_SANITIZE_URL));
        }
    }
}
