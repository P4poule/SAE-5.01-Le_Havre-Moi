<?php

namespace App\Models;

class CategorieModele extends ModeleBase
{
    protected $table = 'categorie';
    protected $primaryKey = 'intitule_categorie';
    protected $returnType = 'array';
    protected $useAutoIncrement = false;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'intitule_categorie',
        'icone_categ',
        'couleur',
    ];
}
