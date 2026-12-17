<?php

namespace App\Services;

use App\Models\ActiviteModele;
use Config\Database;

/**
 * Favoris d'un utilisateur (activités, événements, bons plans), au format du composant carte_favori.
 */
class FavorisService
{
    private const MOIS = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août',
        'septembre', 'octobre', 'novembre', 'décembre'];

    /** @return list<array> */
    public function pourUtilisateur(int $idUtilisateur): array
    {
        return array_merge(
            $this->activites($idUtilisateur),
            $this->evenements($idUtilisateur),
            $this->bonsPlans($idUtilisateur)
        );
    }

    private function activites(int $idUtilisateur): array
    {
        $ids = array_map('intval', array_column(
            Database::connect()->table('favori_activite')->select('id_activite')
                ->where('id_utilisateur', $idUtilisateur)->get()->getResultArray(),
            'id_activite'
        ));

        return array_map(static fn (array $a) => [
            'type'     => 'activite',
            'id'       => (int) $a['id_activite'],
            'name'     => $a['nom'],
            'image'    => $a['image'],
            'category' => $a['categories'][0] ?? null,
            'href'     => site_url('activites/' . $a['id_activite']),
            'infos'    => array_values(array_filter([
                $a['adresse'] ? ['interface/pin', $a['adresse']] : null,
                $a['text_horaire'] ? ['interface/clock', $a['text_horaire']] : null,
                ['categories/euro', $a['tarif']],
            ])),
        ], (new ActiviteModele())->pourCatalogue($ids));
    }

    private function evenements(int $idUtilisateur): array
    {
        $db     = Database::connect();
        $lignes = $db->table('favori_evenement f')
            ->select('e.id_evenement, e.nom, e.prix, e.date_debut, e.lien_image, l.adresse')
            ->join('evenement e', 'e.id_evenement = f.id_evenement')
            ->join('lieu l', 'l.id_lieu = e.id_lieu', 'left')
            ->where('f.id_utilisateur', $idUtilisateur)
            ->where('e.statut', 'valide')
            ->orderBy('e.date_debut')
            ->get()->getResultArray();
        if ($lignes === []) {
            return [];
        }

        // Premier type de chaque événement, affiché comme catégorie
        $types = [];
        foreach ($db->table('evenement_type et')
            ->select('et.id_evenement, t.intitule_type')
            ->join('type_evenement t', 't.id_type_evenement = et.id_type_evenement')
            ->whereIn('et.id_evenement', array_column($lignes, 'id_evenement'))
            ->get()->getResultArray() as $type) {
            $types[$type['id_evenement']] ??= $type['intitule_type'];
        }

        return array_map(fn (array $e) => [
            'type'     => 'evenement',
            'id'       => (int) $e['id_evenement'],
            'name'     => $e['nom'],
            'image'    => self::image($e['lien_image']),
            'category' => $types[$e['id_evenement']] ?? null,
            'href'     => site_url('evenements/' . $e['id_evenement']),
            'infos'    => array_values(array_filter([
                $e['date_debut'] ? ['categories/cal', $this->date($e['date_debut'])] : null,
                $e['adresse'] ? ['interface/pin', $e['adresse']] : null,
            ])),
        ], $lignes);
    }

    private function bonsPlans(int $idUtilisateur): array
    {
        $lignes = Database::connect()->table('favori_bon_plan f')
            ->select('b.id_bon_plan, b.nom_bon_plan, b.ancien_prix, b.nouveau_prix')
            ->join('bon_plan b', 'b.id_bon_plan = f.id_bon_plan')
            ->where('f.id_utilisateur', $idUtilisateur)
            ->where('b.statut', 'valide')
            ->orderBy('b.nom_bon_plan')
            ->get()->getResultArray();

        return array_map(static fn (array $b) => [
            'type'     => 'bon_plan',
            'id'       => (int) $b['id_bon_plan'],
            'name'     => $b['nom_bon_plan'],
            'image'    => base_url('assets/img/illustrations/ville.svg'),
            'category' => 'Bon plan',
            'href'     => site_url('bons-plans/' . $b['id_bon_plan']),
            'infos'    => $b['nouveau_prix'] !== null
                ? [['categories/euro', self::prix($b['nouveau_prix']) . ($b['ancien_prix'] !== null ? ' au lieu de ' . self::prix($b['ancien_prix']) : '')]]
                : [],
        ], $lignes);
    }

    /** « 14 novembre · 19h » ou « 14 novembre · 19h30 » */
    private function date(string $date): string
    {
        $t      = strtotime($date);
        $heure  = (int) date('G', $t) . 'h' . (date('i', $t) !== '00' ? date('i', $t) : '');

        return (int) date('j', $t) . ' ' . self::MOIS[(int) date('n', $t) - 1] . ' · ' . $heure;
    }

    private static function image(?string $lien): string
    {
        if ($lien === null || trim($lien) === '') {
            return base_url('assets/img/illustrations/ville.svg');
        }

        return preg_match('#^https?://#i', $lien) === 1 ? $lien : base_url(ltrim($lien, '/'));
    }

    private static function prix(mixed $prix): string
    {
        return (float) $prix === 0.0 ? 'Gratuit' : rtrim(rtrim(number_format((float) $prix, 2, ',', ' '), '0'), ',') . ' €';
    }
}
