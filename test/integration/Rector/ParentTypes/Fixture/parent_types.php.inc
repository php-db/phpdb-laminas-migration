<?php

namespace App\ParentTypes;

use Laminas\Db\Sql\Select;

class ReportSelect extends Select
{
    protected $where;

    public function where($predicate, $combination = 'AND')
    {
        return parent::where($predicate, $combination);
    }
}

class ArchiveSelect extends ReportSelect
{
    public function columns(array $columns, $prefixColumnsWithTable = true)
    {
        return $this;
    }
}

?>
-----
<?php

namespace App\ParentTypes;

use PhpDb\Sql\Where;
use PhpDb\Sql\Predicate\PredicateInterface;
use Closure;
use Laminas\Db\Sql\Select;

class ReportSelect extends Select
{
    /** TODO(phpdb-migration) L1: review the types copied from PhpDb\Sql\Select::$where. Callers that pass other types will now fail. */
    protected ?Where $where;

    /** TODO(phpdb-migration) L1: review the types copied from PhpDb\Sql\Select::where(). Callers that pass other types will now fail. */
    public function where(PredicateInterface|Closure|array|string $predicate, string $combination = 'AND'): \PhpDb\Sql\Select
    {
        return parent::where($predicate, $combination);
    }
}

class ArchiveSelect extends ReportSelect
{
    /** TODO(phpdb-migration) L1: review the types copied from PhpDb\Sql\Select::columns(). Callers that pass other types will now fail. */
    public function columns(array $columns, bool $prefixColumnsWithTable = true): static
    {
        return $this;
    }
}

?>
