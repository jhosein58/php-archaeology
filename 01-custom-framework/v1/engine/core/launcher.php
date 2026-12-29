<?php

class Launcher
{
    public function start(): int{
        $this->autoloader();
        return 0;
    }
    protected function hashKeyGenerator(): void{
        $configURL = $_SERVER['DOCUMENT_ROOT'].'/engine/config.php';
        $config = file($configURL);
        $oldConfig = "";
        $newConfig = "";
        foreach($config as $value){
            $oldConfig .= $value;
            if(str_contains($value, '"encryption_iv" => "***AUTOGENERATE***"')){
                    $value = str_replace('***AUTOGENERATE***', rand_str(16), $value);
            }elseif (str_contains($value, '"encryption_key" => "***AUTOGENERATE***"')){
                    $value = str_replace('***AUTOGENERATE***', rand_str(32), $value);
            }
            $newConfig .= $value;
        }
        if($oldConfig != $newConfig){
            fwrite(fopen($configURL, 'w'), $newConfig);
        }
    }
    private function autoloader(): void
    {
        session_start();
        $_SESSION['error'] = 0;
        $_SESSION['error_details'] = [];
        // add constants
        define("ROOT_PATH", $_SERVER['DOCUMENT_ROOT'].'/');
        define('MAIN_DB_PATH', ROOT_PATH . 'engine/database/main.db');
        define("CONFIG", include ROOT_PATH . "engine/config.php");
        define("REQUESTS", json_decode(file_get_contents('php://input'), true));

        // load important library's and helpers
        include_once ROOT_PATH . 'engine/core/helpers/functions.php';
        $this->hashKeyGenerator();

        // initialize logger
        include_once ROOT_PATH . 'engine/core/logger.php';
        logger::init();

        // include and initialize database
        include_once ROOT_PATH . 'engine/core/db.php';
        DB::setup();

        // include cores, library and controllers
        include_once ROOT_PATH . 'engine/core/debugger.php';
        include_once ROOT_PATH . 'engine/controller/main.php';
        include_once ROOT_PATH . 'engine/core/router.php';
        include_once ROOT_PATH . 'engine/routes.php';

        if(method_exists(Main::class, 'setup')){
            Main::setup();
        }
    }
}