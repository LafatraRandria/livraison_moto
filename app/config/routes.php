<?php

use App\Controllers\AccueilController;
use App\Controllers\TourneeController;
use App\Controllers\PanneController;
use App\Controllers\SalaireController;

$tourneeCtrl = new TourneeController();
$panneCtrl = new PanneController();
$salaireCtrl = new SalaireController();

// Accueil & Tournees
Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /tournees', [$tourneeCtrl, 'index']);
Flight::route('GET /tournees/create', [$tourneeCtrl, 'createForm']);
Flight::route('POST /tournees', [$tourneeCtrl, 'store']);
Flight::route('GET /benefices', [$tourneeCtrl, 'benefices']);
Flight::route('GET /rentables', [$tourneeCtrl, 'rentables']);

// Pannes & Disponibilite
Flight::route('GET /pannes/disponibilite', [$panneCtrl, 'disponibilite']);
Flight::route('GET /pannes/taux', [$panneCtrl, 'taux']);
Flight::route('POST /pannes', [$panneCtrl, 'store']);

// Salaires & Regles
Flight::route('GET /salaires', [$salaireCtrl, 'journalier']);
Flight::route('GET /salaires/regles', [$salaireCtrl, 'regles']);
Flight::route('POST /salaires/regles', [$salaireCtrl, 'updateRegles']);
Flight::route('POST /motos/@id/versement-min', [$salaireCtrl, 'updateVersementMin']);
