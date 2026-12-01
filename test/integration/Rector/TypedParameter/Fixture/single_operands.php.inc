<?php

use Laminas\Db\Sql\Predicate\Operator;
use Laminas\Db\Sql\Where;

function filter(Where $where): void
{
    $where->equalTo('a', ['b' => 'identifier']);
    $where->equalTo(['a' => 'identifier'], 5);
    $operator = new Operator('a', '=', ['b' => 'value']);
}

?>
-----
<?php

use Laminas\Db\Sql\Predicate\Operator;
use Laminas\Db\Sql\Where;

function filter(Where $where): void
{
    /** TODO(phpdb-migration) R11: Typed operands, [value => type], are not supported. Wrap the operand in Argument\Identifier, Argument\Value or Argument\Literal. */
    $where->equalTo('a', ['b' => 'identifier']);
    /** TODO(phpdb-migration) R11: Typed operands, [value => type], are not supported. Wrap the operand in Argument\Identifier, Argument\Value or Argument\Literal. */
    $where->equalTo(['a' => 'identifier'], 5);
    /** TODO(phpdb-migration) R11: Typed operands, [value => type], are not supported. Wrap the operand in Argument\Identifier, Argument\Value or Argument\Literal. */
    $operator = new Operator('a', '=', ['b' => 'value']);
}

?>
