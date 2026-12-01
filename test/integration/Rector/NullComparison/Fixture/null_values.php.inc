<?php

use Laminas\Db\Sql\Predicate\Operator;
use Laminas\Db\Sql\Where;

function filter(Where $where, ?string $status, string $name): void
{
    $where->equalTo('deleted_at', null);
    $where->notEqualTo('status', $status);
    $where->between('age', null, 5);
    $where->like('name', $name);
    $operator = new Operator('a', '=', null);
}

?>
-----
<?php

use Laminas\Db\Sql\Predicate\Operator;
use Laminas\Db\Sql\Where;

function filter(Where $where, ?string $status, string $name): void
{
    /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
    $where->equalTo('deleted_at', null);
    /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
    $where->notEqualTo('status', $status);
    /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
    $where->between('age', null, 5);
    $where->like('name', $name);
    /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
    $operator = new Operator('a', '=', null);
}

?>
