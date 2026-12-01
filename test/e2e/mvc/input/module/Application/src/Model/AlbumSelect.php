<?php

namespace Application\Model;

use Laminas\Db\Sql\Select;

class AlbumSelect extends Select
{
    public const JOIN_INNER = 'INNER';

    public function where($predicate, $combination = 'AND')
    {
        return parent::where($predicate, $combination);
    }
}
