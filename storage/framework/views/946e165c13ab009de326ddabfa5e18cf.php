<?php $__env->startSection('title', isset($product) ? 'Modifier' : 'Publier un produit ou service'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-container" style="max-width:760px;">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fa-solid fa-<?php echo e(isset($product) ? 'pen' : 'plus-circle'); ?>" style="color:#6366f1;"></i>
            <?php echo e(isset($product) ? 'Modifier' : 'Publier un produit / service'); ?>

        </h1>
        <p class="page-subtitle"><?php echo e(isset($product) ? 'Modifiez les informations.' : 'Ajoutez un produit physique ou un service à vendre.'); ?></p>
    </div>

    <div class="card" style="padding:2rem;">
        <form method="POST"
              action="<?php echo e(isset($product) ? route('products.update', $product) : route('products.store')); ?>"
              enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php if(isset($product)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

            
            <div class="form-group">
                <label class="form-label">Type *</label>
                <div style="display:flex;gap:1rem;">
                    <label style="display:flex;align-items:center;gap:.5rem;padding:.75rem 1.25rem;background:rgba(255,255,255,.06);border:1.5px solid <?php echo e(old('type', $product->type ?? 'product') == 'product' ? '#FF2D20' : 'rgba(255,255,255,.1)'); ?>;border-radius:10px;cursor:pointer;flex:1;" id="label-product">
                        <input type="radio" name="type" value="product" <?php echo e(old('type', $product->type ?? 'product') == 'product' ? 'checked' : ''); ?> onchange="updateTypeStyle(this)" style="accent-color:#FF2D20;">
                        <i class="fa-solid fa-box" style="color:#FF2D20;"></i>
                        <span style="font-weight:700;color:white;font-size:.875rem;">Produit</span>
                    </label>
                    <label style="display:flex;align-items:center;gap:.5rem;padding:.75rem 1.25rem;background:rgba(255,255,255,.06);border:1.5px solid <?php echo e(old('type', $product->type ?? 'product') == 'service' ? '#FF2D20' : 'rgba(255,255,255,.1)'); ?>;border-radius:10px;cursor:pointer;flex:1;" id="label-service">
                        <input type="radio" name="type" value="service" <?php echo e(old('type', $product->type ?? 'product') == 'service' ? 'checked' : ''); ?> onchange="updateTypeStyle(this)" style="accent-color:#FF2D20;">
                        <i class="fa-solid fa-screwdriver-wrench" style="color:#FF2D20;"></i>
                        <span style="font-weight:700;color:white;font-size:.875rem;">Service</span>
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Titre *</label>
                <input type="text" name="title" class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>"
                       value="<?php echo e(old('title', $product->title ?? '')); ?>"
                       placeholder="Ex: iPhone 15 Pro ou Réparation écran">
                <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
                <div class="form-group">
                    <label class="form-label">Prix (DT) *</label>
                    <input type="number" name="price" class="form-control <?php echo e($errors->has('price') ? 'is-invalid' : ''); ?>"
                           value="<?php echo e(old('price', $product->price ?? '')); ?>"
                           step="0.01" min="0.01" placeholder="0.00">
                    <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group" id="stock-field">
                    <label class="form-label">Stock *</label>
                    <input type="number" name="stock" class="form-control <?php echo e($errors->has('stock') ? 'is-invalid' : ''); ?>"
                           value="<?php echo e(old('stock', $product->stock ?? '1')); ?>"
                           min="0" placeholder="0">
                    <?php $__errorArgs = ['stock'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Catégorie *</label>
                <select name="category_id" class="form-control <?php echo e($errors->has('category_id') ? 'is-invalid' : ''); ?>" style="background:#1E293B;color:white;">
                    <option value="">— Sélectionner une catégorie —</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>"
                            <?php echo e(old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : ''); ?>>
                            <?php echo e($cat->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label class="form-label">Description *</label>
                <textarea name="description" class="form-control <?php echo e($errors->has('description') ? 'is-invalid' : ''); ?>"
                          rows="5" placeholder="Décrivez votre produit en détail (caractéristiques, état, dimensions...)"><?php echo e(old('description', $product->description ?? '')); ?></textarea>
                <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label class="form-label">Image du produit</label>
                <?php if(isset($product)): ?>
                    <?php if($product->image): ?>
                        <div style="margin-bottom:0.75rem;">
                            <img src="<?php echo e($product->image_url); ?>" alt="Image actuelle"
                                 style="height:120px; border-radius:10px; object-fit:cover; border:1px solid #f1f5f9;">
                            <div style="font-size:0.75rem; color:#94a3b8; margin-top:0.25rem;">Image actuelle</div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp"
                       id="imageInput">
                <div style="font-size:0.75rem; color:#94a3b8; margin-top:0.25rem;">JPG, PNG, WEBP. Max 2 Mo.</div>
                <div id="imagePreview" style="margin-top:0.75rem; display:none;">
                    <img id="previewImg" style="height:120px; border-radius:10px; object-fit:cover; border:1px solid #f1f5f9;" alt="Aperçu">
                </div>
                <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback d-block"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div style="display:flex; gap:1rem; justify-content:flex-end; padding-top:1rem; border-top:1px solid #f1f5f9;">
                <a href="<?php echo e(route('catalogue')); ?>" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-<?php echo e(isset($product) ? 'check' : 'plus'); ?>"></i>
                    <?php echo e(isset($product) ? 'Sauvegarder' : 'Publier le produit'); ?>

                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('imageInput').addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('previewImg').src = e.target.result;
        document.getElementById('imagePreview').style.display = 'block';
    };
    reader.readAsDataURL(file);
});
</script>

<?php $__env->startPush('scripts'); ?>
<script>
function updateTypeStyle(radio) {
    document.getElementById('label-product').style.borderColor = radio.value === 'product' ? '#FF2D20' : 'rgba(255,255,255,.1)';
    document.getElementById('label-service').style.borderColor = radio.value === 'service' ? '#FF2D20' : 'rgba(255,255,255,.1)';
    var stockField = document.getElementById('stock-field');
    if (stockField) {
        stockField.style.display = radio.value === 'service' ? 'none' : 'block';
        if (radio.value === 'service') {
            stockField.querySelector('input').value = '1';
        }
    }
}
document.addEventListener('DOMContentLoaded', function() {
    var checked = document.querySelector('input[name="type"]:checked');
    if (checked) updateTypeStyle(checked);
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/products/create.blade.php ENDPATH**/ ?>