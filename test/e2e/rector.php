<?php

declare(strict_types=1);

use PhpDb\LaminasMigration\Set\LaminasMigrationSetList;
use Rector\Config\RectorConfig;

/**
 * The rector.php that the README recommends, used for the end-to-end runs on the sample applications.
 */
return RectorConfig::configure()
    ->withSets([LaminasMigrationSetList::LAMINAS_DB_TO_PHPDB])
    ->withImportNames(removeUnusedImports: true);
