<?php

namespace Tests\Database;

use App\Database\Seeds\DatabaseSeeder;
use App\Models\ActiviteModele;
use App\Models\ActiviteCategorieModele;
use App\Models\AvisActiviteModele;
use App\Models\AvisBonPlanModele;
use App\Models\AvisEvenementModele;
use App\Models\BonPlanModele;
use App\Models\CategorieModele;
use App\Models\ContactModele;
use App\Models\EvenementModele;
use App\Models\EvenementTypeModele;
use App\Models\FavoriActiviteModele;
use App\Models\FavoriBonPlanModele;
use App\Models\FavoriEvenementModele;
use App\Models\LieuModele;
use App\Models\LogModerationModele;
use App\Models\PostActiviteModele;
use App\Models\PostBonPlanModele;
use App\Models\PostEvenementModele;
use App\Models\ReponseActiviteModele;
use App\Models\ReponseBonPlanModele;
use App\Models\ReponseEvenementModele;
use App\Models\SignalementModele;
use App\Models\TypeEvenementModele;
use App\Models\UtilisateurModele;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class ModeleSeederTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $namespace = 'App';
    protected $refresh = true;
    protected $seed = DatabaseSeeder::class;

    public function testDatabaseSeederRemplitLesTablesPrincipales(): void
    {
        $tablesAttendues = [
            'utilisateur',
            'lieu',
            'categorie',
            'type_evenement',
            'bon_plan',
            'activite',
            'evenement',
            'contact',
            'activite_categorie',
            'evenement_type',
            'favori_activite',
            'favori_evenement',
            'favori_bon_plan',
            'avis_activite',
            'avis_evenement',
            'avis_bon_plan',
            'signalement',
            'log_moderation',
            'post_activite',
            'post_evenement',
            'post_bon_plan',
            'reponses_activite',
            'reponses_evenement',
            'reponses_bon_plan',
        ];

        foreach ($tablesAttendues as $table) {
            $nombre = $this->db->table($table)->countAllResults();

            $this->assertGreaterThan(
                0,
                $nombre,
                sprintf('La seed "%s" doit insérer au moins une ligne.', $table),
            );
        }
    }

    public function testTousLesModelesModelePeuventLireLaBase(): void
    {
        $modeles = [
            new ActiviteModele(),
            new ActiviteCategorieModele(),
            new AvisActiviteModele(),
            new AvisBonPlanModele(),
            new AvisEvenementModele(),
            new BonPlanModele(),
            new CategorieModele(),
            new ContactModele(),
            new EvenementModele(),
            new EvenementTypeModele(),
            new FavoriActiviteModele(),
            new FavoriBonPlanModele(),
            new FavoriEvenementModele(),
            new LieuModele(),
            new LogModerationModele(),
            new PostActiviteModele(),
            new PostBonPlanModele(),
            new PostEvenementModele(),
            new ReponseActiviteModele(),
            new ReponseBonPlanModele(),
            new ReponseEvenementModele(),
            new SignalementModele(),
            new TypeEvenementModele(),
            new UtilisateurModele(),
        ];

        foreach ($modeles as $modele) {
            $this->assertIsArray(
                $modele->recupererTous(),
                sprintf('Le modèle %s doit pouvoir lire sa table.', $modele::class),
            );
        }
    }

    public function testLeModeleActivitePeutCreerModifierPuisSupprimer(): void
    {
        $modele = new ActiviteModele();

        $id = $modele->creer([
            'nom' => 'Activité test',
            'prix' => 12.5,
            'description' => 'Créée par le test PHPUnit.',
            'statut' => 'en_attente',
        ]);

        $this->assertIsInt($id);
        $this->assertNotFalse($id);

        $this->assertTrue($modele->modifier($id, ['nom' => 'Activité test modifiée']));
        $this->assertSame('Activité test modifiée', $modele->recupererParId($id)['nom']);

        $this->assertTrue($modele->supprimer($id));
        $this->assertNull($modele->recupererParId($id));
    }

    public function testLAdresseDUneActiviteProvientDeSonLieu(): void
    {
        $this->assertSame(
            '2 Boulevard Clemenceau, 76600 Le Havre',
            (new ActiviteModele())->adresse(1),
        );
    }

    public function testLAdresseDUnEvenementProvientDeSonLieu(): void
    {
        $this->assertSame(
            'Espace Oscar Niemeyer, 76600 Le Havre',
            (new EvenementModele())->adresse(1),
        );
    }
}
