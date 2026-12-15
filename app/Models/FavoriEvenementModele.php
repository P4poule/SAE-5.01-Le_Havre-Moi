<?php

namespace App\Models;

class FavoriEvenementModele extends ModeleBase
{
    protected $table = 'favori_evenement';
    protected $primaryKey = 'id_utilisateur';
    protected $returnType = 'array';
    protected $useAutoIncrement = false;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_utilisateur',
        'id_evenement',
    ];
}
