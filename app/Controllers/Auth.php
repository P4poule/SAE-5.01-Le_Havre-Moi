<?php

namespace App\Controllers;

use App\Models\UtilisateurModele;

class Auth extends BaseController
{
    // Valide les données envoyées, vérifie le compte puis ouvre la session.
    public function connexion()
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
    public function motdepasseoublie()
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
    public function deconnexion()
    {
        session()->remove(array_keys($_SESSION));
        session()->destroy();
        return $this->response->setJSON(['message' => 'Vous êtes déconnecté.']);
    }
}