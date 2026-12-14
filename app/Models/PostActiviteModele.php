<?php

namespace App\Models;

class PostActiviteModele extends ModeleBase
{
    protected $table = 'post_activite';
    protected $primaryKey = 'id_post_activite';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_activite_concernee',
        'id_utilisateur_createur',
        'date_creation',
        'titre',
        'message',
    ];
}
