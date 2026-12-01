<?php

declare(strict_types=1);

/**
 * Writes config/signatures.php from the installed php-db/phpdb and php-db/phpdb-mysql packages.
 *
 * Usage: php bin/generate-signatures.php
 *
 * The file lists the final classes, final constants and final methods that application code may not override, the
 * abstract methods it must implement, and the native parameter, return and property types an overriding class must
 * repeat. Each class is reflected in its own process, so a class that cannot be loaded is reported and skipped.
 */

namespace PhpDb\LaminasMigration\Bin;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use ReflectionException;
use ReflectionIntersectionType;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionParameter;
use ReflectionProperty;
use ReflectionType;
use ReflectionUnionType;
use SplFileInfo;

use function array_is_list;
use function array_map;
use function class_exists;
use function count;
use function enum_exists;
use function escapeshellarg;
use function exec;
use function file_put_contents;
use function fwrite;
use function implode;
use function in_array;
use function interface_exists;
use function is_array;
use function json_decode;
use function json_encode;
use function ksort;
use function sort;
use function sprintf;
use function str_repeat;
use function str_replace;
use function str_starts_with;
use function strlen;
use function substr;
use function trim;
use function var_export;

use const JSON_THROW_ON_ERROR;
use const PHP_BINARY;
use const STDERR;

require __DIR__ . '/../vendor/autoload.php';

/** @var list<string> $argv */
$packages = [
    'PhpDb\\'        => __DIR__ . '/../vendor/php-db/phpdb/src',
    'PhpDb\\Mysql\\' => __DIR__ . '/../vendor/php-db/phpdb-mysql/src',
];
$sections = ['finalConstants', 'finalMethods', 'abstractMethods', 'methods', 'properties'];

$isPhpDbClass = static fn(string $class): bool => str_starts_with($class, 'PhpDb\\');

/**
 * @param ReflectionClass<object> $declaringClass
 */
$typeName = static function (?ReflectionType $type, ReflectionClass $declaringClass) use (&$typeName): ?string {
    if (null === $type) {
        return null;
    }

    if ($type instanceof ReflectionUnionType || $type instanceof ReflectionIntersectionType) {
        return implode(
            $type instanceof ReflectionUnionType ? '|' : '&',
            array_map(
                static fn(ReflectionType $part): string => (string) $typeName($part, $declaringClass),
                $type->getTypes(),
            ),
        );
    }

    if (! $type instanceof ReflectionNamedType) {
        return (string) $type;
    }

    $parentClass = $declaringClass->getParentClass();
    $name        = match ($type->getName()) {
        'self'   => $declaringClass->getName(),
        'parent' => false === $parentClass ? 'parent' : $parentClass->getName(),
        default  => $type->getName(),
    };

    return $type->allowsNull() && ! in_array($name, ['mixed', 'null'], strict: true) ? "?{$name}" : $name;
};

/**
 * @throws ReflectionException If the class cannot be reflected.
 */
$describe = static function (string $class) use ($typeName, $isPhpDbClass): array {
    $description = [
        'final'           => false,
        'finalConstants'  => [],
        'finalMethods'    => [],
        'abstractMethods' => [],
        'methods'         => [],
        'properties'      => [],
    ];
    if ((! class_exists($class) && ! interface_exists($class)) || enum_exists($class)) {
        return $description;
    }

    $reflection           = new ReflectionClass($class);
    $description['final'] = $reflection->isFinal();

    foreach ($reflection->getReflectionConstants() as $constant) {
        if (! $constant->isFinal() || $constant->isPrivate() || ! $isPhpDbClass($constant->getDeclaringClass()->name)) {
            continue;
        }

        $description['finalConstants'][] = $constant->getName();
    }

    foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC | ReflectionMethod::IS_PROTECTED) as $method) {
        $declaring = $method->getDeclaringClass();
        if ($method->isFinal()) {
            if ($isPhpDbClass($declaring->name)) {
                $description['finalMethods'][] = $method->getName();
            }

            continue;
        }

        if ($method->isAbstract()) {
            $description['abstractMethods'][] = $method->getName();
        }

        if ($method->isConstructor()) {
            continue;
        }

        $description['methods'][$method->getName()] = [
            'parameters' => array_map(
                static fn(ReflectionParameter $parameter): ?string => $typeName($parameter->getType(), $declaring),
                $method->getParameters(),
            ),
            'return'     => $typeName($method->getReturnType(), $declaring),
        ];
    }

    foreach ($reflection->getProperties(ReflectionProperty::IS_PUBLIC
        | ReflectionProperty::IS_PROTECTED) as $property) {
        if (! $property->hasType() || $property->isReadOnly()) {
            continue;
        }

        $description['properties'][$property->getName()] = $typeName(
            $property->getType(),
            $property->getDeclaringClass(),
        );
    }

    return $description;
};

