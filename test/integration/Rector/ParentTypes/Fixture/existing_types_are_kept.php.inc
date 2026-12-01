<?php

namespace App\ExistingTypesAreKept;

use Laminas\Db\Sql\Select;

class ReportSelect extends Select
{
    protected mixed $where;

    public function where(mixed $predicate, $combination = 'AND'): mixed
    {
        return $this;
    }
}

?>
-----
<?php

namespace App\ExistingTypesAreKept;

use Laminas\Db\Sql\Select;

class ReportSelect extends Select
{
    protected mixed $where;

    /** TODO(phpdb-migration) L1: review the types copied from PhpDb\Sql\Select::where(). Callers that pass other types will now fail. */
    public function where(mixed $predicate, string $combination = 'AND'): mixed
    {
        return $this;
    }
}

?>
