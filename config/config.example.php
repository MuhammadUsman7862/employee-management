<?php
/**
 * Copy this file to config/config.php and change the values.
 * config/config.php is ignored by Git so your password is never uploaded.
 */
return [
    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'name'    => 'ems_db',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name'     => 'Employee Management System',
        'per_page' => 10,     // employees shown per page
        'debug'    => false,  // true shows error details on screen (use only on your own computer)
    ],
];
