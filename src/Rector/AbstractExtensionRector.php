<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use InvalidArgumentException;
use LogicException;
use Override;
use PhpDb\LaminasMigration\Comment\MigrationTodo;
use PhpDb\LaminasMigration\ValueObject\PhpDbSignatures;
use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\ReflectionProvider;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;

use function array_map;
use function get_debug_type;
use function sprintf;
use function str_starts_with;

/**
 * Base for the rules that check classes extending or implementing laminas-db or phpdb types.
 *
 * The rules compare a class with phpdb's own classes, from config/signatures.php, so they run before or after the
 * classes are renamed.
 *
 * @internal
 */
abstract class AbstractExtensionRector extends AbstractRector implements ConfigurableRectorInterface
{
    private const array LIBRARY_PREFIXES = ['Laminas\Db\\', 'Zend\Db\\', 'PhpDb\\'];

    protected ?PhpDbSignatures $signatures = null;

    public function __construct(
        protected readonly MigrationTodo $migrationTodo,
        private readonly ReflectionProvider $reflectionProvider,
    ) {}

    /**
     * @param array<array-key, mixed> $configuration
     *
     * @throws InvalidArgumentException If the configuration is not a single PhpDbSignatures.
     *
     * @mago-expect analysis:mixed-assignment
     */
    #[Override]
    final public function configure(array $configuration): void
    {
        $signatures = $configuration[0] ?? null;
        if (! $signatures instanceof PhpDbSignatures) {
            throw new InvalidArgumentException(sprintf(
                '%s expects a PhpDbSignatures, %s given',
                static::class,
                get_debug_type($signatures),
            ));
        }

        $this->signatures = $signatures;
    }

    /**
     * @return list<class-string<Node>>
     */
    #[Override]
    public function getNodeTypes(): array
    {
        return [Class_::class];
    }

    final protected function isLibraryClass(string $class): bool
    {
        foreach (self::LIBRARY_PREFIXES as $prefix) {
            if (str_starts_with($class, $prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Returns the laminas-db or phpdb interfaces that the class names in its implements list.
     *
     * @return list<string>
     */
    final protected function libraryInterfaces(Class_ $class): array
    {
        $interfaces = [];
        foreach ($class->implements as $interface) {
            $name = $this->getName($interface);
            if ($this->isLibraryClass($name)) {
                $interfaces[] = $name;
            }
        }

        return $interfaces;
    }

    /**
     * Returns the nearest laminas-db or phpdb class that the class extends, directly or through its own classes.
     */
    final protected function libraryParent(Class_ $class): ?string
    {
        foreach ($this->parentChain($class) as $parent) {
            if ($this->isLibraryClass($parent)) {
                return $parent;
            }
        }

        return null;
    }

    /**
     * Returns the class's own parent classes, those outside laminas-db and phpdb, nearest first.
     *
     * @return list<ClassReflection>
     */
    final protected function ownParents(Class_ $class): array
    {
        $parents = [];
        foreach ($this->parentChain($class) as $name) {
            if ($this->isLibraryClass($name) || ! $this->reflectionProvider->hasClass($name)) {
                break;
            }

            $parents[] = $this->reflectionProvider->getClass($name);
        }

        return $parents;
    }

    /**
     * @param list<string> $names
     *
     * @return list<string>
     */
    final protected function shortNames(array $names): array
    {
        return array_map(static fn(string $name): string => "{$name}()", $names);
    }

    /**
     * @throws LogicException If the rule was not configured with a PhpDbSignatures.
     */
    final protected function signatures(): PhpDbSignatures
    {
        return (
            $this->signatures ?? throw new LogicException(sprintf(
                '%s must be configured with a PhpDbSignatures',
                static::class,
            ))
        );
    }

    /**
     * Returns the names of the class's parent classes, nearest first. A laminas-db or phpdb parent ends the list,
     * because laminas-db's own hierarchy says nothing about phpdb's.
     *
     * @return list<string>
     */
    private function parentChain(Class_ $class): array
    {
        if (null === $class->extends) {
            return [];
        }

        $parent = $this->getName($class->extends);
        if ($this->isLibraryClass($parent) || ! $this->reflectionProvider->hasClass($parent)) {
            return [$parent];
        }

        return [
            $parent,
            ...array_map(
                static fn(ClassReflection $ancestor): string => $ancestor->getName(),
                $this->reflectionProvider->getClass($parent)->getParents(),
            ),
        ];
    }
}
