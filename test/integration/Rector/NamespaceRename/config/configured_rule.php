<?php

declare(strict_types=1);

use PhpDb\LaminasMigration\Set\LaminasMigrationSetList;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->sets([LaminasMigrationSetList::NAMESPACE]);
    $rectorConfig->importNames();
    $rectorConfig->removeUnusedImports();
};
