<?php

namespace App\Controllers;

class Home extends BaseController
{
    /**
     * Page de test des composants de base (charte graphique de la maquette Figma).
     */
    public function index(): string
    {
        return view('pages/composants', [
            'title'     => 'Composants',
            'activeNav' => 'accueil',
        ]);
    }
}
