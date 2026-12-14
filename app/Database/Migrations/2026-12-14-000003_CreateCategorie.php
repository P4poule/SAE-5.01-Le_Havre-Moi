<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCategorie extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'intitule_categorie' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'icone_categ' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'couleur' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('intitule_categorie');


        $this->forge->createTable('categorie');
    }

    public function down()
    {
        $this->forge->dropTable('categorie');
    }
}
