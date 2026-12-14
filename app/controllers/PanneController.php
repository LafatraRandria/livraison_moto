<?php

namespace App\Controllers;

use Flight;
use App\Models\PanneModel;
use App\Models\MotoModel;

class PanneController
{
    public function disponibilite(?string $erreur = null): void
    {
        $date = Flight::request()->query->date ?: date('Y-m-d');
        Flight::render('layout', [
            'title' => 'Disponibilite des motos',
            'view' => 'pannes/disponibilite',
            'erreur' => $erreur,
            'date' => $date,
            'disponibles' => PanneModel::motosDisponibles($date),
            'motos' => MotoModel::all(),
        ]);
    }

    public function taux(): void
    {
        $mois = Flight::request()->query->mois ?: date('Y-m');
        Flight::render('layout', [
            'title' => 'Taux de pannes mensuel',
            'view' => 'pannes/taux',
            'mois' => $mois,
            'stats' => PanneModel::tauxPannesParMois($mois),
        ]);
    }

    public function store(): void
    {
        $req = Flight::request()->data;
        $panne = [
            'moto_id' => (int)$req->moto_id,
            'date_debut' => (string)$req->date_debut,
            'date_fin' => (string)$req->date_fin,
            'motif' => (string)$req->motif,
        ];
        $erreur = PanneModel::erreur($panne);
        if ($erreur) {
            $this->disponibilite($erreur);
            return;
        }
        PanneModel::insert($panne);
        Flight::redirect('/pannes/disponibilite');
    }
}
