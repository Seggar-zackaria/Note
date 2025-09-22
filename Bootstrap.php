<?php

use Core\App;
use Core\Container;
use Core\Database;

$container = new Container();


$container->bind('Core\Database', function(){

    $config = require base_Path('config.php');

    return new DataBase($config['database']);

});


App::setContainer($container);