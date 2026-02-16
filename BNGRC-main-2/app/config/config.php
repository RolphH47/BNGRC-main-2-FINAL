<?php
/**********************************************
 * FlightPHP Configuration for MySQL
 **********************************************/
define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'));

date_default_timezone_set('UTC');
error_reporting(E_ALL);
if (function_exists('mb_internal_encoding') === true) {
    mb_internal_encoding('UTF-8');
}
if (function_exists('setlocale') === true) {
    setlocale(LC_ALL, 'en_US.UTF-8');
}

// Get the Flight app instance
if (empty($app) === true) {
    $app = Flight::app();
}

// Autoload app directory
$app->path(__DIR__ . $ds . '..' . $ds . '..');

// Core Flight settings
$app->set('flight.base_url', BASE_URL);
$app->set('flight.case_sensitive', false);
$app->set('flight.log_errors', true);
$app->set('flight.handle_errors', false);
$app->set('flight.views.path', __DIR__ . $ds . '..' . $ds . 'Views');
$app->set('flight.views.extension', '.php');
$app->set('flight.content_length', false);

// CSP nonce
$nonce = bin2hex(random_bytes(16));
$app->set('csp_nonce', $nonce);

// MySQL Database config
return [
    // OPTION 1 : Configuration standard avec 127.0.0.1 (RECOMMANDÉ pour XAMPP/LAMPP)
    'database' => [
        'host'     => '127.0.0.1',              // Utilise 127.0.0.1 au lieu de localhost
        'port'     => '3306',
        'dbname'   => 'bngrc_dons',
        'user'     => 'root',
        'password' => '',
        'charset'  => 'utf8mb4',
    ],

    // OPTION 2 : Si l'option 1 ne fonctionne pas, décommentez celle-ci
    // 'database' => [
    //     'host'     => 'localhost',
    //     'port'     => '3306',
    //     'dbname'   => 'bngrc_dons',
    //     'user'     => 'root',
    //     'password' => '',
    //     'charset'  => 'utf8mb4',
    //     'unix_socket' => '/opt/lampp/var/mysql/mysql.sock',  // Socket LAMPP
    // ],

    // OPTION 3 : Configuration serveur distant
    // 'database' => [
    //     'host'     => '172.16.7.131',
    //     'port'     => '3306',
    //     'dbname'   => 'db_s2_ETU004301',
    //     'user'     => 'ETU004301',
    //     'password' => 'btIwdcyo',
    //     'charset'  => 'utf8mb4',
    // ],
];