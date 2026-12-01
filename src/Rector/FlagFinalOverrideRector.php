<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use Override;
use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;

use function array_intersect;
use function array_map;
use function array_merge;
use function array_values;
use function assert;
use function implode;
use function sprintf;

/**
 * L2: flags a class that extends a class, or overrides a constant or method, that phpdb made final.
 *
 * @internal
 */
final class FlagFinalOverrideRector extends AbstractExtensionRector
{
    #[Override]
    public function refactor(Node $node): ?Node
    {
        assert($node instanceof Class_, description: 'getNodeTypes() lists Class_ only');

        $parent   = $this->libraryParent($node);
        $messages = [
            ...$this->finalClassMessages($node, $parent),
            ...$this->overrideMessages($node, $parent),
        ];

        $changed = false;
        foreach ($messages as $message) {
            $changed = $this->migrationTodo->flag($node, 'L2', $message) || $changed;
        }

        return $changed ? $node : null;
    }

    /**
     * @return list<string>
     */
    private function constantNames(Class_ $class): array
    {
        $names = [];
        foreach ($class->getConstants() as $classConst) {
            foreach ($classConst->consts as $const) {
                $names[] = $const->name->toString();
            }
        }

        return $names;
    }

    /**
     * @return list<string>
     */
    private function finalClassMessages(Class_ $class, ?string $parent): array
    {
        $signatures = $this->signatures();
        if (null === $parent || null === $class->extends || ! $this->isName($class->extends, $parent)) {
            return [];
        }

        return (
            $signatures->isFinal($parent)
                ? [sprintf(
                    '%s is final in phpdb and cannot be extended. Wrap it in a class of your own instead.',
                    (string) $signatures->phpDbName($parent),
                )]
                : []
        );
    }

    /**
     * @return list<string>
     */
    private function overrideMessages(Class_ $class, ?string $parent): array
    {
        $signatures = $this->signatures();
        $ancestors  = [...(null === $parent ? [] : [$parent]), ...$this->libraryInterfaces($class)];
        $constants  = array_values(array_intersect(
            $this->constantNames($class),
            array_merge([], ...array_map($signatures->finalConstants(...), $ancestors)),
        ));
        $methods = array_values(array_intersect(
            array_map(static fn(ClassMethod $method): string => $method->name->toString(), $class->getMethods()),
            array_merge([], ...array_map($signatures->finalMethods(...), $ancestors)),
        ));

        $messages = [];
        if ([] !== $constants) {
            $messages[] = sprintf(
                'phpdb made these constants final, so they cannot be redeclared: %s.',
                implode(', ', $constants),
            );
        }

        if ([] !== $methods) {
            $messages[] = sprintf(
                'phpdb made these methods final, so they cannot be overridden: %s.',
                implode(', ', $this->shortNames($methods)),
            );
        }

        return $messages;
    }
}