$requestedClass = $argv[1] ?? '';
if ('' !== $requestedClass) {
    echo json_encode($describe($requestedClass), JSON_THROW_ON_ERROR);
    exit(0);
}

$signatures = [
    'finalClasses'    => [],
    'finalConstants'  => [],
    'finalMethods'    => [],
    'abstractMethods' => [],
    'methods'         => [],
    'properties'      => [],
];

foreach ($packages as $prefix => $directory) {
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory)) as $file) {
        if (! $file instanceof SplFileInfo || 'php' !== $file->getExtension()) {
            continue;
        }

        $class =
            $prefix
            . str_replace(
                search: '/',
                replace: '\\',
                subject: substr($file->getPathname(), strlen($directory) + 1, -4),
            );
        $output = [];
        exec(sprintf('%s %s %s 2>&1', PHP_BINARY, escapeshellarg(__FILE__), escapeshellarg($class)), $output, $status);

        /** @var array<string, mixed>|null $description */
        $description = 0 === $status ? json_decode(implode("\n", $output), associative: true) : null;
        if (! is_array($description)) {
            fwrite(STDERR, sprintf("Skipped %s: %s\n", $class, trim(implode(' ', $output))));
            continue;
        }

        if (true === ($description['final'] ?? false)) {
            $signatures['finalClasses'][] = $class;
        }

        foreach ($sections as $section) {
            /** @mago-expect analysis:mixed-assignment */
            $entries = $description[$section] ?? [];
            if (is_array($entries) && [] !== $entries) {
                $signatures[$section][$class] = $entries;
            }
        }
    }
}

sort($signatures['finalClasses']);
foreach ($sections as $section) {
    ksort($signatures[$section]);
}

/**
 * @param non-negative-int $depth
 */
$export = static function (mixed $value, int $depth) use (&$export): string {
    if (! is_array($value)) {
        return var_export($value, return: true);
    }

    if ([] === $value) {
        return '[]';
    }

    $indent = str_repeat('    ', times: $depth + 1);
    $isList = array_is_list($value);
    $lines  = [];
    /** @mago-expect analysis:mixed-assignment */
    foreach ($value as $key => $item) {
        $prefix  = $isList ? '' : var_export($key, return: true) . ' => ';
        $lines[] = $indent . $prefix . $export($item, $depth + 1) . ',';
    }

    return "[\n" . implode("\n", $lines) . "\n" . str_repeat('    ', times: $depth) . ']';
};

file_put_contents(
    __DIR__ . '/../config/signatures.php',
    "<?php\n\ndeclare(strict_types=1);\n\n/**\n * Generated by bin/generate-signatures.php. Do not edit by hand.\n */\nreturn "
        . $export($signatures, depth: 0)
        . ";\n",
);

fwrite(STDERR, sprintf(
    "Wrote %d final classes and the signatures of %d classes to config/signatures.php\n",
    count($signatures['finalClasses']),
    count($signatures['methods']),
));
