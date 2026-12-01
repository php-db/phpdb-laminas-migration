<?php

use Laminas\Db\Sql\Where;

function filter(Where $where): Where
{
    if ($where->equalTo('a', null)) {
        $callback = static function (Where $inner): void {
            $inner->equalTo('b', null);
        };
    }

    /** @var int $count */
    $count = 1;

    return $where->equalTo('c', null);
}

?>
-----
<?php

use Laminas\Db\Sql\Where;

function filter(Where $where): Where
{
    /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
    if ($where->equalTo('a', null)) {
        $callback = static function (Where $inner): void {
            /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
            $inner->equalTo('b', null);
        };
    }

    /** @var int $count */
    $count = 1;

    /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
    return $where->equalTo('c', null);
}

?>
