<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use Override;
use PhpDb\LaminasMigration\Comment\MigrationTodo;
use PhpDb\LaminasMigration\ValueObject\Todo;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\Do_;
use PhpParser\Node\Stmt\Echo_;
use PhpParser\Node\Stmt\ElseIf_;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\For_;
use PhpParser\Node\Stmt\Foreach_;
use PhpParser\Node\Stmt\If_;
use PhpParser\Node\Stmt\Return_;
use PhpParser\Node\Stmt\Switch_;
use PhpParser\Node\Stmt\While_;
use PhpParser\NodeVisitor;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;

use function assert;

/**
 * Leaves a TODO(phpdb-migration) docblock above each statement whose expressions match what a subclass flags.
 *
 * Only a statement's own expressions are searched. Closures and anonymous classes inside them are skipped, because
 * Rector visits the statements in their bodies separately, and the TODO belongs above those.
 *
 * @internal
 */
abstract class AbstractFlagRector extends AbstractRector
{
    public function __construct(
        private readonly MigrationTodo $migrationTodo,
    ) {}

    /**
     * @return list<class-string<Stmt>>
     */
    #[Override]
    final public function getNodeTypes(): array
    {
        return [
            Expression::class,
            Return_::class,
            Echo_::class,
            If_::class,
            ElseIf_::class,
            While_::class,
            Do_::class,
            For_::class,
            Foreach_::class,
            Switch_::class,
        ];
    }

    #[Override]
    final public function refactor(Node $node): ?Node
    {
        assert($node instanceof Stmt, description: 'getNodeTypes() lists statement types only');

        $todos = [];
        $this->traverseNodesWithCallable($this->expressionsOf($node), function (Node $inner) use (&$todos): ?int {
            if ($inner instanceof Closure || $inner instanceof Class_) {
                return NodeVisitor::DONT_TRAVERSE_CHILDREN;
            }

            if ($inner instanceof Expr) {
                $todos = [...$todos, ...$this->todosFor($inner)];
            }

            return null;
        });

        $changed = false;
        foreach ($todos as $todo) {
            $changed = $this->migrationTodo->flag($node, $todo->findingId, $todo->message) || $changed;
        }

        return $changed ? $node : null;
    }

    /**
     * Returns the TODOs that this expression needs, without looking inside it; nested expressions are passed in
     * separately.
     *
     * @return list<Todo>
     */
    abstract protected function todosFor(Expr $expr): array;

    /**
     * Returns the positional argument at $position, or null if there is none. Named arguments are not matched.
     */
    final protected function argumentAt(CallLike $call, int $position): ?Expr
    {
        if ($call->isFirstClassCallable()) {
            return null;
        }

        $argument = $call->getArgs()[$position] ?? null;

        return null === $argument || null !== $argument->name ? null : $argument->value;
    }

    /**
     * Whether $node is an object of one of $classes, or of a class that extends or implements one of them.
     *
     * @param list<string> $classes
     */
    final protected function isObjectOfAny(Node $node, array $classes): bool
    {
        foreach ($classes as $class) {
            if ($this->isObjectType($node, new ObjectType($class))) {
                return true;
            }
        }

        return false;
    }

    /**
     * Returns the expressions that belong to the statement itself, such as an `if` condition, but not the statements
     * nested in it.
     *
     * Listing each statement type is clearer than walking sub-node names, which loses their types.
     *
     * @return list<Expr>
     *
     * @mago-expect lint:halstead
     */
    private function expressionsOf(Stmt $stmt): array
    {
        return match (true) {
            $stmt instanceof Expression, $stmt instanceof Foreach_ => [$stmt->expr],
            $stmt instanceof Return_                               => null === $stmt->expr ? [] : [$stmt->expr],
            $stmt instanceof Echo_                                 => $stmt->exprs,
            $stmt instanceof For_                                  => [...$stmt->init, ...$stmt->cond, ...$stmt->loop],
            $stmt instanceof If_,
            $stmt instanceof ElseIf_,
            $stmt instanceof While_,
            $stmt instanceof Do_,
            $stmt instanceof Switch_,
                => [$stmt->cond],
            default                                                => [],
        };
    }
}
