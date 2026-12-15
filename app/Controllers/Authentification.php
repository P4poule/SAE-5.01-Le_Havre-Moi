<?php

namespace App\Controllers;

/**
 * Authentification : connexion, inscription, mot de passe oublié et réinitialisation (vues dans pages/auth).
 */
class Authentification extends BaseController
{
    public function connexion(): string
    {
        return $this->page('auth/connexion', 'Connexion');
    }

    public function inscription(): string
    {
        return $this->page('auth/inscription', 'Inscription');
    }

    public function motDePasseOublie(): string
    {
        return $this->page('auth/mot_de_passe_oublie', 'Mot de passe oublié');
    }

    /** Page ouverte depuis le lien de réinitialisation reçu par e-mail. */
    public function reinitialiserMotDePasse(string $token): string
    {
        return $this->page('auth/reinitialiser_mot_de_passe', 'Nouveau mot de passe', null, ['token' => $token]);
    }
}
