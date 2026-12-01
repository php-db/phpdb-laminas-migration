<?php

use Laminas\Db\Adapter\Driver\Mysqli\Mysqli;
use Laminas\Db\Adapter\Platform\Mysql;
use Laminas\Db\Metadata\Source\MysqlMetadata;

$driver = new Mysqli($connection);
$platform = new Mysql($driver);
$metadata = new MysqlMetadata($adapter);

?>
-----
<?php

use PhpDb\Mysql\Driver;
use PhpDb\Mysql\AdapterPlatform;
use PhpDb\Mysql\Metadata\Source;

$driver = new Driver($connection);
$platform = new AdapterPlatform($driver);
$metadata = new Source($adapter);

?>
