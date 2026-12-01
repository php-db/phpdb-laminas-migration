<?php

namespace App\SkipTypedAndUnrelated;

use Laminas\Db\Sql\Select;

class ReportSelect extends Select
{
    public function report($name)
    {
    }
}

class Plain
{
    public function where($predicate)
    {
    }
}
