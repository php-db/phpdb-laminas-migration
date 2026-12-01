<?php

use Laminas\Db\Sql\Where;

function filter(Where $where, array $rows): void
{
    foreach ($where->equalTo('a', null) as $row) {
    }

    echo $where->equalTo('b', null);

    if ($rows === []) {
    } elseif ($where->equalTo('c', null)) {
    }

    do {
    } while ($where->equalTo('d', null));

    while ($where->equalTo('g', null)) {
    }

    switch ($where->equalTo('e', null)) {
    }

    for ($i = $where->equalTo('f', null); $i; ) {
    }
}

?>
-----
<?php

use Laminas\Db\Sql\Where;

function filter(Where $where, array $rows): void
{
    /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
    foreach ($where->equalTo('a', null) as $row) {
    }

    /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
    echo $where->equalTo('b', null);

    if ($rows === []) {
    } /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
    elseif ($where->equalTo('c', null)) {
    }

    /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
    do {
    } while ($where->equalTo('d', null));

    /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
    while ($where->equalTo('g', null)) {
    }

    /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
    switch ($where->equalTo('e', null)) {
    }

    /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
    for ($i = $where->equalTo('f', null); $i; ) {
    }
}

?>
