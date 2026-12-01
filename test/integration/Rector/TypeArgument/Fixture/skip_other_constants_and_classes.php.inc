<?php

use Laminas\Db\Sql\Predicate\Predicate;

final class Status
{
    public const TYPE_VALUE = 'value';

    public function setTypes(array $types)
    {
    }
}

function combine(Status $status): string
{
    $status->setTypes([]);

    return Predicate::OP_AND . Status::TYPE_VALUE;
}
