<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="pt-3 mb-3">
    <a href="<?= base_url('recipes') ?>" class="btn btn-ghost btn-sm">
        <i class="bi bi-arrow-left"></i> Back to recipes
    </a>
</div>

<div class="detail-shell">
    <div>
        <article class="detail-hero">
            <?php if (! empty($recipe['image'])): ?>
                <div class="detail-hero__media">
                    <img src="<?= base_url('uploads/recipes/' . esc($recipe['image'])) ?>"
                         alt="<?= esc($recipe['title']) ?>">
                </div>
            <?php else: ?>
                <div class="detail-hero__media">
                    <div class="recipe-card__placeholder">
                        <i class="bi bi-image"></i>
                    </div>
                </div>
            <?php endif; ?>

            <div class="detail-hero__body">
                <?php if (! empty($recipe['cuisine'])): ?>
                    <p class="eyebrow"><?= esc($recipe['cuisine']) ?> Cuisine</p>
                <?php endif; ?>
                <h1 class="detail-hero__title"><?= esc($recipe['title']) ?></h1>
                <?php if (! empty($recipe['description'])): ?>
                    <p class="detail-hero__subtitle"><?= nl2br(esc($recipe['description'])) ?></p>
                <?php endif; ?>

                <div class="detail-hero__actions">
                    <a href="<?= base_url('recipes/' . $recipe['id'] . '/edit') ?>" class="btn btn-secondary">
                        <i class="bi bi-pencil"></i> Edit recipe
                    </a>
                    <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#delModal">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </div>
            </div>
        </article>

        <section class="info-panel mt-4">
            <h2 class="info-panel__title">Instructions</h2>
            <?php if (empty($recipe['instructions'])): ?>
                <p class="text-muted mb-0">No instructions provided.</p>
            <?php else: ?>
                <ol class="instruction-list">
                    <?php foreach ($recipe['instructions'] as $ins): ?>
                        <li class="instruction-item"><?= esc($ins['instruction_description']) ?></li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </section>
    </div>

    <aside class="detail-side">
        <section class="info-panel">
            <h2 class="info-panel__title">Overview</h2>
            <dl class="kv-list">
                <?php if (! empty($recipe['category'])): ?>
                    <div class="kv-list__row">
                        <dt class="kv-list__key">Category</dt>
                        <dd class="kv-list__val"><?= esc($recipe['category']['name']) ?></dd>
                    </div>
                <?php endif; ?>
                <?php if (! empty($recipe['cuisine'])): ?>
                    <div class="kv-list__row">
                        <dt class="kv-list__key">Cuisine</dt>
                        <dd class="kv-list__val"><?= esc($recipe['cuisine']) ?></dd>
                    </div>
                <?php endif; ?>
                <?php if (! empty($recipe['preparation_time'])): ?>
                    <div class="kv-list__row">
                        <dt class="kv-list__key">Preparation</dt>
                        <dd class="kv-list__val"><?= (int) $recipe['preparation_time'] ?> min</dd>
                    </div>
                <?php endif; ?>
                <?php if (! empty($recipe['cooking_time'])): ?>
                    <div class="kv-list__row">
                        <dt class="kv-list__key">Cooking</dt>
                        <dd class="kv-list__val"><?= (int) $recipe['cooking_time'] ?> min</dd>
                    </div>
                <?php endif; ?>
                <?php if (! empty($recipe['servings'])): ?>
                    <div class="kv-list__row">
                        <dt class="kv-list__key">Servings</dt>
                        <dd class="kv-list__val"><?= (int) $recipe['servings'] ?></dd>
                    </div>
                <?php endif; ?>
                <?php if (! empty($recipe['created_at'])): ?>
                    <div class="kv-list__row">
                        <dt class="kv-list__key">Added</dt>
                        <dd class="kv-list__val"><?= date('M j, Y', strtotime($recipe['created_at'])) ?></dd>
                    </div>
                <?php endif; ?>
            </dl>
        </section>

        <section class="info-panel">
            <h2 class="info-panel__title">Ingredients</h2>
            <?php if (empty($recipe['ingredients'])): ?>
                <p class="text-muted mb-0">No ingredients listed.</p>
            <?php else: ?>
                <ul class="ingredient-list">
                    <?php foreach ($recipe['ingredients'] as $ing): ?>
                        <li class="ingredient-item">
                            <span class="ingredient-item__name"><?= esc($ing['ingredient_name']) ?></span>
                            <span class="ingredient-item__qty">
                                <?= esc($ing['quantity'] ?? '') ?> <?= esc($ing['unit'] ?? '') ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </aside>
</div>

<div class="modal fade" id="delModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete recipe</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Delete <strong><?= esc($recipe['title']) ?></strong>? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="post" action="<?= base_url('recipes/' . $recipe['id'] . '/delete') ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-danger">Delete recipe</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>