<?php

use Laminas\Db\Sql\Ddl\Column\Column;
use Laminas\Db\Sql\Ddl\Column\Timestamp;
use Laminas\Db\Sql\Literal;

function columns(Column $column): void
{
    $created = new Timestamp('created_at', false, new Literal('CURRENT_TIMESTAMP'));
    $column->setDefault(new Literal('NOW()'));
}

?>
-----
<?php

use PhpDb\Sql\Argument\Literal;
use Laminas\Db\Sql\Ddl\Column\Column;
use Laminas\Db\Sql\Ddl\Column\Timestamp;

function columns(Column $column): void
{
    $created = new Timestamp('created_at', false, new Literal('CURRENT_TIMESTAMP'));
    $column->setDefault(new Literal('NOW()'));
}

?>
