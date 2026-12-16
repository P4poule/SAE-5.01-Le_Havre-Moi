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

    /** Conserve aussi les activités validées sans adresse ou catégorie. */
    public function pourCarte(): array
    {
        $lignes = $this->select('activite.id_activite, activite.nom, activite.prix, activite.text_horaire,
                lieu.adresse, lieu.latitude, lieu.longitude, lieu.acces_transport, lieu.acces_pmr,
                activite_categorie.intitule_categorie')
            ->join('lieu', 'lieu.id_lieu = activite.id_lieu', 'left')
            ->join('activite_categorie', 'activite_categorie.id_activite = activite.id_activite', 'left')
            ->where('activite.statut', 'valide')
            ->orderBy('activite.nom')
            ->findAll();

        $activites = [];
        foreach ($lignes as $ligne) {
            $id = $ligne['id_activite'];
            $activites[$id] ??= $ligne + ['categories' => []];
            if ($ligne['intitule_categorie'] !== null) {
                $activites[$id]['categories'][] = $ligne['intitule_categorie'];
            }
        }

        return array_values($activites);
    }
}
