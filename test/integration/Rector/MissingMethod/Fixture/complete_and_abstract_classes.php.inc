<?php

namespace App\CompleteAndAbstractClasses;

use Laminas\Db\ResultSet\AbstractResultSet;

abstract class BaseRows extends AbstractResultSet
{
    public function mapRow($row)
    {
    }
}

class Rows extends AbstractResultSet
{
    public function mapRow($row)
    {
    }

    public function toArray(): array
    {
    }

    public function current(): mixed
    {
    }
}

$anonymous = new class {
};
-----
<?php

namespace App\CompleteAndAbstractClasses;

use Laminas\Db\ResultSet\AbstractResultSet;

abstract class BaseRows extends AbstractResultSet
{
    /** TODO(phpdb-migration) L1: review the types copied from PhpDb\ResultSet\AbstractResultSet::mapRow(). Callers that pass other types will now fail. */
    public function mapRow(mixed $row): mixed
    {
    }
}

class Rows extends AbstractResultSet
{
    /** TODO(phpdb-migration) L1: review the types copied from PhpDb\ResultSet\AbstractResultSet::mapRow(). Callers that pass other types will now fail. */
    public function mapRow(mixed $row): mixed
    {
    }

    public function toArray(): array
    {
    }

    public function current(): mixed
    {
    }
}

$anonymous = new class {
};
