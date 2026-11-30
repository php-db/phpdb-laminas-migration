<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\ClassConstFetch\RenameClassConstFetchRector;
use Rector\Renaming\ValueObject\RenameClassAndConstFetch;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(RenameClassConstFetchRector::class, [
        new RenameClassAndConstFetch('Laminas\Db\Sql\Select', 'JOIN_OUTER_LEFT', 'PhpDb\Sql\Select', 'JOIN_LEFT_OUTER'),
        new RenameClassAndConstFetch(
            'Laminas\Db\Sql\Select',
            'JOIN_OUTER_RIGHT',
            'PhpDb\Sql\Select',
            'JOIN_RIGHT_OUTER',
        ),
        new RenameClassAndConstFetch('PhpDb\Sql\Select', 'JOIN_OUTER_LEFT', 'PhpDb\Sql\Select', 'JOIN_LEFT_OUTER'),
        new RenameClassAndConstFetch('PhpDb\Sql\Select', 'JOIN_OUTER_RIGHT', 'PhpDb\Sql\Select', 'JOIN_RIGHT_OUTER'),
    ]);
};
