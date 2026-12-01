# MySQL

Rewrites laminas-db's MySQL driver, platform and metadata classes to their
php-db/phpdb-mysql equivalents. Install the driver package first:

```bash
composer require php-db/phpdb-mysql
```

## Moved MySQL classes

**Rewrite.** laminas-db kept MySQL support in its core package. In phpdb it
lives in php-db/phpdb-mysql, under new names:

| laminas-db | phpdb |
| --- | --- |
| `Adapter\Driver\Mysqli\Mysqli` | `PhpDb\Mysql\Driver` |
| `Adapter\Driver\Mysqli\Connection` | `PhpDb\Mysql\Connection` |
| `Adapter\Driver\Mysqli\Result` | `PhpDb\Mysql\Result` |
| `Adapter\Driver\Mysqli\Statement` | `PhpDb\Mysql\Statement` |
| `Adapter\Platform\Mysql` | `PhpDb\Mysql\AdapterPlatform` |
| `Metadata\Source\MysqlMetadata` | `PhpDb\Mysql\Metadata\Source` |
| `Sql\Platform\Mysql\Mysql` | `PhpDb\Mysql\Sql\Platform` |
| `Sql\Platform\Mysql\SelectDecorator` | `PhpDb\Mysql\Sql\SelectDecorator` |
| `Sql\Platform\Mysql\Ddl\AlterTableDecorator` | `PhpDb\Mysql\Sql\Ddl\AlterTableDecorator` |
| `Sql\Platform\Mysql\Ddl\CreateTableDecorator` | `PhpDb\Mysql\Sql\Ddl\CreateTableDecorator` |

The laminas-db names are relative to `Laminas\Db\`. The old `Zend\Db\`
names are renamed too.

```php
// Before
use Laminas\Db\Adapter\Driver\Mysqli\Mysqli;
use Laminas\Db\Adapter\Platform\Mysql;

$adapter = new Adapter(new Mysqli($connection), new Mysql());

// After
use PhpDb\Mysql\AdapterPlatform;
use PhpDb\Mysql\Driver;

$adapter = new Adapter(new Driver($connection), new AdapterPlatform());
```

The generic PDO driver, `Adapter\Driver\Pdo\Pdo`, is not renamed, because
it could be connected to any database. Its MySQL replacement is
`PhpDb\Mysql\Pdo\Driver`.

## R26: storage and column format options

**Flag.** phpdb-mysql accepts only `STORAGE DISK` or `MEMORY` and
`COLUMN_FORMAT FIXED`, `DYNAMIC` or `DEFAULT`, in any case. Any other value
throws a `ValueError`; laminas-db rendered it as written. The option is
flagged where it is a literal string in a column constructor, `setOption()` or
`setOptions()`.
