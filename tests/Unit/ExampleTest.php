<?php


use Core\Container;

test('it can resolve smthng out of the container ',
    function () {
        $container = new container();

        $container->bind('zaki', fn() => 'seggar');

        $result = $container->resolver('zaki');

        expect($result)->toBe('seggar');
    });
