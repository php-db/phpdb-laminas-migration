<?php

namespace Application\Db;

use PhpDb\Sql\Argument\Literal;
use PhpDb\Sql\Ddl\Column\Varchar;
use PhpDb\Sql\Ddl\Column\Timestamp;

class Schema
{
    public function albumColumns(): array
    {
        /** TODO(phpdb-migration) R24: Varchar requires a length in phpdb. Pass the length the column was created with. */
        /** TODO(phpdb-migration) R26: phpdb-mysql only accepts STORAGE DISK or MEMORY and COLUMN_FORMAT FIXED, DYNAMIC or DEFAULT; any other value throws a ValueError. laminas-db rendered it as written. */
        return [
            new Varchar('title'),
            new Varchar('label', 120, true, null, ['storage' => 'tape']),
            new Timestamp('created_at', false, new Literal('CURRENT_TIMESTAMP')),
        ];
    }
}
