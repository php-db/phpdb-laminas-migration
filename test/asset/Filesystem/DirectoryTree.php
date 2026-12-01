<?php

declare(strict_types=1);

namespace PhpDbTestAsset\LaminasMigration\Filesystem;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

use function copy;
use function dirname;
use function file_get_contents;
use function is_dir;
use function mkdir;
use function rmdir;
use function sort;
use function strlen;
use function substr;
use function unlink;

/**
 * Lists, reads, copies and removes directory trees for the end-to-end tests.
 *
 * The four operations each walk a tree, which together take the class over the defect-score limit; splitting them
 * would scatter one small helper across several files.
 *
 * @mago-expect lint:kan-defect
 */
final class DirectoryTree
{
    public static function copy(string $from, string $to): void
    {
        foreach (self::files($from) as $file) {
            $target = $to . substr($file, strlen($from));
            if (! is_dir(dirname($target))) {
                mkdir(dirname($target), recursive: true);
            }

            copy($file, $target);
        }
    }

    /**
     * Returns the paths of every file under $directory, sorted.
     *
     * @return list<string>
     */
    public static function files(string $directory): array
    {
        if (! is_dir($directory)) {
            return [];
        }

        $files = [];
        foreach (self::entries($directory, RecursiveIteratorIterator::LEAVES_ONLY) as $entry) {
            if (! $entry->isFile()) {
                continue;
            }

            $files[] = $entry->getPathname();
        }

        sort($files);

        return $files;
    }

    /**
     * Returns each file's contents, keyed by its path relative to $directory.
     *
     * @return array<string, string>
     */
    public static function read(string $directory): array
    {
        $tree = [];
        foreach (self::files($directory) as $file) {
            $tree[substr($file, strlen($directory) + 1)] = (string) file_get_contents($file);
        }

        return $tree;
    }

    public static function remove(string $directory): void
    {
        if (! is_dir($directory)) {
            return;
        }

        foreach (self::entries($directory, RecursiveIteratorIterator::CHILD_FIRST) as $entry) {
            $entry->isDir() ? rmdir($entry->getPathname()) : unlink($entry->getPathname());
        }

        rmdir($directory);
    }

    /**
     * @param RecursiveIteratorIterator::LEAVES_ONLY|RecursiveIteratorIterator::CHILD_FIRST $mode
     *
     * @return iterable<SplFileInfo>
     */
    private static function entries(string $directory, int $mode): iterable
    {
        /** @var RecursiveIteratorIterator<RecursiveDirectoryIterator> $entries */
        $entries = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS),
            $mode,
        );

        foreach ($entries as $entry) {
            if (! $entry instanceof SplFileInfo) {
                continue;
            }

            yield $entry;
        }
    }
}
