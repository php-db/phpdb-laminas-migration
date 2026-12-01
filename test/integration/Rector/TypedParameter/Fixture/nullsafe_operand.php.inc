<?php

use Laminas\Db\Sql\Where;

function filter(?Where $where): void
{
    $where?->equalTo(['a' => 'identifier'], 5);
}

?>
-----
<?php

use Laminas\Db\Sql\Where;

function filter(?Where $where): void
{
    /** TODO(phpdb-migration) R11: Typed operands, [value => type], are not supported. Wrap the operand in Argument\Identifier, Argument\Value or Argument\Literal. */
    $where?->equalTo(['a' => 'identifier'], 5);
}

?>
