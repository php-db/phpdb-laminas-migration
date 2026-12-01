<?php

namespace App\MethodsFromOwnParentCount;

abstract class OwnBaseRows extends \Laminas\Db\ResultSet\AbstractResultSet
{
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

class OwnRows extends OwnBaseRows
{
}
-----
<?php

namespace App\MethodsFromOwnParentCount;

use Laminas\Db\ResultSet\AbstractResultSet;

abstract class OwnBaseRows extends AbstractResultSet
{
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

class OwnRows extends OwnBaseRows
{
}
