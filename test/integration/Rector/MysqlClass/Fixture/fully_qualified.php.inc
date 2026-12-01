<?php

$decorator = new \Zend\Db\Sql\Platform\Mysql\SelectDecorator();
$platform = new \Laminas\Db\Sql\Platform\Mysql\Mysql();

?>
-----
<?php

use PhpDb\Mysql\Sql\SelectDecorator;
use PhpDb\Mysql\Sql\Platform;

$decorator = new SelectDecorator();
$platform = new Platform();

?>
