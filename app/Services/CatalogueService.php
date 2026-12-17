<?php

namespace App\Services;

use CodeIgniter\Model;

/**
 * Recherche commune aux catalogues publics.
 */
class CatalogueService
{
    /**
     * @param array{
     *     table: string,
     *     champs_recherche: list<string>,
     *     champ_prix: string,
     *     jointures?: list<array{table: string, condition: string}>,
     *     champ_categorie?: string
     * } $configuration
     */
    public function filtrer(Model $modele, array $parametres, array $configuration): array
    {
        $table = $configuration['table'];
        $constructeur = $modele->builder();
        $constructeur
            ->select($table . '.*')
            ->where($table . '.statut', 'valide');

        $this->appliquerMotCle($constructeur, $parametres['q'] ?? null, $configuration['champs_recherche']);
        $this->appliquerPrix($constructeur, $parametres, $configuration['champ_prix']);

        $categories = $this->normaliserListe($parametres['categorie'] ?? null);
        if ($categories !== [] && isset($configuration['champ_categorie'])) {
            foreach ($configuration['jointures'] ?? [] as $jointure) {
                $constructeur->join(
                    $jointure['table'],
                    $jointure['condition'],
                    $jointure['type'] ?? 'left'
                );
            }

            // whereIn(..., false) n'échapperait pas non plus les valeurs : on les échappe à la main
            $valeurs = implode(', ', array_map([$modele->db, 'escape'], $categories));
            $constructeur
                ->where('LOWER(' . $configuration['champ_categorie'] . ') IN (' . $valeurs . ')', null, false)
                ->distinct();
        }

        return $constructeur->get()->getResultArray();
    }

    private function appliquerMotCle($constructeur, mixed $motCle, array $champs): void
    {
        if (! is_string($motCle)) {
            return;
        }

        $mots = preg_split('/\s+/u', trim($motCle), -1, PREG_SPLIT_NO_EMPTY);
        if ($mots === false || $mots === []) {
            return;
        }

        foreach ($mots as $mot) {
            $constructeur->groupStart();
            foreach ($champs as $index => $champ) {
                if ($index === 0) {
                    $constructeur->like($champ, $mot, 'both', null, true);
                } else {
                    $constructeur->orLike($champ, $mot, 'both', null, true);
                }
            }
            $constructeur->groupEnd();
        }
    }

    private function appliquerPrix($constructeur, array $parametres, string $champ): void
    {
        $minimum = $this->nombre($parametres['prix_min'] ?? null);
        $maximum = $this->nombre($parametres['prix_max'] ?? null);

        if ($minimum !== null) {
            $constructeur->where($champ . ' >=', $minimum);
        }
        if ($maximum !== null) {
            $constructeur->where($champ . ' <=', $maximum);
        }
    }

    private function nombre(mixed $valeur): ?float
    {
        if (! is_string($valeur) && ! is_int($valeur) && ! is_float($valeur)) {
            return null;
        }

        $valeur = trim((string) $valeur);

        return $valeur !== '' && is_numeric($valeur) ? (float) $valeur : null;
    }

    private function normaliserListe(mixed $valeurs): array
    {
        if (! is_array($valeurs)) {
            $valeurs = $valeurs === null ? [] : [$valeurs];
        }

        $normalisees = [];
        foreach ($valeurs as $valeur) {
            if (! is_string($valeur) && ! is_int($valeur)) {
                continue;
            }

            $valeur = mb_strtolower(trim((string) $valeur));
            if ($valeur !== '') {
                $normalisees[$valeur] = $valeur;
            }
        }

        return array_values($normalisees);
    }
}