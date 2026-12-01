<?php

namespace App\InterfaceMethods;

use Laminas\Db\ResultSet\AbstractResultSet;
use Laminas\Db\ResultSet\ResultSet;
use Laminas\Db\ResultSet\ResultSetInterface;

class Rows extends ResultSet implements ResultSetInterface
{
}

class Listing extends AbstractResultSet implements ResultSetInterface
{
}

?>
-----
<?php

namespace App\InterfaceMethods;

use Laminas\Db\ResultSet\AbstractResultSet;
use Laminas\Db\ResultSet\ResultSet;
use Laminas\Db\ResultSet\ResultSetInterface;

class Rows extends ResultSet implements ResultSetInterface
{
}

/** TODO(phpdb-migration) L3: phpdb requires mapRow(), toArray(), current(), which this class does not define. Add each method with the signature phpdb declares. */
class Listing extends AbstractResultSet implements ResultSetInterface
{
}

?>
