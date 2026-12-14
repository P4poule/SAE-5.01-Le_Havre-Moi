<?php

namespace App\Models;

class ReponseActiviteModele extends ModeleBase
{
    protected $table = 'reponses_activite';
    protected $primaryKey = 'id_reponse_activite';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_post_activite',
        'id_utilisateur',
        'date_reponse',
        'message',
    ];
}
