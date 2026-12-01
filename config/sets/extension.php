<?php

declare(strict_types=1);

use PhpDb\LaminasMigration\Rector\AddParentTypesRector;
use PhpDb\LaminasMigration\Rector\FlagFinalOverrideRector;
use PhpDb\LaminasMigration\Rector\FlagMissingMethodRector;
use PhpDb\LaminasMigration\ValueObject\PhpDbSignatures;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    /** @var array<string, string> $classMap */
    $classMap = require __DIR__ . '/../class-map.php';
    /** @var array<string, string> $mysqlClassMap */
    $mysqlClassMap = require __DIR__ . '/../mysql-class-map.php';
    /** @var array{finalClasses: list<string>, finalConstants: array<string, list<string>>, finalMethods: array<string, list<string>>, abstractMethods: array<string, list<string>>, methods: array<string, array<string, array{parameters: list<string|null>, return: string|null}>>, properties: array<string, array<string, string>>} $signatures */
    $signatures = require __DIR__ . '/../signatures.php';

    $phpDbSignatures = new PhpDbSignatures($signatures, [...$classMap, ...$mysqlClassMap]);

    $rectorConfig->ruleWithConfiguration(FlagFinalOverrideRector::class, [$phpDbSignatures]);
    $rectorConfig->ruleWithConfiguration(AddParentTypesRector::class, [$phpDbSignatures]);
    $rectorConfig->ruleWithConfiguration(FlagMissingMethodRector::class, [$phpDbSignatures]);
};
