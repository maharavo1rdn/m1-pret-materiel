<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');

require RACINE . '/config/routes.php';
Flight::map('error', function (Throwable $error) {
    http_response_code(500);

    echo '<pre>';
    echo "Message : " . $error->getMessage() . "\n";
    echo "Fichier : " . $error->getFile() . "\n";
    echo "Ligne : " . $error->getLine() . "\n\n";
    echo $error->getTraceAsString();
    echo '</pre>';
});

Flight::start();
