<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePostBonPlan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_post_bon_plan' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'id_bon_plan_concerne' => [
                'type' => 'INTEGER',
            ],
            'id_utilisateur_createur' => [
                'type' => 'INTEGER',
            ],
            'date_creation' => [
                'type' => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
            'titre' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'message' => [
                'type' => 'TEXT',
            ],
        ]);

        $this->forge->addPrimaryKey('id_post_bon_plan');

        $this->forge->addForeignKey(
            'id_bon_plan_concerne',
            'bon_plan',
            'id_bon_plan',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_utilisateur_createur',
            'utilisateur',
            'id_utilisateur',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('post_bon_plan');
    }

    public function down()
    {
        $this->forge->dropTable('post_bon_plan');
    }
}
