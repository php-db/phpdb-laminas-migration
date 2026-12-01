<?php

declare(strict_types=1);

use PhpDb\LaminasMigration\Set\LaminasMigrationSetList;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->sets([LaminasMigrationSetList::EXTENSION]);
    $rectorConfig->importNames();
    $rectorConfig->removeUnusedImports();
};
