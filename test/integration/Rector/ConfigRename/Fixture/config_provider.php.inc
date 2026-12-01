<?php

use Laminas\Db\ConfigProvider;

$dependencies = (new ConfigProvider())->getDependencyConfig();

?>
-----
<?php

use Laminas\Db\ConfigProvider;

$dependencies = (new ConfigProvider())->getDependencies();

?>
