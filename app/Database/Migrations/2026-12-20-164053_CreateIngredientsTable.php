<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateIngredientsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'recipe_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'ingredient_name' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => false],
            'quantity'        => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'unit'            => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('recipe_id');
        $this->forge->addForeignKey('recipe_id', 'recipes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ingredients', true);
    }

    public function down()
    {
        $this->forge->dropTable('ingredients', true);
    }
}