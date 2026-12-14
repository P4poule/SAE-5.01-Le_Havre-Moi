<?php

namespace App\Controllers;

class Accueil extends BaseController
{
    public function index()
    {
        // Si pas connecté → retour à la connexion
        if (! session()->get('connecte')) {
            return redirect()->to('/auth/connexion');
        }

        return view('accueil');
    }
}