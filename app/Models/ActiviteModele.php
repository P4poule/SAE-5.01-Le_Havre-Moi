<?php

namespace App\Models;

class ActiviteModele extends ModeleBase
{
    protected $table = 'activite';
    protected $primaryKey = 'id_activite';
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
        'duree',
        'text_horaire',
        'date_debut',
        'date_fin',
        'lien_image',
        'statut',
        'date_proposition',
        'motif_refus',
    ];
}
