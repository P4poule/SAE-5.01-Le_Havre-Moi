<?php

namespace App\Controllers;

/**
 * Authentification : connexion et inscription.
 */
class Auth extends BaseController
{
    public function connexion(): string
    {
        return $this->page('auth/connexion', 'Connexion');
    }

    public function inscription(): string
    {
        return $this->page('auth/inscription', 'Inscription');
    }
}
