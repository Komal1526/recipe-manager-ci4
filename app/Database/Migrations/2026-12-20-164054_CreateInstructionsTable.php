<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInstructionsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'recipe_id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'step_number'             => ['type' => 'INT', 'constraint' => 5, 'null' => false],
            'instruction_description' => ['type' => 'TEXT', 'null' => false],
            'created_at'              => ['type' => 'DATETIME', 'null' => true],
            'updated_at'              => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('recipe_id');
        $this->forge->addKey(['recipe_id', 'step_number']);
        $this->forge->addForeignKey('recipe_id', 'recipes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('instructions', true);
    }

    public function down()
    {
        $this->forge->dropTable('instructions', true);
    }
}