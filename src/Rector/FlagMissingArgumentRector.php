<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use InvalidArgumentException;
use Override;
use PhpDb\LaminasMigration\ValueObject\FlagMissingArgument;
use PhpDb\LaminasMigration\ValueObject\Todo;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PHPStan\Type\ObjectType;
use PHPStan\Type\TypeCombinator;
use Rector\Contract\Rector\ConfigurableRectorInterface;

use function array_filter;
use function array_map;
use function array_values;
use function get_debug_type;
use function sprintf;

/**
 * Flags calls that leave out, or pass null for, an argument that phpdb now requires.
 *
 * A call that uses named arguments or argument unpacking is skipped, because its positions cannot be read.
 *
 * @internal
 */
final class FlagMissingArgumentRector extends AbstractFlagRector implements ConfigurableRectorInterface
{
    /** @var list<FlagMissingArgument> */
    private array $flags = [];

    /**
     * @param array<array-key, mixed> $configuration
     *
     * @throws InvalidArgumentException If an entry is not a FlagMissingArgument.
     *
     * @mago-expect analysis:mixed-assignment
     */
    #[Override]
    public function configure(array $configuration): void
    {
        foreach ($configuration as $flag) {
            if (! $flag instanceof FlagMissingArgument) {
                throw new InvalidArgumentException(sprintf(
                    'FlagMissingArgumentRector expects a FlagMissingArgument, %s given',
                    get_debug_type($flag),
                ));
            }

            $this->flags[] = $flag;
        }
    }

    /**
     * @return list<Todo>
     */
    #[Override]
    protected function todosFor(Expr $expr): array
    {
        if (! $expr instanceof CallLike || ! $this->hasOnlyPositionalArguments($expr)) {
            return [];
        }

        return array_values(array_map(
            static fn(FlagMissingArgument $flag): Todo => new Todo($flag->findingId, $flag->message),
            array_filter(
                $this->flags,
                fn(FlagMissingArgument $flag): bool => (
                    $this->isCallTo($expr, $flag)
                    && $this->isMissingOrNull($expr, $flag->position)
                ),
            ),
        ));
    }

    private function hasOnlyPositionalArguments(CallLike $call): bool
    {
        if ($call->isFirstClassCallable()) {
            return false;
        }

        foreach ($call->getArgs() as $argument) {
            if (null !== $argument->name || $argument->unpack) {
                return false;
            }
        }

        return true;
    }

    private function isCallTo(CallLike $call, FlagMissingArgument $flag): bool
    {
        if (FlagMissingArgument::CONSTRUCTOR === $flag->method) {
            return $call instanceof New_ && $this->isName($call->class, $flag->class);
        }

        return (
            ($call instanceof MethodCall || $call instanceof NullsafeMethodCall)
                && $this->isName($call->name, $flag->method)
                && $this->isObjectType($call->var, new ObjectType($flag->class))
        );
    }

    private function isMissingOrNull(CallLike $call, int $position): bool
    {
        $argument = $this->argumentAt($call, $position);

        return null === $argument || TypeCombinator::containsNull($this->getType($argument));
    }
}
