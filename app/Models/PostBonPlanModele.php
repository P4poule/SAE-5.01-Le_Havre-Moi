<?php

namespace App\Models;

class PostBonPlanModele extends ModeleBase
{
    protected $table = 'post_bon_plan';
    protected $primaryKey = 'id_post_bon_plan';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_bon_plan_concerne',
        'id_utilisateur_createur',
        'date_creation',
        'titre',
        'message',
    ];
}
