<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use InvalidArgumentException;
use Override;
use PhpDb\LaminasMigration\ValueObject\RenameNamedArgument;
use PhpParser\Node;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Identifier;
use PHPStan\Type\ObjectType;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;

use function get_debug_type;
use function sprintf;

/**
 * R4, R20, R29 and R30: renames named arguments whose parameters phpdb renamed.
 *
 * @internal
 */
final class RenameNamedArgumentRector extends AbstractRector implements ConfigurableRectorInterface
{
    /** @var list<RenameNamedArgument> */
    private array $renames = [];

    /**
     * @param array<array-key, mixed> $configuration
     *
     * @throws InvalidArgumentException If an entry is not a RenameNamedArgument.
     *
     * @mago-expect analysis:mixed-assignment
     */
    #[Override]
    public function configure(array $configuration): void
    {
        foreach ($configuration as $rename) {
            if (! $rename instanceof RenameNamedArgument) {
                throw new InvalidArgumentException(sprintf(
                    'RenameNamedArgumentRector expects a RenameNamedArgument, %s given',
                    get_debug_type($rename),
                ));
            }

            $this->renames[] = $rename;
        }
    }

    /**
     * @return list<class-string<Node>>
     */
    #[Override]
    public function getNodeTypes(): array
    {
        return [New_::class, MethodCall::class, NullsafeMethodCall::class];
    }

    #[Override]
    public function refactor(Node $node): ?Node
    {
        if (! $node instanceof CallLike || $node->isFirstClassCallable()) {
            return null;
        }

        $changed = false;
        foreach ($this->renames as $rename) {
            if (! $this->isCallTo($node, $rename)) {
                continue;
            }

            foreach ($node->getArgs() as $argument) {
                if (null === $argument->name || ! $this->isName($argument->name, $rename->oldName)) {
                    continue;
                }

                $argument->name = new Identifier($rename->newName);
                $changed        = true;
            }
        }

        return $changed ? $node : null;
    }

    private function isCallTo(CallLike $call, RenameNamedArgument $rename): bool
    {
        if (RenameNamedArgument::CONSTRUCTOR === $rename->method) {
            return $call instanceof New_ && $this->isName($call->class, $rename->class);
        }

        return (
            ($call instanceof MethodCall || $call instanceof NullsafeMethodCall)
                && $this->isName($call->name, $rename->method)
                && $this->isObjectType($call->var, new ObjectType($rename->class))
        );
    }
}
