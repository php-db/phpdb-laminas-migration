<?php

use Laminas\Db\Sql\Ddl\Column\Column;

final class Settings
{
    public function setOption($name, $value)
    {
    }
}

function configure(Settings $settings, Column $column): void
{
    $settings->setOption('storage', 'tape');
    $column->setDefault(['storage' => 'tape']);
    $merged = array_merge(['storage' => 'tape']);
}
