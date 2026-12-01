<?php

declare(strict_types=1);

use PhpDb\LaminasMigration\Set\LaminasMigrationSetList;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->sets([
        LaminasMigrationSetList::MYSQL,
        LaminasMigrationSetList::SQL,
        LaminasMigrationSetList::CONFIG,
        LaminasMigrationSetList::GATEWAY,
        LaminasMigrationSetList::EXTENSION,
        LaminasMigrationSetList::NAMESPACE,
    ]);
};
