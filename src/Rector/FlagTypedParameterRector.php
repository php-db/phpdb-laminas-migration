<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use Override;
use PhpDb\LaminasMigration\ValueObject\Todo;
use PhpParser\Node\ArrayItem;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Scalar\String_;

use function count;
use function in_array;

/**
 * S2 and R11: flags typed parameters, `[value => type]`, which phpdb does not support.
 *
 * S2 covers Expression parameters, passed to `new Expression()` or `expression()`. R11 covers the operands of the
 * comparison methods and of `new Operator()`.
 *
 * Both findings share the check for the typed form, so they stay together, which takes the class over the complexity
 * limits.
 *
 * @internal
 *
 * @mago-expect lint:cyclomatic-complexity
 * @mago-expect lint:kan-defect
 */
final class FlagTypedParameterRector extends AbstractFlagRector
{
    private const array PREDICATE_CLASSES = ['Laminas\Db\Sql\Predicate\Predicate', 'PhpDb\Sql\Predicate\Predicate'];

    private const array EXPRESSION_CLASSES = [
        'Laminas\Db\Sql\Expression',
        'Laminas\Db\Sql\Predicate\Expression',
        'PhpDb\Sql\Expression',
        'PhpDb\Sql\Predicate\Expression',
    ];

    private const array OPERATOR_CLASSES = ['Laminas\Db\Sql\Predicate\Operator', 'PhpDb\Sql\Predicate\Operator'];

    private const array COMPARISON_METHODS = [
        'equalTo',
        'notEqualTo',
        'lessThan',
        'greaterThan',
        'lessThanOrEqualTo',
        'greaterThanOrEqualTo',
    ];

    private const array TYPE_NAMES = ['identifier', 'value', 'literal', 'select'];

    private const array TYPE_CONSTANTS = ['TYPE_IDENTIFIER', 'TYPE_VALUE', 'TYPE_LITERAL', 'TYPE_SELECT'];

    private const string PARAMETER_MESSAGE =
        'Typed parameters, [value => type], are not supported. Wrap the value in'
            . ' Argument\Identifier, Argument\Value, Argument\Literal or Argument\Select.';

    private const string OPERAND_MESSAGE =
        'Typed operands, [value => type], are not supported. Wrap the operand in'
            . ' Argument\Identifier, Argument\Value or Argument\Literal.';

    /**
     * @return list<Todo>
     */
    #[Override]
    protected function todosFor(Expr $expr): array
    {
        return match (true) {
            $expr instanceof New_                                            => $this->newTodos($expr),
            $expr instanceof MethodCall, $expr instanceof NullsafeMethodCall => $this->methodCallTodos($expr),
            default                                                          => [],
        };
    }

    /**
     * @param list<int> $positions
     */
    private function hasTypedOperand(CallLike $call, array $positions): bool
    {
        foreach ($positions as $position) {
            $operand = $this->argumentAt($call, $position);
            if (null !== $operand && $this->isTyped($operand)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether the parameter list at $position contains a typed parameter.
     */
    private function hasTypedParameter(CallLike $call, int $position): bool
    {
        $parameters = $this->argumentAt($call, $position);
        if (! $parameters instanceof Array_) {
            return false;
        }

        foreach ($parameters->items as $item) {
            if ($this->isTyped($item->value)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether $expr is a literal `[value => type]` array, where type is a type name or a TYPE_* constant.
     */
    private function isTyped(Expr $expr): bool
    {
        if (! $expr instanceof Array_ || 1 !== count($expr->items)) {
            return false;
        }

        $item = $expr->items[0] ?? null;
        if (! $item instanceof ArrayItem || null === $item->key) {
            return false;
        }

        return match (true) {
            $item->value instanceof String_         => in_array($item->value->value, self::TYPE_NAMES, strict: true),
            $item->value instanceof ClassConstFetch => $this->isNames($item->value->name, self::TYPE_CONSTANTS),
            default                                 => false,
        };
    }

    /**
     * @return list<Todo>
     */
    private function methodCallTodos(MethodCall|NullsafeMethodCall $call): array
    {
        if (! $this->isObjectOfAny($call->var, self::PREDICATE_CLASSES)) {
            return [];
        }

        if ($this->isName($call->name, 'expression')) {
            return $this->hasTypedParameter($call, 1) ? [new Todo('S2', self::PARAMETER_MESSAGE)] : [];
        }

        if ($this->isNames($call->name, self::COMPARISON_METHODS)) {
            return $this->hasTypedOperand($call, [0, 1]) ? [new Todo('R11', self::OPERAND_MESSAGE)] : [];
        }

        return [];
    }

    /**
     * @return list<Todo>
     */
    private function newTodos(New_ $new): array
    {
        if ($this->isNames($new->class, self::EXPRESSION_CLASSES)) {
            return $this->hasTypedParameter($new, 1) ? [new Todo('S2', self::PARAMETER_MESSAGE)] : [];
        }

        if ($this->isNames($new->class, self::OPERATOR_CLASSES)) {
            return $this->hasTypedOperand($new, [0, 2]) ? [new Todo('R11', self::OPERAND_MESSAGE)] : [];
        }

        return [];
    }
}
