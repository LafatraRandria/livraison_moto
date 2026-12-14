<?php

namespace App\Controllers;

use Flight;
use App\Models\SalaireModel;
use App\Models\MotoModel;

class SalaireController
{
    public function journalier(): void
    {
        Flight::render('layout', [
            'title' => 'Salaires journaliers des livreurs',
            'view' => 'salaires/journalier',
            'salaires' => SalaireModel::salairesJournaliers(),
        ]);
    }

    public function regles(?string $erreur = null): void
    {
        Flight::render('layout', [
            'title' => 'Parametres des salaires et versements',
            'view' => 'salaires/regles',
            'erreur' => $erreur,
            'regles' => SalaireModel::allRegles(),
            'motos' => MotoModel::all(),
        ]);
    }

    public function updateRegles(): void
    {
        $req = Flight::request()->data;
        $tauxHaut = ((float)$req->taux_haut) / 100.0;
        $tauxBas = ((float)$req->taux_bas) / 100.0;
        $dateEffet = (string)$req->date_effet;
        // Une date passée modifierait d'anciens salaires
        if ($dateEffet < date('Y-m-d') || min($tauxHaut, $tauxBas) < 0 || max($tauxHaut, $tauxBas) > 1) {
            $this->regles('Taux entre 0 et 100, et date à partir d\'aujourd\'hui.');
            return;
        }
        SalaireModel::addRegle($tauxHaut, $tauxBas, $dateEffet);
        Flight::redirect('/salaires/regles');
    }

    public function updateVersementMin(string $id): void
    {
        $montant = (float)Flight::request()->data->versement_minimum;
        if ($montant >= 0) {
            MotoModel::updateVersementMinimum((int) $id, $montant);
        }
        Flight::redirect('/salaires/regles');
    }
}
