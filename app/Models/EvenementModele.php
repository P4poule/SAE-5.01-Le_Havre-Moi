<?php

namespace App\Models;

class EvenementModele extends ModeleBase
{
    protected $table = 'evenement';
    protected $primaryKey = 'id_evenement';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'id_lieu',
        'utilisateur_propose',
        'nom',
        'prix',
        'description',
        'lien',
        'date_debut',
        'date_fin',
        'lien_image',
        'statut',
        'date_proposition',
        'motif_refus',
    ];

    /** Adresse du lieu associé à un événement validé. */
    public function adresse(int $id): ?string
    {
        $ligne = $this->select('lieu.adresse')
            ->join('lieu', 'lieu.id_lieu = evenement.id_lieu')
            ->where('evenement.id_evenement', $id)
            ->where('evenement.statut', 'valide')
            ->first();

        $adresse = $ligne['adresse'] ?? null;

        return is_string($adresse) && trim($adresse) !== '' ? trim($adresse) : null;
    }
}
