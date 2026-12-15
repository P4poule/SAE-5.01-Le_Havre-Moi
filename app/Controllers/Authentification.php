<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

/**
 * Authentification : connexion, inscription, mot de passe oublié et réinitialisation (vues dans pages/auth).
 */
class Authentification extends BaseController
{
    /** /connexion?retour=/compte : après la connexion, l'utilisateur revient sur la page demandée. */
    public function connexion(): string|RedirectResponse
    {
        $retour = retour_valide($this->request->getGet('retour')) ?? '/compte';

        if (session('connecte') === true) {
            return redirect()->to(site_url($retour));
        }

        return $this->page('auth/connexion', 'Connexion', null, ['retour' => $retour]);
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
