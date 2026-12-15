<?php

namespace App\Controllers;

class Authentification extends BaseController
{
    public function connexion(): string
    {
        return view('authentification/connexion', [
            'title' => 'Connexion',
            'description' => 'Accède à ton espace étudiant : favoris, communauté et propositions.',
        ]);
    }

    public function inscription(): string
    {
        return view('authentification/inscription', [
            'title' => 'Créer un compte',
            'description' => 'Rejoins la communauté des étudiants du Havre en moins d’une minute.',
        ]);
    }

    public function motDePasseOublie(): string
    {
        return view('authentification/mot_de_passe_oublie', [
            'title' => 'Mot de passe oublié',
            'description' => 'Pas de panique, on t’envoie un lien pour le réinitialiser.',
        ]);
    }
}
