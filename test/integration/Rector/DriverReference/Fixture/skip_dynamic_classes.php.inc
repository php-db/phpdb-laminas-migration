<?php

function create(string $class, object $driver): string
{
    $instance = new $class();
    $anonymous = new class {
    };

    return $driver::class;
}
