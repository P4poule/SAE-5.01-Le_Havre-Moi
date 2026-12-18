<?php

namespace App\Models;

class AvisBonPlanModele extends ModeleBase
{
    protected $table = 'avis_bon_plan';
    protected $primaryKey = 'id_avis_bon_plan';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_utilisateur',
        'id_bon_plan',
        'note',
        'commentaire',
        'date_avis',
    ];

    public function getNoteMoyenne(int $idBonPlan): float
    {
        return (float) $this->where('id_bon_plan', $idBonPlan)
                        ->selectAvg('note')
                        ->first()['note'];
    }

    public function getNombreAvis(int $idBonPlan): int
    {
        return $this->where('id_bon_plan', $idBonPlan)->countAllResults();
    }
}
