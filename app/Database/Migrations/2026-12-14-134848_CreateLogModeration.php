<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLogModeration extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_moderation' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'id_utilisateur' => [
                'type' => 'INTEGER',
            ],
            'id_utilisateur_mod' => [
                'type' => 'INTEGER',
                'null' => true,
            ],
            'date_debut' => [
                'type' => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
            'duree' => [
                'type' => 'INTEGER',
                'null' => true,
            ],
            'mesure' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
        ]);

        $this->forge->addPrimaryKey('id_moderation');

        $this->forge->addForeignKey(
            'id_utilisateur',
            'utilisateur',
            'id_utilisateur',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_utilisateur_mod',
            'utilisateur',
            'id_utilisateur',
            'SET NULL',
            'CASCADE'
        );

        $this->forge->createTable('log_moderation');
    }

    public function down()
    {
        $this->forge->dropTable('log_moderation');
    }
}
