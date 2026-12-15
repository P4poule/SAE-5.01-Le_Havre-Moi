<?php

namespace App\Models;

class LieuModele extends ModeleBase
{
    protected $table = 'lieu';
    protected $primaryKey = 'id_lieu';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'adresse',
        'acces_transport',
        'acces_pmr',
        'acces_handi_visuel',
        'acces_handi_audio',
        'latitude',
        'longitude',
    ];
}
