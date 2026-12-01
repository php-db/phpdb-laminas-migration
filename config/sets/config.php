<?php

declare(strict_types=1);

use PhpDb\LaminasMigration\Rector\FlagAdapterConfigRector;
use PhpDb\LaminasMigration\Rector\FlagUsageRector;
use PhpDb\LaminasMigration\Rector\RenameNamedArgumentRector;
use PhpDb\LaminasMigration\ValueObject\FlagClassReference;
use PhpDb\LaminasMigration\ValueObject\FlagString;
use PhpDb\LaminasMigration\ValueObject\RenameNamedArgument;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\Rector\Name\RenameClassRector;
use Rector\Renaming\ValueObject\MethodCallRename;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, [
        'Laminas\Db\Adapter\AdapterAbstractServiceFactory' => 'PhpDb\Container\AbstractAdapterInterfaceFactory',
        'Laminas\Db\Adapter\AdapterServiceDelegator'       => 'PhpDb\Container\AdapterInterfaceDelegator',
        'Laminas\Db\Adapter\AdapterServiceFactory'         => 'PhpDb\Container\AdapterInterfaceFactory',
        'Zend\Db\Adapter\AdapterAbstractServiceFactory'    => 'PhpDb\Container\AbstractAdapterInterfaceFactory',
        'Zend\Db\Adapter\AdapterServiceDelegator'          => 'PhpDb\Container\AdapterInterfaceDelegator',
        'Zend\Db\Adapter\AdapterServiceFactory'            => 'PhpDb\Container\AdapterInterfaceFactory',
    ]);

    $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
        new MethodCallRename('Laminas\Db\ConfigProvider', 'getDependencyConfig', 'getDependencies'),
        new MethodCallRename('Zend\Db\ConfigProvider', 'getDependencyConfig', 'getDependencies'),
        new MethodCallRename('PhpDb\ConfigProvider', 'getDependencyConfig', 'getDependencies'),
    ]);

    $driverMessages = [
        'D1'     => [
            'The generic PDO driver is removed. Use the PDO driver from your database\'s package, for example'
                . ' PhpDb\Mysql\Pdo\Driver and PhpDb\Mysql\Pdo\Connection from php-db/phpdb-mysql.',
            ['Adapter\Driver\Pdo\Pdo', 'Adapter\Driver\Pdo\Connection'],
        ],
        'sqlite' => [
            'SQLite support moved to php-db/phpdb-sqlite, under PhpDb\Sqlite\.',
            [
                'Adapter\Driver\Pdo\Feature\SqliteRowCounter',
                'Adapter\Platform\Sqlite',
                'Metadata\Source\SqliteMetadata',
                'Sql\Platform\Sqlite\SelectDecorator',
                'Sql\Platform\Sqlite\Sqlite',
            ],
        ],
        'pgsql'  => [
            'PostgreSQL support moved to php-db/phpdb-pgsql, under PhpDb\Pgsql\.',
            [
                'Adapter\Driver\Pgsql\Connection',
                'Adapter\Driver\Pgsql\Pgsql',
                'Adapter\Driver\Pgsql\Result',
                'Adapter\Driver\Pgsql\Statement',
                'Adapter\Platform\Postgresql',
                'Metadata\Source\PostgresqlMetadata',
            ],
        ],
        'sqlsrv' => [
            'There is no released phpdb driver for SQL Server yet. Keep laminas-db for this connection until there is.',
            [
                'Adapter\Driver\Sqlsrv\Connection',
                'Adapter\Driver\Sqlsrv\Exception\ErrorException',
                'Adapter\Driver\Sqlsrv\Exception\ExceptionInterface',
                'Adapter\Driver\Sqlsrv\Result',
                'Adapter\Driver\Sqlsrv\Sqlsrv',
                'Adapter\Driver\Sqlsrv\Statement',
                'Adapter\Platform\SqlServer',
                'Metadata\Source\SqlServerMetadata',
                'Sql\Platform\SqlServer\Ddl\CreateTableDecorator',
                'Sql\Platform\SqlServer\SelectDecorator',
                'Sql\Platform\SqlServer\SqlServer',
            ],
        ],
        'oracle' => [
            'There is no released phpdb driver for Oracle yet. Keep laminas-db for this connection until there is.',
            [
                'Adapter\Driver\Oci8\Connection',
                'Adapter\Driver\Oci8\Feature\RowCounter',
                'Adapter\Driver\Oci8\Oci8',
                'Adapter\Driver\Oci8\Result',
                'Adapter\Driver\Oci8\Statement',
                'Adapter\Driver\Pdo\Feature\OracleRowCounter',
                'Adapter\Platform\Oracle',
                'Metadata\Source\OracleMetadata',
                'Sql\Platform\Oracle\Oracle',
                'Sql\Platform\Oracle\SelectDecorator',
            ],
        ],
        'ibmdb2' => [
            'There is no released phpdb driver for IBM DB2 yet. Keep laminas-db for this connection until there is.',
            [
                'Adapter\Driver\IbmDb2\Connection',
                'Adapter\Driver\IbmDb2\IbmDb2',
                'Adapter\Driver\IbmDb2\Result',
                'Adapter\Driver\IbmDb2\Statement',
                'Adapter\Platform\IbmDb2',
                'Sql\Platform\IbmDb2\IbmDb2',
                'Sql\Platform\IbmDb2\SelectDecorator',
            ],
        ],
    ];

    $flags = [];
    foreach ($driverMessages as $group => [$message, $classes]) {
        foreach ($classes as $class) {
            foreach (['Laminas\Db', 'Zend\Db'] as $namespace) {
                $flags[] = new FlagClassReference("{$namespace}\\{$class}", 'D1' === $group ? 'D1' : 'D2', $message);
            }
        }
    }

    $moduleMessage =
        'laminas-db\'s Module is removed. Remove it from the module list and add PhpDb\ConfigProvider'
        . ' and your driver\'s ConfigProvider to the application config instead.';
    $flags[] = new FlagString('Laminas\Db', 'R5', $moduleMessage);
    $flags[] = new FlagString('Zend\Db', 'R5', $moduleMessage);

    $rectorConfig->ruleWithConfiguration(FlagUsageRector::class, $flags);
    $rectorConfig->rule(FlagAdapterConfigRector::class);
    $rectorConfig->ruleWithConfiguration(RenameNamedArgumentRector::class, [
        new RenameNamedArgument(
            'Laminas\Db\Adapter\Adapter',
            RenameNamedArgument::CONSTRUCTOR,
            'queryResultPrototype',
            'queryResultSetPrototype',
        ),
        new RenameNamedArgument(
            'PhpDb\Adapter\Adapter',
            RenameNamedArgument::CONSTRUCTOR,
            'queryResultPrototype',
            'queryResultSetPrototype',
        ),
    ]);
};
