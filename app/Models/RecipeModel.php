<?php

namespace App\Models;

use CodeIgniter\Model;

class RecipeModel extends Model
{
    protected $table            = 'recipes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'title', 'description', 'image', 'cuisine', 'category_id',
        'preparation_time', 'cooking_time', 'servings',
    ];

    protected $validationRules = [
        'title'            => 'required|max_length[200]',
        'category_id'      => 'permit_empty|is_not_unique[categories.id]',
        'preparation_time' => 'permit_empty|is_natural',
        'cooking_time'     => 'permit_empty|is_natural',
        'servings'         => 'permit_empty|is_natural_no_zero',
    ];

    public function getWithDetails(int $id): ?array
    {
        $recipe = $this->find($id);
        if (! $recipe) {
            return null;
        }
        $recipe['ingredients']  = model(IngredientModel::class)->where('recipe_id', $id)->findAll();
        $recipe['instructions'] = model(InstructionModel::class)
            ->where('recipe_id', $id)
            ->orderBy('step_number', 'ASC')
            ->findAll();
        $recipe['category'] = $recipe['category_id']
            ? model(CategoryModel::class)->find($recipe['category_id'])
            : null;

        return $recipe;
    }
}