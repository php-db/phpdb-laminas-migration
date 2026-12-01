<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use Override;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\ArrayItem;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Name\FullyQualified;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;

use function array_slice;

/**
 * R8: a Select passed as a comparison operand or an Expression parameter is wrapped in `new Argument\Select(...)`.
 *
 * laminas-db treated a Select there as a subselect. phpdb needs it wrapped. Only values whose type is known to be a
 * Select are wrapped; in() and notIn() already accept a bare Select.
 *
 * @internal
 */
final class WrapSelectValueRector extends AbstractRector
{
    private const array PREDICATE_CLASSES = ['Laminas\Db\Sql\Predicate\Predicate', 'PhpDb\Sql\Predicate\Predicate'];

    private const array EXPRESSION_CLASSES = [
        'Laminas\Db\Sql\Expression',
        'Laminas\Db\Sql\Predicate\Expression',
        'PhpDb\Sql\Expression',
        'PhpDb\Sql\Predicate\Expression',
    ];

    private const array SELECT_CLASSES = ['Laminas\Db\Sql\Select', 'PhpDb\Sql\Select'];

    private const array COMPARISON_METHODS = [
        'equalTo',
        'notEqualTo',
        'lessThan',
        'greaterThan',
        'lessThanOrEqualTo',
        'greaterThanOrEqualTo',
    ];

    private const string ARGUMENT_SELECT = 'PhpDb\Sql\Argument\Select';

    /**
     * @return list<class-string<Node>>
     */
    #[Override]
    public function getNodeTypes(): array
    {
        return [MethodCall::class, New_::class];
    }

    #[Override]
    public function refactor(Node $node): ?Node
    {
        if (! $node instanceof CallLike || $node->isFirstClassCallable()) {
            return null;
        }

        $changed = false;
        foreach ($this->valueHolders($node) as $holder) {
            if (! $this->isSelect($holder->value)) {
                continue;
            }

            $holder->value = new New_(new FullyQualified(self::ARGUMENT_SELECT), [new Arg($holder->value)]);
            $changed       = true;
        }

        return $changed ? $node : null;
    }

    /**
     * @param list<string> $classes
     */
    private function isObjectOfAny(Node $node, array $classes): bool
    {
        foreach ($classes as $class) {
            if ($this->isObjectType($node, new ObjectType($class))) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param list<string> $methods
     */
    private function isPredicateMethod(MethodCall $call, array $methods): bool
    {
        return $this->isNames($call->name, $methods) && $this->isObjectOfAny($call->var, self::PREDICATE_CLASSES);
    }

    private function isSelect(Expr $expr): bool
    {
        return ! $expr instanceof New_ && $this->isObjectOfAny($expr, self::SELECT_CLASSES);
    }

    /**
     * Returns the items of the parameter array, the second argument.
     *
     * @return array<array-key, ArrayItem>
     */
    private function parameterItems(CallLike $call): array
    {
        $parameters = $call->getArgs()[1] ?? null;

        return null !== $parameters && $parameters->value instanceof Array_ ? $parameters->value->items : [];
    }

    /**
     * Returns the arguments or array items whose values may be a Select.
     *
     * @return array<array-key, Arg|ArrayItem>
     */
    private function valueHolders(CallLike $call): array
    {
        return match (true) {
            $call instanceof New_ && $this->isNames($call->class, self::EXPRESSION_CLASSES) => $this->parameterItems(
                $call,
            ),
            $call instanceof MethodCall && $this->isPredicateMethod($call, self::COMPARISON_METHODS) => array_slice(
                $call->getArgs(),
                offset: 0,
                length: 2,
            ),
            $call instanceof MethodCall && $this->isPredicateMethod($call, ['expression']) => $this->parameterItems(
                $call,
            ),
            default                                                                        => [],
        };
    }
}
