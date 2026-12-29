<?php


class Main
{
    // write your code here
    public static function setup(): void
    {
    }
    public static function welcome(): void
    {
        (new Router)->view("page1");
    }
}