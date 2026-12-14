<?php

namespace App\Models;

class ActiviteCategorieModele extends ModeleBase
{
    protected $table = 'activite_categorie';
    protected $primaryKey = 'id_activite';
    protected $returnType = 'array';
    protected $useAutoIncrement = false;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_activite',
        'intitule_categorie',
    ];
}
