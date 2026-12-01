<?php

declare(strict_types=1);

namespace PhpDbTest\LaminasMigration\Unit\Rector;

use InvalidArgumentException;
use PhpDb\LaminasMigration\Comment\MigrationTodo;
use PhpDb\LaminasMigration\Rector\FlagUsageRector;
use PhpDb\LaminasMigration\ValueObject\FlagClassConstFetch;
use PhpDb\LaminasMigration\ValueObject\FlagMethodCall;
use PhpDb\LaminasMigration\ValueObject\FlagNew;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class FlagUsageRectorTest extends TestCase
{
    #[Test]
    public function configureAcceptsEachFlagType(): void
    {
        $this->expectNotToPerformAssertions();

        (new FlagUsageRector(new MigrationTodo()))->configure([
            new FlagMethodCall('A', 'b', 'R1', 'message'),
            new FlagNew('A', 'R1', 'message', minArguments: 0),
            new FlagClassConstFetch('A', 'B', 'R1', 'message'),
        ]);
    }

    #[Test]
    public function configureRejectsAnUnknownEntry(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'FlagUsageRector expects a FlagMethodCall, FlagNew, FlagClassConstFetch, FlagClassReference or FlagString, string given',
        );

        (new FlagUsageRector(new MigrationTodo()))->configure(['not a flag']);
    }
}
