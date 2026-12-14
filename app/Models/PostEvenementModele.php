<?php

namespace App\Models;

class PostEvenementModele extends ModeleBase
{
    protected $table = 'post_evenement';
    protected $primaryKey = 'id_post_evenement';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_evenement_concerne',
        'id_utilisateur_createur',
        'date_creation',
        'titre',
        'message',
    ];
}
