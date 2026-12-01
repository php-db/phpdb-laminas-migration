<?php

use Laminas\Db\Adapter\Driver\Pdo\Pdo;
use Laminas\Db\Metadata\Metadata;

$driver = new Pdo($connection);
$metadata = new Metadata($adapter);
