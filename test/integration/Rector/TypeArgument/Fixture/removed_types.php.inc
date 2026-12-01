<?php

use Laminas\Db\Sql\Expression;
use Laminas\Db\Sql\Predicate\Operator;
use Laminas\Db\Sql\Predicate\Predicate;
use Laminas\Db\Sql\Where;

function filter(Where $where, Expression $expression, Operator $operator): void
{
    $where->equalTo('a', 'b', Predicate::TYPE_IDENTIFIER, Predicate::TYPE_IDENTIFIER);
    $expression->setTypes([Expression::TYPE_VALUE]);
    $operator->setLeftType('identifier');
    $typed = new Expression('UPPER(?)', ['a'], ['identifier']);
    $legacy = new Operator('a', '=', 'b', 'identifier', 'identifier');
}

?>
-----
<?php

use Laminas\Db\Sql\Expression;
use Laminas\Db\Sql\Predicate\Operator;
use Laminas\Db\Sql\Predicate\Predicate;
use Laminas\Db\Sql\Where;

function filter(Where $where, Expression $expression, Operator $operator): void
{
    /** TODO(phpdb-migration) R18: The TYPE_* constants are removed. Use the matching Argument class instead. */
    /** TODO(phpdb-migration) S1: The type arguments are removed. Wrap an identifier in Argument\Identifier or a value in Argument\Value instead. */
    $where->equalTo('a', 'b', Predicate::TYPE_IDENTIFIER, Predicate::TYPE_IDENTIFIER);
    /** TODO(phpdb-migration) R18: The TYPE_* constants are removed. Use the matching Argument class instead. */
    /** TODO(phpdb-migration) R19: Expression types are removed. Wrap each parameter in Argument\Identifier, Argument\Value, Argument\Literal or Argument\Select instead. */
    $expression->setTypes([Expression::TYPE_VALUE]);
    /** TODO(phpdb-migration) R19: Operator types are removed. Pass Argument\Identifier or Argument\Value operands instead. */
    $operator->setLeftType('identifier');
    /** TODO(phpdb-migration) R19: Expression types are removed. Wrap each parameter in Argument\Identifier, Argument\Value, Argument\Literal or Argument\Select instead. */
    $typed = new Expression('UPPER(?)', ['a'], ['identifier']);
    /** TODO(phpdb-migration) S1: The type arguments are removed. Wrap an identifier in Argument\Identifier or a value in Argument\Value instead. */
    $legacy = new Operator('a', '=', 'b', 'identifier', 'identifier');
}

?>
