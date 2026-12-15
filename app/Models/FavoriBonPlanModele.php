<?php

namespace App\Models;

class FavoriBonPlanModele extends ModeleBase
{
    protected $table = 'favori_bon_plan';
    protected $primaryKey = 'id_utilisateur';
    protected $returnType = 'array';
    protected $useAutoIncrement = false;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_utilisateur',
        'id_bon_plan',
    ];
}
