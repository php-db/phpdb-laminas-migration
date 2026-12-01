<?php

declare(strict_types=1);

namespace PhpDbTest\LaminasMigration\Unit\Set;

use PhpDb\LaminasMigration\Set\LaminasMigrationSetList;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class LaminasMigrationSetListTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function setProvider(): array
    {
        return [
            'everything'    => [LaminasMigrationSetList::LAMINAS_DB_TO_PHPDB],
            'mysql'         => [LaminasMigrationSetList::MYSQL],
            'sql'           => [LaminasMigrationSetList::SQL],
            'configuration' => [LaminasMigrationSetList::CONFIG],
            'gateway'       => [LaminasMigrationSetList::GATEWAY],
            'extension'     => [LaminasMigrationSetList::EXTENSION],
            'namespace'     => [LaminasMigrationSetList::NAMESPACE],
        ];
    }

    #[Test]
    #[DataProvider('setProvider')]
    public function setPointsToAConfigFile(string $set): void
    {
        static::assertFileIsReadable($set);
    }
}
