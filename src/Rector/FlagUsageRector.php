<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use InvalidArgumentException;
use Override;
use PhpDb\LaminasMigration\ValueObject\FlagClassConstFetch;
use PhpDb\LaminasMigration\ValueObject\FlagMethodCall;
use PhpDb\LaminasMigration\ValueObject\FlagNew;
use PhpDb\LaminasMigration\ValueObject\Todo;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PHPStan\Type\ObjectType;
use Rector\Contract\Rector\ConfigurableRectorInterface;

use function array_filter;
use function array_map;
use function array_values;
use function count;
use function get_debug_type;
use function sprintf;

/**
 * Flags method calls, instantiations and class constant fetches listed in the set configuration.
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

    /**
     * @param array<array-key, mixed> $configuration
     *
     * @throws InvalidArgumentException If an entry is not a FlagMethodCall, FlagNew or FlagClassConstFetch.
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
                default                              => throw new InvalidArgumentException(sprintf(
                    'FlagUsageRector expects FlagMethodCall, FlagNew or FlagClassConstFetch, %s given',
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
            $expr instanceof MethodCall, $expr instanceof NullsafeMethodCall => $this->todos(array_filter(
                $this->methodCalls,
                fn(FlagMethodCall $flag): bool => (
                    count($expr->args) >= $flag->minArguments
                    && $this->isName($expr->name, $flag->method)
                    && $this->isObjectType($expr->var, new ObjectType($flag->class))
                ),
            )),
            $expr instanceof New_                                            => $this->todos(array_filter(
                $this->news,
                fn(FlagNew $flag): bool => (
                    count($expr->args) >= $flag->minArguments
                    && $this->isName($expr->class, $flag->class)
                ),
            )),
            $expr instanceof ClassConstFetch                                 => $this->todos(array_filter(
                $this->classConstFetches,
                fn(FlagClassConstFetch $flag): bool => (
                    $this->isName($expr->name, $flag->constant)
                    && $this->isObjectType($expr->class, new ObjectType($flag->class))
                ),
            )),
            default                                                          => [],
        };
    }

    /**
     * @param array<array-key, FlagMethodCall|FlagNew|FlagClassConstFetch> $flags
     *
     * @return list<Todo>
     */
    private function todos(array $flags): array
    {
        return array_values(array_map(
            static fn(FlagMethodCall|FlagNew|FlagClassConstFetch $flag): Todo => new Todo(
                $flag->findingId,
                $flag->message,
            ),
            $flags,
        ));
    }
}
