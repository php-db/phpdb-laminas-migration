# Configuration

Covers adapter configuration, the ConfigProvider and the service factories.

## R5: ConfigProvider method

**Rewrite.** `ConfigProvider::getDependencyConfig()` is now
`getDependencies()`.

```php
// Before
$dependencies = (new ConfigProvider())->getDependencyConfig();

// After
$dependencies = (new ConfigProvider())->getDependencies();
```

## R6: service factories

**Rewrite.** The adapter service factories moved to `PhpDb\Container` under
new names:

| laminas-db | phpdb |
| --- | --- |
| `Laminas\Db\Adapter\AdapterServiceFactory` | `PhpDb\Container\AdapterInterfaceFactory` |
| `Laminas\Db\Adapter\AdapterAbstractServiceFactory` | `PhpDb\Container\AbstractAdapterInterfaceFactory` |
| `Laminas\Db\Adapter\AdapterServiceDelegator` | `PhpDb\Container\AdapterInterfaceDelegator` |
