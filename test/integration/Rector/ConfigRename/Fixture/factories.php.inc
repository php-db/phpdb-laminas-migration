<?php

use Laminas\Db\Adapter\AdapterAbstractServiceFactory;
use Laminas\Db\Adapter\AdapterInterface;
use Laminas\Db\Adapter\AdapterServiceFactory;

return [
    'service_manager' => [
        'abstract_factories' => [AdapterAbstractServiceFactory::class],
        'factories' => [AdapterInterface::class => AdapterServiceFactory::class],
    ],
];

?>
-----
<?php

use PhpDb\Container\AbstractAdapterInterfaceFactory;
use PhpDb\Container\AdapterInterfaceFactory;
use Laminas\Db\Adapter\AdapterInterface;

return [
    'service_manager' => [
        'abstract_factories' => [AbstractAdapterInterfaceFactory::class],
        'factories' => [AdapterInterface::class => AdapterInterfaceFactory::class],
    ],
];

?>
