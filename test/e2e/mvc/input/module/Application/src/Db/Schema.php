<?php

namespace Application\Db;

use Laminas\Db\Sql\Ddl\Column\Timestamp;
use Laminas\Db\Sql\Ddl\Column\Varchar;
use Laminas\Db\Sql\Literal;

class Schema
{
    public function albumColumns(): array
    {
        return [
            new Varchar('title'),
            new Varchar('label', 120, true, null, ['storage' => 'tape']),
            new Timestamp('created_at', false, new Literal('CURRENT_TIMESTAMP')),
        ];
    }
}
