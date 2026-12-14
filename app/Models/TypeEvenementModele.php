<?php

namespace App\Models;

class TypeEvenementModele extends ModeleBase
{
    protected $table = 'type_evenement';
    protected $primaryKey = 'id_type_evenement';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'intitule_type',
        'couleur',
    ];
}
