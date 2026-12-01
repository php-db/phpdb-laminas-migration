<?php

declare(strict_types=1);

use PhpDb\LaminasMigration\Rector\FlagColumnStorageOptionRector;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\Name\RenameClassRector;

return static function (RectorConfig $rectorConfig): void {
    $classMap = [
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
    foreach ($classMap as $old => $new) {
        $renames["Laminas\\Db\\{$old}"] = $new;
        $renames["Zend\\Db\\{$old}"]    = $new;
    }

    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, $renames);
    $rectorConfig->rule(FlagColumnStorageOptionRector::class);
};
