<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\ValueObject;

/**
 * Flags a call to $method on an object of type $class, or a subclass, made with at least $minArguments arguments.
 *
 * @internal
 */
final readonly class FlagMethodCall
{
    public function __construct(
        public string $class,
        public string $method,
        public string $findingId,
        public string $message,
        public int $minArguments = 0,
    ) {}
}
