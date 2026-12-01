<?php

namespace Application\Model;

use PhpDb\Sql\Select;
use PhpDb\Sql\Predicate\PredicateInterface;
use Closure;

/** TODO(phpdb-migration) L2: phpdb made these constants final, so they cannot be redeclared: JOIN_INNER. */
class AlbumSelect extends Select
{
    public const JOIN_INNER = 'INNER';

    /** TODO(phpdb-migration) L1: review the types copied from PhpDb\Sql\Select::where(). Callers that pass other types will now fail. */
    public function where(PredicateInterface|Closure|array|string $predicate, string $combination = 'AND'): Select
    {
        return parent::where($predicate, $combination);
    }
}
