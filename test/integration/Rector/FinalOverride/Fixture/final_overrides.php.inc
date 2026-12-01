<?php

namespace App\FinalOverrides;

use Laminas\Db\Sql\Expression;
use Laminas\Db\Sql\Select;
use Laminas\Db\Sql\TableIdentifier;

final class ReportTable extends TableIdentifier
{
}

class ReportSelect extends Select
{
    public const JOIN_INNER = 'INNER';
}

class UpperExpression extends Expression
{
    public function setSpecification($specification)
    {
    }

    public function describe()
    {
    }
}

?>
-----
<?php

namespace App\FinalOverrides;

use Laminas\Db\Sql\Expression;
use Laminas\Db\Sql\Select;
use Laminas\Db\Sql\TableIdentifier;

/** TODO(phpdb-migration) L2: PhpDb\Sql\TableIdentifier is final in phpdb and cannot be extended. Wrap it in a class of your own instead. */
final class ReportTable extends TableIdentifier
{
}

/** TODO(phpdb-migration) L2: phpdb made these constants final, so they cannot be redeclared: JOIN_INNER. */
class ReportSelect extends Select
{
    public const JOIN_INNER = 'INNER';
}

/** TODO(phpdb-migration) L2: phpdb made these methods final, so they cannot be overridden: setSpecification(). */
class UpperExpression extends Expression
{
    public function setSpecification($specification)
    {
    }

    public function describe()
    {
    }
}

?>
