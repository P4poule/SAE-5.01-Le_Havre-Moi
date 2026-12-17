<?php

namespace App\Controllers;

use App\Models\UtilisateurModele;
use App\Services\FavorisService;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Espace étudiant : profil, favoris et propositions.
 * Toutes les routes passent par le filtre « connecte » (app/Config/Routes.php).
 */
class Compte extends BaseController
{
    public function index(): string|RedirectResponse
    {
        $utilisateur = $this->utilisateurConnecte();

        if ($utilisateur === null) {
            return $this->sessionPerdue();
        }

        return $this->page('compte/index', 'Mon espace', null, ['utilisateur' => $utilisateur]);
    }

    public function favoris(): string
    {
        $favoris = (new FavorisService())->pourUtilisateur((int) session('user_id'));

        return $this->page('compte/favoris', 'Mes favoris', null, ['favoris' => $favoris]);
    }

    public function propositions(): string
    {
        return $this->page('compte/propositions', 'Mes propositions');
    }

    // Met à jour le nom d'utilisateur et l'adresse e-mail.
    public function modifierProfil(): RedirectResponse
    {
        $utilisateur = $this->utilisateurConnecte();

        if ($utilisateur === null) {
            return $this->sessionPerdue();
        }

        $id = (int) $utilisateur['id_utilisateur'];
        $rules = [
            'nom'  => [
                'label'  => "Nom d'utilisateur",
                'rules'  => 'required|min_length[2]|max_length[100]',
                'errors' => [
                    'required'   => "Le nom d'utilisateur est obligatoire.",
                    'min_length' => "Le nom d'utilisateur doit contenir au moins 2 caractères.",
                    'max_length' => "Le nom d'utilisateur ne doit pas dépasser 100 caractères.",
                ],
            ],
            'mail' => [
                'label'  => 'Adresse e-mail',
                'rules'  => "required|valid_email|max_length[255]|is_unique[utilisateur.mail,id_utilisateur,{$id}]",
                'errors' => [
                    'required'    => "L'adresse e-mail est obligatoire.",
                    'valid_email' => "L'adresse e-mail n'est pas valide.",
                    'max_length'  => "L'adresse e-mail est trop longue.",
                    'is_unique'   => 'Cette adresse e-mail est déjà utilisée.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return $this->retourAvecErreurs('profil', $this->validator->getErrors());
        }

        $nom  = trim((string) $this->request->getPost('nom'));
        $mail = trim((string) $this->request->getPost('mail'));

        (new UtilisateurModele())->modifier($id, ['nom' => $nom, 'mail' => $mail]);
        session()->set(['user_nom' => $nom, 'user_email' => $mail]);

        return redirect()->to(site_url('compte'))->with('message', 'Tes informations ont été enregistrées.');
    }

    // Change le mot de passe après vérification du mot de passe actuel.
    public function modifierMotDePasse(): RedirectResponse
    {
        $utilisateur = $this->utilisateurConnecte();

        if ($utilisateur === null) {
            return $this->sessionPerdue();
        }

        $actuel       = (string) $this->request->getPost('mot_de_passe_actuel');
        $nouveau      = (string) $this->request->getPost('mot_de_passe');
        $confirmation = (string) $this->request->getPost('confirmation');
        $erreurs      = [];

        if (! password_verify($actuel, $utilisateur['hash_mdp'])) {
            $erreurs['mot_de_passe_actuel'] = 'Le mot de passe actuel est incorrect.';
        }
        // Même règle que l'inscription : 8 caractères minimum, majuscule et chiffre
        if (mb_strlen($nouveau) < 8
            || ! preg_match('/\p{Lu}/u', $nouveau)
            || ! preg_match('/\p{N}/u', $nouveau)) {
            $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères, une majuscule et un chiffre.';
        }
        if ($confirmation !== $nouveau) {
            $erreurs['confirmation'] = 'Les mots de passe ne correspondent pas.';
        }

        if ($erreurs !== []) {
            return $this->retourAvecErreurs('securite', $erreurs);
        }

        (new UtilisateurModele())->modifier((int) $utilisateur['id_utilisateur'], [
            'hash_mdp' => password_hash($nouveau, PASSWORD_DEFAULT),
        ]);

        return redirect()->to(site_url('compte'))->with('message', 'Ton mot de passe a été modifié.');
    }

    // Supprime définitivement le compte (favoris et avis supprimés en cascade par la base).
    public function supprimer(): RedirectResponse
    {
        $utilisateur = $this->utilisateurConnecte();

        if ($utilisateur === null) {
            return $this->sessionPerdue();
        }

        if (! password_verify((string) $this->request->getPost('mot_de_passe_suppression'), $utilisateur['hash_mdp'])) {
            return $this->retourAvecErreurs('suppression', ['mot_de_passe_suppression' => 'Le mot de passe est incorrect.']);
        }

        (new UtilisateurModele())->supprimer((int) $utilisateur['id_utilisateur']);
        Authentification::fermerSession();

        return redirect()->to(site_url('/'))->with('message', 'Ton compte a bien été supprimé.');
    }

    // Compte de l'utilisateur en session, ou null s'il n'existe plus ou n'est plus actif.
    private function utilisateurConnecte(): ?array
    {
        $utilisateur = (new UtilisateurModele())->recupererParId((int) session('user_id'));

        return ($utilisateur !== null && $utilisateur['statut'] === 'actif') ? $utilisateur : null;
    }

    // Le compte a été supprimé ou suspendu entre-temps : on ferme la session.
    private function sessionPerdue(): RedirectResponse
    {
        Authentification::fermerSession();

        return redirect()->to(site_url('connexion'))->with('message', 'Ta session a expiré, reconnecte-toi.');
    }

    // Revient sur la page du compte avec les erreurs du formulaire concerné.
    // Seul le formulaire profil garde la saisie : les mots de passe ne sont jamais conservés en session.
    private function retourAvecErreurs(string $formulaire, array $erreurs): RedirectResponse
    {
        $redirection = redirect()->to(site_url('compte'));

        if ($formulaire === 'profil') {
            $redirection->withInput();
        }

        return $redirection
            ->with('formulaire', $formulaire)
            ->with('erreurs', $erreurs);
    }
}
