<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\ValueObject;

/**
 * Flags an expression that names $class: `new`, `::class` and other constant fetches, static calls and properties,
 * and `instanceof`.
 *
 * Only $class itself is matched. Type declarations and `use` imports are not expressions, so they are not flagged.
 *
 * @internal
 */
final readonly class FlagClassReference
{
    public function __construct(
        public string $class,
        public string $findingId,
        public string $message,
    ) {}
}
