# Gateways and metadata

Covers the adapter, gateways, result sets and metadata.

## Renamed metadata method

**Rewrite.** `ColumnObject::isNullable()` is removed. It becomes
`getIsNullable()`, which returns the same value.

## R28: required gateway arguments

**Flag.** `new RowGateway($primaryKey, $table)` needs an adapter or `Sql`
object as its third argument, and `new MetadataFeature()` needs a
`MetadataInterface`, for example your driver's `Metadata\Source`.

## R29: ParameterContainer::merge()

**Flag.** `merge()` is removed. Use `setFromArray()`, or call `offsetSet()`
for each parameter to keep its errata and maximum length.

## R31: removed metadata classes

**Flag.** `Metadata\Metadata` and `Metadata\Source\Factory` are removed.
Use the `Metadata\Source` class from your driver package, for example
`PhpDb\Mysql\Metadata\Source`, or get `MetadataInterface` from the
container.

## R34: getDatabasePlatformName()

**Flag.** `DriverInterface::getDatabasePlatformName()` is removed. Use
`$adapter->getPlatform()->getName()` instead.

## R29 and R30: renamed arguments

**Rewrite.** Named arguments that phpdb renamed:

| Call | laminas-db | phpdb |
| --- | --- | --- |
| `new ResultSet()` | `arrayObjectPrototype:` | `rowPrototype:` |
| `new HydratingResultSet()` | `objectPrototype:` | `rowPrototype:` |
| `ParameterContainer::offsetExists()`, `offsetGet()`, `offsetSet()`, `offsetUnset()` | `name:` | `offset:` |
