<?php

namespace App\Models;

class FavoriActiviteModele extends ModeleBase
{
    protected $table = 'favori_activite';
    protected $primaryKey = 'id_utilisateur';
    protected $returnType = 'array';
    protected $useAutoIncrement = false;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_utilisateur',
        'id_activite',
    ];
}
