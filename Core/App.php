<?php

namespace Core;

class App
{
    protected static $container;
    public static function setContainer($container){
        static::$container = $container;
    }

    public static function Container(){
        return static::$container;
    }

    public static function resolver($resolver){
        return static::$container->resolver($resolver);
    }

    public static function bind($key, $value){
        static::$container->bind($key, $value);
    }
}