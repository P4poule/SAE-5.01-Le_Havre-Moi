<?php

namespace App\Models;

class AvisEvenementModele extends ModeleBase
{
    protected $table = 'avis_evenement';
    protected $primaryKey = 'id_avis_evenement';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_utilisateur',
        'id_evenement',
        'note',
        'commentaire',
        'date_avis',
    ];
}
