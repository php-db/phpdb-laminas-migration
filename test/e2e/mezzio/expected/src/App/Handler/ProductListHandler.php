<?php

namespace App\Handler;

use PhpDb\Sql\Sql;
use PhpDb\Sql\Where;
use PhpDb\Sql\Ddl\Column\Column;

class ProductListHandler
{
    public function __construct(private Sql $sql)
    {
    }

    public function filter(Where $where, Column $column): string
    {
        /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
        $where->like('name', null);
        /** TODO(phpdb-migration) R10: A null value throws in phpdb, but laminas-db compared it with an empty string. Use isNull() or isNotNull() for IS NULL, or compare with '' to keep the old result. */
        $where->between('price', null, 100);
        /** TODO(phpdb-migration) R26: phpdb-mysql only accepts STORAGE DISK or MEMORY and COLUMN_FORMAT FIXED, DYNAMIC or DEFAULT; any other value throws a ValueError. laminas-db rendered it as written. */
        $column->setOption('column_format', 'compressed');

        return $this->sql->buildSqlString($this->sql->select('product')->where($where));
    }
}
