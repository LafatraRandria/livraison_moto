<?php

namespace App\Controllers;

use Flight;
use App\Models\TourneeModel;
use App\Models\MotoModel;
use App\Models\LivreurModel;
use App\Models\TrajetModel;

class TourneeController
{
    public function index(): void
    {
        $liste = TourneeModel::listeParJour();
        Flight::render('layout', [
            'title' => 'Liste journaliere des tournees',
            'view' => 'tournees/liste',
            'liste' => $liste,
        ]);
    }

    public function createForm(?string $erreur = null): void
    {
        Flight::render('layout', [
            'title' => 'Nouvelle tournee',
            'erreur' => $erreur,
            'view' => 'tournees/create',
            'motos' => MotoModel::all(),
            'livreurs' => LivreurModel::all(),
            'trajets' => TrajetModel::all(),
        ]);
    }

    public function store(): void
    {
        $req = Flight::request()->data;
        $tournee = [
            'moto_id' => (int)$req->moto_id,
            'livreur_id' => (int)$req->livreur_id,
            'trajet_id' => (int)$req->trajet_id,
            'date_debut' => str_replace('T', ' ', (string)$req->date_debut),
            'date_fin' => str_replace('T', ' ', (string)$req->date_fin),
            'montant_recette' => (float)$req->montant_recette,
            'montant_carburant' => (float)$req->montant_carburant,
        ];
        $erreur = TourneeModel::erreur($tournee);
        if ($erreur) {
            $this->createForm($erreur);
            return;
        }
        TourneeModel::insert($tournee);
        Flight::redirect('/tournees');
    }

    public function benefices(): void
    {
        Flight::render('layout', [
            'title' => 'Benefices et rentabilite',
            'view' => 'tournees/benefices',
            'parMoto' => TourneeModel::beneficeParMoto(),
            'parJour' => TourneeModel::beneficeParJour(),
        ]);
    }

    public function rentables(): void
    {
        Flight::render('layout', [
            'title' => 'Tournees les plus rentables par jour',
            'view' => 'tournees/rentables',
            'plusRentables' => TourneeModel::tourneesPlusRentablesParJour(),
        ]);
    }
}
