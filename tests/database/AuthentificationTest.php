<?php

namespace Tests\Database;

use App\Database\Seeds\UtilisateurSeeder;
use App\Models\UtilisateurModele;
use CodeIgniter\Config\Services;
use CodeIgniter\Email\Email;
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

    // Vérifie qu'une inscription envoie le lien et laisse le compte en attente.
    public function testInscriptionReussit(): void
    {
        $configuration = config('Email');
        $ancienMotDePasseSmtp = $configuration->SMTPPass;
        $configuration->SMTPPass = 'test-app-password';

        $courriel = $this->createMock(Email::class);
        $courriel->expects($this->once())->method('send')->willReturn(true);
        $corpsCourriel = '';
        $courriel->expects($this->once())
            ->method('setMessage')
            ->willReturnCallback(static function (string $message) use (&$corpsCourriel): void {
                $corpsCourriel = $message;
            });
        Services::injectMock('email', $courriel);

        $reponse = $this->post('/inscription', [
            'pseudo' => 'Paul Nouveau',
            'courriel' => 'paul.nouveau@example.com',
            'mot_de_passe' => 'Motdepasse1!',
            'confirmation' => 'Motdepasse1!',
            'conditions' => 'on',
        ]);

        $configuration->SMTPPass = $ancienMotDePasseSmtp;
        Services::resetSingle('email');

        $reponse->assertStatus(202);
        $reponse->assertSessionMissing('connecte');
        $reponse->assertJSONFragment([
            'message' => 'Compte créé. Vérifie ton adresse e-mail en cliquant sur le lien envoyé.',
        ]);

        $utilisateur = (new UtilisateurModele())->recupererSelon(['mail' => 'paul.nouveau@example.com'])[0];
        $this->assertSame('en_attente', $utilisateur['statut']);
        $this->assertNotNull($utilisateur['token_verification']);
        $this->assertSame(1, preg_match('/auth\/verifier-adresse\/([a-f0-9]{64})/', $corpsCourriel, $correspondance));

        $verification = $this->get('/auth/verifier-adresse/' . $correspondance[1]);
        $verification->assertRedirect();
        $utilisateur = (new UtilisateurModele())->recupererSelon(['mail' => 'paul.nouveau@example.com'])[0];
        $this->assertSame('actif', $utilisateur['statut']);
        $this->assertNull($utilisateur['token_verification']);
    }

    public function testConnexionRefuseUnCompteNonVerifie(): void
    {
        (new UtilisateurModele())->creer([
            'nom' => 'Paul En attente',
            'mail' => 'paul.attente@example.com',
            'hash_mdp' => password_hash('Motdepasse1!', PASSWORD_DEFAULT),
            'niv_autor' => 'utilisateur',
            'statut' => 'en_attente',
            'token_verification' => hash('sha256', 'jeton-de-test'),
            'date_expiration_token' => date('Y-m-d H:i:s', time() + 3600),
            'date_inscription' => date('Y-m-d H:i:s'),
        ]);

        $reponse = $this->post('/auth/connexion', [
            'email' => 'paul.attente@example.com',
            'password' => 'Motdepasse1!',
        ]);

        $reponse->assertStatus(401);
        $reponse->assertSessionMissing('connecte');
    }

    public function testVerificationActiveLeCompteEtConsommeLeJeton(): void
    {
        $token = str_repeat('a', 64);
        $modele = new UtilisateurModele();
        $id = $modele->creer([
            'nom' => 'Paul En attente',
            'mail' => 'paul.verification@example.com',
            'hash_mdp' => password_hash('Motdepasse1!', PASSWORD_DEFAULT),
            'niv_autor' => 'utilisateur',
            'statut' => 'en_attente',
            'token_verification' => hash('sha256', $token),
            'date_expiration_token' => date('Y-m-d H:i:s', time() + 3600),
            'date_inscription' => date('Y-m-d H:i:s'),
        ]);

        $reponse = $this->get('/auth/verifier-adresse/' . $token);

        $reponse->assertRedirect();
        $utilisateur = $modele->recupererParId($id);
        $this->assertSame('actif', $utilisateur['statut']);
        $this->assertNull($utilisateur['token_verification']);
        $this->assertNull($utilisateur['date_expiration_token']);
    }

    public function testVerificationRefuseUnJetonExpire(): void
    {
        $token = str_repeat('b', 64);
        $modele = new UtilisateurModele();
        $id = $modele->creer([
            'nom' => 'Paul Expiré',
            'mail' => 'paul.expire@example.com',
            'hash_mdp' => password_hash('Motdepasse1!', PASSWORD_DEFAULT),
            'niv_autor' => 'utilisateur',
            'statut' => 'en_attente',
            'token_verification' => hash('sha256', $token),
            'date_expiration_token' => date('Y-m-d H:i:s', time() - 3600),
            'date_inscription' => date('Y-m-d H:i:s'),
        ]);

        $reponse = $this->get('/auth/verifier-adresse/' . $token);

        $reponse->assertRedirect();
        $this->assertSame('en_attente', $modele->recupererParId($id)['statut']);
    }

    public function testInscriptionRenvoieUnNouveauLienApresExpiration(): void
    {
        $modele = new UtilisateurModele();
        $id = $modele->creer([
            'nom' => 'Paul En attente',
            'mail' => 'paul.renvoi@example.com',
            'hash_mdp' => password_hash('Motdepasse1!', PASSWORD_DEFAULT),
            'niv_autor' => 'utilisateur',
            'statut' => 'en_attente',
            'token_verification' => hash('sha256', 'ancien-jeton'),
            'date_expiration_token' => date('Y-m-d H:i:s', time() - 3600),
            'date_inscription' => date('Y-m-d H:i:s'),
        ]);

        $configuration = config('Email');
        $ancienMotDePasseSmtp = $configuration->SMTPPass;
        $configuration->SMTPPass = 'test-app-password';

        $courriel = $this->createMock(Email::class);
        $courriel->expects($this->once())->method('send')->willReturn(true);
        Services::injectMock('email', $courriel);

        $reponse = $this->post('/auth/inscription', [
            'pseudo' => 'Paul En attente',
            'courriel' => 'paul.renvoi@example.com',
            'mot_de_passe' => 'Motdepasse1!',
            'confirmation' => 'Motdepasse1!',
            'conditions' => 'on',
        ]);

        $configuration->SMTPPass = $ancienMotDePasseSmtp;
        Services::resetSingle('email');

        $reponse->assertStatus(202);
        $reponse->assertJSONFragment([
            'message' => 'Un nouveau lien de vérification vient de t’être envoyé.',
        ]);
        $utilisateur = $modele->recupererParId($id);
        $this->assertNotSame(hash('sha256', 'ancien-jeton'), $utilisateur['token_verification']);
        $this->assertGreaterThan(time(), strtotime($utilisateur['date_expiration_token']));
    }

    public function testInscriptionSansMotDePasseSmtpNeCreePasDeCompte(): void
    {
        $configuration = config('Email');
        $ancienMotDePasseSmtp = $configuration->SMTPPass;
        $configuration->SMTPPass = '';

        $reponse = $this->post('/auth/inscription', [
            'pseudo' => 'Paul Nouveau',
            'courriel' => 'paul.smtp@example.com',
            'mot_de_passe' => 'Motdepasse1!',
            'confirmation' => 'Motdepasse1!',
            'conditions' => 'on',
        ]);

        $configuration->SMTPPass = $ancienMotDePasseSmtp;

        $reponse->assertStatus(503);
        $this->assertSame([], (new UtilisateurModele())->recupererSelon(['mail' => 'paul.smtp@example.com']));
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
        $configuration = config('Email');
        $ancienMotDePasseSmtp = $configuration->SMTPPass;
        $configuration->SMTPPass = 'test-app-password';

        $courriel = $this->createMock(Email::class);
        $courriel->expects($this->once())->method('send')->willReturn(true);
        Services::injectMock('email', $courriel);

        $reponse = $this->post('/auth/inscription', [
            'pseudo' => 'Paul Nouveau',
            'courriel' => 'paul.court@example.com',
            'mot_de_passe' => 'Passwor1',
            'confirmation' => 'Passwor1',
            'conditions' => 'on',
        ]);

        $configuration->SMTPPass = $ancienMotDePasseSmtp;
        Services::resetSingle('email');

        $reponse->assertStatus(202);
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

    // Vérifie qu'une demande connue crée une empreinte et envoie le lien.
    public function testMotDePasseOublieCompteConnu(): void
    {
        $courriel = $this->createMock(Email::class);
        $courriel->expects($this->once())
            ->method('setMessage')
            ->with($this->stringContains('reinitialiser-mot-de-passe/'));
        $courriel->expects($this->once())->method('send')->willReturn(true);
        Services::injectMock('email', $courriel);

        $reponse = $this->post('/auth/motdepasseoublie', [
            'email' => 'admin@lehavreetmoi.fr',
        ]);

        Services::resetSingle('email');

        $reponse->assertStatus(200);
        $utilisateur = (new UtilisateurModele())->recupererParId(1);
        $this->assertMatchesRegularExpression('/\A[a-f0-9]{64}\z/', $utilisateur['token_reinitialisation']);
        $this->assertGreaterThan(time(), strtotime($utilisateur['date_expiration_reinitialisation']));
    }

    // Vérifie que les règles de mot de passe sont renvoyées sous les champs concernés.
    public function testReinitialisationRefuseMotDePasseInvalide(): void
    {
        $token = bin2hex(random_bytes(32));
        (new UtilisateurModele())->modifier(1, [
            'token_reinitialisation' => hash('sha256', $token),
            'date_expiration_reinitialisation' => date('Y-m-d H:i:s', time() + 3600),
        ]);

        $reponse = $this->post('/auth/reinitialiser-mot-de-passe', [
            'token' => $token,
            'mot_de_passe' => 'abcdefg1',
            'confirmation' => 'autre',
        ]);

        $reponse->assertStatus(422);
        $reponse->assertJSONFragment([
            'errors' => [
                'mot_de_passe' => 'Le mot de passe doit contenir au moins 8 caractères, une majuscule et un chiffre.',
                'confirmation' => 'Les mots de passe ne correspondent pas.',
            ],
        ]);
    }

    // Vérifie qu'un jeton valide remplace le mot de passe et est invalidé.
    public function testReinitialisationReussit(): void
    {
        $token = bin2hex(random_bytes(32));
        (new UtilisateurModele())->modifier(1, [
            'token_reinitialisation' => hash('sha256', $token),
            'date_expiration_reinitialisation' => date('Y-m-d H:i:s', time() + 3600),
        ]);

        $reponse = $this->post('/auth/reinitialiser-mot-de-passe', [
            'token' => $token,
            'mot_de_passe' => 'Nouveau123',
            'confirmation' => 'Nouveau123',
        ]);

        $reponse->assertStatus(200);
        $utilisateur = (new UtilisateurModele())->recupererParId(1);
        $this->assertTrue(password_verify('Nouveau123', $utilisateur['hash_mdp']));
        $this->assertNull($utilisateur['token_reinitialisation']);
        $this->assertNull($utilisateur['date_expiration_reinitialisation']);
    }

    // Vérifie qu'un jeton expiré est distingué d'un lien invalide.
    public function testReinitialisationJetonExpire(): void
    {
        $token = bin2hex(random_bytes(32));
        (new UtilisateurModele())->modifier(1, [
            'token_reinitialisation' => hash('sha256', $token),
            'date_expiration_reinitialisation' => date('Y-m-d H:i:s', time() - 60),
        ]);

        $reponse = $this->post('/auth/reinitialiser-mot-de-passe', [
            'token' => $token,
            'mot_de_passe' => 'Nouveau123',
            'confirmation' => 'Nouveau123',
        ]);

        $reponse->assertStatus(410);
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
