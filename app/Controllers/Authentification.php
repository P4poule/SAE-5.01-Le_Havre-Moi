<?php

namespace App\Controllers;

use App\Models\UtilisateurModele;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Gestion des pages et des actions d'authentification.
 */
class Authentification extends BaseController
{
    /** /connexion?retour=/compte : après la connexion, l'utilisateur revient sur la page demandée. */
    public function afficherConnexion(): string|RedirectResponse
    {
        $retour = retour_valide($this->request->getGet('retour')) ?? '/compte';

        if (session('connecte') === true) {
            return redirect()->to(site_url($retour));
        }

        return $this->page('auth/connexion', 'Connexion', null, ['retour' => $retour]);
    }

    public function afficherInscription(): string
    {
        return $this->page('auth/inscription', 'Inscription');
    }

    public function traiterInscription()
    {
        $nom = trim((string) ($this->request->getPost('pseudo')
            ?? $this->request->getPost('nom')));
        $email = mb_strtolower(trim((string) ($this->request->getPost('courriel')
            ?? $this->request->getPost('email'))));
        $password = (string) ($this->request->getPost('mot_de_passe')
            ?? $this->request->getPost('password'));
        $confirmation = (string) ($this->request->getPost('confirmation')
            ?? $this->request->getPost('password_confirmation'));
        $conditions = $this->request->getPost('conditions');

        $erreurs = [];

        if ($nom === '') {
            $erreurs['pseudo'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($nom) > 100) {
            $erreurs['pseudo'] = 'Le nom ne peut pas dépasser 100 caractères.';
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['courriel'] = "L'adresse e-mail n'est pas valide.";
        } elseif (mb_strlen($email) > 255) {
            $erreurs['courriel'] = "L'adresse e-mail est trop longue.";
        } elseif ((new UtilisateurModele())->recupererSelon(['mail' => $email]) !== []) {
            $erreurs['courriel'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        if (mb_strlen($password) < 8
            || ! preg_match('/\p{Lu}/u', $password)
            || ! preg_match('/\p{N}/u', $password)) {
            $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères, une majuscule et un chiffre.';
        }
        if ($confirmation !== $password) {
            $erreurs['confirmation'] = 'Les mots de passe ne correspondent pas.';
        }
        if (! in_array($conditions, [true, 1, '1', 'on', 'true'], true)) {
            $erreurs['conditions'] = 'Tu dois accepter la politique de confidentialité.';
        }

        if ($erreurs !== []) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON(['message' => 'Inscription refusée.', 'errors' => $erreurs]);
        }

        $id = (new UtilisateurModele())->creer([
            'nom' => $nom,
            'mail' => $email,
            'hash_mdp' => password_hash($password, PASSWORD_DEFAULT),
            'niv_autor' => 'utilisateur',
            'statut' => 'actif',
            'token_verification' => null,
            'date_expiration_token' => null,
            'date_inscription' => date('Y-m-d H:i:s'),
        ]);

        if (! is_int($id) || $id < 1) {
            return $this->response
                ->setStatusCode(500)
                ->setJSON(['message' => "Impossible de créer le compte pour le moment."]);
        }

        session()->regenerate(true);
        session()->set([
            'connecte' => true,
            'user_id' => $id,
            'user_email' => $email,
            'user_nom' => $nom,
            'user_role' => 'utilisateur',
        ]);

        return $this->response->setJSON([
            'message' => 'Compte créé avec succès.',
            'redirect' => site_url('compte'),
            'utilisateur' => [
                'id' => $id,
                'nom' => $nom,
                'email' => $email,
                'role' => 'utilisateur',
            ],
        ]);
    }

    public function afficherMotDePasseOublie(): string
    {
        return $this->page('auth/mot_de_passe_oublie', 'Mot de passe oublié');
    }

    /** Page ouverte depuis le lien de réinitialisation reçu par e-mail. */
    public function afficherReinitialisationMotDePasse(string $token): string
    {
        return $this->page('auth/reinitialiser_mot_de_passe', 'Nouveau mot de passe', null, ['token' => $token]);
    }

    // Valide les données envoyées, vérifie le compte puis ouvre la session.
    public function traiterConnexion()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON(['message' => 'Email ou mot de passe invalide.']);
        }

        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');
        $utilisateur = $this->authentifier($email, $password);

        if ($utilisateur === null) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON(['message' => 'Email ou mot de passe incorrect.']);
        }

        // Nouvel identifiant de session à la connexion (évite la fixation de session)
        session()->regenerate(true);
        session()->set([
            'connecte' => true,
            'user_id' => (int) $utilisateur['id_utilisateur'],
            'user_email' => $utilisateur['mail'],
            'user_nom' => $utilisateur['nom'],
            'user_role' => $utilisateur['niv_autor'],
        ]);

        return $this->response->setJSON([
            'message' => 'Connexion réussie.',
            'utilisateur' => [
                'id' => (int) $utilisateur['id_utilisateur'],
                'nom' => $utilisateur['nom'],
                'email' => $utilisateur['mail'],
                'role' => $utilisateur['niv_autor'],
            ],
        ]);
    }

    // Recherche un utilisateur actif dont le mot de passe correspond.
    public function authentifier(string $email, string $password): ?array
    {
        $utilisateurs = (new UtilisateurModele())->recupererSelon(['mail' => $email]);
        $utilisateur = $utilisateurs[0] ?? null;

        if ($utilisateur === null
            || $utilisateur['statut'] !== 'actif'
            || ! password_verify($password, $utilisateur['hash_mdp'])) {
            return null;
        }

        return $utilisateur;
    }

    // Enregistre une demande de réinitialisation sans révéler si le compte existe.
    public function traiterMotDePasseOublie()
    {
        if (! $this->validate(['email' => 'required|valid_email'])) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON(['message' => "L'email n'est pas valide."]);
        }

        $email = trim((string) $this->request->getPost('email'));
        $utilisateurs = (new UtilisateurModele())->recupererSelon(['mail' => $email]);

        if ($utilisateurs !== []) {
            log_message('info', "Demande de réinitialisation pour : {$email}");
        }

        return $this->response->setJSON([
            'message' => 'Si cet email existe, un lien de réinitialisation a été envoyé.',
        ]);
    }

    // Supprime les données d'authentification de la session courante.
    // Depuis un formulaire du site (champ « retour »), redirige vers cette page ; sinon répond en JSON.
    public function traiterDeconnexion()
    {
        self::fermerSession();

        $retour = retour_valide($this->request->getPost('retour'));

        if ($retour !== null) {
            return redirect()->to(site_url($retour))->with('message', 'Vous êtes déconnecté.');
        }

        return $this->response->setJSON(['message' => 'Vous êtes déconnecté.']);
    }

    // Retire les informations de connexion et change l'identifiant de session.
    public static function fermerSession(): void
    {
        session()->remove(['connecte', 'user_id', 'user_email', 'user_nom', 'user_role']);
        session()->regenerate(true);
    }
}
