<?php

namespace App\Models;

class ReponseEvenementModele extends ModeleBase
{
    protected $table = 'reponses_evenement';
    protected $primaryKey = 'id_reponse_evenement';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_post_evenement',
        'id_utilisateur',
        'date_reponse',
        'message',
    ];
}
