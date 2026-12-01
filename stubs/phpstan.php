<?php

declare(strict_types=1);

/**
 * The parts of PHPStan's API that the rules use. PHPStan ships as a phar, which Mago cannot read.
 */


namespace PHPStan {
    final class TrinaryLogic
    {
        public function yes(): bool
        {
        }

        public function no(): bool
        {
        }
    }
}

namespace PHPStan\Type {
    use PHPStan\TrinaryLogic;

    interface Type
    {
        public function isArray(): TrinaryLogic;
    }

    class ObjectType implements Type
    {
        public function __construct(string $className)
        {
        }

        public function isArray(): TrinaryLogic
        {
        }
    }

    final class TypeCombinator
    {
        public static function containsNull(Type $type): bool
        {
        }
    }
}

namespace PHPStan\Reflection {
    use ReflectionClass;

    interface ReflectionProvider
    {
        public function hasClass(string $className): bool;

        public function getClass(string $className): ClassReflection;
    }

    final class ClassReflection
    {
        public function getName(): string
        {
        }

        public function getParentClass(): ?ClassReflection
        {
        }

        /**
         * @return list<ClassReflection>
         */
        public function getParents(): array
        {
        }

        /**
         * @return ReflectionClass<object>
         */
        public function getNativeReflection(): ReflectionClass
        {
        }
    }
}
