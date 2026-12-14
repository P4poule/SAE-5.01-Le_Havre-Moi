<?php

namespace App\Models;

class AvisBonPlanModele extends ModeleBase
{
    protected $table = 'avis_bon_plan';
    protected $primaryKey = 'id_avis_bon_plan';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_utilisateur',
        'id_bon_plan',
        'note',
        'commentaire',
        'date_avis',
    ];
}
