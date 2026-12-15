<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Ordre important : les tables référencées par des clés étrangères
     * doivent être remplies avant celles qui les référencent.
     * À lancer sur des tables vides : php spark migrate:refresh && php spark db:seed DatabaseSeeder
     */
    public function run()
    {
        $this->call('UtilisateurSeeder');
        $this->call('LieuSeeder');
        $this->call('CategorieSeeder');
        $this->call('TypeEvenementSeeder');
        $this->call('BonPlanSeeder');
        $this->call('ActiviteSeeder');
        $this->call('EvenementSeeder');
        $this->call('ContactSeeder');
        $this->call('ActiviteCategorieSeeder');
        $this->call('EvenementTypeSeeder');
        $this->call('FavoriActiviteSeeder');
        $this->call('FavoriEvenementSeeder');
        $this->call('FavoriBonPlanSeeder');
        $this->call('AvisActiviteSeeder');
        $this->call('AvisEvenementSeeder');
        $this->call('AvisBonPlanSeeder');
        $this->call('SignalementSeeder');
        $this->call('LogModerationSeeder');
        $this->call('PostActiviteSeeder');
        $this->call('PostEvenementSeeder');
        $this->call('PostBonPlanSeeder');
        $this->call('ReponsesActiviteSeeder');
        $this->call('ReponsesEvenementSeeder');
        $this->call('ReponsesBonPlanSeeder');
    }
}
