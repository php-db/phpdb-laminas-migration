<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use InvalidArgumentException;
use Override;
use PhpDb\LaminasMigration\ValueObject\FlagClassConstFetch;
use PhpDb\LaminasMigration\ValueObject\FlagClassReference;
use PhpDb\LaminasMigration\ValueObject\FlagMethodCall;
use PhpDb\LaminasMigration\ValueObject\FlagNew;
use PhpDb\LaminasMigration\ValueObject\FlagString;
use PhpDb\LaminasMigration\ValueObject\Todo;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Expr\Instanceof_;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Expr\StaticPropertyFetch;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Type\ObjectType;
use Rector\Contract\Rector\ConfigurableRectorInterface;

use function array_filter;
use function array_map;
use function array_values;
use function count;
use function get_debug_type;
use function sprintf;

/**
 * Flags the method calls, instantiations, class constant fetches, class references and strings listed in the set
 * configuration.
 *
 * @internal
 */
final class FlagUsageRector extends AbstractFlagRector implements ConfigurableRectorInterface
{
    /** @var list<FlagMethodCall> */
    private array $methodCalls = [];

    /** @var list<FlagNew> */
    private array $news = [];

    /** @var list<FlagClassConstFetch> */
    private array $classConstFetches = [];

    /** @var list<FlagClassReference> */
    private array $classReferences = [];

    /** @var list<FlagString> */
    private array $strings = [];

    /**
     * @param array<array-key, mixed> $configuration
     *
     * @throws InvalidArgumentException If an entry is not one of the Flag value objects.
     *
     * @mago-expect analysis:mixed-assignment
     */
    #[Override]
    public function configure(array $configuration): void
    {
        foreach ($configuration as $flag) {
            match (true) {
                $flag instanceof FlagMethodCall      => $this->methodCalls[] = $flag,
                $flag instanceof FlagNew             => $this->news[] = $flag,
                $flag instanceof FlagClassConstFetch => $this->classConstFetches[] = $flag,
                $flag instanceof FlagClassReference  => $this->classReferences[] = $flag,
                $flag instanceof FlagString          => $this->strings[] = $flag,
                default                              => throw new InvalidArgumentException(sprintf(
                    'FlagUsageRector expects a FlagMethodCall, FlagNew, FlagClassConstFetch, FlagClassReference or'
                        . ' FlagString, %s given',
                    get_debug_type($flag),
                )),
            };
        }
    }

    /**
     * @return list<Todo>
     */
    #[Override]
    protected function todosFor(Expr $expr): array
    {
        return match (true) {
            $expr instanceof MethodCall, $expr instanceof NullsafeMethodCall => $this->methodCallTodos($expr),
            $expr instanceof New_ => [...$this->newTodos($expr), ...$this->classReferenceTodos($expr->class)],
            $expr instanceof ClassConstFetch => [
                ...$this->classConstFetchTodos($expr),
                ...$this->classReferenceTodos($expr->class),
            ],
            $expr instanceof StaticCall,
            $expr instanceof StaticPropertyFetch,
            $expr instanceof Instanceof_,
                => $this->classReferenceTodos($expr->class),
            $expr instanceof String_         => $this->todos(array_filter(
                $this->strings,
                static fn(FlagString $flag): bool => $flag->value === $expr->value,
            )),
            default                          => [],
        };
    }

    /**
     * @return list<Todo>
     */
    private function classConstFetchTodos(ClassConstFetch $fetch): array
    {
        return $this->todos(array_filter(
            $this->classConstFetches,
            fn(FlagClassConstFetch $flag): bool => (
                $this->isName($fetch->name, $flag->constant)
                && $this->isObjectType($fetch->class, new ObjectType($flag->class))
            ),
        ));
    }

    /**
     * @return list<Todo>
     */
    private function classReferenceTodos(Expr|Name|Class_ $class): array
    {
        return $this->todos(array_filter(
            $this->classReferences,
            fn(FlagClassReference $flag): bool => $this->isName($class, $flag->class),
        ));
    }

    /**
     * @return list<Todo>
     */
    private function methodCallTodos(MethodCall|NullsafeMethodCall $call): array
    {
        return $this->todos(array_filter(
            $this->methodCalls,
            fn(FlagMethodCall $flag): bool => (
                count($call->args) >= $flag->minArguments
                && $this->isName($call->name, $flag->method)
                && $this->isObjectType($call->var, new ObjectType($flag->class))
            ),
        ));
    }

    /**
     * @return list<Todo>
     */
    private function newTodos(New_ $new): array
    {
        return $this->todos(array_filter(
            $this->news,
            fn(FlagNew $flag): bool => (
                count($new->args) >= $flag->minArguments
                && $this->isName($new->class, $flag->class)
            ),
        ));
    }

    /**
     * @param array<array-key, FlagMethodCall|FlagNew|FlagClassConstFetch|FlagClassReference|FlagString> $flags
     *
     * @return list<Todo>
     */
    private function todos(array $flags): array
    {
        return array_values(array_map(
            static fn(FlagMethodCall|FlagNew|FlagClassConstFetch|FlagClassReference|FlagString $flag): Todo => new Todo(
                $flag->findingId,
                $flag->message,
            ),
            $flags,
        ));
    }
}
