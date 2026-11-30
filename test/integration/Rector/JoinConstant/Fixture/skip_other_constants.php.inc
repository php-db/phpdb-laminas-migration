<?php

use Laminas\Db\Sql\Select;

$select = new Select('a');
$select->join('b', 'a.id = b.a_id', [], Select::JOIN_LEFT);
