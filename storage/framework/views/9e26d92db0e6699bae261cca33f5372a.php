<div class="card product-card">
    <div class="product-card-image">
        <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->title); ?>" loading="lazy"
             onerror="this.src='https://placehold.co/400x300/1e293b/FF2D20?text=Shopi'">

        <div class="product-card-overlay">
            <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-eye"></i> Voir
            </a>
            <?php if(auth()->guard()->check()): ?>
            <form method="POST" action="<?php echo e(route('cart.add', $product)); ?>" style="display:inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-ghost btn-sm">
                    <i class="fa-solid fa-cart-plus"></i>
                </button>
            </form>
            <?php endif; ?>
        </div>

        <?php if(!$product->in_stock): ?>
        <div style="position:absolute;top:.75rem;left:.75rem;">
            <span class="badge badge-danger">Rupture</span>
        </div>
        <?php endif; ?>
    </div>

    <div class="product-card-body">
        <div class="product-category" style="display:flex;align-items:center;gap:.375rem;">
                <?php if(($product->type ?? 'product') === 'service'): ?><span style="background:rgba(99,102,241,.15);color:#a5b4fc;font-size:.65rem;padding:.1rem .4rem;border-radius:4px;font-weight:700;">SERVICE</span><?php endif; ?><?php echo e($product->category?->name); ?></div>

        <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="product-title">
            <?php echo e($product->title); ?>

        </a>

        <div class="product-rating">
            <span class="stars">
                <span style="color:#FBBF24;"><?php echo e(str_repeat("★", (int)round($product->average_rating))); ?><?php echo e(str_repeat("☆", 5 - (int)round($product->average_rating))); ?></span>
            </span>
            <span class="rating-count">(<?php echo e($product->reviews_count); ?>)</span>
        </div>

        <div class="product-footer">
            <span class="product-price"><?php echo e($product->formatted_price); ?></span>
            <?php if(auth()->guard()->check()): ?>
            <?php $wishlisted = isset($wishlistIds) ? in_array($product->id, $wishlistIds) : false; ?>
            <form method="POST" action="<?php echo e(route('wishlist.toggle', $product)); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" style="background:none;border:1px solid rgba(255,255,255,.1);width:32px;height:32px;border-radius:8px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .2s;color:<?php echo e($wishlisted?'var(--red)':'rgba(255,255,255,.4)'); ?>;"
                        onmouseover="this.style.borderColor='var(--red)'" onmouseout="this.style.borderColor='rgba(255,255,255,.1)'">
                    <i class="fa-<?php echo e($wishlisted?'solid':'regular'); ?> fa-heart" style="font-size:.875rem;"></i>
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div><?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/partials/product-card.blade.php ENDPATH**/ ?>