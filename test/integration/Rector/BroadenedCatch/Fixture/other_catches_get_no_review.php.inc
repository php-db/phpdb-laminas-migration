<?php

function run(callable $query): void
{
    try {
        $query();
    } catch (\RuntimeException $e) {
    }
}
-----
<?php

function run(callable $query): void
{
    try {
        $query();
    } catch (RuntimeException $e) {
    }
}
