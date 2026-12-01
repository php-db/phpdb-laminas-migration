<?php

declare(strict_types=1);

use PhpDb\LaminasMigration\Rector\FlagColumnStorageOptionRector;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\Name\RenameClassRector;

return static function (RectorConfig $rectorConfig): void {
    /** @var array<string, string> $classMap */
    $classMap = require __DIR__ . '/../mysql-class-map.php';

    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, $classMap);
    $rectorConfig->rule(FlagColumnStorageOptionRector::class);
};
