<?php

use App\Controllers\AccueilController;
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/config/config.php';

Flight::route('GET /', [AccueilController::class, 'index']);

Flight::start();