<?php

use Laminas\Db\Sql\Where;

function filter(Where $where): void
{
    $equalTo = $where->equalTo(...);
}
