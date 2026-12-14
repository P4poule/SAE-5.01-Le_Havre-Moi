<?php

namespace App\Models;

class ReponseBonPlanModele extends ModeleBase
{
    protected $table = 'reponses_bon_plan';
    protected $primaryKey = 'id_reponse_bon_plan';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_post_bon_plan',
        'id_utilisateur',
        'date_reponse',
        'message',
    ];
}
