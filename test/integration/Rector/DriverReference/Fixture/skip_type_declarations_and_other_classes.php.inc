<?php

use Laminas\Db\Adapter\Driver\Pdo\Pdo;
use Laminas\Db\Adapter\Driver\Pdo\Statement;

function run(Pdo $driver): Statement
{
    return new Statement();
}
