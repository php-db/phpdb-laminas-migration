<?php

declare(strict_types=1);

namespace PhpDbTest\LaminasMigration\Integration\Rector\ConfigRename;

use Iterator;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Rector\Testing\PHPUnit\AbstractRectorTestCase;

#[Group('integration')]
final class ConfigRenameTest extends AbstractRectorTestCase
{
    /**
     * @return Iterator<array-key, array{string}>
     */
    public static function provideFixtures(): Iterator
    {
        return self::yieldFilesFromDirectory(__DIR__ . '/Fixture');
    }

    #[Override]
    public function provideConfigFilePath(): string
    {
        return __DIR__ . '/config/configured_rule.php';
    }

    #[Test]
    #[DataProvider('provideFixtures')]
    public function renamesServiceFactoriesAndConfigProviderMethod(string $filePath): void
    {
        $this->doTestFile($filePath);
    }
}
