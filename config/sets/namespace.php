<?php

declare(strict_types=1);

use PhpDb\LaminasMigration\Rector\ReviewBroadenedCatchRector;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\Name\RenameClassRector;

return static function (RectorConfig $rectorConfig): void {
    /** @var array<string, string> $classMap */
    $classMap = require __DIR__ . '/../class-map.php';

    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, $classMap);

    $exceptionInterfaces = [];
    foreach (['Adapter', 'ResultSet', 'RowGateway', 'Sql', 'TableGateway'] as $component) {
        foreach (['Laminas\Db', 'Zend\Db'] as $namespace) {
            $exceptionInterfaces["{$namespace}\\{$component}\\Exception\\ExceptionInterface"] = 'PhpDb\Exception\ExceptionInterface';
        }
    }

    $rectorConfig->rule(ReviewBroadenedCatchRector::class);
    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, $exceptionInterfaces);
};
