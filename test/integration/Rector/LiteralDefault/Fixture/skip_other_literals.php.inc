<?php

use Laminas\Db\Sql\Ddl\Column\Column;
use Laminas\Db\Sql\Literal;
use Laminas\Db\Sql\Where;

final class Field
{
    public function setDefault($default)
    {
    }
}

function columns(Column $column, Where $where, Field $field): void
{
    $column->setDefault('active');
    $where->addPredicate(new Literal('1 = 1'));
    $plain = new ArrayObject([new Literal('x')]);
    $direct = new ArrayObject(new Literal('x'));
    $field->setDefault(new Literal('NOW()'));
    $column->setOption('comment', new Literal('x'));
    $callable = $column->setDefault(...);
}
