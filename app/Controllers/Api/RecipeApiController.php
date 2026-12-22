<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\IngredientModel;
use App\Models\InstructionModel;
use App\Models\RecipeModel;
use CodeIgniter\API\ResponseTrait;

class RecipeApiController extends BaseController
{
    use ResponseTrait;

    /** GET /api/recipes */
    public function index()
    {
        $model    = new RecipeModel();
        $search   = $this->request->getGet('search');
        $category = $this->request->getGet('category');

        if ($search) {
            $model->groupStart()
                  ->like('title', $search)
                  ->orLike('description', $search)
                  ->orLike('cuisine', $search)
                  ->groupEnd();
        }
        if ($category) {
            $model->where('category_id', (int) $category);
        }

        $recipes = $model->orderBy('created_at', 'DESC')->findAll();
        return $this->respond(['status' => 'success', 'data' => $recipes]);
    }

    /** GET /api/recipes/{id} */
    public function show($id = null)
    {
        $recipe = (new RecipeModel())->getWithDetails((int) $id);
        if (! $recipe) {
            return $this->failNotFound('Recipe not found');
        }
        return $this->respond(['status' => 'success', 'data' => $recipe]);
    }

    /** POST /api/recipes */
    public function create()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        if (! $this->validateRecipe($data)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $model    = new RecipeModel();
        $recipeId = $model->insert([
            'title'            => $data['title'],
            'description'      => $data['description'] ?? null,
            'image'            => $data['image'] ?? null,
            'cuisine'          => $data['cuisine'] ?? null,
            'category_id'      => $data['category_id'] ?? null,
            'preparation_time' => $data['preparation_time'] ?? null,
            'cooking_time'     => $data['cooking_time'] ?? null,
            'servings'         => $data['servings'] ?? null,
        ]);

        if (! $recipeId) {
            return $this->fail('Could not create recipe');
        }

        $this->saveChildren((int) $recipeId, $data);
        return $this->respondCreated([
            'status' => 'success',
            'data'   => $model->getWithDetails((int) $recipeId),
        ]);
    }

    /** PUT /api/recipes/{id} */
    public function update($id = null)
    {
        $model  = new RecipeModel();
        $recipe = $model->find((int) $id);
        if (! $recipe) {
            return $this->failNotFound('Recipe not found');
        }

        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();
        if (! $this->validateRecipe($data)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $model->update($id, [
            'title'            => $data['title']            ?? $recipe['title'],
            'description'      => $data['description']      ?? $recipe['description'],
            'image'            => $data['image']            ?? $recipe['image'],
            'cuisine'          => $data['cuisine']          ?? $recipe['cuisine'],
            'category_id'      => $data['category_id']      ?? $recipe['category_id'],
            'preparation_time' => $data['preparation_time'] ?? $recipe['preparation_time'],
            'cooking_time'     => $data['cooking_time']     ?? $recipe['cooking_time'],
            'servings'         => $data['servings']         ?? $recipe['servings'],
        ]);

        $this->saveChildren((int) $id, $data, true);
        return $this->respond([
            'status' => 'success',
            'data'   => $model->getWithDetails((int) $id),
        ]);
    }

    /** DELETE /api/recipes/{id} */
    public function delete($id = null)
    {
        $model  = new RecipeModel();
        $recipe = $model->find((int) $id);
        if (! $recipe) {
            return $this->failNotFound('Recipe not found');
        }

        if (! empty($recipe['image'])) {
            $path = FCPATH . 'uploads/recipes/' . basename($recipe['image']);
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $model->delete($id);
        return $this->respondDeleted([
            'status'  => 'success',
            'message' => 'Recipe deleted',
        ]);
    }

    // ---------- Helpers ----------

    private function validateRecipe(array $data): bool
    {
        $rules = [
            'title'            => 'required|max_length[200]',
            'category_id'      => 'permit_empty|is_not_unique[categories.id]',
            'preparation_time' => 'permit_empty|is_natural',
            'cooking_time'     => 'permit_empty|is_natural',
            'servings'         => 'permit_empty|is_natural_no_zero',
        ];
        return $this->validateData($data, $rules);
    }

    private function saveChildren(int $recipeId, array $data, bool $replace = false): void
    {
        $ingModel = new IngredientModel();
        $insModel = new InstructionModel();

        if ($replace) {
            $ingModel->where('recipe_id', $recipeId)->delete();
            $insModel->where('recipe_id', $recipeId)->delete();
        }

        if (! empty($data['ingredients']) && is_array($data['ingredients'])) {
            $rows = [];
            foreach ($data['ingredients'] as $ing) {
                if (empty($ing['ingredient_name'])) {
                    continue;
                }
                $rows[] = [
                    'recipe_id'       => $recipeId,
                    'ingredient_name' => $ing['ingredient_name'],
                    'quantity'        => $ing['quantity'] ?? null,
                    'unit'            => $ing['unit']     ?? null,
                ];
            }
            if ($rows) {
                $ingModel->insertBatch($rows);
            }
        }

        if (! empty($data['instructions']) && is_array($data['instructions'])) {
            $rows = [];
            $step = 1;
            foreach ($data['instructions'] as $ins) {
                $desc = is_array($ins) ? ($ins['instruction_description'] ?? '') : $ins;
                if (trim((string) $desc) === '') {
                    continue;
                }
                $rows[] = [
                    'recipe_id'               => $recipeId,
                    'step_number'             => $step++,
                    'instruction_description' => $desc,
                ];
            }
            if ($rows) {
                $insModel->insertBatch($rows);
            }
        }
    }
}