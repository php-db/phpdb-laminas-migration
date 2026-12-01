<?php

use Laminas\Db\Sql\Expression;
use Laminas\Db\Sql\Predicate\Operator;
use Laminas\Db\Sql\Where;

function filter(Where $where): void
{
    $upper = new Expression('UPPER(?)', [['name' => 'identifier']]);
    $where->expression('? > ?', [['age' => Expression::TYPE_IDENTIFIER], 5]);
    $where->equalTo(['a' => 'identifier'], ['b' => 'identifier']);
    $operator = new Operator(['a' => 'identifier'], '=', 5);
}

?>
-----
<?php

use Laminas\Db\Sql\Expression;
use Laminas\Db\Sql\Predicate\Operator;
use Laminas\Db\Sql\Where;

function filter(Where $where): void
{
    /** TODO(phpdb-migration) S2: Typed parameters, [value => type], are not supported. Wrap the value in Argument\Identifier, Argument\Value, Argument\Literal or Argument\Select. */
    $upper = new Expression('UPPER(?)', [['name' => 'identifier']]);
    /** TODO(phpdb-migration) S2: Typed parameters, [value => type], are not supported. Wrap the value in Argument\Identifier, Argument\Value, Argument\Literal or Argument\Select. */
    /** TODO(phpdb-migration) R18: The TYPE_* constants are removed. Use the matching Argument class instead. */
    $where->expression('? > ?', [['age' => Expression::TYPE_IDENTIFIER], 5]);
    /** TODO(phpdb-migration) R11: Typed operands, [value => type], are not supported. Wrap the operand in Argument\Identifier, Argument\Value or Argument\Literal. */
    $where->equalTo(['a' => 'identifier'], ['b' => 'identifier']);
    /** TODO(phpdb-migration) R11: Typed operands, [value => type], are not supported. Wrap the operand in Argument\Identifier, Argument\Value or Argument\Literal. */
    $operator = new Operator(['a' => 'identifier'], '=', 5);
}

?>
