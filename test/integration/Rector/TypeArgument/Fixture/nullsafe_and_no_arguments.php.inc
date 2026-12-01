<?php

use Laminas\Db\Sql\Expression;

function types(?Expression $expression): array
{
    return $expression?->getTypes();
}

?>
-----
<?php

use Laminas\Db\Sql\Expression;

function types(?Expression $expression): array
{
    /** TODO(phpdb-migration) R19: Expression types are removed. Wrap each parameter in Argument\Identifier, Argument\Value, Argument\Literal or Argument\Select instead. */
    return $expression?->getTypes();
}

?>
