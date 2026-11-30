<?php

use Laminas\Db\Sql\Select;

$select = new Select('a');
$select->join('b', 'a.id = b.a_id', [], Select::JOIN_OUTER_LEFT);
$select->join('c', 'a.id = c.a_id', [], Select::JOIN_OUTER_RIGHT);

?>
-----
<?php

use Laminas\Db\Sql\Select;

$select = new Select('a');
$select->join('b', 'a.id = b.a_id', [], \PhpDb\Sql\Select::JOIN_LEFT_OUTER);
$select->join('c', 'a.id = c.a_id', [], \PhpDb\Sql\Select::JOIN_RIGHT_OUTER);

?>
