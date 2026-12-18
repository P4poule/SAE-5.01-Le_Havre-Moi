<?php

namespace App\Models;

class ActiviteModele extends ModeleBase
{
    protected $table = 'activite';
    protected $primaryKey = 'id_activite';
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
        'duree',
        'text_horaire',
        'date_debut',
        'date_fin',
        'lien_image',
        'statut',
        'date_proposition',
        'motif_refus',
    ];

    /** Activités validées pour la carte (y compris celles sans adresse ou catégorie). */
    public function pourCarte(): array
    {
        return $this->pourCatalogue();
    }

    /** Fiche d'une activité validée, ou null si elle n'existe pas. */
    public function fiche(int $id): ?array
    {
        return $this->pourCatalogue([$id])[0] ?? null;
    }

    /** Adresse du lieu associé à une activité validée. */
    public function adresse(int $id): ?string
    {
        $ligne = $this->select('lieu.adresse')
            ->join('lieu', 'lieu.id_lieu = activite.id_lieu')
            ->where('activite.id_activite', $id)
            ->where('activite.statut', 'valide')
            ->first();

        $adresse = $ligne['adresse'] ?? null;

        return is_string($adresse) && trim($adresse) !== '' ? trim($adresse) : null;
    }

    /**
     * Activités validées avec leur lieu, leurs catégories, leur note moyenne et les champs d'affichage
     * (image, tarif). $ids limite la liste à ces activités ; une liste vide ne renvoie rien.
     *
     * @param list<int>|null $ids
     */
    public function pourCatalogue(?array $ids = null): array
    {
        if ($ids === []) {
            return [];
        }

        $requete = $this->select('activite.id_activite, activite.nom, activite.prix, activite.text_horaire,
                activite.description, activite.lien_image,
                lieu.adresse, lieu.latitude, lieu.longitude, lieu.acces_transport, lieu.acces_pmr,
                activite_categorie.intitule_categorie')
            ->join('lieu', 'lieu.id_lieu = activite.id_lieu', 'left')
            ->join('activite_categorie', 'activite_categorie.id_activite = activite.id_activite', 'left')
            ->where('activite.statut', 'valide')
            ->orderBy('activite.nom');
        if ($ids !== null) {
            $requete->whereIn('activite.id_activite', $ids);
        }

        $activites = [];
        foreach ($requete->findAll() as $ligne) {
            $id = $ligne['id_activite'];
            $activites[$id] ??= $ligne + ['categories' => []];
            if ($ligne['intitule_categorie'] !== null) {
                $activites[$id]['categories'][] = $ligne['intitule_categorie'];
            }
        }
        if ($activites === []) {
            return [];
        }

        // Note moyenne des avis (null sans avis)
        $notes = array_column(
            $this->db->table('avis_activite')
                ->select('id_activite, AVG(note) AS moyenne')
                ->whereIn('id_activite', array_keys($activites))
                ->groupBy('id_activite')
                ->get()->getResultArray(),
            'moyenne',
            'id_activite'
        );

        foreach ($activites as $id => &$activite) {
            unset($activite['intitule_categorie']);
            $activite['note']  = isset($notes[$id]) ? round((float) $notes[$id], 1) : null;
            $activite['image'] = self::urlImage($activite['lien_image']);
            $activite['tarif'] = self::tarif($activite['prix']);
        }
        unset($activite);

        return array_values($activites);
    }

    /** URL de l'image (lien absolu ou chemin du site), illustration par défaut sinon. */
    private static function urlImage(?string $lien): string
    {
        if ($lien === null || trim($lien) === '') {
            return base_url('assets/img/illustrations/ville.svg');
        }

        return preg_match('#^https?://#i', $lien) === 1 ? $lien : base_url(ltrim($lien, '/'));
    }

    /** « Gratuit », « 7 € », « 3,50 € » ou « Tarif non renseigné ». */
    private static function tarif(mixed $prix): string
    {
        if ($prix === null || $prix === '') {
            return 'Tarif non renseigné';
        }
        if ((float) $prix === 0.0) {
            return 'Gratuit';
        }

        return rtrim(rtrim(number_format((float) $prix, 2, ',', ' '), '0'), ',') . ' €';
    }
}
