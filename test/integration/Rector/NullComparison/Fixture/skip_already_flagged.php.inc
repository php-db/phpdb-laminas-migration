<?php

use Laminas\Db\Sql\Where;

function filter(Where $where): void
{
    /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
    $where->equalTo('deleted_at', null);
}
