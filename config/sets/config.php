<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\Rector\Name\RenameClassRector;
use Rector\Renaming\ValueObject\MethodCallRename;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, [
        'Laminas\Db\Adapter\AdapterAbstractServiceFactory' => 'PhpDb\Container\AbstractAdapterInterfaceFactory',
        'Laminas\Db\Adapter\AdapterServiceDelegator'       => 'PhpDb\Container\AdapterInterfaceDelegator',
        'Laminas\Db\Adapter\AdapterServiceFactory'         => 'PhpDb\Container\AdapterInterfaceFactory',
        'Zend\Db\Adapter\AdapterAbstractServiceFactory'    => 'PhpDb\Container\AbstractAdapterInterfaceFactory',
        'Zend\Db\Adapter\AdapterServiceDelegator'          => 'PhpDb\Container\AdapterInterfaceDelegator',
        'Zend\Db\Adapter\AdapterServiceFactory'            => 'PhpDb\Container\AdapterInterfaceFactory',
    ]);

    $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
        new MethodCallRename('Laminas\Db\ConfigProvider', 'getDependencyConfig', 'getDependencies'),
        new MethodCallRename('Zend\Db\ConfigProvider', 'getDependencyConfig', 'getDependencies'),
        new MethodCallRename('PhpDb\ConfigProvider', 'getDependencyConfig', 'getDependencies'),
    ]);
};
