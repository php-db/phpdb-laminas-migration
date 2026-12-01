<?php

namespace App\MissingMethods;

use Laminas\Db\ResultSet\AbstractResultSet;
use Laminas\Db\ResultSet\ResultSetInterface;

class Rows extends AbstractResultSet
{
}

class Listing implements ResultSetInterface
{
    public function initialize($dataSource)
    {
    }

    public function count(): int
    {
    }
}

?>
-----
<?php

namespace App\MissingMethods;

use Laminas\Db\ResultSet\AbstractResultSet;
use Laminas\Db\ResultSet\ResultSetInterface;

/** TODO(phpdb-migration) L3: phpdb requires mapRow(), toArray(), current(), which this class does not define. Add each method with the signature phpdb declares. */
class Rows extends AbstractResultSet
{
}

/** TODO(phpdb-migration) L3: phpdb requires getFieldCount(), toArray(), current(), next(), key(), valid(), rewind(), which this class does not define. Add each method with the signature phpdb declares. */
class Listing implements ResultSetInterface
{
    public function initialize($dataSource)
    {
    }

    public function count(): int
    {
    }
}

?>
