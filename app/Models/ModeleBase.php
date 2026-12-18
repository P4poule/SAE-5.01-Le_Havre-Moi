<?php

namespace App\Models;

use CodeIgniter\Model;

// Classe commune aux modèles de l'application.
abstract class ModeleBase extends Model
{
    protected $returnType = 'array';
    protected $useTimestamps = false;

    // Récupère tous les enregistrements.
    public function recupererTous(): array
    {
        return $this->findAll();
    }

    // Récupère un enregistrement par identifiant simple ou par clés composées.
    public function recupererParId(int|string|array $identifiant): ?array
    {
        if (is_array($identifiant)) {
            $constructeurRequete = $this->builder();

            foreach ($identifiant as $champ => $valeur) {
                $constructeurRequete->where($champ, $valeur);
            }

            $ligne = $constructeurRequete->get()->getRowArray();

            return $ligne ?: null;
        }

        $ligne = $this->find($identifiant);

        return $ligne ?: null;
    }

    // Récupère les enregistrements correspondant à plusieurs filtres.
    public function recupererSelon(array $filtres): array
    {
        $constructeurRequete = $this->builder();

        foreach ($filtres as $champ => $valeur) {
            $constructeurRequete->where($champ, $valeur);
        }

        return $constructeurRequete->get()->getResultArray();
    }

    // Insère un nouvel enregistrement dans la base.
    public function creer(array $donnees): int|false
    {
        $donnees = array_intersect_key($donnees, array_flip($this->allowedFields));

        if ($donnees === []) {
            return false;
        }

        return $this->insert($donnees);
    }

    // Modifie les données autorisées d'un enregistrement.
    public function modifier(int|string|array $identifiant, array $donnees): bool
    {
        $donnees = array_intersect_key($donnees, array_flip($this->allowedFields));

        if ($donnees === []) {
            return false;
        }

        if (is_array($identifiant)) {
            $constructeurRequete = $this->builder();

            foreach ($identifiant as $champ => $valeur) {
                $constructeurRequete->where($champ, $valeur);
            }

            return (bool) $constructeurRequete->update($donnees);
        }

        return (bool) $this->update($identifiant, $donnees);
    }

    // Supprime un enregistrement.
    public function supprimer(int|string|array $identifiant): bool
    {
        if (is_array($identifiant)) {
            $constructeurRequete = $this->builder();

            foreach ($identifiant as $champ => $valeur) {
                $constructeurRequete->where($champ, $valeur);
            }

            return (bool) $constructeurRequete->delete();
        }

        return (bool) $this->delete($identifiant);
    }

    /** URL de l'image (lien absolu ou chemin du site), illustration par défaut sinon. */
    protected static function urlImage(?string $lien): string
    {
        if ($lien === null || trim($lien) === '') {
            return base_url('assets/img/illustrations/ville.svg');
        }

        return preg_match('#^https?://#i', $lien) === 1 ? $lien : base_url(ltrim($lien, '/'));
    }

    /** « Gratuit », « 7 € », « 3,50 € » ou « Tarif non renseigné ». */
    protected static function tarif(mixed $prix): string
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
