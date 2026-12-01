<?php

use Laminas\Db\Sql\Ddl\Column\Varchar;
use Laminas\Db\Sql\TableIdentifier;
use Laminas\Db\Sql\Where;

function build(TableIdentifier $table, Where $where, ?int $length): void
{
    $table->setSchema('reports');
    $hasSchema = $table->hasSchema();
    $name = new Varchar('name');
    $code = new Varchar('code', $length);
    $where->in('id');
    $where->notIn('id', null);
}

?>
-----
<?php

use Laminas\Db\Sql\Ddl\Column\Varchar;
use Laminas\Db\Sql\TableIdentifier;
use Laminas\Db\Sql\Where;

function build(TableIdentifier $table, Where $where, ?int $length): void
{
    /** TODO(phpdb-migration) R21: TableIdentifier is read-only: setTable(), setSchema() and hasSchema() are removed. Create a new TableIdentifier instead, and use getSchema() !== null for hasSchema(). */
    $table->setSchema('reports');
    /** TODO(phpdb-migration) R21: TableIdentifier is read-only: setTable(), setSchema() and hasSchema() are removed. Create a new TableIdentifier instead, and use getSchema() !== null for hasSchema(). */
    $hasSchema = $table->hasSchema();
    /** TODO(phpdb-migration) R24: Varchar requires a length in phpdb. Pass the length the column was created with. */
    $name = new Varchar('name');
    /** TODO(phpdb-migration) R24: Varchar requires a length in phpdb. Pass the length the column was created with. */
    $code = new Varchar('code', $length);
    /** TODO(phpdb-migration) R12: in() requires its value set in phpdb. Pass the values, a Select or an Argument in the same call. */
    $where->in('id');
    /** TODO(phpdb-migration) R12: notIn() requires its value set in phpdb. Pass the values, a Select or an Argument in the same call. */
    $where->notIn('id', null);
}

?>
