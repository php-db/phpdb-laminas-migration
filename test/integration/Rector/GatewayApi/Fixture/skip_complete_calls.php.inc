<?php

use Laminas\Db\Adapter\ParameterContainer;
use Laminas\Db\RowGateway\RowGateway;
use Laminas\Db\TableGateway\Feature\MetadataFeature;

function build(ParameterContainer $parameters, $adapter, $metadata): void
{
    $parameters->setFromArray(['id' => 1]);
    $row = new RowGateway('id', 'users', $adapter);
    $feature = new MetadataFeature($metadata);
}
