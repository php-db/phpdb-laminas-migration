<?php

declare(strict_types=1);

namespace PhpDbTest\LaminasMigration\Unit\Rector;

use InvalidArgumentException;
use PhpDb\LaminasMigration\Comment\MigrationTodo;
use PhpDb\LaminasMigration\Rector\FlagMissingArgumentRector;
use PhpDb\LaminasMigration\ValueObject\FlagMissingArgument;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class FlagMissingArgumentRectorTest extends TestCase
{
    #[Test]
    public function configureAcceptsFlagMissingArgument(): void
    {
        $this->expectNotToPerformAssertions();

        (new FlagMissingArgumentRector(new MigrationTodo()))->configure([
            new FlagMissingArgument('A', FlagMissingArgument::CONSTRUCTOR, 0, 'R1', 'message'),
        ]);
    }

    #[Test]
    public function configureRejectsAnUnknownEntry(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('FlagMissingArgumentRector expects a FlagMissingArgument, int given');

        (new FlagMissingArgumentRector(new MigrationTodo()))->configure([5]);
    }
}
