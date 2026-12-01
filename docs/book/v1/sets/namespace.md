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
