<?php

namespace Lava\Core;

class Route
{
    private static array $routes = [];

    private static function parsePath(string $path): array
    {
        return explode('/', trim(parse_url($path, PHP_URL_PATH), '/'));
    }
    private static function appendRouteTree($method ,$urlTree, $action): void
    {
        $current = &self::$routes[$method];
        foreach ($urlTree as $segment) {
            $current = &$current[$segment];
        }
        $current = $action;
    }

    // add route to routes variable
    private static function addRoute(string $method, string $url, array | callable | null  $action): Route
    {
        self::appendRouteTree($method, self::parsePath($url), $action);
        return new Route();
    }

    // run controller
    private static function executeCallable($action): string{
        return call_user_func($action);
    }

    // show content to screen
    private static function applyOnScreen(string $content): void{
        echo $content;
    }

    private static function runController($action): void{
        self::applyOnScreen(self::executeCallable($action));
    }

    private static function getCurrentRoute(): string
    {
        return $_SERVER['REQUEST_URI'];
    }
    public static function getCurrentMethod(): string{
        return $_SERVER['REQUEST_METHOD'];
    }
    
    // start routing system
    public static function dispatch(): void {

        $currentRoute = self::parsePath(self::getCurrentRoute());
        $method = self::getCurrentMethod();

        $current = self::$routes[$method];
        foreach ($currentRoute as $segment) {

            $current = self::getOnlyRoute($current[$segment] ?? null);

            if(!$current){
                error(404);
                return;
            }

        }
    }


    // main functions
    public static function get($url, $action = null): Route{
        return self::addRoute('GET', $url, $action);

    }
    public static function post($url, $action = null): Route{
        return self::addRoute('POST', $url, $action);
    }

}