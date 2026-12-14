<?php

namespace App\Models;

class EvenementTypeModele extends ModeleBase
{
    protected $table = 'evenement_type';
    protected $primaryKey = 'id_evenement';
    protected $returnType = 'array';
    protected $useAutoIncrement = false;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_evenement',
        'id_type_evenement',
    ];
}
