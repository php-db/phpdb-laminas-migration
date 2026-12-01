<?php

declare(strict_types=1);

use PhpDb\LaminasMigration\Rector\FlagMissingArgumentRector;
use PhpDb\LaminasMigration\Rector\FlagUsageRector;
use PhpDb\LaminasMigration\Rector\RenameNamedArgumentRector;
use PhpDb\LaminasMigration\ValueObject\FlagClassReference;
use PhpDb\LaminasMigration\ValueObject\FlagMethodCall;
use PhpDb\LaminasMigration\ValueObject\FlagMissingArgument;
use PhpDb\LaminasMigration\ValueObject\RenameNamedArgument;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\ValueObject\MethodCallRename;

return static function (RectorConfig $rectorConfig): void {
    $renames = [];
    $flags   = [];
    $missing = [];
    $metadata =
        'This metadata class is removed. Use the Metadata\Source class from your driver package, for example'
        . ' PhpDb\Mysql\Metadata\Source, or get MetadataInterface from the container.';

    foreach (['Laminas\Db', 'Zend\Db'] as $namespace) {
        $flags[] = new FlagClassReference("{$namespace}\\Metadata\\Metadata", 'R31', $metadata);
        $flags[] = new FlagClassReference("{$namespace}\\Metadata\\Source\\Factory", 'R31', $metadata);
    }

    foreach (['Laminas\Db', 'Zend\Db', 'PhpDb'] as $namespace) {
        $renames[] = new MethodCallRename(
            "{$namespace}\\Metadata\\Object\\ColumnObject",
            'isNullable',
            'getIsNullable',
        );
    }

    foreach (['Laminas\Db', 'PhpDb'] as $namespace) {
        $flags[] = new FlagMethodCall(
            "{$namespace}\\Adapter\\Driver\\DriverInterface",
            'getDatabasePlatformName',
            'R34',
            'getDatabasePlatformName() is removed. Use $adapter->getPlatform()->getName() instead.',
        );
        $flags[] = new FlagMethodCall(
            "{$namespace}\\Adapter\\ParameterContainer",
            'merge',
            'R29',
            'ParameterContainer::merge() is removed. Use setFromArray(), or offsetSet() for each parameter to keep'
                . ' its errata and maximum length.',
        );
        $missing[] = new FlagMissingArgument(
            "{$namespace}\\RowGateway\\RowGateway",
            FlagMissingArgument::CONSTRUCTOR,
            2,
            'R28',
            'RowGateway requires an adapter or Sql object as its third argument in phpdb.',
        );
        $missing[] = new FlagMissingArgument(
            "{$namespace}\\TableGateway\\Feature\\MetadataFeature",
            FlagMissingArgument::CONSTRUCTOR,
            0,
            'R28',
            'MetadataFeature requires a MetadataInterface in phpdb, for example your driver\'s Metadata\Source.',
        );
    }

    $namedArguments = [];
    foreach (['Laminas\Db', 'PhpDb'] as $namespace) {
        $namedArguments[] = new RenameNamedArgument(
            "{$namespace}\\ResultSet\\ResultSet",
            RenameNamedArgument::CONSTRUCTOR,
            'arrayObjectPrototype',
            'rowPrototype',
        );
        $namedArguments[] = new RenameNamedArgument(
            "{$namespace}\\ResultSet\\HydratingResultSet",
            RenameNamedArgument::CONSTRUCTOR,
            'objectPrototype',
            'rowPrototype',
        );
        foreach (['offsetExists', 'offsetGet', 'offsetSet', 'offsetUnset'] as $method) {
            $namedArguments[] = new RenameNamedArgument(
                "{$namespace}\\Adapter\\ParameterContainer",
                $method,
                'name',
                'offset',
            );
        }
    }

    $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, $renames);
    $rectorConfig->ruleWithConfiguration(RenameNamedArgumentRector::class, $namedArguments);
    $rectorConfig->ruleWithConfiguration(FlagUsageRector::class, $flags);
    $rectorConfig->ruleWithConfiguration(FlagMissingArgumentRector::class, $missing);
};
