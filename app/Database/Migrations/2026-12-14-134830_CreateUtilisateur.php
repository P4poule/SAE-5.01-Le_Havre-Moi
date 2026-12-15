<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUtilisateur extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_utilisateur' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'nom' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'mail' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'hash_mdp' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'niv_autor' => [
                'type' => 'VARCHAR',
                'default' => 'utilisateur', // peut etre "administrateur"
            ],
            'statut' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'default' => 'actif', //peut prendre "suspendu" ou "banni"
            ],
            'token_verification' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'date_expiration_token' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'date_inscription' => [
                'type' => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);

        $this->forge->addPrimaryKey('id_utilisateur');
        $this->forge->addUniqueKey('mail');


        $this->forge->createTable('utilisateur');
    }

    public function down()
    {
        $this->forge->dropTable('utilisateur');
    }
}
