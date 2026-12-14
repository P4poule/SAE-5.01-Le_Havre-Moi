<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateActivite extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_activite' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'id_lieu' => [
                'type' => 'INTEGER',
                'null' => true,
            ],
            'utilisateur_propose' => [
                'type' => 'INTEGER',
                'null' => true,
            ],
            'nom' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'prix' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => true,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'lien' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
                'null' => true,
            ],
            'duree' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'text_horaire' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'date_debut' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'date_fin' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'lien_image' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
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

        $this->forge->addPrimaryKey('id_activite');

        $this->forge->addForeignKey(
            'id_lieu',
            'lieu',
            'id_lieu',
            'SET NULL',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'utilisateur_propose',
            'utilisateur',
            'id_utilisateur',
            'SET NULL',
            'CASCADE'
        );

        $this->forge->createTable('activite');
    }

    public function down()
    {
        $this->forge->dropTable('activite');
    }
}
