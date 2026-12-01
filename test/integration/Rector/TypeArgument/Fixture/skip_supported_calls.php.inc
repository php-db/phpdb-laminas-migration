<?php

use Laminas\Db\Sql\Expression;
use Laminas\Db\Sql\Predicate\Expression as PredicateExpression;
use Laminas\Db\Sql\Where;

function filter(Where $where): void
{
    $where->equalTo('a', 'b');
    $expression = new Expression('UPPER(?)', ['a']);
    $predicate = new PredicateExpression('? + ? + ?', 1, 2, 3);
}
