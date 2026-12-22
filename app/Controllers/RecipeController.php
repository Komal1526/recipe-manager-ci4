<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\IngredientModel;
use App\Models\InstructionModel;
use App\Models\RecipeModel;

class RecipeController extends BaseController
{
    protected RecipeModel   $recipeModel;
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->recipeModel   = new RecipeModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $search   = $this->request->getGet('search');
        $category = $this->request->getGet('category');

        $query = $this->recipeModel;
        if ($search) {
            $query = $query->groupStart()
                           ->like('title', $search)
                           ->orLike('description', $search)
                           ->orLike('cuisine', $search)
                           ->groupEnd();
        }
        if ($category) {
            $query = $query->where('category_id', (int) $category);
        }

        return view('recipes/index', [
            'recipes'    => $query->orderBy('created_at', 'DESC')->findAll(),
            'categories' => $this->categoryModel->orderBy('name')->findAll(),
            'search'     => $search,
            'selected'   => $category,
        ]);
    }

    public function show($id)
    {
        $recipe = $this->recipeModel->getWithDetails((int) $id);
        if (! $recipe) {
            return redirect()->to('/recipes')->with('error', 'Recipe not found');
        }
        return view('recipes/show', ['recipe' => $recipe]);
    }

    public function new()
    {
        return view('recipes/form', [
            'recipe'     => null,
            'categories' => $this->categoryModel->orderBy('name')->findAll(),
        ]);
    }

    public function create()
    {
        $post = $this->request->getPost();

        $rules = [
            'title'       => 'required|max_length[200]',
            'image'       => 'permit_empty|uploaded[image]|max_size[image,4096]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]',
            'category_id' => 'permit_empty|is_not_unique[categories.id]',
            'servings'    => 'permit_empty|is_natural_no_zero',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = $this->handleImageUpload($this->request->getFile('image'));

        $recipeId = $this->recipeModel->insert([
            'title'            => $post['title'],
            'description'      => $post['description'] ?? null,
            'image'            => $imageName,
            'cuisine'          => $post['cuisine'] ?? null,
            'category_id'      => ! empty($post['category_id']) ? (int) $post['category_id'] : null,
            'preparation_time' => ! empty($post['preparation_time']) ? (int) $post['preparation_time'] : null,
            'cooking_time'     => ! empty($post['cooking_time']) ? (int) $post['cooking_time'] : null,
            'servings'         => ! empty($post['servings']) ? (int) $post['servings'] : null,
        ]);

        $this->saveChildren((int) $recipeId, $post);
        return redirect()->to('/recipes/' . $recipeId)->with('success', 'Recipe created!');
    }

    public function edit($id)
    {
        $recipe = $this->recipeModel->getWithDetails((int) $id);
        if (! $recipe) {
            return redirect()->to('/recipes')->with('error', 'Recipe not found');
        }
        return view('recipes/form', [
            'recipe'     => $recipe,
            'categories' => $this->categoryModel->orderBy('name')->findAll(),
        ]);
    }

    public function update($id)
    {
        $recipe = $this->recipeModel->find((int) $id);
        if (! $recipe) {
            return redirect()->to('/recipes')->with('error', 'Recipe not found');
        }

        $post = $this->request->getPost();
        $rules = [
            'title' => 'required|max_length[200]',
            'image' => 'permit_empty|uploaded[image]|max_size[image,4096]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = $recipe['image'];
        $file      = $this->request->getFile('image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            if (! empty($recipe['image'])) {
                $oldPath = FCPATH . 'uploads/recipes/' . basename($recipe['image']);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $imageName = $this->handleImageUpload($file);
        }

        $this->recipeModel->update($id, [
            'title'            => $post['title'],
            'description'      => $post['description'] ?? null,
            'image'            => $imageName,
            'cuisine'          => $post['cuisine'] ?? null,
            'category_id'      => ! empty($post['category_id']) ? (int) $post['category_id'] : null,
            'preparation_time' => ! empty($post['preparation_time']) ? (int) $post['preparation_time'] : null,
            'cooking_time'     => ! empty($post['cooking_time']) ? (int) $post['cooking_time'] : null,
            'servings'         => ! empty($post['servings']) ? (int) $post['servings'] : null,
        ]);

        $this->saveChildren((int) $id, $post, true);
        return redirect()->to('/recipes/' . $id)->with('success', 'Recipe updated!');
    }

    public function delete($id)
    {
        $recipe = $this->recipeModel->find((int) $id);
        if (! $recipe) {
            return redirect()->to('/recipes')->with('error', 'Recipe not found');
        }
        if (! empty($recipe['image'])) {
            $path = FCPATH . 'uploads/recipes/' . basename($recipe['image']);
            if (is_file($path)) {
                @unlink($path);
            }
        }
        $this->recipeModel->delete($id);
        return redirect()->to('/recipes')->with('success', 'Recipe deleted');
    }

    // ---------- Helpers ----------

    private function handleImageUpload($file): ?string
    {
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }
        $newName = $file->getRandomName();
        $file->move(FCPATH . 'uploads/recipes', $newName);
        return $newName;
    }

    private function saveChildren(int $recipeId, array $post, bool $replace = false): void
    {
        $ingModel = new IngredientModel();
        $insModel = new InstructionModel();

        if ($replace) {
            $ingModel->where('recipe_id', $recipeId)->delete();
            $insModel->where('recipe_id', $recipeId)->delete();
        }

        if (! empty($post['ingredient_name']) && is_array($post['ingredient_name'])) {
            $rows = [];
            foreach ($post['ingredient_name'] as $i => $name) {
                if (trim((string) $name) === '') {
                    continue;
                }
                $rows[] = [
                    'recipe_id'       => $recipeId,
                    'ingredient_name' => $name,
                    'quantity'        => $post['quantity'][$i] ?? null,
                    'unit'            => $post['unit'][$i] ?? null,
                ];
            }
            if ($rows) {
                $ingModel->insertBatch($rows);
            }
        }

        if (! empty($post['instruction']) && is_array($post['instruction'])) {
            $rows = [];
            $step = 1;
            foreach ($post['instruction'] as $desc) {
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