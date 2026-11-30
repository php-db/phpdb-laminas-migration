<?php

use PhpDb\Sql\Select;

$select = new Select('a');
$select->join('b', 'a.id = b.a_id', [], Select::JOIN_OUTER_LEFT);

?>
-----
<?php

use PhpDb\Sql\Select;

$select = new Select('a');
$select->join('b', 'a.id = b.a_id', [], \PhpDb\Sql\Select::JOIN_LEFT_OUTER);

?>
