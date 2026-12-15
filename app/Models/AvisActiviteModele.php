<?php

namespace App\Models;

class AvisActiviteModele extends ModeleBase
{
    protected $table = 'avis_activite';
    protected $primaryKey = 'id_avis_activite';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_utilisateur',
        'id_activite',
        'note',
        'commentaire',
        'date_avis',
    ];
}
