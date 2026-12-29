<?php


use Nebula\Application;

// file and folder
function basePath(): string | null
{
    return Application::$basePath;
}
function path(string $path): string
{
    return (basePath() ?? '') . '/' . $path;
}