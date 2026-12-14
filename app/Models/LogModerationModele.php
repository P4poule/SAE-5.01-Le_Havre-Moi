<?php

namespace App\Models;

class LogModerationModele extends ModeleBase
{
    protected $table = 'log_moderation';
    protected $primaryKey = 'id_moderation';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_utilisateur',
        'id_utilisateur_mod',
        'date_debut',
        'duree',
        'mesure',
    ];
}
