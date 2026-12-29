<?php

namespace Lava\Core;
class Launcher
{
    private string $rootPath;
    public function __construct(){
        $this->rootPath = dirname(__DIR__);
    }
    public function start(): int{
        return $this->autoloader();
    }
    protected function hashKeyGenerator(): void{
        $configURL = __DIR__ . '/../Config/config.php';
        $config = file($configURL);
        $oldConfig = "";
        $newConfig = "";
        foreach($config as $value){
            $oldConfig .= $value;
            if(str_contains($value, '"encryption_iv" => "***AUTOGENERATE***"')){
                    $value = str_replace('***AUTOGENERATE***', rand_str(16), $value);
            }
            if (str_contains($value, '"encryption_key" => "***AUTOGENERATE***"')){
                    $value = str_replace('***AUTOGENERATE***', rand_str(32), $value);
            }
            if (str_contains($value, '"authentication_key" => "***AUTOGENERATE***"')){
                $value = str_replace('***AUTOGENERATE***', rand_str(8), $value);
            }
            $newConfig .= $value;
        }
        if($oldConfig != $newConfig){
            fwrite(fopen($configURL, 'w'), $newConfig);
        }
    }
    public function initClient(): void{
        if(!isset($_COOKIE['client'])){
            $client_id = uniqid();
            setcookie('client', $client_id, time() + 999999999);
            $_SESSION['client_id'] = $client_id;
        }else{
            $_SESSION['client_id'] = $_COOKIE['client'];
        }
    }
    private function setupCorsApi(): void{
        if (@$_SERVER['HTTP_ORIGIN']) {
            //header("Origin: http://localhost");
            header("Access-Control-Allow-Origin: *");
            header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
            header('Access-Control-Max-Age: 1000');
            header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept');
        }
        if (isset($_SERVER['HTTP_ORIGIN'])) {
                header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
                header('Access-Control-Allow-Credentials: true');
                header('Access-Control-Max-Age: 86400');
            }
            if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {

                if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
                    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

                if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
                    header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");

                exit(0);
            }
    }
    private function initErrorHandler(): void{
        set_exception_handler([ErrorHandler::class, 'handleException']);
        set_error_handler([ErrorHandler::class, 'handleError']);
        register_shutdown_function([ErrorHandler::class, 'handleShutdown']);

    }
    private function autoloader(): int
    {
        //$this->setupCorsApi();
        session_start();
        $this->initClient();

        // load important library's and helpers
        include_once __DIR__ . '/../Core/helpers/functions.php';
        $this->hashKeyGenerator();

        // add constants
        define("ROOT_PATH", $this->rootPath .'/');
        define("CONFIG", include __DIR__ . "/../Config/config.php");
        define("REQUESTS", json_decode(file_get_contents('php://input'), true));

        // start error handler
        $this->initErrorHandler();

        // start routing System
        include_once __DIR__ . '/../Routes/webRoutes.php';
        Route::dispatch();

        return 0;
    }
}