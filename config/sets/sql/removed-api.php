<?php

declare(strict_types=1);

use PhpDb\LaminasMigration\Rector\FlagMissingArgumentRector;
use PhpDb\LaminasMigration\Rector\FlagUsageRector;
use PhpDb\LaminasMigration\ValueObject\FlagMethodCall;
use PhpDb\LaminasMigration\ValueObject\FlagMissingArgument;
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

    $rectorConfig->ruleWithConfiguration(FlagUsageRector::class, $flags);
    $rectorConfig->ruleWithConfiguration(FlagMissingArgumentRector::class, $missing);
};
