<?php

namespace App\Handler;

use Laminas\Db\Sql\Ddl\Column\Column;
use Laminas\Db\Sql\Sql;
use Laminas\Db\Sql\Where;

class ProductListHandler
{
    public function __construct(private Sql $sql)
    {
    }

    public function filter(Where $where, Column $column): string
    {
        $where->like('name', null);
        $where->between('price', null, 100);
        $column->setOption('column_format', 'compressed');

        return $this->sql->getSqlStringForSqlObject($this->sql->select('product')->where($where));
    }
}
