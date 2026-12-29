<?php

namespace Nebula;

use Nebula\ApplicationBuilder\DefaultApplicationBuilder;
use Nebula\Http\Request;
use Nebula\Http\Route;
use Nebula\Utils\HelpersLoader;

class Application
{
    const VERSION = '1.0.0';
    public static $basePath;
    public Route $route;
    public Request $request;

    private static ?Application $applicationInstance = null;

    private function __construct()
    {
    }

    protected static function getInstance(): Application
    {
        return static::$applicationInstance ?? (static::$applicationInstance = new static);
    }

    public static function launch(?string $bassPath = null): mixed
    {
        static::$basePath = $bassPath;

        $app = static::getInstance();
        $app->route = new Route;
        $app->request = new Request;

        return (new DefaultApplicationBuilder($app, new HelpersLoader()))
            ->withHelpers()
            ->withRouting()
            ->getApplication();
    }

    public function start()
    {
        $this->route->run($this->request);
    }
}
