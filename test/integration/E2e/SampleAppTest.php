<?php

declare(strict_types=1);

namespace PhpDbTest\LaminasMigration\Integration\E2e;

use Override;
use PhpDbTestAsset\LaminasMigration\Filesystem\DirectoryTree;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use function dirname;
use function escapeshellarg;
use function exec;
use function getenv;
use function implode;
use function sprintf;
use function sys_get_temp_dir;
use function uniqid;

use const PHP_BINARY;

/**
 * Runs the full rule set on each sample application under test/e2e and compares the result with its expected/ tree.
 *
 * Set UPDATE_E2E=1 to rewrite expected/ from the current output instead.
 */
#[Group('integration')]
#[Group('e2e')]
#[Group('slow')]
final class SampleAppTest extends TestCase
{
    private const string E2E_DIRECTORY = __DIR__ . '/../../e2e';

    private string $workDirectory = '';

    /**
     * @return array<string, array{string}>
     */
    public static function appProvider(): array
    {
        return [
            'laminas-mvc application' => ['mvc'],
            'mezzio application'      => ['mezzio'],
        ];
    }

    #[Test]
    #[DataProvider('appProvider')]
    public function migratesSampleApp(string $app): void
    {
        $expected = self::E2E_DIRECTORY . "/{$app}/expected";
        DirectoryTree::copy(self::E2E_DIRECTORY . "/{$app}/input", $this->workDirectory);
        $this->runRector();

        if ('1' === getenv('UPDATE_E2E')) {
            DirectoryTree::remove($expected);
            DirectoryTree::copy($this->workDirectory, $expected);
        }

        static::assertSame(DirectoryTree::read($expected), DirectoryTree::read($this->workDirectory));
    }

    #[Override]
    protected function setUp(): void
    {
        $this->workDirectory = sys_get_temp_dir() . '/phpdb-laminas-migration-e2e-' . uniqid();
    }

    #[Override]
    protected function tearDown(): void
    {
        DirectoryTree::remove($this->workDirectory);
    }

    private function runRector(): void
    {
        exec(
            sprintf(
                '%s %s process %s --config %s --no-progress-bar --clear-cache 2>&1',
                PHP_BINARY,
                escapeshellarg(dirname(__DIR__, levels: 3) . '/vendor/bin/rector'),
                escapeshellarg($this->workDirectory),
                escapeshellarg(self::E2E_DIRECTORY . '/rector.php'),
            ),
            $output,
            $status,
        );

        static::assertSame(0, $status, implode("\n", $output));

        foreach (DirectoryTree::files($this->workDirectory) as $file) {
            exec(sprintf('%s -l %s 2>&1', PHP_BINARY, escapeshellarg($file)), $lint, $lintStatus);
            static::assertSame(0, $lintStatus, implode("\n", $lint));
        }
    }
}
