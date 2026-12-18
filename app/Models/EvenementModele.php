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

    /** Fiche d'un événement validé, ou null s'il n'existe pas. */
    public function fiche(int $id): ?array
    {
        return $this->pourCatalogue([$id])[0] ?? null;
    }

    /**
     * Événements validés avec leur lieu, leurs types, leur image et leur tarif, par date de début.
     *
     * @param list<int> $ids
     */
    public function pourCatalogue(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $evenements = $this->select('evenement.*, lieu.adresse, lieu.acces_transport, lieu.acces_pmr')
            ->join('lieu', 'lieu.id_lieu = evenement.id_lieu', 'left')
            ->where('evenement.statut', 'valide')
            ->whereIn('evenement.id_evenement', $ids)
            ->orderBy('evenement.date_debut')
            ->findAll();

        $types = [];
        foreach ($this->db->table('evenement_type')
            ->select('evenement_type.id_evenement, type_evenement.intitule_type')
            ->join('type_evenement', 'type_evenement.id_type_evenement = evenement_type.id_type_evenement')
            ->whereIn('evenement_type.id_evenement', $ids)
            ->get()->getResultArray() as $type) {
            $types[$type['id_evenement']][] = $type['intitule_type'];
        }

        return array_map(static fn (array $evenement): array => $evenement + [
            'types' => $types[$evenement['id_evenement']] ?? [],
            'image' => self::urlImage($evenement['lien_image']),
            'tarif' => self::tarif($evenement['prix']),
        ], $evenements);
    }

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
