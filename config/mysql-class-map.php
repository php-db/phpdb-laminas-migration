<?php

declare(strict_types=1);

/**
 * laminas-db's MySQL classes and their php-db/phpdb-mysql names, under both the Laminas\Db and Zend\Db spellings.
 *
 * Built inside a closure so that requiring this file defines no variables in the caller's scope.
 */
return (static function (): array {
    $classes = [
        'Adapter\Driver\Mysqli\Connection'            => 'PhpDb\Mysql\Connection',
        'Adapter\Driver\Mysqli\Mysqli'                => 'PhpDb\Mysql\Driver',
        'Adapter\Driver\Mysqli\Result'                => 'PhpDb\Mysql\Result',
        'Adapter\Driver\Mysqli\Statement'             => 'PhpDb\Mysql\Statement',
        'Adapter\Platform\Mysql'                      => 'PhpDb\Mysql\AdapterPlatform',
        'Metadata\Source\MysqlMetadata'               => 'PhpDb\Mysql\Metadata\Source',
        'Sql\Platform\Mysql\Ddl\AlterTableDecorator'  => 'PhpDb\Mysql\Sql\Ddl\AlterTableDecorator',
        'Sql\Platform\Mysql\Ddl\CreateTableDecorator' => 'PhpDb\Mysql\Sql\Ddl\CreateTableDecorator',
        'Sql\Platform\Mysql\Mysql'                    => 'PhpDb\Mysql\Sql\Platform',
        'Sql\Platform\Mysql\SelectDecorator'          => 'PhpDb\Mysql\Sql\SelectDecorator',
    ];

    $renames = [];
    foreach ($classes as $old => $new) {
        $renames["Laminas\\Db\\{$old}"] = $new;
        $renames["Zend\\Db\\{$old}"]    = $new;
    }

    return $renames;
})();
