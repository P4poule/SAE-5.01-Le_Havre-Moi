<?php

namespace App\Controllers;

/**
 * Pages publiques générales : accueil, carte, recherche, contact et pages d'information.
 */
class Home extends BaseController
{
    public function index(): string
    {
        return $this->page('accueil', 'Accueil', 'accueil');
    }

    public function carte(): string
    {
        $config = config('Database');
        $connexion = $config->{$config->defaultGroup};
        $demonstration = empty($connexion['database']) && empty($connexion['DSN']);
        $activites = $demonstration
            ? require APPPATH . 'Config/activites_carte_demo.php'
            : model(\App\Models\ActiviteModele::class)->pourCarte();

        // Catégories de la table `categorie` (ou, en démonstration, celles des données d'exemple).
        $intitules = $demonstration
            ? array_unique(array_merge(...array_column($activites, 'categories')))
            : array_column(
                model(\App\Models\CategorieModele::class)->orderBy('intitule_categorie')->findAll(),
                'intitule_categorie'
            );
        $categories = [];
        foreach ($intitules as $intitule) {
            $categories[mb_strtolower($intitule)] = $intitule;
        }

        $groupes = [
            'categorie' => [
                'titre' => 'Catégorie',
                'options' => $categories,
            ],
            'prix' => [
                'titre' => 'Prix',
                'options' => [
                    'gratuit' => 'Gratuit',
                    'moins-5' => 'Moins de 5 €',
                    '5-15' => '5 € – 15 €',
                    'plus-15' => 'Plus de 15 €',
                ],
            ],
            'accessibilite' => [
                'titre' => 'Accessibilité',
                'options' => [
                    'tram' => 'Desservi en tram',
                    'bus' => 'Desservi en bus',
                    'pmr' => 'Accès PMR',
                ],
            ],
        ];

        $filtres = [];
        foreach ($groupes as $nom => $groupe) {
            $valeurs = (array) $this->request->getGet($nom);
            $filtres[$nom] = array_filter(
                array_keys($groupe['options']),
                static fn ($cle) => in_array($cle, $valeurs, true)
            );
        }

        $recherche = $this->request->getGet('q');

        return $this->page('carte', 'Carte interactive', 'carte', [
            'activites' => $activites,
            'demonstration' => $demonstration,
            'recherche' => is_string($recherche) ? trim($recherche) : '',
            'groupes' => $groupes,
            'filtres' => $filtres,
        ]);
    }

    /** Recherche globale : /recherche?q=plage (résultats regroupés par type). */
    public function recherche(): string
    {
        return $this->page('recherche', 'Recherche', null, ['q' => (string) $this->request->getGet('q')]);
    }

    public function contact(): string
    {
        return $this->page('contact', 'Contact', 'contact');
    }

    public function aPropos(): string
    {
        return $this->page('infos/a_propos', 'À propos');
    }

    public function mentionsLegales(): string
    {
        return $this->page('infos/mentions_legales', 'Mentions légales');
    }

    public function accessibilite(): string
    {
        return $this->page('infos/accessibilite', 'Accessibilité');
    }

    /** Page de test des composants (charte graphique). */
    public function composants(): string
    {
        return $this->page('composants', 'Composants');
    }
}
