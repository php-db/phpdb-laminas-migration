<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\Rector;

use Override;
use PhpParser\Node;
use PhpParser\Node\ComplexType;
use PhpParser\Node\Identifier;
use PhpParser\Node\IntersectionType;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\NullableType;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Property;
use PhpParser\Node\UnionType;

use function array_map;
use function assert;
use function explode;
use function in_array;
use function sprintf;
use function str_contains;
use function str_starts_with;
use function substr;

/**
 * L1: copies the native parameter, return and property types of phpdb's methods and properties to an overriding
 * class that leaves them out, which PHP otherwise rejects with a fatal error.
 *
 * Only missing types are added; a type the class already declares is left alone. Each changed method or property is
 * marked for review, because callers that passed other types will now fail.
 *
 * Turning the generated type strings back into type nodes adds the branches that take the class over the complexity
 * limit; they belong with the rule that uses them.
 *
 * @internal
 *
 * @mago-expect lint:cyclomatic-complexity
 */
final class AddParentTypesRector extends AbstractExtensionRector
{
    private const array BUILTIN_TYPES = [
        'array',
        'bool',
        'callable',
        'false',
        'float',
        'int',
        'iterable',
        'mixed',
        'never',
        'null',
        'object',
        'static',
        'string',
        'true',
        'void',
    ];

    #[Override]
    public function refactor(Node $node): ?Node
    {
        assert($node instanceof Class_, description: 'getNodeTypes() lists Class_ only');

        $parent = $this->libraryParent($node);
        if (null === $parent) {
            return null;
        }

        $changed = false;
        foreach ($node->getMethods() as $method) {
            $changed = $this->addMethodTypes($method, $parent) || $changed;
        }

        foreach ($node->getProperties() as $property) {
            $changed = $this->addPropertyType($property, $parent) || $changed;
        }

        return $changed ? $node : null;
    }

    private function addMethodTypes(ClassMethod $method, string $parent): bool
    {
        $name  = $method->name->toString();
        $types = $this->signatures()->methodTypes($parent, $name);
        if (null === $types) {
            return false;
        }

        $changed = false;
        foreach ($method->params as $position => $param) {
            $type = $types['parameters'][$position] ?? null;
            if (null === $param->type && null !== $type) {
                $param->type = $this->typeNode($type);
                $changed     = true;
            }
        }

        if (null === $method->returnType && null !== $types['return']) {
            $method->returnType = $this->typeNode($types['return']);
            $changed            = true;
        }

        return $changed && $this->review($method, sprintf('%s::%s()', $this->phpDbName($parent), $name));
    }

    private function addPropertyType(Property $property, string $parent): bool
    {
        if (null !== $property->type) {
            return false;
        }

        $item = $property->props[0] ?? null;
        $name = null === $item ? '' : $item->name->toString();
        $type = $this->signatures()->propertyType($parent, $name);
        if (null === $type) {
            return false;
        }

        $property->type = $this->typeNode($type);

        return $this->review($property, sprintf('%s::$%s', $this->phpDbName($parent), $name));
    }

    private function phpDbName(string $class): string
    {
        return $this->signatures()->phpDbName($class) ?? $class;
    }

    private function review(ClassMethod|Property $stmt, string $source): bool
    {
        $this->migrationTodo->review(
            $stmt,
            'L1',
            "the types copied from {$source}. Callers that pass other types will now fail.",
        );

        return true;
    }

    private function singleTypeNode(string $type): Identifier|Name
    {
        return in_array($type, self::BUILTIN_TYPES, strict: true)
            ? new Identifier($type)
            : new FullyQualified($type);
    }

    /**
     * Builds a type node from a type as config/signatures.php writes it, such as `?string` or `array|Select`.
     */
    private function typeNode(string $type): Identifier|Name|ComplexType
    {
        if (str_starts_with($type, '?')) {
            $inner = $this->typeNode(substr($type, offset: 1));

            return $inner instanceof ComplexType ? $inner : new NullableType($inner);
        }

        if (str_contains($type, '|')) {
            return new UnionType(array_map($this->singleTypeNode(...), explode('|', $type)));
        }

        if (str_contains($type, '&')) {
            return new IntersectionType(array_map($this->singleTypeNode(...), explode('&', $type)));
        }

        return $this->singleTypeNode($type);
    }
}
