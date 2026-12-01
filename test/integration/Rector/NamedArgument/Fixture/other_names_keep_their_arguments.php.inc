<?php

use Laminas\Db\Adapter\ParameterContainer;

final class Registry
{
    public function __construct($arrayObjectPrototype = null)
    {
    }

    public function offsetSet($name, $value)
    {
    }
}

function build(ParameterContainer $parameters, ArrayObject $object, Registry $registry): void
{
    $parameters->offsetSet('id', 5);
    $object->offsetSet(key: 'id', value: 5);
    $callable = $parameters->offsetSet(...);
    $registry->offsetSet(name: 'id', value: 5);
    $copy = new Registry(arrayObjectPrototype: $object);
    $parameters->offsetSetErrata(name: 'id', errata: 1);
}
-----
<?php

use PhpDb\Adapter\ParameterContainer;

final class Registry
{
    public function __construct($arrayObjectPrototype = null)
    {
    }

    public function offsetSet($name, $value)
    {
    }
}

function build(ParameterContainer $parameters, ArrayObject $object, Registry $registry): void
{
    $parameters->offsetSet('id', 5);
    $object->offsetSet(key: 'id', value: 5);
    $callable = $parameters->offsetSet(...);
    $registry->offsetSet(name: 'id', value: 5);
    $copy = new Registry(arrayObjectPrototype: $object);
    $parameters->offsetSetErrata(name: 'id', errata: 1);
}
