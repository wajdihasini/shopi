<?php $__env->startSection('title', 'Mon panier'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-container">
    <h1 style="font-size:1.75rem;font-weight:900;color:var(--white);margin:0 0 .375rem;letter-spacing:-.5px;">
        <i class="fa-solid fa-bag-shopping" style="color:var(--red);"></i> Mon panier
    </h1>
    <p style="color:rgba(255,255,255,.4);margin:0 0 2rem;"><?php echo e(count($items)); ?> article(s)</p>

    <?php if(empty($items)): ?>
    <div style="text-align:center;padding:5rem 2rem;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.08);border-radius:20px;">
        <div style="font-size:4rem;margin-bottom:1.25rem;">🛒</div>
        <h3 style="color:var(--white);margin:0 0 .5rem;">Votre panier est vide</h3>
        <p style="color:rgba(255,255,255,.4);margin:0 0 1.5rem;">Découvrez nos produits !</p>
        <a href="<?php echo e(route('catalogue')); ?>" class="btn btn-primary btn-lg"><i class="fa-solid fa-magnifying-glass"></i> Explorer</a>
    </div>
    <?php else: ?>
    <div style="display:grid;grid-template-columns:1fr 360px;gap:2rem;align-items:start;">

        <div>
            <div style="display:flex;justify-content:flex-end;margin-bottom:1rem;">
                <form method="POST" action="<?php echo e(route('cart.clear')); ?>" onsubmit="return confirm('Vider le panier ?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-ghost btn-sm" style="color:rgba(255,45,32,.8);">
                        <i class="fa-solid fa-trash"></i> Vider le panier
                    </button>
                </form>
            </div>

            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card" style="display:grid;grid-template-columns:88px 1fr auto;gap:1.25rem;align-items:center;padding:1.25rem;margin-bottom:.75rem;">
                <a href="<?php echo e(route('products.show', $item['product']->slug)); ?>">
                    <img src="<?php echo e($item['product']->image_url); ?>" style="width:88px;height:68px;object-fit:cover;border-radius:12px;">
                </a>
                <div>
                    <a href="<?php echo e(route('products.show', $item['product']->slug)); ?>"
                       style="font-weight:700;font-size:.9375rem;color:var(--white);text-decoration:none;display:block;margin-bottom:.25rem;transition:color .2s;"
                       onmouseover="this.style.color='var(--red)'" onmouseout="this.style.color='var(--white)'">
                        <?php echo e($item['product']->title); ?>

                    </a>
                    <div style="font-size:.8125rem;color:rgba(255,255,255,.4);"><?php echo e($item['product']->category?->name); ?></div>
                    <div style="font-size:.875rem;color:var(--red);font-weight:700;margin-top:.25rem;">
                        <?php echo e(number_format($item['unit_price'],2,',',' ')); ?> DT × <?php echo e($item['quantity']); ?>

                    </div>
                </div>
                <div style="display:flex;flex-direction:column;align-items:flex-end;gap:.75rem;">
                    <span style="font-size:1.125rem;font-weight:900;color:var(--white);">
                        <?php echo e(number_format($item['subtotal'],2,',',' ')); ?> DT
                    </span>
                    <form method="POST" action="<?php echo e(route('cart.update', $item['product'])); ?>" style="display:flex;align-items:center;gap:.375rem;">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <div style="display:flex;align-items:center;border:1px solid rgba(255,255,255,.1);border-radius:8px;overflow:hidden;">
                            <button type="button" onclick="this.form.quantity.value=Math.max(1,parseInt(this.form.quantity.value)-1)"
                                    style="width:30px;height:30px;border:none;background:rgba(255,255,255,.05);color:var(--white);cursor:pointer;font-size:.875rem;">−</button>
                            <input type="number" name="quantity" value="<?php echo e($item['quantity']); ?>" min="1" max="<?php echo e($item['product']->stock); ?>"
                                   style="width:42px;height:30px;border:none;border-left:1px solid rgba(255,255,255,.1);border-right:1px solid rgba(255,255,255,.1);text-align:center;font-weight:700;font-size:.875rem;outline:none;background:rgba(255,255,255,.05);color:var(--white);">
                            <button type="button" onclick="this.form.quantity.value=Math.min(<?php echo e($item['product']->stock); ?>,parseInt(this.form.quantity.value)+1)"
                                    style="width:30px;height:30px;border:none;background:rgba(255,255,255,.05);color:var(--white);cursor:pointer;font-size:.875rem;">+</button>
                        </div>
                        <button type="submit" style="padding:.25rem .5rem;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);border-radius:6px;cursor:pointer;font-size:.75rem;color:rgba(255,255,255,.6);font-family:inherit;">✓</button>
                    </form>
                    <form method="POST" action="<?php echo e(route('cart.remove', $item['product'])); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" style="background:none;border:none;color:rgba(255,45,32,.7);cursor:pointer;font-size:.8125rem;display:flex;align-items:center;gap:.25rem;font-family:inherit;">
                            <i class="fa-solid fa-trash-can"></i> Retirer
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div class="card" style="padding:1.5rem;position:sticky;top:84px;">
            <h3 style="font-size:1rem;font-weight:800;margin:0 0 1.5rem;color:var(--white);">Récapitulatif</h3>
            <div style="display:flex;flex-direction:column;gap:.625rem;margin-bottom:1.25rem;">
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div style="display:flex;justify-content:space-between;font-size:.875rem;color:rgba(255,255,255,.5);">
                    <span><?php echo e(Str::limit($item['product']->title,28)); ?> ×<?php echo e($item['quantity']); ?></span>
                    <span><?php echo e(number_format($item['subtotal'],2,',',' ')); ?> DT</span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div style="border-top:1px solid rgba(255,255,255,.08);padding-top:1rem;margin-bottom:1.5rem;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-weight:700;color:var(--white);">Total</span>
                    <span style="font-size:1.625rem;font-weight:900;color:var(--red);"><?php echo e(number_format($total,2,',',' ')); ?> DT</span>
                </div>
            </div>
            <a href="<?php echo e(route('orders.checkout')); ?>" class="btn btn-primary" style="width:100%;justify-content:center;">
                <i class="fa-solid fa-credit-card"></i> Passer la commande
            </a>
            <a href="<?php echo e(route('catalogue')); ?>" class="btn btn-ghost" style="width:100%;justify-content:center;margin-top:.75rem;">
                <i class="fa-solid fa-arrow-left"></i> Continuer mes achats
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/cart/index.blade.php ENDPATH**/ ?>