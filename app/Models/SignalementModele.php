<?php

namespace App\Models;

class SignalementModele extends ModeleBase
{
    protected $table = 'signalement';
    protected $primaryKey = 'id_signalement';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_utilisateur',
        'id_utilisateur_signale',
        'type_contenu',
        'id_contenu',
        'motif',
        'date_signalement',
        'est_traite',
    ];
}
