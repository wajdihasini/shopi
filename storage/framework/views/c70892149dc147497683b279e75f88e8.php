<?php $__env->startSection('title', 'Ma wishlist'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-container">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;">
        <div>
            <h1 style="font-size:1.75rem;font-weight:900;color:white;margin:0 0 .25rem;letter-spacing:-.5px;">
                <i class="fa-solid fa-heart" style="color:#FF2D20;"></i> Ma Wishlist
            </h1>
            <p style="color:rgba(255,255,255,.45);margin:0;"><?php echo e($products->count()); ?> produit(s) sauvegardé(s)</p>
        </div>
        <a href="<?php echo e(route('catalogue')); ?>" class="btn btn-outline">
            <i class="fa-solid fa-magnifying-glass"></i> Explorer le catalogue
        </a>
    </div>

    <?php if($products->isEmpty()): ?>
    <div style="text-align:center;padding:5rem 2rem;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.08);border-radius:20px;">
        <div style="font-size:4rem;margin-bottom:1.25rem;">❤️</div>
        <h3 style="color:white;margin:0 0 .5rem;">Votre wishlist est vide</h3>
        <p style="color:rgba(255,255,255,.4);margin:0 0 1.5rem;">Ajoutez des produits à votre wishlist pour les retrouver facilement.</p>
        <a href="<?php echo e(route('catalogue')); ?>" class="btn btn-primary">Explorer le catalogue</a>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-4 gap-6">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('partials.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php echo e($products->links('pagination.simple')); ?>

    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/products/wishlist.blade.php ENDPATH**/ ?>