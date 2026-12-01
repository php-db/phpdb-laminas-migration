<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\ValueObject;

/**
 * Flags a call that leaves out, or passes null for, the argument at $position, which phpdb requires.
 *
 * With $method '__construct', `new $class(...)` is matched, for $class itself only. Otherwise calls to $method on an
 * object of type $class, or a subclass, are matched.
 *
 * @internal
 */
final readonly class FlagMissingArgument
{
    public const string CONSTRUCTOR = '__construct';

    public function __construct(
        public string $class,
        public string $method,
        public int $position,
        public string $findingId,
        public string $message,
    ) {}
}
