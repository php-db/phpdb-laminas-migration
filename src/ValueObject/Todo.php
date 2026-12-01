<?php

declare(strict_types=1);

namespace PhpDb\LaminasMigration\ValueObject;

/**
 * A TODO(phpdb-migration) to leave above a statement: the audit finding it relates to and what to do.
 *
 * @internal
 */
final readonly class Todo
{
    public function __construct(
        public string $findingId,
        public string $message,
    ) {}
}
