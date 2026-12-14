<?php

namespace App\Models;

class EvenementModele extends ModeleBase
{
    protected $table = 'evenement';
    protected $primaryKey = 'id_evenement';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_lieu',
        'utilisateur_propose',
        'nom',
        'prix',
        'description',
        'lien',
        'date_debut',
        'date_fin',
        'lien_image',
        'statut',
        'date_proposition',
        'motif_refus',
    ];
}
