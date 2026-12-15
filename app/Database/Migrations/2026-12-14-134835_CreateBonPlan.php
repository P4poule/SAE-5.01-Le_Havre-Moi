<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBonPlan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_bon_plan' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'utilisateur_propose' => [
                'type' => 'INTEGER',
                'null' => true,
            ],
            'nom_bon_plan' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'lien' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
                'null' => true,
            ],
            'ancien_prix' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => true,
            ],
            'nouveau_prix' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => true,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'abonnement_duree' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'statut' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'default' => 'en_attente',
            ],
            'date_proposition' => [
                'type' => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
            'motif_refus' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id_bon_plan');

        $this->forge->addForeignKey(
            'utilisateur_propose',
            'utilisateur',
            'id_utilisateur',
            'SET NULL',
            'CASCADE'
        );

        $this->forge->createTable('bon_plan');
    }

    public function down()
    {
        $this->forge->dropTable('bon_plan');
    }
}
