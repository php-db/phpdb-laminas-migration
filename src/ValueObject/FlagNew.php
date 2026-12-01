<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\ValueObject;

/**
 * Flags `new $class(...)` with at least $minArguments arguments.
 *
 * Only $class itself is matched, not its subclasses, whose constructors may take different arguments.
 *
 * @internal
 */
final readonly class FlagNew
{
    public function __construct(
        public string $class,
        public string $findingId,
        public string $message,
        public int $minArguments = 0,
    ) {}
}
