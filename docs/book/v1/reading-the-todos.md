# Reading the TODOs

Some changes cannot be made safely without knowing what the code was meant to
do. For those, the rules add a docblock above the statement instead of
changing the code.

| Comment | Meaning |
| --- | --- |
| `/** TODO(phpdb-migration) R10: … */` | The code was left alone. The comment explains the break and the replacement |
| `/** TODO(phpdb-migration) R32: review … */` | The code was rewritten, but behaves slightly differently. Check that the new behaviour is what you want |

The ID after the marker, such as `R10`, matches a heading on the set pages.

Find every comment with:

```bash
grep -rn "TODO(phpdb-migration)" config src
```

Remove each docblock once you have dealt with it.
