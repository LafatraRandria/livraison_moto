<?php

Flight::set('flight.views.path', __DIR__ . '/../views');

// Réglages MySQL de XAMPP
$dsn = 'mysql:host=localhost;dbname=livraison_moto;charset=utf8mb4';

Flight::register('db', PDO::class, [$dsn, 'root', ''], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
