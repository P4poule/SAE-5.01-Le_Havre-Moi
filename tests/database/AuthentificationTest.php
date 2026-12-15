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
