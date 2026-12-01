# Introduction

phpdb-laminas-migration is a set of [Rector](https://getrector.com) rules that
migrate an application from laminas-db 2.x to php-db/phpdb.

> **Provided as-is.** This tool comes with no guarantee about the code it
> produces. Back up your code, or commit it to version control, before you
> begin, and review every change it makes before you deploy.

## Installation

Install phpdb and the driver package for your database, then this package as a
development dependency:

```bash
composer require php-db/phpdb php-db/phpdb-mysql
composer require --dev php-db/phpdb-laminas-migration
```

## Running the migration

Add a set to `rector.php`:

```php
use PhpDb\LaminasMigration\Set\LaminasMigrationSetList;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([__DIR__ . '/config', __DIR__ . '/src'])
    ->withSets([LaminasMigrationSetList::LAMINAS_DB_TO_PHPDB])
    ->withImportNames(removeUnusedImports: true);
```

Preview the changes with `vendor/bin/rector process --dry-run`, then apply them
with `vendor/bin/rector process`. Then read
[Reading the TODOs](reading-the-todos.md).

## Sets

`LAMINAS_DB_TO_PHPDB` runs every rule in order. To migrate in stages, use the
area sets in this order:

1. [MySQL](sets/mysql.md)
2. [SQL](sets/sql.md)
3. [Configuration](sets/config.md)
4. [Gateways and metadata](sets/gateway.md)
5. [Extending phpdb](sets/extension.md)
6. [Namespace](sets/namespace.md)
