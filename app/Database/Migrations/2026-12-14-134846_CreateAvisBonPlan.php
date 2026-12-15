<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAvisBonPlan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_avis_bon_plan' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'id_utilisateur' => [
                'type' => 'INTEGER',
            ],
            'id_bon_plan' => [
                'type' => 'INTEGER',
            ],
            'note' => [
                'type' => 'INTEGER',
            ],
            'commentaire' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'date_avis' => [
                'type' => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);

        $this->forge->addPrimaryKey('id_avis_bon_plan');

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

        $this->forge->createTable('avis_bon_plan');
    }

    public function down()
    {
        $this->forge->dropTable('avis_bon_plan');
    }
}
