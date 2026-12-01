<?php

declare(strict_types=1);

namespace PhpDbTest\LaminasMigration\Unit\Rector;

use InvalidArgumentException;
use LogicException;
use PhpDb\LaminasMigration\Comment\MigrationTodo;
use PhpDb\LaminasMigration\Rector\FlagFinalOverrideRector;
use PhpDbTestAsset\LaminasMigration\Rector\ExposedExtensionRector;
use PHPStan\Reflection\ReflectionProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class AbstractExtensionRectorTest extends TestCase
{
    #[Test]
    public function configureRejectsAnythingButPhpDbSignatures(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(FlagFinalOverrideRector::class . ' expects a PhpDbSignatures, string given');

        (new FlagFinalOverrideRector(new MigrationTodo(), $this->createStub(ReflectionProvider::class)))
            ->configure(['signatures']);
    }

    #[Test]
    public function signaturesFailWhenTheRuleWasNotConfigured(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(ExposedExtensionRector::class . ' must be configured with a PhpDbSignatures');

        (new ExposedExtensionRector(new MigrationTodo(), $this->createStub(ReflectionProvider::class)))
            ->exposedSignatures();
    }
}
