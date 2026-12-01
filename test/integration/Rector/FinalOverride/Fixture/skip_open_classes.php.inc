<?php

namespace App\SkipOpenClasses;

use Laminas\Db\Sql\Select;

class ReportSelect extends Select
{
    public const REPORT = 'report';
}

class Plain
{
    public const JOIN_INNER = 'x';
}
