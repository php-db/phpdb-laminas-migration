<?php

namespace App\IntersectionReturn;

use Laminas\Db\ResultSet\ResultSet;

class Rows extends ResultSet
{
    public function setArrayObjectPrototype($arrayObjectPrototype)
    {
        return $this;
    }
}

?>
-----
<?php

namespace App\IntersectionReturn;

use ArrayObject;
use PhpDb\ResultSet\ResultSetInterface;
use PhpDb\ResultSet\ArrayObjectResultSetInterface;
use Laminas\Db\ResultSet\ResultSet;

class Rows extends ResultSet
{
    /** TODO(phpdb-migration) L1: review the types copied from PhpDb\ResultSet\ResultSet::setArrayObjectPrototype(). Callers that pass other types will now fail. */
    public function setArrayObjectPrototype(ArrayObject $arrayObjectPrototype): ResultSetInterface&ArrayObjectResultSetInterface
    {
        return $this;
    }
}

?>
