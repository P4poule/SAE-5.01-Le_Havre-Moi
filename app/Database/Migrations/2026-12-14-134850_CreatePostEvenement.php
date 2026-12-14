<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePostEvenement extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_post_evenement' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'id_evenement_concerne' => [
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

        $this->forge->addPrimaryKey('id_post_evenement');

        $this->forge->addForeignKey(
            'id_evenement_concerne',
            'evenement',
            'id_evenement',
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

        $this->forge->createTable('post_evenement');
    }

    public function down()
    {
        $this->forge->dropTable('post_evenement');
    }
}
