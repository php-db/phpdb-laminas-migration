<?php

namespace Application;

use PhpDb\ConfigProvider;

class Module
{
    public function getServiceConfig(): array
    {
        return (new ConfigProvider())->getDependencies();
    }
}
