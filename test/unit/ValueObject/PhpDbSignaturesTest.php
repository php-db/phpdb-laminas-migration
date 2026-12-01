<?php

declare(strict_types=1);

namespace PhpDbTest\LaminasMigration\Unit\ValueObject;

use PhpDb\LaminasMigration\ValueObject\PhpDbSignatures;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class PhpDbSignaturesTest extends TestCase
{
    /**
     * @return array<string, array{string, bool}>
     */
    public static function finalProvider(): array
    {
        return [
            'final through laminas name' => ['Laminas\Db\Sql\TableIdentifier', true],
            'final through phpdb name'   => ['PhpDb\Sql\TableIdentifier', true],
            'open class'                 => ['PhpDb\Sql\Select', false],
            'unknown class'              => ['App\Report', false],
        ];
    }

    /**
     * @return array<string, array{string, string|null}>
     */
    public static function phpDbNameProvider(): array
    {
        return [
            'mapped laminas class' => ['Laminas\Db\Sql\Select', 'PhpDb\Sql\Select'],
            'phpdb class'          => ['PhpDb\Sql\Where', 'PhpDb\Sql\Where'],
            'other class'          => ['App\Report', null],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function unknownLookupProvider(): array
    {
        return [
            'final constants'  => ['finalConstants'],
            'final methods'    => ['finalMethods'],
            'abstract methods' => ['abstractMethods'],
            'method types'     => ['methodTypes'],
            'property type'    => ['propertyType'],
        ];
    }

    #[Test]
    public function abstractMethodsAreLookedUpByLaminasName(): void
    {
        static::assertSame(['mapRow'], $this->signatures()->abstractMethods('Laminas\Db\ResultSet\AbstractResultSet'));
    }

    #[Test]
    public function finalConstantsAreLookedUpByLaminasName(): void
    {
        static::assertSame(['JOIN_INNER'], $this->signatures()->finalConstants('Laminas\Db\Sql\Select'));
    }

    #[Test]
    public function finalMethodsAreLookedUpByPhpDbName(): void
    {
        static::assertSame(['setSpecification'], $this->signatures()->finalMethods('PhpDb\Sql\Expression'));
    }

    #[Test]
    #[DataProvider('finalProvider')]
    public function isFinalReportsFinalPhpDbClasses(string $class, bool $expected): void
    {
        static::assertSame($expected, $this->signatures()->isFinal($class));
    }

    #[Test]
    #[DataProvider('unknownLookupProvider')]
    public function lookupsForUnknownClassesAreEmpty(string $lookup): void
    {
        $signatures = $this->signatures();
        $result     = match ($lookup) {
            'finalConstants'  => $signatures->finalConstants('App\Report'),
            'finalMethods'    => $signatures->finalMethods('App\Report'),
            'abstractMethods' => $signatures->abstractMethods('App\Report'),
            'methodTypes'     => $signatures->methodTypes('App\Report', 'from'),
            default           => $signatures->propertyType('App\Report', 'where'),
        };

        static::assertEmpty($result);
    }

    #[Test]
    public function methodTypesAreLookedUpByLaminasName(): void
    {
        static::assertSame(
            ['parameters' => ['string'], 'return' => 'static'],
            $this->signatures()->methodTypes('Laminas\Db\Sql\Select', 'from'),
        );
    }

    #[Test]
    #[DataProvider('phpDbNameProvider')]
    public function phpDbNameMapsLaminasNamesAndKeepsPhpDbNames(string $class, ?string $expected): void
    {
        static::assertSame($expected, $this->signatures()->phpDbName($class));
    }

    #[Test]
    public function propertyTypeIsLookedUpByLaminasName(): void
    {
        static::assertSame('?PhpDb\Sql\Where', $this->signatures()->propertyType('Laminas\Db\Sql\Select', 'where'));
    }

    private function signatures(): PhpDbSignatures
    {
        return new PhpDbSignatures(
            [
                'finalClasses'    => ['PhpDb\Sql\TableIdentifier'],
                'finalConstants'  => ['PhpDb\Sql\Select' => ['JOIN_INNER']],
                'finalMethods'    => ['PhpDb\Sql\Expression' => ['setSpecification']],
                'abstractMethods' => ['PhpDb\ResultSet\AbstractResultSet' => ['mapRow']],
                'methods'    => ['PhpDb\Sql\Select' => ['from' => ['parameters' => ['string'], 'return' => 'static']]],
                'properties' => ['PhpDb\Sql\Select' => ['where' => '?PhpDb\Sql\Where']],
            ],
            [
                'Laminas\Db\Sql\Select'                  => 'PhpDb\Sql\Select',
                'Laminas\Db\Sql\TableIdentifier'         => 'PhpDb\Sql\TableIdentifier',
                'Laminas\Db\ResultSet\AbstractResultSet' => 'PhpDb\ResultSet\AbstractResultSet',
            ],
        );
    }
}
