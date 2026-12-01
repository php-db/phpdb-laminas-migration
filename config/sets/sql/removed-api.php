<?php

declare(strict_types=1);

use PhpDb\LaminasMigration\Rector\BuildSqlStringRector;
use PhpDb\LaminasMigration\Rector\FlagMissingArgumentRector;
use PhpDb\LaminasMigration\Rector\FlagUsageRector;
use PhpDb\LaminasMigration\Rector\LiteralColumnDefaultRector;
use PhpDb\LaminasMigration\Rector\RenameNamedArgumentRector;
use PhpDb\LaminasMigration\ValueObject\FlagMethodCall;
use PhpDb\LaminasMigration\ValueObject\FlagMissingArgument;
use PhpDb\LaminasMigration\ValueObject\FlagNew;
use PhpDb\LaminasMigration\ValueObject\RenameNamedArgument;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $flags = [];
    $tableIdentifier =
        'TableIdentifier is read-only: setTable(), setSchema() and hasSchema() are removed. Create a'
        . ' new TableIdentifier instead, and use getSchema() !== null for hasSchema().';
    $missing = [];
    foreach (['Laminas\Db', 'PhpDb'] as $namespace) {
        foreach (['setTable', 'setSchema', 'hasSchema'] as $method) {
            $flags[] = new FlagMethodCall("{$namespace}\\Sql\\TableIdentifier", $method, 'R21', $tableIdentifier);
        }

        $missing[] = new FlagMissingArgument(
            "{$namespace}\\Sql\\Ddl\\Column\\Varchar",
            FlagMissingArgument::CONSTRUCTOR,
            1,
            'R24',
            'Varchar requires a length in phpdb. Pass the length the column was created with.',
        );
        foreach (['in', 'notIn'] as $method) {
            $missing[] = new FlagMissingArgument(
                "{$namespace}\\Sql\\Predicate\\Predicate",
                $method,
                1,
                'R12',
                "{$method}() requires its value set in phpdb. Pass the values, a Select or an Argument in the same call.",
            );
        }
    }

    $sqlPlatform =
        'laminas-db passed a platform here, but phpdb takes an adapter. Call buildSqlString($object) and'
        . ' let the Sql object use its adapter\'s platform.';
    $namedArguments = [];
    foreach (['Laminas\Db', 'PhpDb'] as $namespace) {
        $flags[] = new FlagMethodCall(
            "{$namespace}\\Sql\\Sql",
            'getSqlStringForSqlObject',
            'R16',
            $sqlPlatform,
            minArguments: 2,
        );
        $flags[] = new FlagNew(
            "{$namespace}\\Sql\\Sql",
            'R16',
            'Sql no longer takes a platform as its third argument; it uses the adapter\'s platform.',
            minArguments: 3,
        );
        $namedArguments[] = new RenameNamedArgument(
            "{$namespace}\\Sql\\Predicate\\Expression",
            RenameNamedArgument::CONSTRUCTOR,
            'valueParameter',
            'parameters',
        );
    }

    $rectorConfig->ruleWithConfiguration(FlagUsageRector::class, $flags);
    $rectorConfig->ruleWithConfiguration(RenameNamedArgumentRector::class, $namedArguments);
    $rectorConfig->rules([BuildSqlStringRector::class, LiteralColumnDefaultRector::class]);
    $rectorConfig->ruleWithConfiguration(FlagMissingArgumentRector::class, $missing);
};
