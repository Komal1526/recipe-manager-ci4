<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RecipeSeeder extends Seeder
{
    public function run()
    {
        $now      = date('Y-m-d H:i:s');
        $recipeId = $this->db->table('recipes')->insert([
            'title'            => 'Ledikeni',
            'description'      => 'A traditional Bengali sweet, Ledikeni is a juicy, spongy, and utterly delicious dessert made from paneer (chhena) and semolina, soaked in sugar syrup.',
            'image'            => null,
            'cuisine'          => 'Bengali',
            'category_id'      => 1,
            'preparation_time' => 20,
            'cooking_time'     => 30,
            'servings'         => 4,
            'created_at'       => $now,
        ])->insertID();

        $ingredients = [
            ['recipe_id' => $recipeId, 'ingredient_name' => 'Chhena (paneer)',   'quantity' => '250',  'unit' => 'g',    'created_at' => $now],
            ['recipe_id' => $recipeId, 'ingredient_name' => 'Semolina (sooji)',  'quantity' => '2',    'unit' => 'tbsp', 'created_at' => $now],
            ['recipe_id' => $recipeId, 'ingredient_name' => 'Sugar',             'quantity' => '1.5',  'unit' => 'cup',  'created_at' => $now],
            ['recipe_id' => $recipeId, 'ingredient_name' => 'Water',             'quantity' => '1.5',  'unit' => 'cup',  'created_at' => $now],
            ['recipe_id' => $recipeId, 'ingredient_name' => 'Cardamom powder',   'quantity' => '1/4',  'unit' => 'tsp',  'created_at' => $now],
        ];
        $this->db->table('ingredients')->insertBatch($ingredients);

        $instructions = [
            ['recipe_id' => $recipeId, 'step_number' => 1, 'instruction_description' => 'Knead the chhena well until smooth and soft.',                                       'created_at' => $now],
            ['recipe_id' => $recipeId, 'step_number' => 2, 'instruction_description' => 'Add semolina and mix thoroughly to form a dough.',                                      'created_at' => $now],
            ['recipe_id' => $recipeId, 'step_number' => 3, 'instruction_description' => 'Shape into oval or round balls and set aside.',                                        'created_at' => $now],
            ['recipe_id' => $recipeId, 'step_number' => 4, 'instruction_description' => 'Prepare sugar syrup by boiling sugar and water until slightly thick.',                    'created_at' => $now],
            ['recipe_id' => $recipeId, 'step_number' => 5, 'instruction_description' => 'Gently drop the balls into the syrup and cook for 15-20 minutes.',                      'created_at' => $now],
            ['recipe_id' => $recipeId, 'step_number' => 6, 'instruction_description' => 'Let them soak for 30 minutes before serving.',                                         'created_at' => $now],
        ];
        $this->db->table('instructions')->insertBatch($instructions);
    }
}