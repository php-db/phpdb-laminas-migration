<?php

declare(strict_types=1);

namespace PhpDbTest\LaminasMigration\Unit\Rector;

use InvalidArgumentException;
use PhpDb\LaminasMigration\Rector\RenameNamedArgumentRector;
use PhpDb\LaminasMigration\ValueObject\RenameNamedArgument;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class RenameNamedArgumentRectorTest extends TestCase
{
    #[Test]
    public function configureAcceptsRenameNamedArgument(): void
    {
        $this->expectNotToPerformAssertions();

        (new RenameNamedArgumentRector())->configure([
            new RenameNamedArgument('A', RenameNamedArgument::CONSTRUCTOR, 'old', 'new'),
        ]);
    }

    #[Test]
    public function configureRejectsAnUnknownEntry(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('RenameNamedArgumentRector expects a RenameNamedArgument, array given');

        (new RenameNamedArgumentRector())->configure([[]]);
    }
}
