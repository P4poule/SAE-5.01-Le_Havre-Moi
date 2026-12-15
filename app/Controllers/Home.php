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
        return $this->page('carte', 'Carte interactive', 'carte');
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
