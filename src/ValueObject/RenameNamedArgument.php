<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\ValueObject;

/**
 * Renames the named argument $oldName to $newName in calls to $method.
 *
 * With $method '__construct', `new $class(...)` is matched, for $class itself only. Otherwise calls to $method on an
 * object of type $class, or a subclass, are matched.
 *
 * @internal
 */
final readonly class RenameNamedArgument
{
    public const string CONSTRUCTOR = '__construct';

    public function __construct(
        public string $class,
        public string $method,
        public string $oldName,
        public string $newName,
    ) {}
}
