<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use Override;
use PhpDb\LaminasMigration\ValueObject\Todo;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PHPStan\Type\TypeCombinator;

use function array_key_exists;

/**
 * R10: flags comparisons whose value is, or may be, null.
 *
 * laminas-db rendered a null value as `= ''`, which matched empty strings; phpdb throws. Whether the code meant
 * IS NULL or an empty string depends on intent, so nothing is rewritten.
 *
 * @internal
 */
final class FlagNullComparisonRector extends AbstractFlagRector
{
    private const array PREDICATE_CLASSES = ['Laminas\Db\Sql\Predicate\Predicate', 'PhpDb\Sql\Predicate\Predicate'];

    /** Value argument positions of the Predicate methods */
    private const array METHOD_VALUE_POSITIONS = [
        'equalTo'              => [1],
        'notEqualTo'           => [1],
        'lessThan'             => [1],
        'greaterThan'          => [1],
        'lessThanOrEqualTo'    => [1],
        'greaterThanOrEqualTo' => [1],
        'between'              => [1, 2],
        'notBetween'           => [1, 2],
        'like'                 => [1],
        'notLike'              => [1],
    ];

    /** Value argument positions of the predicate constructors, by class name */
    private const array CONSTRUCTOR_VALUE_POSITIONS = [
        'Laminas\Db\Sql\Predicate\Operator'   => [2],
        'Laminas\Db\Sql\Predicate\Between'    => [1, 2],
        'Laminas\Db\Sql\Predicate\NotBetween' => [1, 2],
        'Laminas\Db\Sql\Predicate\Like'       => [1],
        'Laminas\Db\Sql\Predicate\NotLike'    => [1],
        'PhpDb\Sql\Predicate\Operator'        => [2],
        'PhpDb\Sql\Predicate\Between'         => [1, 2],
        'PhpDb\Sql\Predicate\NotBetween'      => [1, 2],
        'PhpDb\Sql\Predicate\Like'            => [1],
        'PhpDb\Sql\Predicate\NotLike'         => [1],
    ];

    private const string MESSAGE =
        'A null value throws in phpdb, but laminas-db compared it with an empty string.'
            . " Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result.";

    /**
     * @return list<Todo>
     */
    #[Override]
    protected function todosFor(Expr $expr): array
    {
        if (! $expr instanceof MethodCall && ! $expr instanceof NullsafeMethodCall && ! $expr instanceof New_) {
            return [];
        }

        $positions = $expr instanceof New_
            ? $this->constructorValuePositions($expr)
            : $this->methodValuePositions($expr);

        foreach ($positions as $position) {
            if ($this->mayBeNull($expr, $position)) {
                return [new Todo('R10', self::MESSAGE)];
            }
        }

        return [];
    }

    /**
     * @return list<int>
     */
    private function constructorValuePositions(New_ $new): array
    {
        $class = $this->getName($new->class);

        return null === $class ? [] : self::CONSTRUCTOR_VALUE_POSITIONS[$class] ?? [];
    }

    private function mayBeNull(CallLike $call, int $position): bool
    {
        $argument = $this->argumentAt($call, $position);

        return null !== $argument && TypeCombinator::containsNull($this->getType($argument));
    }

    /**
     * @return list<int>
     */
    private function methodValuePositions(MethodCall|NullsafeMethodCall $call): array
    {
        $method = $this->getName($call->name);
        if (
            null === $method
            || ! array_key_exists($method, self::METHOD_VALUE_POSITIONS)
            || ! $this->isObjectOfAny($call->var, self::PREDICATE_CLASSES)
        ) {
            return [];
        }

        return self::METHOD_VALUE_POSITIONS[$method];
    }
}
