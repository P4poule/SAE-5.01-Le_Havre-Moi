<?php

namespace App\Controllers;

/**
 * Espace étudiant : profil, favoris et propositions.
 */
class Compte extends BaseController
{
    public function index(): string
    {
        return $this->page('compte/index', 'Mon compte');
    }

    public function favoris(): string
    {
        return $this->page('compte/favoris', 'Mes favoris');
    }

    public function propositions(): string
    {
        return $this->page('compte/propositions', 'Mes propositions');
    }
}
