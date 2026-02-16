<?php
use flight\Engine;
use flight\database\PdoWrapper;

/*********************************************
 * FlightPHP Service Setup (MySQL)
 *********************************************/

// Mode debug PHP simple
ini_set('display_errors', 1);
error_reporting(E_ALL);

// MySQL DSN
// Support pour unix_socket si défini dans la config
if (!empty($config['database']['unix_socket'])) {
    $dsn = 'mysql:unix_socket=' . $config['database']['unix_socket'] .
           ';dbname=' . $config['database']['dbname'];
} else {
    $dsn = 'mysql:host=' . $config['database']['host'] .
           ';port=' . ($config['database']['port'] ?? '3306') .
           ';dbname=' . $config['database']['dbname'];
}

if (!empty($config['database']['charset'])) {
    $dsn .= ';charset=' . $config['database']['charset'];
}

// Register database service
$app->register('db', PdoWrapper::class, [
    $dsn,
    $config['database']['user'] ?? null,
    $config['database']['password'] ?? null,
    [
        \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        \PDO::ATTR_EMULATE_PREPARES   => false,
    ]
]);
