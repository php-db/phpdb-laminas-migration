<?php

use Laminas\Db\Sql\Sql;

function render(Sql $sql, $select, $platform, $adapter): void
{
    $plain = $sql->getSqlStringForSqlObject($select);
    $withPlatform = $sql->getSqlStringForSqlObject($select, $platform);
    $legacy = new Sql($adapter, 'users', $platform);
}

?>
-----
<?php

use Laminas\Db\Sql\Sql;

function render(Sql $sql, $select, $platform, $adapter): void
{
    $plain = $sql->buildSqlString($select);
    /** TODO(phpdb-migration) R16: laminas-db passed a platform here, but phpdb takes an adapter. Call buildSqlString($object) and let the Sql object use its adapter's platform. */
    $withPlatform = $sql->getSqlStringForSqlObject($select, $platform);
    /** TODO(phpdb-migration) R16: Sql no longer takes a platform as its third argument; it uses the adapter's platform. */
    $legacy = new Sql($adapter, 'users', $platform);
}

?>
