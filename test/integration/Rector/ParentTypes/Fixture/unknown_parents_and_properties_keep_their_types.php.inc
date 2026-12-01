<?php

namespace App\UnknownParentsAndPropertiesKeepTheirTypes;

use Laminas\Db\Sql\Select;

class ReportSelect extends Select
{
    protected $report;
}

class Missing extends NotLoadable
{
    public function where($predicate)
    {
    }
}

class Collection extends \ArrayObject
{
    public function where($predicate)
    {
    }
}
-----
<?php

namespace App\UnknownParentsAndPropertiesKeepTheirTypes;

use ArrayObject;
use Laminas\Db\Sql\Select;

class ReportSelect extends Select
{
    protected $report;
}

class Missing extends NotLoadable
{
    public function where($predicate)
    {
    }
}

class Collection extends ArrayObject
{
    public function where($predicate)
    {
    }
}
