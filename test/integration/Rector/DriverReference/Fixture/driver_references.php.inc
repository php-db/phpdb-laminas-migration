<?php

use Laminas\Db\Adapter\Driver\Pdo\Pdo;
use Laminas\Db\Adapter\Platform\Sqlite;
use Laminas\Db\Adapter\Driver\Sqlsrv\Sqlsrv;

$driver = new Pdo($connection);
$platform = new Sqlite($driver);
$factories = [Sqlsrv::class => SqlsrvFactory::class];

if ($driver instanceof \Zend\Db\Adapter\Driver\Oci8\Oci8) {
}

$name = \Laminas\Db\Adapter\Driver\Pgsql\Pgsql::name();
$counter = \Laminas\Db\Adapter\Driver\IbmDb2\IbmDb2::$counter;

?>
-----
<?php

use Zend\Db\Adapter\Driver\Oci8\Oci8;
use Laminas\Db\Adapter\Driver\Pgsql\Pgsql;
use Laminas\Db\Adapter\Driver\IbmDb2\IbmDb2;
use Laminas\Db\Adapter\Driver\Pdo\Pdo;
use Laminas\Db\Adapter\Platform\Sqlite;
use Laminas\Db\Adapter\Driver\Sqlsrv\Sqlsrv;

/** TODO(phpdb-migration) D1: The generic PDO driver is removed. Use the PDO driver from your database's package, for example PhpDb\Mysql\Pdo\Driver and PhpDb\Mysql\Pdo\Connection from php-db/phpdb-mysql. */
$driver = new Pdo($connection);
/** TODO(phpdb-migration) D2: SQLite support moved to php-db/phpdb-sqlite, under PhpDb\Sqlite\. */
$platform = new Sqlite($driver);
/** TODO(phpdb-migration) D2: There is no released phpdb driver for SQL Server yet. Keep laminas-db for this connection until there is. */
$factories = [Sqlsrv::class => SqlsrvFactory::class];

/** TODO(phpdb-migration) D2: There is no released phpdb driver for Oracle yet. Keep laminas-db for this connection until there is. */
if ($driver instanceof Oci8) {
}

/** TODO(phpdb-migration) D2: PostgreSQL support moved to php-db/phpdb-pgsql, under PhpDb\Pgsql\. */
$name = Pgsql::name();
/** TODO(phpdb-migration) D2: There is no released phpdb driver for IBM DB2 yet. Keep laminas-db for this connection until there is. */
$counter = IbmDb2::$counter;

?>
