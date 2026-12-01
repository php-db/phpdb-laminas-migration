<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\ValueObject;

/**
 * Flags a string literal whose value is exactly $value.
 *
 * @internal
 */
final readonly class FlagString
{
    public function __construct(
        public string $value,
        public string $findingId,
        public string $message,
    ) {}
}
