# Namespace

Renames every laminas-db class that phpdb keeps under the same name, from
`Laminas\Db\…` or `Zend\Db\…` to `PhpDb\…`. For example,
`Laminas\Db\Sql\Select` becomes `PhpDb\Sql\Select`.

Run this set last. `LAMINAS_DB_TO_PHPDB` already does.

## Classes that are not renamed

Classes that phpdb renamed, moved to a driver package or removed are left
alone, so the code never points at a class that does not exist. The other sets
rename or flag them. Any `Laminas\Db` name left after a full run is one of
those classes. Search for them with:

```bash
grep -rn "Laminas\\\\Db\|Zend\\\\Db" config src
```

## R32: component exception interfaces

**Rewrite, review.** The five per-component exception interfaces, such as
`Laminas\Db\Sql\Exception\ExceptionInterface`, become
`PhpDb\Exception\ExceptionInterface`. That interface is implemented by every
phpdb exception, so a `catch` that names it handles more than before. Each
such `try` gets a `review` TODO.
