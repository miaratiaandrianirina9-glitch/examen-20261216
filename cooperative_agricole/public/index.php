<?php
require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../app/config/config.php';

session_start();

Flight::path(__DIR__ . '/..');

Flight::register('db', PDO::class, [$config['db_dsn']], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
Flight::set('flight.views.path', $config['views_path']);

require __DIR__ . '/../app/config/routes.php';

Flight::set('flight.debug', true);  // Erreur afficher dans le navigateur
Flight::set('flight.log_errors', true);  // Erreur afficher dans terminal

// $pdo->exec('PRAGMA foreign_keys = ON');   // SQLite appliquerait les clés étrangères

Flight::start();
