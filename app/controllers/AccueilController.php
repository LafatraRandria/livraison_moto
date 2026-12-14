<?php

namespace App\Controllers;

use App\Models\AccueilModel;
use Flight;

class AccueilController
{
    public function index(): void
    {
        $model = new AccueilModel();
        $message = $model->getMessageBienvenue();

        Flight::render('accueil', [
            'title' => 'Accueil - Livraison Moto',
            'message' => $message,
        ]);
    }
}