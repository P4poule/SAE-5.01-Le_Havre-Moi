<?php

namespace App\Models;

class BonPlanModele extends ModeleBase
{
    protected $table = 'bon_plan';
    protected $primaryKey = 'id_bon_plan';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'utilisateur_propose',
        'nom_bon_plan',
        'lien',
        'ancien_prix',
        'nouveau_prix',
        'description',
        'abonnement_duree',
        'statut',
        'date_proposition',
        'motif_refus',
    ];
}
