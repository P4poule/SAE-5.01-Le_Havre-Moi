
<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateContact extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_contact' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'id_utilisateur' => [
                'type' => 'INTEGER',
            ],
            'id_admin_reponse' => [
                'type' => 'INTEGER',
                'null' => true,
            ],
            'titre' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'nom' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'message' => [
                'type' => 'TEXT',
            ],
            'date_contact' => [
                'type' => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
            'statut' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'default' => 'en_attente',
            ],
            'date_reponse' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id_contact');

        $this->forge->addForeignKey(
            'id_utilisateur',
            'utilisateur',
            'id_utilisateur',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'id_admin_reponse',
            'utilisateur',
            'id_utilisateur',
            'SET NULL',
            'CASCADE'
        );

        $this->forge->createTable('contact');
    }

    public function down()
    {
        $this->forge->dropTable('contact');
    }
}
