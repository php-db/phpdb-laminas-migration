<?php

use Laminas\Db\Sql\Exception\ExceptionInterface;

function run(callable $query): void
{
    try {
        $query();
    } catch (\RuntimeException | ExceptionInterface $e) {
    }
}

?>
-----
<?php

use PhpDb\Exception\ExceptionInterface;

function run(callable $query): void
{
    /** TODO(phpdb-migration) R32: review whether this catch should handle every phpdb exception, not only those of one component. If not, catch the specific exception classes instead. */
    try {
        $query();
    } catch (RuntimeException | ExceptionInterface $e) {
    }
}

?>
