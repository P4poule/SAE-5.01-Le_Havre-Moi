<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFavoriBonPlan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_utilisateur' => [
                'type' => 'INTEGER',
            ],
            'id_bon_plan' => [
                'type' => 'INTEGER',
            ],
        ]);

        $this->forge->addPrimaryKey(['id_utilisateur', 'id_bon_plan']);

        $this->forge->addForeignKey(
            'id_utilisateur',
            'utilisateur',
            'id_utilisateur',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_bon_plan',
            'bon_plan',
            'id_bon_plan',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('favori_bon_plan');
    }

    public function down()
    {
        $this->forge->dropTable('favori_bon_plan');
    }
}
