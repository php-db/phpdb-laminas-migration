<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\ValueObject;

use function in_array;
use function str_starts_with;

/**
 * What phpdb's classes allow an extending class to do, from config/signatures.php, looked up by laminas-db or phpdb
 * class name.
 *
 * @internal
 *
 * @psalm-type MethodTypes = array{parameters: list<string|null>, return: string|null}
 * @psalm-type Signatures = array{
 *     finalClasses: list<string>,
 *     finalConstants: array<string, list<string>>,
 *     finalMethods: array<string, list<string>>,
 *     abstractMethods: array<string, list<string>>,
 *     methods: array<string, array<string, MethodTypes>>,
 *     properties: array<string, array<string, string>>,
 * }
 */
final readonly class PhpDbSignatures
{
    /**
     * @param Signatures $signatures
     * @param array<string, string> $classMap laminas-db class names and the phpdb names they became
     */
    public function __construct(
        private array $signatures,
        private array $classMap,
    ) {}

    /**
     * @return list<string>
     */
    public function abstractMethods(string $class): array
    {
        return $this->signatures['abstractMethods'][$this->phpDbName($class) ?? ''] ?? [];
    }

    /**
     * @return list<string>
     */
    public function finalConstants(string $class): array
    {
        return $this->signatures['finalConstants'][$this->phpDbName($class) ?? ''] ?? [];
    }

    /**
     * @return list<string>
     */
    public function finalMethods(string $class): array
    {
        return $this->signatures['finalMethods'][$this->phpDbName($class) ?? ''] ?? [];
    }

    public function isFinal(string $class): bool
    {
        $name = $this->phpDbName($class);

        return null !== $name && in_array($name, $this->signatures['finalClasses'], strict: true);
    }

    /**
     * @return MethodTypes|null
     */
    public function methodTypes(string $class, string $method): ?array
    {
        return $this->signatures['methods'][$this->phpDbName($class) ?? ''][$method] ?? null;
    }

    /**
     * Returns the phpdb name of a laminas-db or phpdb class, or null for any other class.
     */
    public function phpDbName(string $class): ?string
    {
        return str_starts_with($class, 'PhpDb\\') ? $class : $this->classMap[$class] ?? null;
    }

    public function propertyType(string $class, string $property): ?string
    {
        return $this->signatures['properties'][$this->phpDbName($class) ?? ''][$property] ?? null;
    }
}
