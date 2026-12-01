<?php

use Laminas\Db\Adapter\Driver\Pdo\Pdo;
use Laminas\Db\Sql\Where;

function filter(Where $where): Pdo
{
    $where->equalTo('a', null);

    return new Pdo($connection);
}

?>
-----
<?php

use PhpDb\Sql\Where;
use Laminas\Db\Adapter\Driver\Pdo\Pdo;

function filter(Where $where): Pdo
{
    /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
    $where->equalTo('a', null);

    /** TODO(phpdb-migration) D1: The generic PDO driver is removed. Use the PDO driver from your database's package, for example PhpDb\Mysql\Pdo\Driver and PhpDb\Mysql\Pdo\Connection from php-db/phpdb-mysql. */
    return new Pdo($connection);
}

?>
