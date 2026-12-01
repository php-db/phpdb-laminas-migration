<?php

return [
    'Laminas\Router',
    'Laminas\Db',
    'Application',
];

?>
-----
<?php

/** TODO(phpdb-migration) R5: laminas-db's Module is removed. Remove it from the module list and add PhpDb\ConfigProvider and your driver's ConfigProvider to the application config instead. */
return [
    'Laminas\Router',
    'Laminas\Db',
    'Application',
];

?>
