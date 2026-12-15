<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAvisEvenement extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_avis_evenement' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'id_utilisateur' => [
                'type' => 'INTEGER',
            ],
            'id_evenement' => [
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

        $this->forge->addPrimaryKey('id_avis_evenement');

        $this->forge->addForeignKey(
            'id_utilisateur',
            'utilisateur',
            'id_utilisateur',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_evenement',
            'evenement',
            'id_evenement',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('avis_evenement');
    }

    public function down()
    {
        $this->forge->dropTable('avis_evenement');
    }
}
