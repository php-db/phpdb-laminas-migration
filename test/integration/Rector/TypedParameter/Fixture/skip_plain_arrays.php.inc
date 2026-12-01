<?php

use Laminas\Db\Sql\Expression;
use Laminas\Db\Sql\Where;

function filter(Where $where): void
{
    $upper = new Expression('UPPER(?)', ['name']);
    $sum = new Expression('? + ?', [['a', 'b']]);
    $where->expression('? > ?', [['age' => 'other'], 5]);
    $where->equalTo('a', ['identifier']);
}
