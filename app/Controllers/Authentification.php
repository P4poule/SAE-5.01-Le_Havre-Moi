<?php

namespace App\Controllers;

use App\Models\UtilisateurModele;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Gestion des pages et des actions d'authentification.
 */
class Authentification extends BaseController
{
    private const VERIFICATION_TOKEN_TTL = 86400;
    private const VERIFICATION_RESEND_COOLDOWN = 60;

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
        $modele = new UtilisateurModele();
        $compteEnAttente = null;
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
        } else {
            $utilisateurs = $modele->recupererSelon(['mail' => $email]);
            if ($utilisateurs !== []) {
                if ($utilisateurs[0]['statut'] === 'en_attente') {
                    $compteEnAttente = $utilisateurs[0];
                } else {
                    $erreurs['courriel'] = 'Cette adresse e-mail est déjà utilisée.';
                }
            }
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

        if ($compteEnAttente !== null) {
            $expirationActuelle = strtotime((string) $compteEnAttente['date_expiration_token']);
            $dernierEnvoi = $expirationActuelle === false
                ? false
                : $expirationActuelle - self::VERIFICATION_TOKEN_TTL;

            if ($dernierEnvoi !== false && time() - $dernierEnvoi < self::VERIFICATION_RESEND_COOLDOWN) {
                return $this->response
                    ->setStatusCode(202)
                    ->setJSON(['message' => 'Un lien de vérification a déjà été envoyé. Vérifie ta boîte e-mail.']);
            }
        }

        if (! $this->courrielEstConfigure()) {
            log_message('error', 'SMTP is not configured for email verification.');

            return $this->response
                ->setStatusCode(503)
                ->setJSON(['message' => "L'envoi des courriels n'est pas configuré pour le moment."]);
        }

        if ($compteEnAttente !== null) {
            return $this->renvoyerLienVerification($modele, $compteEnAttente);
        }

        $token = bin2hex(random_bytes(32));
        $id = $modele->creer([
            'nom' => $nom,
            'mail' => $email,
            'hash_mdp' => password_hash($password, PASSWORD_DEFAULT),
            'niv_autor' => 'utilisateur',
            'statut' => 'en_attente',
            'token_verification' => hash('sha256', $token),
            'date_expiration_token' => date('Y-m-d H:i:s', time() + self::VERIFICATION_TOKEN_TTL),
            'date_inscription' => date('Y-m-d H:i:s'),
        ]);

        if (! is_int($id) || $id < 1) {
            return $this->response
                ->setStatusCode(500)
                ->setJSON(['message' => "Impossible de créer le compte pour le moment."]);
        }

        if (! $this->envoyerCourrielVerification($email, $nom, $token)) {
            if (! $modele->supprimer($id)) {
                log_message('error', 'Unable to remove an unverified account after email delivery failed.');
            }

            log_message('error', 'Unable to send email verification message.');

            return $this->response
                ->setStatusCode(503)
                ->setJSON(['message' => "Le courriel de vérification n'a pas pu être envoyé. Réessaie plus tard."]);
        }

        return $this->response
            ->setStatusCode(202)
            ->setJSON(['message' => 'Compte créé. Vérifie ton adresse e-mail en cliquant sur le lien envoyé.']);
    }

    public function verifierAdresseEmail(string $token): RedirectResponse
    {
        $redirection = redirect()->to(site_url('connexion'));

        if (preg_match('/\A[a-f0-9]{64}\z/i', $token) !== 1) {
            return $redirection->with('message', 'Ce lien de vérification est invalide ou expiré.');
        }

        $modele = new UtilisateurModele();
        $utilisateurs = $modele->recupererSelon([
            'token_verification' => hash('sha256', $token),
            'statut' => 'en_attente',
        ]);
        $utilisateur = $utilisateurs[0] ?? null;

        if ($utilisateur === null) {
            return $redirection->with('message', 'Ce lien de vérification est invalide ou expiré.');
        }

        $expiration = strtotime((string) $utilisateur['date_expiration_token']);
        if ($expiration === false || $expiration <= time()) {
            return $redirection->with('message', 'Ce lien a expiré. Réinscris-toi avec la même adresse pour recevoir un nouveau lien.');
        }

        if (! $modele->modifier((int) $utilisateur['id_utilisateur'], [
            'statut' => 'actif',
            'token_verification' => null,
            'date_expiration_token' => null,
        ])) {
            log_message('error', 'Unable to activate a verified user account.');

            return $redirection->with('message', "La vérification n'a pas pu être enregistrée. Réessaie plus tard.");
        }

        return $redirection->with('message', 'Adresse e-mail vérifiée. Tu peux maintenant te connecter.');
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

    private function courrielEstConfigure(): bool
    {
        $configuration = config('Email');

        return $configuration->protocol === 'smtp'
            && $configuration->SMTPHost !== ''
            && $configuration->SMTPPort > 0
            && $configuration->fromEmail !== ''
            && $configuration->SMTPUser !== ''
            && trim($configuration->SMTPPass) !== '';
    }

    private function envoyerCourrielVerification(string $email, string $nom, string $token): bool
    {
        $configuration = config('Email');
        $courriel = service('email');
        $lien = site_url('auth/verifier-adresse/' . $token);

        $courriel->setFrom($configuration->fromEmail, $configuration->fromName);
        $courriel->setTo($email);
        $courriel->setSubject('Vérifie ton adresse e-mail - Le Havre & Moi');
        $courriel->setMessage(
            "Bonjour {$nom},\n\n"
            . "Pour vérifier ton adresse e-mail et activer ton compte, ouvre ce lien :\n"
            . "{$lien}\n\n"
            . "Ce lien est valable 24 heures. Si tu n'es pas à l'origine de cette inscription, ignore ce message."
        );

        return $courriel->send();
    }

    private function renvoyerLienVerification(UtilisateurModele $modele, array $utilisateur)
    {
        $id = (int) $utilisateur['id_utilisateur'];
        $ancienJeton = $utilisateur['token_verification'];
        $ancienneExpiration = $utilisateur['date_expiration_token'];
        $token = bin2hex(random_bytes(32));

        if (! $modele->modifier($id, [
            'token_verification' => hash('sha256', $token),
            'date_expiration_token' => date('Y-m-d H:i:s', time() + self::VERIFICATION_TOKEN_TTL),
        ])) {
            log_message('error', 'Unable to update an email verification token.');

            return $this->response
                ->setStatusCode(500)
                ->setJSON(['message' => 'Impossible de générer un nouveau lien de vérification.']);
        }

        if (! $this->envoyerCourrielVerification($utilisateur['mail'], $utilisateur['nom'], $token)) {
            if (! $modele->modifier($id, [
                'token_verification' => $ancienJeton,
                'date_expiration_token' => $ancienneExpiration,
            ])) {
                log_message('error', 'Unable to restore an email verification token after delivery failed.');
            }
            log_message('error', 'Unable to resend email verification message.');

            return $this->response
                ->setStatusCode(503)
                ->setJSON(['message' => "Le courriel de vérification n'a pas pu être envoyé. Réessaie plus tard."]);
        }

        return $this->response
            ->setStatusCode(202)
            ->setJSON(['message' => 'Un nouveau lien de vérification vient de t’être envoyé.']);
    }

    // Enregistre une demande de réinitialisation sans révéler si le compte existe.
    public function traiterMotDePasseOublie()
    {
        if (! $this->validate(['email' => 'required|valid_email'])) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'message' => "L'email n'est pas valide.",
                    'errors' => ['email' => "L'adresse e-mail n'est pas valide."],
                ]);
        }

        $email = trim((string) $this->request->getPost('email'));
        $modele = new UtilisateurModele();
        $utilisateurs = $modele->recupererSelon(['mail' => $email]);

        if ($utilisateurs !== []) {
            $utilisateur = $utilisateurs[0];
            $ancienJeton = $utilisateur['token_reinitialisation'] ?? null;
            $ancienneExpiration = $utilisateur['date_expiration_reinitialisation'] ?? null;
            $token = bin2hex(random_bytes(32));

            if (! $modele->modifier((int) $utilisateur['id_utilisateur'], [
                'token_reinitialisation' => hash('sha256', $token),
                'date_expiration_reinitialisation' => date('Y-m-d H:i:s', time() + 3600),
            ])) {
                log_message('error', "Impossible d'enregistrer le jeton de réinitialisation pour : {$email}");
            } else {
                $configuration = config('Email');
                $courriel = service('email');
                $lien = site_url('reinitialiser-mot-de-passe/' . $token);

                $courriel->setFrom($configuration->fromEmail ?: 'noreply@lehavre-moi.fr', $configuration->fromName ?: 'Le Havre & Moi');
                $courriel->setTo($email);
                $courriel->setSubject('Réinitialisation de ton mot de passe - Le Havre & Moi');
                $courriel->setMessage(
                    "Bonjour,\n\n"
                    . "Pour réinitialiser ton mot de passe, ouvre ce lien :\n"
                    . "{$lien}\n\n"
                    . "Ce lien est valable 1 heure. Si tu n'es pas à l'origine de cette demande, ignore ce message."
                );

                if (! $courriel->send()) {
                    if (! $modele->modifier((int) $utilisateur['id_utilisateur'], [
                        'token_reinitialisation' => $ancienJeton,
                        'date_expiration_reinitialisation' => $ancienneExpiration,
                    ])) {
                        log_message('error', "Impossible de restaurer le jeton de réinitialisation pour : {$email}");
                    }
                    log_message('error', "Impossible d'envoyer le mail de réinitialisation pour : {$email}");
                }
            }
        }

        return $this->response->setJSON([
            'message' => 'Si cet email existe, un lien de réinitialisation a été envoyé.',
        ]);
    }

    // Vérifie le jeton puis remplace le mot de passe et invalide le jeton.
    public function traiterReinitialisationMotDePasse()
    {
        $token = (string) $this->request->getPost('token');

        if (preg_match('/\A[a-f0-9]{64}\z/', $token) !== 1) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON(['message' => 'Ce lien de réinitialisation est invalide.']);
        }

        $modele = new UtilisateurModele();
        $utilisateurs = $modele->recupererSelon([
            'token_reinitialisation' => hash('sha256', $token),
        ]);
        $utilisateur = $utilisateurs[0] ?? null;

        if ($utilisateur === null) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON(['message' => 'Ce lien de réinitialisation est invalide.']);
        }

        $expiration = strtotime((string) $utilisateur['date_expiration_reinitialisation']);
        if ($expiration === false || $expiration <= time()) {
            return $this->response
                ->setStatusCode(410)
                ->setJSON(['message' => 'Ce lien de réinitialisation a expiré.']);
        }

        $motDePasse = (string) $this->request->getPost('mot_de_passe');
        $confirmation = (string) $this->request->getPost('confirmation');
        $erreurs = [];

        if (mb_strlen($motDePasse) < 8
            || ! preg_match('/\p{Lu}/u', $motDePasse)
            || ! preg_match('/\p{N}/u', $motDePasse)) {
            $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères, une majuscule et un chiffre.';
        }
        if ($confirmation !== $motDePasse) {
            $erreurs['confirmation'] = 'Les mots de passe ne correspondent pas.';
        }

        if ($erreurs !== []) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON(['errors' => $erreurs]);
        }

        if (! $modele->modifier((int) $utilisateur['id_utilisateur'], [
            'hash_mdp' => password_hash($motDePasse, PASSWORD_DEFAULT),
            'token_reinitialisation' => null,
            'date_expiration_reinitialisation' => null,
        ])) {
            return $this->response
                ->setStatusCode(500)
                ->setJSON(['message' => 'Impossible de réinitialiser le mot de passe.']);
        }

        return $this->response->setJSON(['message' => 'Ton mot de passe a été réinitialisé.']);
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
