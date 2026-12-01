<?php

use Laminas\Db\Sql\Expression;

final class Collection
{
    public function in($identifier, $valueSet)
    {
    }
}

function filter(Collection $collection): void
{
    $collection->in('a', [new Expression('NOW()')]);
}
