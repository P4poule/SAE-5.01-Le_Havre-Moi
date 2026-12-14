<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReponsesActivite extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_reponse_activite' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'id_post_activite' => [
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

        $this->forge->addPrimaryKey('id_reponse_activite');

        $this->forge->addForeignKey(
            'id_post_activite',
            'post_activite',
            'id_post_activite',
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

        $this->forge->createTable('reponses_activite');
    }

    public function down()
    {
        $this->forge->dropTable('reponses_activite');
    }
}
