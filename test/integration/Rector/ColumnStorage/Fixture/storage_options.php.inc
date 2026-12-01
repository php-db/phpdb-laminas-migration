<?php

use Laminas\Db\Sql\Ddl\Column\Column;
use Laminas\Db\Sql\Ddl\Column\Varchar;

function columns(Column $column): void
{
    $name = new Varchar('name', 255, false, null, ['storage' => 'tape']);
    $column->setOption('column_format', 'compressed');
    $column->setOptions(['COLUMN-FORMAT' => 'zipped']);
}

?>
-----
<?php

use Laminas\Db\Sql\Ddl\Column\Column;
use Laminas\Db\Sql\Ddl\Column\Varchar;

function columns(Column $column): void
{
    /** TODO(phpdb-migration) R26: phpdb-mysql only accepts STORAGE DISK or MEMORY and COLUMN_FORMAT FIXED, DYNAMIC or DEFAULT; any other value throws a ValueError. laminas-db rendered it as written. */
    $name = new Varchar('name', 255, false, null, ['storage' => 'tape']);
    /** TODO(phpdb-migration) R26: phpdb-mysql only accepts STORAGE DISK or MEMORY and COLUMN_FORMAT FIXED, DYNAMIC or DEFAULT; any other value throws a ValueError. laminas-db rendered it as written. */
    $column->setOption('column_format', 'compressed');
    /** TODO(phpdb-migration) R26: phpdb-mysql only accepts STORAGE DISK or MEMORY and COLUMN_FORMAT FIXED, DYNAMIC or DEFAULT; any other value throws a ValueError. laminas-db rendered it as written. */
    $column->setOptions(['COLUMN-FORMAT' => 'zipped']);
}

?>
