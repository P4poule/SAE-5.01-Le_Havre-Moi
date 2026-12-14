<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReponsesEvenement extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_reponse_evenement' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'id_post_evenement' => [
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

        $this->forge->addPrimaryKey('id_reponse_evenement');

        $this->forge->addForeignKey(
            'id_post_evenement',
            'post_evenement',
            'id_post_evenement',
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

        $this->forge->createTable('reponses_evenement');
    }

    public function down()
    {
        $this->forge->dropTable('reponses_evenement');
    }
}
