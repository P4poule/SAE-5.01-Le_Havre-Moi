<?php

namespace App\Models;

class UtilisateurModele extends ModeleBase
{
    protected $table = 'utilisateur';
    protected $primaryKey = 'id_utilisateur';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'nom',
        'mail',
        'hash_mdp',
        'niv_autor',
        'statut',
        'token_verification',
        'date_expiration_token',
        'date_inscription',
    ];
}
