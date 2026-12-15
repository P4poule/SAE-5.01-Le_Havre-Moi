<?php

namespace App\Controllers;

use App\Models\UtilisateurModele;

class Auth extends BaseController
{
    public function index(): string
    {
        return view('auth/connexion');
    }

    // ------------------------------------------------------------
    // CONNEXION
    // ------------------------------------------------------------
    public function connexion()
    {
        if ($this->request->is('post')) {
            // ---- VÉRIFICATION DE SAISIE ----
            $rules = [
                'email' => [
                    'rules'  => 'required|valid_email',
                    'errors' => [
                        'required'    => "L'email est obligatoire.",
                        'valid_email' => "L'email n'est pas valide.",
                    ],
                ],
                'password' => [
                    'rules'  => 'required|min_length[6]',
                    'errors' => [
                        'required'   => 'Le mot de passe est obligatoire.',
                        'min_length' => 'Le mot de passe doit contenir au moins 6 caractères.',
                    ],
                ],
            ];

            if (! $this->validate($rules)) {
                return view('auth/connexion', [
                    'validation' => $this->validator,
                    'email'      => $this->request->getPost('email'),
                ]);
            }

            $email    = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            $utilisateurModele = new UtilisateurModele();
            $utilisateurs = $utilisateurModele->recupererSelon(['mail' => $email]);
            $utilisateur = $utilisateurs[0] ?? null;

            if ($utilisateur === null
                || ! password_verify($password, $utilisateur['hash_mdp'])) {
                return redirect()->back()->withInput()
                                 ->with('erreur', 'Email ou mot de passe incorrect.');
            }

            if ($utilisateur['statut'] !== 'actif') {
                return redirect()->back()->withInput()
                                 ->with('erreur', 'Ce compte est suspendu ou banni.');
            }

            session()->set([
                'connecte'   => true,
                'user_email' => $email,
                'user_nom'   => $utilisateur['nom'],
                'user_id'    => $utilisateur['id_utilisateur'],
                'user_role'  => $utilisateur['niv_autor'],
            ]);

            return redirect()->to('/')->with('succes', 'Connexion réussie.');
        }

        return view('auth/connexion');
    }

    // ------------------------------------------------------------
    // MOT DE PASSE OUBLIÉ
    // ------------------------------------------------------------
    public function motdepasseoublie()
    {
        if ($this->request->is('post')) {
            // ---- VÉRIFICATION DE SAISIE ----
            $rules = [
                'email' => [
                    'rules'  => 'required|valid_email',
                    'errors' => [
                        'required'    => "L'email est obligatoire.",
                        'valid_email' => "L'email n'est pas valide.",
                    ],
                ],
            ];

            if (! $this->validate($rules)) {
                return view('auth/motdepasseoublie', [
                    'validation' => $this->validator,
                    'email'      => $this->request->getPost('email'),
                ]);
            }

            $email = $this->request->getPost('email');

            $utilisateurModele = new UtilisateurModele();
            $utilisateurs = $utilisateurModele->recupererSelon(['mail' => $email]);

            if ($utilisateurs !== []) {
                log_message('info', "Demande de réinitialisation pour : {$email}");
            }

            // Message identique que l'email existe ou non (sécurité)
            return redirect()->to('/auth/motdepasseoublie')
                             ->with('succes', 'Si cet email existe, un lien de réinitialisation a été envoyé.');
        }

        return view('auth/motdepasseoublie');
    }

    // ------------------------------------------------------------
    // DÉCONNEXION
    // ------------------------------------------------------------
    public function deconnexion()
    {
        session()->destroy();
        return redirect()->to('/auth/connexion')
                         ->with('succes', 'Vous êtes déconnecté.');
    }
}