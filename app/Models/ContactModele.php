<?php

namespace App\Models;

class ContactModele extends ModeleBase
{
    protected $table = 'contact';
    protected $primaryKey = 'id_contact';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_utilisateur',
        'id_admin_reponse',
        'titre',
        'nom',
        'message',
        'date_contact',
        'statut',
        'date_reponse',
    ];
}
