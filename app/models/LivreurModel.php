<?php

namespace App\Models;

use Flight;

class LivreurModel
{
    public static function all(): array
    {
        return Flight::db()->query('SELECT * FROM livreur ORDER BY nom, prenom')->fetchAll();
    }
}
