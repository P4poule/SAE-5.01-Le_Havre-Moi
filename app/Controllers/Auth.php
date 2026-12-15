<?php

namespace App\Controllers;

class Auth extends BaseController
{
    /**
     * Utilisateurs codés en dur (sans BDD)
     * ⚠️ Mots de passe en clair = TEST UNIQUEMENT
     */
    private array $utilisateurs = [
        'admin@test.com' => [
            'nom'          => 'Admin',
            'mot_de_passe' => 'admin123',
        ],
        'user@test.com' => [
            'nom'          => 'Utilisateur',
            'mot_de_passe' => 'util123',
        ],
    ];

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

            if (! isset($this->utilisateurs[$email])
                || $this->utilisateurs[$email]['mot_de_passe'] !== $password) {
                return redirect()->back()->withInput()
                                 ->with('erreur', 'Email ou mot de passe incorrect.');
            }

            session()->set([
                'connecte'   => true,
                'user_email' => $email,
                'user_nom'   => $this->utilisateurs[$email]['nom'],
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

            // Sans BDD on ne peut pas réinitialiser.
            // On simule l'envoi (log) pour montrer le comportement.
            if (isset($this->utilisateurs[$email])) {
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