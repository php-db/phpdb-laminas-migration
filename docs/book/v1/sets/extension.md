# Extending phpdb

For applications and libraries with classes that extend or implement
laminas-db or phpdb types. The rules compare each class with phpdb's own
classes, so they work before or after the class names are renamed.

## L1: native types on overrides

**Rewrite, review.** phpdb added native parameter, return and property types
throughout. An override without them is a fatal error. Where a class extends a
laminas-db or phpdb class and leaves a type out, the parent's type is copied
across, and the method or property gets a `review` TODO. A type the class
already declares is left alone.

```php
// Before
class ReportSelect extends Select
{
    public function where($predicate, $combination = 'AND')
    {
    }
}

// After
class ReportSelect extends Select
{
    /** TODO(phpdb-migration) L1: review the types copied from PhpDb\Sql\Select::where(). … */
    public function where(PredicateInterface|Closure|array|string $predicate, string $combination = 'AND'): Select
    {
    }
}
```

## L2: final classes, constants and methods

**Flag.** phpdb made some classes, constants and methods final, including
`TableIdentifier` and the MySQL driver classes. A class that extends one of
them, or redeclares one of the constants or methods, is flagged.

## L3: methods phpdb now requires

**Flag.** Some phpdb classes and interfaces gained abstract methods. For
example, `AbstractResultSet` now requires `mapRow()`, `toArray()` and
`current()`. A concrete class that does not define them, itself or through
one of its own parent classes, is flagged with the list of missing methods.
