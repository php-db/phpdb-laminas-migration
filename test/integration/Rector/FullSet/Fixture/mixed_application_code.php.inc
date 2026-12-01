<?php

use Laminas\Db\Adapter\Adapter;
use Laminas\Db\Adapter\Driver\Mysqli\Mysqli;
use Laminas\Db\Adapter\Platform\Mysql;
use Laminas\Db\ConfigProvider;
use Laminas\Db\Sql\Select;

$adapter = new Adapter(new Mysqli($connection), new Mysql());
$dependencies = (new ConfigProvider())->getDependencyConfig();
$select = (new Select('a'))->join('b', 'a.id = b.a_id', [], Select::JOIN_OUTER_LEFT);

?>
-----
<?php

use PhpDb\Adapter\Adapter;
use PhpDb\Mysql\Driver;
use PhpDb\Mysql\AdapterPlatform;
use PhpDb\ConfigProvider;
use PhpDb\Sql\Select;

$adapter = new Adapter(new Driver($connection), new AdapterPlatform());
$dependencies = (new ConfigProvider())->getDependencies();
$select = (new Select('a'))->join('b', 'a.id = b.a_id', [], Select::JOIN_LEFT_OUTER);

?>
