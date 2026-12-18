<?php

namespace App\Models;

class AvisActiviteModele extends ModeleBase
{
    protected $table = 'avis_activite';
    protected $primaryKey = 'id_avis_activite';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_utilisateur',
        'id_activite',
        'note',
        'commentaire',
        'date_avis',
    ];

    public function getNoteMoyenne(int $idActivite): float
    {
        return (float) $this->where('id_activite', $idActivite)
                        ->selectAvg('note')
                        ->first()['note'];
    }

    public function getNombreAvis(int $idActivite): int
    {
        return $this->where('id_activite', $idActivite)->countAllResults();
    }
}
