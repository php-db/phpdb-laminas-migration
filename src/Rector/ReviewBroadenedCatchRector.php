<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use Override;
use PhpDb\LaminasMigration\Comment\MigrationTodo;
use PhpParser\Node;
use PhpParser\Node\Stmt\TryCatch;
use Rector\Rector\AbstractRector;

/**
 * R32: marks a try statement for review when it catches one of laminas-db's per-component exception interfaces.
 *
 * Those interfaces are renamed to PhpDb\Exception\ExceptionInterface, which every phpdb exception implements, so
 * the catch now handles more than before.
 *
 * @internal
 */
final class ReviewBroadenedCatchRector extends AbstractRector
{
    private const array COMPONENT_INTERFACES = [
        'Laminas\Db\Adapter\Exception\ExceptionInterface',
        'Laminas\Db\ResultSet\Exception\ExceptionInterface',
        'Laminas\Db\RowGateway\Exception\ExceptionInterface',
        'Laminas\Db\Sql\Exception\ExceptionInterface',
        'Laminas\Db\TableGateway\Exception\ExceptionInterface',
        'Zend\Db\Adapter\Exception\ExceptionInterface',
        'Zend\Db\ResultSet\Exception\ExceptionInterface',
        'Zend\Db\RowGateway\Exception\ExceptionInterface',
        'Zend\Db\Sql\Exception\ExceptionInterface',
        'Zend\Db\TableGateway\Exception\ExceptionInterface',
    ];

    private const string MESSAGE =
        'whether this catch should handle every phpdb exception, not only those of one'
            . ' component. If not, catch the specific exception classes instead.';

    public function __construct(
        private readonly MigrationTodo $migrationTodo,
    ) {}

    /**
     * @return list<class-string<Node>>
     */
    #[Override]
    public function getNodeTypes(): array
    {
        return [TryCatch::class];
    }

    #[Override]
    public function refactor(Node $node): ?Node
    {
        if (! $node instanceof TryCatch || ! $this->catchesComponentInterface($node)) {
            return null;
        }

        return $this->migrationTodo->review($node, 'R32', self::MESSAGE) ? $node : null;
    }

    private function catchesComponentInterface(TryCatch $tryCatch): bool
    {
        foreach ($tryCatch->catches as $catch) {
            foreach ($catch->types as $type) {
                if ($this->isNames($type, self::COMPONENT_INTERFACES)) {
                    return true;
                }
            }
        }

        return false;
    }
}
