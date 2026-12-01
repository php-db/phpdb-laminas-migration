# Configuration

Covers adapter construction and configuration, drivers, the ConfigProvider and
the service factories.

## R5: ConfigProvider method

**Rewrite.** `ConfigProvider::getDependencyConfig()` is now
`getDependencies()`.

```php
// Before
$dependencies = (new ConfigProvider())->getDependencyConfig();

// After
$dependencies = (new ConfigProvider())->getDependencies();
```

## R6: service factories

**Rewrite.** The adapter service factories moved to `PhpDb\Container` under
new names:

| laminas-db | phpdb |
| --- | --- |
| `Laminas\Db\Adapter\AdapterServiceFactory` | `PhpDb\Container\AdapterInterfaceFactory` |
| `Laminas\Db\Adapter\AdapterAbstractServiceFactory` | `PhpDb\Container\AbstractAdapterInterfaceFactory` |
| `Laminas\Db\Adapter\AdapterServiceDelegator` | `PhpDb\Container\AdapterInterfaceDelegator` |

## R1: Adapter from a config array

**Flag.** `new Adapter([...])` is a `TypeError`: the Adapter needs a driver
and a platform object. Get the adapter from the container, or build it from
the driver package:

```php
use PhpDb\Adapter\Adapter;
use PhpDb\Mysql\AdapterPlatform;
use PhpDb\Mysql\Driver;

$adapter = new Adapter(new Driver($connection), new AdapterPlatform());
```

## R2: the `'db'` config key

**Flag.** phpdb reads adapter config from `AdapterInterface::class`, not
`'db'`, and nests the connection settings under `'connection'`. Named adapters
move from `['db']['adapters']` to `[AdapterInterface::class]['adapters']`.
The keys depend on the driver, so see the driver package for its settings.

A `'db'` key is only flagged when it holds a `'driver'`, `'dsn'` or
`'adapters'` key, the shapes laminas-db read.

## R5: the laminas-mvc module

**Flag.** `Laminas\Db\Module` is removed. Remove `'Laminas\Db'` from
`config/modules.config.php` and add `PhpDb\ConfigProvider` and your driver's
ConfigProvider to the application config instead.

## D1: the generic PDO driver

**Flag.** `Adapter\Driver\Pdo\Pdo` and `Adapter\Driver\Pdo\Connection`
are removed. Use the PDO classes from your database's driver package, for
example `PhpDb\Mysql\Pdo\Driver` and `PhpDb\Mysql\Pdo\Connection`.

## D2: other drivers

**Flag.** The other drivers are not part of phpdb core:

| Database | phpdb |
| --- | --- |
| SQLite | php-db/phpdb-sqlite, under `PhpDb\Sqlite\` |
| PostgreSQL | php-db/phpdb-pgsql, under `PhpDb\Pgsql\` |
| SQL Server | No released driver yet |
| Oracle | No released driver yet |
| IBM DB2 | No released driver yet |

Any expression that names one of their laminas-db classes is flagged: `new`,
`::class`, `instanceof`, static calls and static properties. Type
declarations and `use` imports are not flagged.

## R4: renamed Adapter argument

**Rewrite.** The named argument `queryResultPrototype:` of `new Adapter()`
becomes `queryResultSetPrototype:`.
