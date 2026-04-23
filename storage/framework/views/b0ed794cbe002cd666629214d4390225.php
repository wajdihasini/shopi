<?php $__env->startSection('title', $product->title); ?>

<?php $__env->startPush('styles'); ?>
<style>
.product-detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:3rem; align-items:start; }
.product-main-img { width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:20px; border:1px solid rgba(255,255,255,.08); }
.product-detail-price { font-size:2.25rem; font-weight:900; color:#6366f1; letter-spacing:-1px; }
.qty-control { display:flex; align-items:center; border:1.5px solid #e2e8f0; border-radius:10px; overflow:hidden; width:fit-content; }
.qty-btn { width:40px; height:40px; border:none; background:#f8fafc; font-size:1rem; cursor:pointer; display:flex; align-items:center; justify-content:center; }
.qty-btn:hover { background:#f1f5f9; }
.qty-input { width:52px; height:40px; border:none; border-left:1.5px solid #e2e8f0; border-right:1.5px solid #e2e8f0; text-align:center; font-size:.9375rem; font-weight:700; outline:none; background:rgba(255,255,255,.05); }
.review-card { background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.08); border-radius:14px; padding:1.25rem; margin-bottom:1rem; }
.admin-reply-box { margin-top:.75rem; padding:.75rem; background:linear-gradient(135deg,rgba(99,102,241,.05),rgba(139,92,246,.05)); border-left:3px solid #6366f1; border-radius:8px; font-size:.875rem; color:rgba(255,255,255,.85); }
.admin-reply-label { font-size:.75rem; font-weight:700; color:#6366f1; margin-bottom:.25rem; display:flex; align-items:center; gap:.375rem; }
.pending-review-notice { background:#fffbeb; border:1px solid #fde68a; border-radius:10px; padding:.875rem 1.25rem; font-size:.875rem; color:#92400e; margin-bottom:1.25rem; }
@media(max-width:768px){.product-detail-grid{grid-template-columns:1fr;gap:2rem;}}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="page-container">
    
    <nav style="font-size:.8125rem;color:rgba(255,255,255,.4);margin-bottom:1.5rem;display:flex;align-items:center;gap:.5rem;">
        <a href="<?php echo e(route('home')); ?>" style="color:#6366f1;text-decoration:none;">Accueil</a>
        <i class="fa-solid fa-chevron-right" style="font-size:.625rem;"></i>
        <a href="<?php echo e(route('catalogue')); ?>" style="color:#6366f1;text-decoration:none;">Catalogue</a>
        <i class="fa-solid fa-chevron-right" style="font-size:.625rem;"></i>
        <span><?php echo e($product->title); ?></span>
    </nav>

    
    <?php if(!$product->is_active): ?>
    <div class="alert alert-warning" style="margin-bottom:1.5rem;">
        <i class="fa-solid fa-eye"></i>
        <strong>Aperçu admin :</strong> Ce produit n'est pas encore visible publiquement. Il attend validation.
        <?php if(auth()->guard()->check()): ?> <?php if(auth()->user()->isAdmin()): ?>
        <form method="POST" action="<?php echo e(route('admin.products.approve', $product)); ?>" style="display:inline;margin-left:1rem;">
            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <button type="submit" style="background:#10b981;color:white;border:none;padding:.25rem .75rem;border-radius:6px;cursor:pointer;font-weight:600;font-size:.8125rem;">✅ Approuver</button>
        </form>
        <?php endif; ?> <?php endif; ?>
    </div>
    <?php endif; ?>

    
    <div class="product-detail-grid" style="margin-bottom:3rem;">
        <div>
            <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->title); ?>" class="product-main-img">
        </div>
        <div>
            <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.75rem;">
                <span class="badge badge-primary"><?php echo e($product->category?->name); ?></span>
                <?php if(!$product->in_stock): ?>
                    <span class="badge badge-danger">Rupture</span>
                <?php else: ?>
                    <span class="badge badge-success">En stock (<?php echo e($product->stock); ?>)</span>
                <?php endif; ?>
            </div>

            <h1 style="font-size:1.875rem;font-weight:900;color:#0f172a;margin:0 0 1rem;letter-spacing:-.5px;line-height:1.2;"><?php echo e($product->title); ?></h1>

            <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.25rem;">
                <div class="stars" style="font-size:1rem;color:#f59e0b;">
                    <?php for($i=1;$i<=5;$i++): ?><i class="fa-<?php echo e($i<=round($product->average_rating)?'solid':'regular'); ?> fa-star"></i><?php endfor; ?>
                </div>
                <span style="font-weight:700;color:white;"><?php echo e(number_format($product->average_rating,1)); ?></span>
                <span style="color:rgba(255,255,255,.4);font-size:.875rem;"><?php echo e($product->reviews_count); ?> avis</span>
            </div>

            <div class="product-detail-price"><?php echo e($product->formatted_price); ?></div>

            <p style="color:rgba(255,255,255,.5);line-height:1.75;margin:1.25rem 0 1.75rem;font-size:.9375rem;"><?php echo e($product->description); ?></p>

            <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:1.5rem;">
                <img src="<?php echo e($product->user->avatar_url); ?>" style="width:28px;height:28px;border-radius:50%;object-fit:cover;">
                <span style="font-size:.875rem;color:rgba(255,255,255,.5);">Vendu par <strong><?php echo e($product->user->name); ?></strong></span>
            </div>

            <?php if($product->in_stock && $product->is_active): ?>
            <form method="POST" action="<?php echo e(route('cart.add', $product)); ?>" style="display:flex;gap:1rem;align-items:center;flex-wrap:wrap;">
                <?php echo csrf_field(); ?>
                <div class="qty-control">
                    <button type="button" class="qty-btn" onclick="changeQty(-1)">−</button>
                    <input type="number" name="quantity" class="qty-input" id="qty" value="1" min="1" max="<?php echo e($product->stock); ?>">
                    <button type="button" class="qty-btn" onclick="changeQty(1)">+</button>
                </div>
                <?php if(auth()->guard()->check()): ?>
                <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-cart-plus"></i> Ajouter au panier</button>
                <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="btn btn-primary btn-lg"><i class="fa-solid fa-lock"></i> Connectez-vous</a>
                <?php endif; ?>
            </form>
            <?php if(auth()->guard()->check()): ?>
            <form method="POST" action="<?php echo e(route('wishlist.toggle', $product)); ?>" style="margin-top:.75rem;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-secondary" style="<?php echo e($isWishlisted?'color:#ef4444;border-color:#fecaca;':''); ?>">
                    <i class="fa-<?php echo e($isWishlisted?'solid':'regular'); ?> fa-heart"></i>
                    <?php echo e($isWishlisted ? 'Retirer de la wishlist' : 'Ajouter à la wishlist'); ?>

                </button>
            </form>
            <?php endif; ?>
            <?php elseif(!$product->is_active): ?>
            <div class="alert alert-warning"><i class="fa-solid fa-clock"></i> En attente de validation.</div>
            <?php else: ?>
            <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> Rupture de stock.</div>
            <?php endif; ?>

            <?php if(auth()->guard()->check()): ?>
            <?php if(auth()->id() === $product->user_id || auth()->user()->isAdmin()): ?>
            <div style="display:flex;gap:.5rem;margin-top:1.5rem;padding-top:1.5rem;border-top:1px solid #f1f5f9;">
                <a href="<?php echo e(route('products.edit', $product)); ?>" class="btn btn-secondary btn-sm"><i class="fa-solid fa-pen"></i> Modifier</a>
                <form method="POST" action="<?php echo e(route('products.destroy', $product)); ?>" onsubmit="return confirm('Supprimer ?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Supprimer</button>
                </form>
                <?php if(auth()->user()->isAdmin() && !$product->is_active): ?>
                <form method="POST" action="<?php echo e(route('admin.products.approve', $product)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-check"></i> Approuver</button>
                </form>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    
    <div style="background:rgba(255,255,255,.05);border-radius:20px;border:1px solid rgba(255,255,255,.08);padding:2rem;margin-bottom:2rem;">
        <h2 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 1.5rem;display:flex;align-items:center;gap:.625rem;">
            <i class="fa-solid fa-star" style="color:#f59e0b;"></i> Avis clients
            <span style="font-size:.875rem;font-weight:600;color:rgba(255,255,255,.4);">(<?php echo e($product->reviews_count); ?> avis)</span>
        </h2>

        <?php if(auth()->guard()->check()): ?>
        <?php if(!$userReview): ?>
        <div style="background:rgba(255,255,255,.06);border-radius:14px;padding:1.5rem;margin-bottom:1.5rem;border:1px solid rgba(255,255,255,.1);">
            <h3 style="font-size:.9375rem;font-weight:700;margin:0 0 1rem;color:white;">Laisser un avis</h3>
            <p style="font-size:.8125rem;color:rgba(255,255,255,.5);margin-bottom:1rem;"><i class="fa-solid fa-info-circle"></i> Partagez votre expérience avec ce produit.</p>
            <form method="POST" action="<?php echo e(route('reviews.store', $product)); ?>">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label class="form-label">Note</label>
                    <div class="star-rating">
                        <?php for($i=5;$i>=1;$i--): ?>
                        <input type="radio" name="rating" id="star<?php echo e($i); ?>" value="<?php echo e($i); ?>" <?php echo e(old('rating')==$i?'checked':''); ?>>
                        <label for="star<?php echo e($i); ?>"><i class="fa-solid fa-star"></i></label>
                        <?php endfor; ?>
                    </div>
                    <?php $__errorArgs = ['rating'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="form-group">
                    <label class="form-label">Commentaire</label>
                    <textarea name="comment" class="form-control" rows="3" placeholder="Partagez votre expérience..."><?php echo e(old('comment')); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Soumettre mon avis</button>
            </form>
        </div>
        <?php else: ?>
        <div class="pending-review-notice">
            <i class="fa-solid fa-clock"></i>
            Vous avez déjà soumis un avis.
        </div>
        <?php endif; ?>
        <?php else: ?>
        <div class="alert alert-info" style="margin-bottom:1.5rem;">
            <i class="fa-solid fa-circle-info"></i>
            <a href="<?php echo e(route('login')); ?>" style="color:#1d4ed8;font-weight:600;">Connectez-vous</a> pour laisser un avis.
        </div>
        <?php endif; ?>

        <?php $__empty_1 = true; $__currentLoopData = $product->reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="review-card">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;">
                <div style="display:flex;align-items:center;gap:.75rem;">
                    <img src="<?php echo e($review->user->avatar_url); ?>" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                    <div>
                        <div style="font-weight:700;font-size:.9375rem;"><?php echo e($review->user->name); ?></div>
                        <div style="color:rgba(255,255,255,.4);font-size:.75rem;"><?php echo e($review->created_at->diffForHumans()); ?></div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:.75rem;">
                    <div style="color:#f59e0b;font-size:.875rem;">
                        <?php for($i=1;$i<=5;$i++): ?><i class="fa-<?php echo e($i<=$review->rating?'solid':'regular'); ?> fa-star"></i><?php endfor; ?>
                    </div>
                    <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->id()===$review->user_id || auth()->user()->isAdmin()): ?>
                    <form method="POST" action="<?php echo e(route('reviews.destroy', $review)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-icon" style="color:#ef4444;" title="Supprimer">
                            <i class="fa-solid fa-trash-can" style="font-size:.875rem;"></i>
                        </button>
                    </form>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php if($review->comment): ?>
            <p style="color:#475569;margin:.875rem 0 0;font-size:.9375rem;line-height:1.6;"><?php echo e($review->comment); ?></p>
            <?php endif; ?>
            
            <?php if($review->admin_reply): ?>
            <div class="admin-reply-box">
                <div class="admin-reply-label"><i class="fa-solid fa-store"></i> Réponse de la boutique</div>
                <?php echo e($review->admin_reply); ?>

            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p style="color:rgba(255,255,255,.4);text-align:center;padding:2rem;">Aucun avis pour ce produit. Soyez le premier !</p>
        <?php endif; ?>
    </div>

    <?php if($related->isNotEmpty()): ?>
    <div>
        <h2 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 1.5rem;">Produits similaires</h2>
        <div class="grid grid-cols-4 gap-6">
            <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('partials.product-card', ['product' => $rel], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function changeQty(delta) {
    const input = document.getElementById('qty');
    const max = parseInt(input.max);
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > max) val = max;
    input.value = val;
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/products/show.blade.php ENDPATH**/ ?>