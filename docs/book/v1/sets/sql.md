# SQL

Covers `Sql`, `Select`, predicates and expressions.

## R17: removed join constants

**Rewrite.** `Select::JOIN_OUTER_LEFT` and `Select::JOIN_OUTER_RIGHT` are
removed. They become `Select::JOIN_LEFT_OUTER` and `Select::JOIN_RIGHT_OUTER`.

laminas-db rendered the old constants as `OUTER LEFT JOIN` and
`OUTER RIGHT JOIN`, which MySQL, PostgreSQL and SQLite reject, so no working
query depended on them.

```php
// Before
$select->join('b', 'a.id = b.a_id', [], Select::JOIN_OUTER_LEFT);

// After
$select->join('b', 'a.id = b.a_id', [], Select::JOIN_LEFT_OUTER);
```

## S1: comparison type arguments

**Flag.** The comparison methods (`equalTo()`, `notEqualTo()`, `lessThan()`,
`greaterThan()`, `lessThanOrEqualTo()` and `greaterThanOrEqualTo()`) no longer
take type arguments, and neither does `new Operator()`. Wrap an identifier in
`Argument\Identifier` or a value in `Argument\Value` instead.

```php
// Before
$where->equalTo('a', 'b', Predicate::TYPE_IDENTIFIER, Predicate::TYPE_IDENTIFIER);

// After
$where->equalTo(Argument::identifier('a'), Argument::identifier('b'));
```

## S2: typed Expression parameters

**Flag.** An Expression parameter given as `[value => type]` is not
supported. Wrap the value in `Argument\Identifier`, `Argument\Value`,
`Argument\Literal` or `Argument\Select`.

```php
// Before
new Expression('UPPER(?)', [['name' => 'identifier']]);

// After
new Expression('UPPER(?)', [Argument::identifier('name')]);
```

## R8: Select as a value

**Rewrite.** A `Select` passed as a comparison operand or an `Expression`
parameter is wrapped in `Argument\Select`. Only values whose type is known to
be a `Select` are wrapped. `in()` and `notIn()` already accept a bare `Select`.

```php
// Before
$where->equalTo('total', $select);

// After
$where->equalTo('total', new Argument\Select($select));
```

## R9: Expression inside in()

**Flag.** An `Expression` inside an `in()` or `notIn()` value list is a
`TypeError`. Build the condition with `expression()` instead.

## R10: null comparisons

**Flag.** A comparison with a value that is, or may be, `null` throws.
laminas-db rendered the null as an empty string, so `equalTo('a', null)`
matched rows where `a` was `''`. Use `isNull()` or `isNotNull()` for
`IS NULL`, or compare with `''` to keep the old result. `between()`, `like()`
and `new Operator()` are flagged too.

## R11: typed comparison operands

**Flag.** A comparison operand given as `[value => type]` is not supported.
Wrap the operand in `Argument\Identifier`, `Argument\Value` or
`Argument\Literal`.

## R16: getSqlStringForSqlObject()

**Rewrite** when only the SQL object is passed:
`$sql->getSqlStringForSqlObject($select)` becomes
`$sql->buildSqlString($select)`. **Flag** when a platform is passed as well,
because `buildSqlString()` takes an adapter there, and for `new Sql()` with a
platform as its third argument.

## R18: TYPE_* constants

**Flag.** The `TYPE_*` constants are removed from `ExpressionInterface` and
every class that implements it. Use the matching `Argument` class instead.

## R19: Expression and Operator type accessors

**Flag.** `Expression::setTypes()` and `getTypes()`, the third argument of
`new Expression()`, and `Operator`'s `setLeftType()`, `getLeftType()`,
`setRightType()` and `getRightType()` are removed.

## R20: renamed Expression argument

**Rewrite.** The named argument `valueParameter:` of `new Predicate\Expression()`
becomes `parameters:`.

## R25: Literal column defaults

**Rewrite.** A column default given as `new Sql\Literal(...)` becomes
`new Sql\Argument\Literal(...)`, in a column constructor or in
`setDefault()`. The generated SQL is the same.

```php
// Before
new Timestamp('created_at', false, new Literal('CURRENT_TIMESTAMP'));

// After
new Timestamp('created_at', false, new Argument\Literal('CURRENT_TIMESTAMP'));
```

## R33: multi-column in() with a subselect

**Flag.** `in(['a', 'b'], $select)` is a `TypeError`. Use an expression
instead:

```php
$where->expression('(?, ?) IN ?', [
    Argument::identifier('a'),
    Argument::identifier('b'),
    Argument::select($select),
]);
```

## R12: in() and notIn() without values

**Flag.** `in()` and `notIn()` require their value set. Pass the values, a
`Select` or an `Argument` in the same call.

## R21: TableIdentifier setters

**Flag.** `TableIdentifier` is read-only. `setTable()`, `setSchema()` and
`hasSchema()` are removed: create a new `TableIdentifier` instead, and use
`getSchema() !== null` in place of `hasSchema()`.

## R24: Varchar without a length

**Flag.** `new Varchar('name')` throws, because phpdb requires a length. Pass
the length the column was created with.

## Limits

Arguments are matched by position. A call that passes the value as a named
argument, such as `equalTo(left: 'a', right: null)`, is not flagged, and
neither is a call that unpacks its arguments.
