<?php

declare(strict_types=1);

/**
 * Loads Rector's bundled PHP-Parser before Composer's copy, so unit tests that build nodes and Rector's own test case
 * use the same classes whatever order the tests run in.
 */

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../vendor/rector/rector/preload.php';
