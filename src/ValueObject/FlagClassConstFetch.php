<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\ValueObject;

/**
 * Flags a fetch of $constant through $class or any class that extends or implements it.
 *
 * @internal
 */
final readonly class FlagClassConstFetch
{
    public function __construct(
        public string $class,
        public string $constant,
        public string $findingId,
        public string $message,
    ) {}
}
