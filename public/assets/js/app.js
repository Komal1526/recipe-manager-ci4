(function () {
    'use strict';

    /* ---------- Image preview + validation ---------- */
    const imageInput   = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');

    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;

            const allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            if (!allowed.includes(file.type)) {
                alert('Invalid image type. Accepted: JPG, PNG, WEBP.');
                this.value = '';
                return;
            }
            if (file.size > 4 * 1024 * 1024) {
                alert('Image exceeds 4 MB limit.');
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = e => {
                imagePreview.src = e.target.result;
                imagePreview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    }

    /* ---------- Ingredients ---------- */
    const addIngredient   = document.getElementById('addIngredient');
    const ingredientsList = document.getElementById('ingredientsList');
    if (addIngredient && ingredientsList) {
        addIngredient.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'dynamic-row ingredient-row';
            row.innerHTML = `
                <div class="dynamic-row__fields">
                    <input type="text" name="ingredient_name[]" class="form-control" placeholder="Ingredient name">
                    <input type="text" name="quantity[]" class="form-control" placeholder="Qty">
                    <input type="text" name="unit[]" class="form-control" placeholder="Unit">
                </div>
                <button type="button" class="dynamic-row__remove remove-row" title="Remove"><i class="bi bi-x-lg"></i></button>`;
            ingredientsList.appendChild(row);
        });
    }

    /* ---------- Instructions ---------- */
    const addInstruction   = document.getElementById('addInstruction');
    const instructionsList = document.getElementById('instructionsList');
    if (addInstruction && instructionsList) {
        addInstruction.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'instruction-row';
            row.innerHTML = `
                <span class="step-index"></span>
                <textarea name="instruction[]" class="form-control" rows="2" placeholder="Describe this step…"></textarea>
                <button type="button" class="dynamic-row__remove remove-row" title="Remove"><i class="bi bi-x-lg"></i></button>`;
            instructionsList.appendChild(row);
            renumberSteps();
        });
    }

    /* ---------- Remove row ---------- */
    document.addEventListener('click', e => {
        const btn = e.target.closest('.remove-row');
        if (!btn) return;
        const row = btn.closest('.ingredient-row, .instruction-row');
        if (row) {
            row.remove();
            renumberSteps();
        }
    });

    function renumberSteps() {
        document.querySelectorAll('#instructionsList .step-index').forEach((el, i) => {
            el.textContent = i + 1;
        });
    }
    renumberSteps();

    /* ---------- Submit guard ---------- */
    const form = document.getElementById('recipeForm');
    if (form) {
        form.addEventListener('submit', e => {
            const title = form.querySelector('input[name="title"]');
            if (title && title.value.trim() === '') {
                e.preventDefault();
                alert('Title is required.');
                title.focus();
            }
        });
    }
})();