<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Set;

/**
 * Rector sets for migrating an application from laminas-db to phpdb.
 *
 * LAMINAS_DB_TO_PHPDB runs every rule in order. The area sets let a migration happen in stages.
 *
 * @api
 */
final class LaminasMigrationSetList
{
    public const string LAMINAS_DB_TO_PHPDB = __DIR__ . '/../../config/sets/laminas-db-to-phpdb.php';

    public const string MYSQL = __DIR__ . '/../../config/sets/mysql.php';

    public const string SQL = __DIR__ . '/../../config/sets/sql.php';

    public const string CONFIG = __DIR__ . '/../../config/sets/config.php';

    public const string EXTENSION = __DIR__ . '/../../config/sets/extension.php';
}
