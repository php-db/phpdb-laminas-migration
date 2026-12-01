<?php

namespace Application;

use Laminas\Db\ConfigProvider;

class Module
{
    public function getServiceConfig(): array
    {
        return (new ConfigProvider())->getDependencyConfig();
    }
}
