<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePostActivite extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_post_activite' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'id_activite_concernee' => [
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

        $this->forge->addPrimaryKey('id_post_activite');

        $this->forge->addForeignKey(
            'id_activite_concernee',
            'activite',
            'id_activite',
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

        $this->forge->createTable('post_activite');
    }

    public function down()
    {
        $this->forge->dropTable('post_activite');
    }
}
