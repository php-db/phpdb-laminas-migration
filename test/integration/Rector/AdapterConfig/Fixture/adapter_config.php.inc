<?php

use Laminas\Db\Adapter\Adapter;

function create(array $config, $unknown): void
{
    $adapter = new Adapter(['driver' => 'Pdo_Mysql', 'database' => 'app']);
    $fromConfig = new Adapter($config);
    $fromUnknown = new Adapter($unknown);
}

return [
    'db' => [
        'driver' => 'Pdo_Mysql',
        'database' => 'app',
    ],
];

?>
-----
<?php

use Laminas\Db\Adapter\Adapter;

function create(array $config, $unknown): void
{
    /** TODO(phpdb-migration) R1: The Adapter no longer accepts a config array. Build it from a driver and platform, or get it from the container; see the configuration page of the migration docs. */
    $adapter = new Adapter(['driver' => 'Pdo_Mysql', 'database' => 'app']);
    /** TODO(phpdb-migration) R1: The Adapter no longer accepts a config array. Build it from a driver and platform, or get it from the container; see the configuration page of the migration docs. */
    $fromConfig = new Adapter($config);
    /** TODO(phpdb-migration) R1: The Adapter no longer accepts a config array. Build it from a driver and platform, or get it from the container; see the configuration page of the migration docs. */
    $fromUnknown = new Adapter($unknown);
}

/** TODO(phpdb-migration) R2: phpdb reads adapter config from AdapterInterface::class, not 'db', and nests connection settings under 'connection'; see the configuration page of the migration docs. */
return [
    'db' => [
        'driver' => 'Pdo_Mysql',
        'database' => 'app',
    ],
];

?>
