<?php

return [
    'db' => [
        'adapters' => [
            'reporting' => ['dsn' => 'mysql:dbname=reports'],
        ],
    ],
];

?>
-----
<?php

/** TODO(phpdb-migration) R2: phpdb reads adapter config from AdapterInterface::class, not 'db', and nests connection settings under 'connection'; see the configuration page of the migration docs. */
return [
    'db' => [
        'adapters' => [
            'reporting' => ['dsn' => 'mysql:dbname=reports'],
        ],
    ],
];

?>
