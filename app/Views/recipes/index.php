<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<header class="page-header">
    <div>
        <p class="eyebrow">Collection</p>
        <h1>Recipes</h1>
        <p class="subtitle mb-0">
            <?= count($recipes) ?> recipe<?= count($recipes) === 1 ? '' : 's' ?> in your collection
        </p>
    </div>
    <a href="<?= base_url('recipes/new') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> New Recipe
    </a>
</header>

<form method="get" action="<?= base_url('recipes') ?>" class="filter-bar">
    <div class="row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label" for="f-search">Search</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input id="f-search" type="text" name="search" class="form-control"
                       placeholder="Title, description or cuisine"
                       value="<?= esc($search ?? '') ?>">
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="f-cat">Category</label>
            <select id="f-cat" name="category" class="form-select">
                <option value="">All categories</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= (string) ($selected ?? '') === (string) $c['id'] ? 'selected' : '' ?>>
                        <?= esc($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-fill" type="submit">Apply</button>
            <a href="<?= base_url('recipes') ?>" class="btn btn-secondary">Reset</a>
        </div>
    </div>
</form>

<?php if (empty($recipes)): ?>
    <div class="empty-state">
        <i class="bi bi-journal-x"></i>
        <h5>No recipes found</h5>
        <p class="mb-3">Try adjusting your search or category filter.</p>
        <a href="<?= base_url('recipes/new') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Create your first recipe
        </a>
    </div>
<?php else: ?>
    <div class="recipe-grid">
        <?php foreach ($recipes as $r): ?>
            <article class="recipe-card">
                <div class="recipe-card__media">
                    <?php if (! empty($r['image'])): ?>
                        <img src="<?= base_url('uploads/recipes/' . esc($r['image'])) ?>"
                             alt="<?= esc($r['title']) ?>" loading="lazy">
                    <?php else: ?>
                        <div class="recipe-card__placeholder">
                            <i class="bi bi-image"></i>
                        </div>
                    <?php endif; ?>
                    <?php if (! empty($r['cuisine'])): ?>
                        <span class="recipe-card__cat"><?= esc($r['cuisine']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="recipe-card__body">
                    <h3 class="recipe-card__title"><?= esc($r['title']) ?></h3>
                    <p class="recipe-card__desc">
                        <?= esc(character_limiter($r['description'] ?? 'No description provided.', 110)) ?>
                    </p>

                    <div class="recipe-meta">
                        <?php $total = (int) ($r['preparation_time'] ?? 0) + (int) ($r['cooking_time'] ?? 0); ?>
                        <?php if ($total > 0): ?>
                            <span class="recipe-meta__item">
                                <i class="bi bi-clock"></i>
                                <strong><?= $total ?> min</strong>
                            </span>
                        <?php endif; ?>
                        <?php if (! empty($r['servings'])): ?>
                            <span class="recipe-meta__item">
                                <i class="bi bi-people"></i>
                                <strong><?= (int) $r['servings'] ?> servings</strong>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="recipe-card__actions">
                        <a href="<?= base_url('recipes/' . $r['id']) ?>" class="btn btn-secondary btn-sm">
                            View
                        </a>
                        <a href="<?= base_url('recipes/' . $r['id'] . '/edit') ?>" class="btn btn-secondary btn-sm btn-icon" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <button type="button" class="btn btn-outline-danger btn-sm btn-icon"
                                title="Delete"
                                data-delete-url="<?= base_url('recipes/' . $r['id'] . '/delete') ?>"
                                data-delete-title="<?= esc($r['title']) ?>">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form id="deleteForm" method="post" class="d-none"><?= csrf_field() ?></form>

<script>
document.querySelectorAll('[data-delete-url]').forEach(btn => {
    btn.addEventListener('click', () => {
        if (confirm('Delete "' + btn.dataset.deleteTitle + '"? This cannot be undone.')) {
            const f = document.getElementById('deleteForm');
            f.action = btn.dataset.deleteUrl;
            f.submit();
        }
    });
});
</script>

<?= $this->endSection() ?>