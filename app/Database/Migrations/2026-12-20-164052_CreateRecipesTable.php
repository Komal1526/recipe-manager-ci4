<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRecipesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'title'            => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => false],
            'description'      => ['type' => 'TEXT', 'null' => true],
            'image'            => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'cuisine'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'category_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'preparation_time' => ['type' => 'INT', 'constraint' => 5, 'null' => true],
            'cooking_time'     => ['type' => 'INT', 'constraint' => 5, 'null' => true],
            'servings'         => ['type' => 'INT', 'constraint' => 5, 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('category_id');
        $this->forge->addKey('title');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('recipes', true);
    }

    public function down()
    {
        $this->forge->dropTable('recipes', true);
    }
}