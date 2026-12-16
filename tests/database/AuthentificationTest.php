<?php

namespace Tests\Database;

use App\Database\Seeds\UtilisateurSeeder;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class AuthentificationTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh = true;
    protected $seed = UtilisateurSeeder::class;

    // Vérifie qu'un compte actif peut ouvrir une session.
    public function testConnexionReussit(): void
    {
        $reponse = $this->post('/auth/connexion', [
            'email' => 'admin@lehavreetmoi.fr',
            'password' => 'password123',
        ]);

        $reponse->assertStatus(200);
        $reponse->assertSessionHas('connecte', true);
        $reponse->assertSessionHas('user_role', 'administrateur');
        $reponse->assertJSONFragment(['message' => 'Connexion réussie.']);
    }

    // Vérifie qu'un mot de passe incorrect est refusé.
    public function testMotDePasseIncorrect(): void
    {
        $reponse = $this->post('/auth/connexion', [
            'email' => 'admin@lehavreetmoi.fr',
            'password' => 'mot-de-passe-invalide',
        ]);

        $reponse->assertStatus(401);
        $reponse->assertSessionMissing('connecte');
    }

    // Vérifie qu'un compte suspendu ne peut pas se connecter.
    public function testCompteSuspendu(): void
    {
        $reponse = $this->post('/auth/connexion', [
            'email' => 'hugo@example.com',
            'password' => 'password123',
        ]);

        $reponse->assertStatus(401);
        $reponse->assertSessionMissing('connecte');
    }

    // Vérifie qu'une adresse email invalide est rejetée.
    public function testAdresseInvalide(): void
    {
        $reponse = $this->post('/auth/connexion', [
            'email' => 'adresse-invalide',
            'password' => 'password123',
        ]);

        $reponse->assertStatus(422);
        $reponse->assertSessionMissing('connecte');
    }

    // Vérifie qu'une inscription valide crée un utilisateur actif et ouvre sa session.
    public function testInscriptionReussit(): void
    {
        $reponse = $this->post('/inscription', [
            'pseudo' => 'Paul Nouveau',
            'courriel' => 'paul.nouveau@example.com',
            'mot_de_passe' => 'Motdepasse1!',
            'confirmation' => 'Motdepasse1!',
            'conditions' => 'on',
        ]);

        $reponse->assertStatus(200);
        $reponse->assertSessionHas('connecte', true);
        $reponse->assertSessionHas('user_role', 'utilisateur');
        $reponse->assertJSONFragment(['message' => 'Compte créé avec succès.']);
    }

    // Vérifie qu'une adresse déjà présente en base est refusée.
    public function testInscriptionAdresseExistante(): void
    {
        $reponse = $this->post('/auth/inscription', [
            'pseudo' => 'Camille Bis',
            'courriel' => 'camille@example.com',
            'mot_de_passe' => 'Motdepasse1!',
            'confirmation' => 'Motdepasse1!',
            'conditions' => 'on',
        ]);

        $reponse->assertStatus(422);
        $reponse->assertSessionMissing('connecte');
        $reponse->assertJSONFragment([
            'errors' => ['courriel' => 'Cette adresse e-mail est déjà utilisée.'],
        ]);
    }

    // Vérifie qu'un mot de passe de moins de 8 caractères est refusé.
    public function testInscriptionRefuseUnMotDePasseDeSeptCaracteres(): void
    {
        $reponse = $this->post('/auth/inscription', [
            'pseudo' => 'Paul Nouveau',
            'courriel' => 'paul.faible@example.com',
            'mot_de_passe' => 'Passwo1',
            'confirmation' => 'Passwo1',
            'conditions' => 'on',
        ]);

        $reponse->assertStatus(422);
        $reponse->assertSessionMissing('connecte');
    }

    // Vérifie qu'un mot de passe de 8 caractères sans caractère spécial est accepté.
    public function testInscriptionAccepteUnMotDePasseDeHuitCaracteresSansCaractereSpecial(): void
    {
        $reponse = $this->post('/auth/inscription', [
            'pseudo' => 'Paul Nouveau',
            'courriel' => 'paul.court@example.com',
            'mot_de_passe' => 'Passwor1',
            'confirmation' => 'Passwor1',
            'conditions' => 'on',
        ]);

        $reponse->assertStatus(200);
        $reponse->assertSessionHas('connecte', true);
    }

    // Vérifie que la demande reste identique pour un compte inconnu.
    public function testMotDePasseOublieCompteInconnu(): void
    {
        $reponse = $this->post('/auth/motdepasseoublie', [
            'email' => 'inconnu@example.com',
        ]);

        $reponse->assertStatus(200);
        $reponse->assertJSONFragment([
            'message' => 'Si cet email existe, un lien de réinitialisation a été envoyé.',
        ]);
    }

    // Vérifie que la déconnexion supprime la session.
    public function testDeconnexion(): void
    {
        $reponse = $this
            ->withSession([
                'connecte' => true,
                'user_id' => 1,
                'user_email' => 'admin@lehavreetmoi.fr',
            ])
            ->post('/auth/deconnexion');

        $reponse->assertStatus(200);
        $this->assertNull(session()->get('connecte'));
    }
}
