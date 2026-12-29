<?php
class Router
{
    private array $routes = [];
    public function add($path, $view): void
    {
        if(error()){
            $tmp_path = debug_backtrace()[0]['file'];
            $tmp_rout = substr($tmp_path, strlen($tmp_path) - 10, 10);
            if($tmp_rout == 'routes.php'){
                if(!isset($this->routes[$path])){
                    if(str_starts_with($view, "@") and !method_exists(Main::class, substr($view, 1, strlen($view)))){
                        debugger::error_methodNotExist(debug_backtrace());
                    }elseif (!str_starts_with($view, "@") and !file_exists(path("engine/views/$view.html")) ){
                        debugger::error_viewNotExist(debug_backtrace());
                    }
                    $this->routes[$path] = $view;
                }else{
                    debugger::error_routExist(debug_backtrace());
                }
            }else{
                debugger::error_routAddCalled(debug_backtrace());
            }
        }
    }
    public function view($view): void
    {
        if(error()){
            if(file_exists(ROOT_PATH . "engine/views/$view.html")){
                include ROOT_PATH . "engine/views/$view.html";
            }else{
                debugger::error_viewNotExist(debug_backtrace());
                $this->error(404);
            }
        }
    }
    public function error($code): void
    {
        if(error()){
            if(file_exists(ROOT_PATH . "engine/views/error/".$code.".html")){
                include ROOT_PATH . "engine/views/error/".$code.".html";
            }
        }
    }
    public function load(): void
    {
       if(error()){
           $url = $_SERVER['REQUEST_URI'];
           if(isset($this->routes[$url]) or isset($this->routes[substr($url, 0, strlen($url) - 1)])){
               // remove / from end of url
               if (str_ends_with($url, "/") and $url != "/"){
                   $url = substr($url, 0, strlen($url) - 1);
               }
               $view = $this->routes[$url];

               if(str_starts_with($view, "@")){
                   $view = substr($view, 1, strlen($view));
                   if(method_exists(Main::class, $view)){
                       Main::$view();
                   }else{
                       logger::add('engine/core/router.php -> Router::load()', 'this function does not exist on Main controller');
                       $this->error(404);
                   }
               }else{
                   // load view page
                   $this->view($view);
               }
           }else{
               $this->error(404);
           }
       }
    }

}