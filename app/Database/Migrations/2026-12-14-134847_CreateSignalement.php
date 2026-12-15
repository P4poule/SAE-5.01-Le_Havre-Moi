<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSignalement extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_signalement' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'id_utilisateur' => [
                'type' => 'INTEGER',
            ],
            'id_utilisateur_signale' => [
                'type' => 'INTEGER',
            ],
            'type_contenu' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
            ],
            'id_contenu' => [
                'type' => 'INTEGER',
            ],
            'motif' => [
                'type' => 'TEXT',
            ],
            'date_signalement' => [
                'type' => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
            'est_traite' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],
        ]);

        $this->forge->addPrimaryKey('id_signalement');

        $this->forge->addForeignKey(
            'id_utilisateur',
            'utilisateur',
            'id_utilisateur',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_utilisateur_signale',
            'utilisateur',
            'id_utilisateur',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('signalement');
    }

    public function down()
    {
        $this->forge->dropTable('signalement');
    }
}
