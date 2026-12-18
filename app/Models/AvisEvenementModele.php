<?php

namespace App\Models;

class AvisEvenementModele extends ModeleBase
{
    protected $table = 'avis_evenement';
    protected $primaryKey = 'id_avis_evenement';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_utilisateur',
        'id_evenement',
        'note',
        'commentaire',
        'date_avis',
    ];

    public function getNoteMoyenne(int $idEvenement): float
    {
        return (float) $this->where('id_evenement', $idEvenement)
                        ->selectAvg('note')
                        ->first()['note'];
    }

    public function getNombreAvis(int $idEvenement): int
    {
        return $this->where('id_evenement', $idEvenement)->countAllResults();
    }
}
