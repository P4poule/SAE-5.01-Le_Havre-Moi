<?php

namespace App\Models;

class BonPlanModele extends ModeleBase
{
    protected $table = 'bon_plan';
    protected $primaryKey = 'id_bon_plan';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $allowedFields = [
        'utilisateur_propose',
        'nom_bon_plan',
        'lien',
        'ancien_prix',
        'nouveau_prix',
        'description',
        'abonnement_duree',
        'statut',
        'date_proposition',
        'motif_refus',
    ];

    /** Fiche d'un bon plan validé, ou null s'il n'existe pas. */
    public function fiche(int $id): ?array
    {
        return $this->pourCatalogue([$id])[0] ?? null;
    }

    /**
     * Bons plans validés avec leurs prix mis en forme, leur remise et le nom de leur auteur, les plus récents d'abord.
     *
     * @param list<int> $ids
     */
    public function pourCatalogue(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $bonsPlans = $this->select('bon_plan.*, bon_plan.nom_bon_plan AS nom, utilisateur.nom AS auteur')
            ->join('utilisateur', 'utilisateur.id_utilisateur = bon_plan.utilisateur_propose', 'left')
            ->where('bon_plan.statut', 'valide')
            ->whereIn('bon_plan.id_bon_plan', $ids)
            ->orderBy('bon_plan.date_proposition', 'DESC')
            ->findAll();

        return array_map(static function (array $bonPlan): array {
            $ancien  = (float) $bonPlan['ancien_prix'];
            $nouveau = $bonPlan['nouveau_prix'];
            $remise  = $ancien > 0 && $nouveau !== null ? (int) round((1 - (float) $nouveau / $ancien) * 100) : 0;

            return $bonPlan + [
                'image'       => self::urlImage(null), // pas d'image en base : illustration par défaut
                'tarif'       => self::tarif($nouveau),
                'ancienTarif' => $remise > 0 ? self::tarif($ancien) : null,
                'remise'      => $remise > 0 ? $remise : null,
            ];
        }, $bonsPlans);
    }
}
