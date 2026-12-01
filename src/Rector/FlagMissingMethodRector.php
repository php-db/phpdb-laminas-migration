<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use Override;
use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Reflection\ClassReflection;

use function array_diff;
use function array_filter;
use function array_map;
use function array_merge;
use function array_unique;
use function array_values;
use function assert;
use function implode;
use function in_array;
use function sprintf;

/**
 * L3 and L4: flags a concrete class that lacks a method phpdb's abstract classes and interfaces now require.
 *
 * Methods that the class or one of its own parent classes declares count as present. A method that only a laminas-db
 * parent class declared does not, because phpdb may have made it abstract.
 *
 * @internal
 */
final class FlagMissingMethodRector extends AbstractExtensionRector
{
    #[Override]
    public function refactor(Node $node): ?Node
    {
        assert($node instanceof Class_, description: 'getNodeTypes() lists Class_ only');
        if ($node->isAbstract() || null === $node->name) {
            return null;
        }

        $missing = array_values(array_diff($this->requiredMethods($node), $this->declaredMethods($node)));
        if ([] === $missing) {
            return null;
        }

        $message = sprintf(
            'phpdb requires %s, which this class does not define. Add each method with the signature phpdb declares.',
            implode(', ', $this->shortNames($missing)),
        );

        return $this->migrationTodo->flag($node, 'L3', $message) ? $node : null;
    }

    /**
     * Returns the methods that the class, or a parent class outside laminas-db and phpdb, declares.
     *
     * @return list<string>
     */
    private function declaredMethods(Class_ $class): array
    {
        $declared = [array_map(
            static fn(ClassMethod $method): string => $method->name->toString(),
            $class->getMethods(),
        )];
        foreach ($this->ownParents($class) as $parent) {
            $declared[] = $this->methodsDeclaredBy($parent);
        }

        return array_merge(...$declared);
    }

    /**
     * @return list<string>
     */
    private function methodsDeclaredBy(ClassReflection $class): array
    {
        $methods = [];
        foreach ($class->getNativeReflection()->getMethods() as $method) {
            if ($method->getDeclaringClass()->getName() !== $class->getName()) {
                continue;
            }

            $methods[] = $method->getName();
        }

        return $methods;
    }

    /**
     * Whether the phpdb parent class has a concrete $method.
     */
    private function parentProvides(?string $parent, string $method): bool
    {
        $signatures = $this->signatures();

        return (
            null !== $parent
                && null !== $signatures->methodTypes($parent, $method)
                && ! in_array($method, $signatures->abstractMethods($parent), strict: true)
        );
    }

    /**
     * Returns the methods that the nearest laminas-db or phpdb parent class leaves abstract in phpdb, and those of the
     * interfaces the class implements that the parent class does not provide.
     *
     * @return list<string>
     */
    private function requiredMethods(Class_ $class): array
    {
        $signatures = $this->signatures();
        $parent     = $this->libraryParent($class);
        $required   = [null === $parent ? [] : $signatures->abstractMethods($parent)];
        foreach ($this->libraryInterfaces($class) as $interface) {
            $required[] = array_filter(
                $signatures->abstractMethods($interface),
                fn(string $method): bool => ! $this->parentProvides($parent, $method),
            );
        }

        return array_values(array_unique(array_merge(...$required)));
    }
}
