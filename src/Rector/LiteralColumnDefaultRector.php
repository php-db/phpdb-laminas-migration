<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Name\FullyQualified;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;

/**
 * R25: a column default given as `new Sql\Literal(...)` becomes `new Sql\Argument\Literal(...)`.
 *
 * phpdb columns take Argument\Literal for a default such as CURRENT_TIMESTAMP; Sql\Literal is a TypeError there. The
 * literal text is unchanged, so the generated SQL is the same.
 *
 * @internal
 */
final class LiteralColumnDefaultRector extends AbstractRector
{
    private const array COLUMN_CLASSES = [
        'Laminas\Db\Sql\Ddl\Column\ColumnInterface',
        'PhpDb\Sql\Ddl\Column\ColumnInterface',
    ];

    private const array LITERAL_CLASSES = ['Laminas\Db\Sql\Literal', 'Zend\Db\Sql\Literal', 'PhpDb\Sql\Literal'];

    private const string ARGUMENT_LITERAL = 'PhpDb\Sql\Argument\Literal';

    /**
     * @return list<class-string<Node>>
     */
    #[Override]
    public function getNodeTypes(): array
    {
        return [New_::class, MethodCall::class];
    }

    #[Override]
    public function refactor(Node $node): ?Node
    {
        if (! $node instanceof CallLike || $node->isFirstClassCallable() || ! $this->isColumnDefaultCall($node)) {
            return null;
        }

        $changed = false;
        foreach ($node->getArgs() as $argument) {
            if (
                ! $argument->value instanceof New_
                || ! $this->isNames($argument->value->class, self::LITERAL_CLASSES)
            ) {
                continue;
            }

            $argument->value->class = new FullyQualified(self::ARGUMENT_LITERAL);
            $changed                = true;
        }

        return $changed ? $node : null;
    }

    private function isColumn(Node $node): bool
    {
        foreach (self::COLUMN_CLASSES as $class) {
            if ($this->isObjectType($node, new ObjectType($class))) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether this creates a column or sets a column's default.
     */
    private function isColumnDefaultCall(CallLike $call): bool
    {
        return match (true) {
            $call instanceof New_       => $this->isColumn($call),
            $call instanceof MethodCall => $this->isName($call->name, 'setDefault') && $this->isColumn($call->var),
            default                     => false,
        };
    }
}
