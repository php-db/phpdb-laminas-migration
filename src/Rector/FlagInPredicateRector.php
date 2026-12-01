<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use Override;
use PhpDb\LaminasMigration\ValueObject\Todo;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\NullsafeMethodCall;

/**
 * R9 and R33: flags in() and notIn() arguments that phpdb rejects with a TypeError.
 *
 * R9 is an Expression inside the value list. R33 is a multi-column identifier with a subselect.
 *
 * @internal
 */
final class FlagInPredicateRector extends AbstractFlagRector
{
    private const array PREDICATE_CLASSES = ['Laminas\Db\Sql\Predicate\Predicate', 'PhpDb\Sql\Predicate\Predicate'];

    private const array IN_CLASSES = [
        'Laminas\Db\Sql\Predicate\In',
        'Laminas\Db\Sql\Predicate\NotIn',
        'PhpDb\Sql\Predicate\In',
        'PhpDb\Sql\Predicate\NotIn',
    ];

    private const array EXPRESSION_CLASSES = ['Laminas\Db\Sql\ExpressionInterface', 'PhpDb\Sql\ExpressionInterface'];

    private const array SELECT_CLASSES = ['Laminas\Db\Sql\Select', 'PhpDb\Sql\Select'];

    private const string EXPRESSION_MESSAGE =
        'An Expression inside an in() value list is a TypeError in phpdb.'
            . ' Build the condition with expression() instead.';

    private const string MULTI_COLUMN_MESSAGE =
        'A multi-column in() with a subselect is a TypeError in phpdb.'
            . " Use expression('(?, ?) IN ?', [...]) instead.";

    /**
     * @return list<Todo>
     */
    #[Override]
    protected function todosFor(Expr $expr): array
    {
        if (! $this->isInPredicate($expr)) {
            return [];
        }

        $todos = [];
        if ($this->hasExpressionInValueList($expr)) {
            $todos[] = new Todo('R9', self::EXPRESSION_MESSAGE);
        }

        if ($this->isMultiColumnWithSubselect($expr)) {
            $todos[] = new Todo('R33', self::MULTI_COLUMN_MESSAGE);
        }

        return $todos;
    }

    private function hasExpressionInValueList(CallLike $call): bool
    {
        $valueSet = $this->argumentAt($call, 1);
        if (! $valueSet instanceof Array_) {
            return false;
        }

        foreach ($valueSet->items as $item) {
            if ($this->isObjectOfAny($item->value, self::EXPRESSION_CLASSES)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @phpstan-assert-if-true CallLike $expr
     */
    private function isInPredicate(Expr $expr): bool
    {
        return match (true) {
            $expr instanceof MethodCall, $expr instanceof NullsafeMethodCall => $this->isNames(
                $expr->name,
                [
                    'in',
                    'notIn',
                ],
            )
                && $this->isObjectOfAny($expr->var, self::PREDICATE_CLASSES),
            $expr instanceof New_ => $this->isNames($expr->class, self::IN_CLASSES),
            default               => false,
        };
    }

    private function isMultiColumnWithSubselect(CallLike $call): bool
    {
        $identifier = $this->argumentAt($call, 0);
        $valueSet   = $this->argumentAt($call, 1);

        return (
            null !== $identifier
                && null !== $valueSet
                && $this->getType($identifier)->isArray()->yes()
                && $this->isObjectOfAny($valueSet, self::SELECT_CLASSES)
        );
    }
}
