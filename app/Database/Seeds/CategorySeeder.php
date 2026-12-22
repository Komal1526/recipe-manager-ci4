<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $now  = date('Y-m-d H:i:s');
        $data = [
            ['name' => 'Desserts',    'description' => 'Sweet dishes and desserts', 'created_at' => $now],
            ['name' => 'Main Course', 'description' => 'Primary dishes',           'created_at' => $now],
            ['name' => 'Appetizers',  'description' => 'Starters and snacks',      'created_at' => $now],
            ['name' => 'Beverages',   'description' => 'Drinks and beverages',     'created_at' => $now],
        ];
        $this->db->table('categories')->insertBatch($data);
    }
}