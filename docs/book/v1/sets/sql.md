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
