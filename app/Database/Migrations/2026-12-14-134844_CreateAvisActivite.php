<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAvisActivite extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_avis_activite' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'id_utilisateur' => [
                'type' => 'INTEGER',
            ],
            'id_activite' => [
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

        $this->forge->addPrimaryKey('id_avis_activite');

        $this->forge->addForeignKey(
            'id_utilisateur',
            'utilisateur',
            'id_utilisateur',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_activite',
            'activite',
            'id_activite',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('avis_activite');
    }

    public function down()
    {
        $this->forge->dropTable('avis_activite');
    }
}
