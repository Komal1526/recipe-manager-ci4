<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $isEdit = ! empty($recipe); ?>

<header class="page-header">
    <div>
        <p class="eyebrow"><?= $isEdit ? 'Edit' : 'Create' ?></p>
        <h1><?= $isEdit ? 'Edit recipe' : 'New recipe' ?></h1>
        <p class="subtitle mb-0">
            <?= $isEdit ? 'Update details for this recipe.' : 'Fill in the details to add a recipe to your collection.' ?>
        </p>
    </div>
</header>

<?php if (! empty(session()->getFlashdata('errors'))): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-1">
                <?php foreach (session()->getFlashdata('errors') as $e): ?>
                    <li><?= esc($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<form method="post"
      action="<?= $isEdit ? base_url('recipes/' . $recipe['id'] . '/update') : base_url('recipes/create') ?>"
      enctype="multipart/form-data" id="recipeForm" novalidate>
    <?= csrf_field() ?>

    <section class="form-section">
        <div class="form-section__head">
            <h2 class="form-section__title"><i class="bi bi-info-circle"></i> Basic details</h2>
        </div>
        <div class="form-section__body">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label" for="f-title">Title <span class="text-danger">*</span></label>
                    <input id="f-title" type="text" name="title" class="form-control" required maxlength="200"
                           placeholder="e.g. Ledikeni"
                           value="<?= esc(old('title', $recipe['title'] ?? '')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="f-cuisine">Cuisine</label>
                    <input id="f-cuisine" type="text" name="cuisine" class="form-control"
                           placeholder="e.g. Bengali"
                           value="<?= esc(old('cuisine', $recipe['cuisine'] ?? '')) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label" for="f-desc">Description</label>
                    <textarea id="f-desc" name="description" class="form-control" rows="3"
                              placeholder="A short description of the recipe…"><?= esc(old('description', $recipe['description'] ?? '')) ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="f-category">Category</label>
                    <select id="f-category" name="category_id" class="form-select">
                        <option value="">— None —</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= (string) old('category_id', $recipe['category_id'] ?? '') === (string) $c['id'] ? 'selected' : '' ?>>
                                <?= esc($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="f-prep">Prep (min)</label>
                    <input id="f-prep" type="number" min="0" name="preparation_time" class="form-control"
                           value="<?= esc(old('preparation_time', $recipe['preparation_time'] ?? '')) ?>">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="f-cook">Cook (min)</label>
                    <input id="f-cook" type="number" min="0" name="cooking_time" class="form-control"
                           value="<?= esc(old('cooking_time', $recipe['cooking_time'] ?? '')) ?>">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="f-serv">Servings</label>
                    <input id="f-serv" type="number" min="1" name="servings" class="form-control"
                           value="<?= esc(old('servings', $recipe['servings'] ?? '')) ?>">
                </div>
            </div>
        </div>
    </section>

    <section class="form-section">
        <div class="form-section__head">
            <h2 class="form-section__title"><i class="bi bi-image"></i> Recipe image</h2>
        </div>
        <div class="form-section__body">
            <label class="form-label" for="imageInput">Upload image</label>
            <input type="file" name="image" id="imageInput" class="form-control"
                   accept="image/jpeg,image/png,image/webp">
            <p class="text-muted mb-0 mt-2" style="font-size:13px;">
                Accepted formats: JPG, PNG, WEBP · Maximum 4 MB
            </p>
            <img id="imagePreview"
                 src="<?= ! empty($recipe['image']) ? base_url('uploads/recipes/' . esc($recipe['image'])) : '' ?>"
                 class="image-preview <?= empty($recipe['image']) ? 'd-none' : '' ?>"
                 alt="Preview">
        </div>
    </section>

    <section class="form-section">
        <div class="form-section__head">
            <h2 class="form-section__title"><i class="bi bi-basket"></i> Ingredients</h2>
            <button type="button" class="btn btn-secondary btn-sm" id="addIngredient">
                <i class="bi bi-plus-lg"></i> Add ingredient
            </button>
        </div>
        <div class="form-section__body">
            <div id="ingredientsList">
                <?php
                    $ings = $recipe['ingredients'] ?? [];
                    if (empty($ings)) {
                        $ings = [['ingredient_name' => '', 'quantity' => '', 'unit' => '']];
                    }
                    foreach ($ings as $ing):
                ?>
                <div class="dynamic-row ingredient-row">
                    <div class="dynamic-row__fields">
                        <input type="text" name="ingredient_name[]" class="form-control"
                               placeholder="Ingredient name" value="<?= esc($ing['ingredient_name']) ?>">
                        <input type="text" name="quantity[]" class="form-control"
                               placeholder="Qty" value="<?= esc($ing['quantity'] ?? '') ?>">
                        <input type="text" name="unit[]" class="form-control"
                               placeholder="Unit" value="<?= esc($ing['unit'] ?? '') ?>">
                    </div>
                    <button type="button" class="dynamic-row__remove remove-row" title="Remove">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="form-section">
        <div class="form-section__head">
            <h2 class="form-section__title"><i class="bi bi-list-ol"></i> Instructions</h2>
            <button type="button" class="btn btn-secondary btn-sm" id="addInstruction">
                <i class="bi bi-plus-lg"></i> Add step
            </button>
        </div>
        <div class="form-section__body">
            <div id="instructionsList">
                <?php
                    $insList = $recipe['instructions'] ?? [];
                    if (empty($insList)) {
                        $insList = [['instruction_description' => '']];
                    }
                    foreach ($insList as $ins):
                ?>
                <div class="instruction-row">
                    <span class="step-index"></span>
                    <textarea name="instruction[]" class="form-control" rows="2"
                              placeholder="Describe this step…"><?= esc($ins['instruction_description']) ?></textarea>
                    <button type="button" class="dynamic-row__remove remove-row" title="Remove">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <div class="d-flex flex-wrap gap-2 mb-5">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> <?= $isEdit ? 'Save changes' : 'Create recipe' ?>
        </button>
        <a href="<?= base_url('recipes') ?>" class="btn btn-secondary">Cancel</a>
    </div>
</form>

<?= $this->endSection() ?>