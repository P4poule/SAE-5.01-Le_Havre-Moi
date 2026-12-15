<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReponsesBonPlan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_reponse_bon_plan' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'id_post_bon_plan' => [
                'type' => 'INTEGER',
            ],
            'id_utilisateur' => [
                'type' => 'INTEGER',
            ],
            'date_reponse' => [
                'type' => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
            'message' => [
                'type' => 'TEXT',
            ],
        ]);

        $this->forge->addPrimaryKey('id_reponse_bon_plan');

        $this->forge->addForeignKey(
            'id_post_bon_plan',
            'post_bon_plan',
            'id_post_bon_plan',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_utilisateur',
            'utilisateur',
            'id_utilisateur',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('reponses_bon_plan');
    }

    public function down()
    {
        $this->forge->dropTable('reponses_bon_plan');
    }
}
