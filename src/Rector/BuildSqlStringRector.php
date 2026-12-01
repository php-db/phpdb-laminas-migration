<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;

use function count;

/**
 * R16: renames `$sql->getSqlStringForSqlObject($object)` to `buildSqlString($object)`.
 *
 * Only a call with the SQL object alone is renamed. laminas-db's second argument was a platform, but
 * buildSqlString() takes an adapter there, so a call that passes one is flagged instead.
 *
 * @internal
 */
final class BuildSqlStringRector extends AbstractRector
{
    private const array SQL_CLASSES = ['Laminas\Db\Sql\Sql', 'PhpDb\Sql\Sql'];

    /**
     * @return list<class-string<Node>>
     */
    #[Override]
    public function getNodeTypes(): array
    {
        return [MethodCall::class];
    }

    #[Override]
    public function refactor(Node $node): ?Node
    {
        if (
            ! $node instanceof MethodCall
            || $node->isFirstClassCallable()
            || 1 !== count($node->getArgs())
            || ! $this->isName($node->name, 'getSqlStringForSqlObject')
            || ! $this->isObjectTypeOfAny($node)
        ) {
            return null;
        }

        $node->name = new Identifier('buildSqlString');

        return $node;
    }

    private function isObjectTypeOfAny(MethodCall $call): bool
    {
        foreach (self::SQL_CLASSES as $class) {
            if ($this->isObjectType($call->var, new ObjectType($class))) {
                return true;
            }
        }

        return false;
    }
}
