<?php $__env->startSection('title', 'Gestion des produits'); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Produits</h1>
        <p class="admin-page-sub">
            <?php echo e($products->count()); ?> produit(s) affichés
            <?php if($pendingCount > 0): ?>
            — <span style="color:#f59e0b;font-weight:700;"><?php echo e($pendingCount); ?> en attente</span>
            <?php endif; ?>
        </p>
    </div>
    <a href="<?php echo e(route('products.create')); ?>" class="admin-btn-primary">
        <i class="fa-solid fa-plus"></i> Nouveau produit
    </a>
</div>

<?php if($pendingCount > 0): ?>
<div style="background:#fef3c7;border:1px solid #fde68a;border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:.75rem;">
    <i class="fa-solid fa-triangle-exclamation" style="color:#f59e0b;"></i>
    <span style="color:#92400e;font-size:.875rem;"><strong><?php echo e($pendingCount); ?> produit(s)</strong> attendent votre validation.</span>
    <a href="<?php echo e(route('admin.products', ['status'=>'pending'])); ?>" style="color:#d97706;font-weight:700;margin-left:.5rem;font-size:.875rem;">Voir →</a>
</div>
<?php endif; ?>

<div class="admin-card" style="margin-bottom:1.5rem;padding:1rem 1.25rem;">
    <form method="GET" style="display:flex;gap:.75rem;align-items:center;flex-wrap:wrap;">
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Rechercher un produit..."
               style="flex:1;min-width:200px;padding:.5rem .875rem;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.875rem;outline:none;color:#1e293b;"
               onfocus="this.style.borderColor='#FF2D20'" onblur="this.style.borderColor='#e2e8f0'">
        <select name="status" onchange="this.form.submit()"
                style="width:180px;padding:.5rem .875rem;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.875rem;color:#1e293b;background:white;cursor:pointer;">
            <option value="">Tous les statuts</option>
            <option value="active"  <?php echo e(request('status')=='active'  ?'selected':''); ?>>Actifs</option>
            <option value="pending" <?php echo e(request('status')=='pending' ?'selected':''); ?>>En attente</option>
        </select>
        <button type="submit" class="admin-btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Chercher</button>
        <?php if(request()->hasAny(['q','status'])): ?>
        <a href="<?php echo e(route('admin.products')); ?>" style="padding:.5rem 1rem;background:#f1f5f9;border:1px solid #e2e8f0;border-radius:8px;font-size:.875rem;color:#64748b;text-decoration:none;">
            <i class="fa-solid fa-xmark"></i> Réinitialiser
        </a>
        <?php endif; ?>
    </form>
</div>

<div class="admin-card">
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="border-bottom:2px solid #f1f5f9;">
                <th style="padding:.875rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.5px;">Produit</th>
                <th style="padding:.875rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.5px;">Vendeur</th>
                <th style="padding:.875rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.5px;">Prix</th>
                <th style="padding:.875rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.5px;">Stock</th>
                <th style="padding:.875rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.5px;">Statut</th>
                <th style="padding:.875rem 1rem;text-align:right;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.5px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr style="border-bottom:1px solid #f1f5f9;transition:background .1s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                <td style="padding:.875rem 1rem;">
                    <div style="display:flex;align-items:center;gap:.75rem;">
                        <img src="<?php echo e($product->image_url); ?>" alt=""
                             style="width:48px;height:38px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                        <div style="display:none;width:48px;height:38px;background:#fee2e2;border-radius:8px;align-items:center;justify-content:center;border:1px solid #fecaca;">
                            <i class="fa-solid fa-image" style="color:#FF2D20;font-size:.75rem;"></i>
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:.875rem;color:#1e293b;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo e($product->title); ?></div>
                            <div style="font-size:.75rem;color:#94a3b8;"><?php echo e($product->category?->name); ?></div>
                        </div>
                    </div>
                </td>
                <td style="padding:.875rem 1rem;font-size:.875rem;color:#64748b;"><?php echo e($product->user?->name); ?></td>
                <td style="padding:.875rem 1rem;font-size:.875rem;font-weight:700;color:#FF2D20;"><?php echo e($product->formatted_price); ?></td>
                <td style="padding:.875rem 1rem;font-size:.875rem;font-weight:600;color:<?php echo e($product->stock > 0 ? '#059669' : '#dc2626'); ?>;"><?php echo e($product->stock); ?></td>
                <td style="padding:.875rem 1rem;">
                    <?php if($product->is_active): ?>
                        <span style="background:#dcfce7;color:#166534;padding:.25rem .625rem;border-radius:999px;font-size:.75rem;font-weight:700;">Actif</span>
                    <?php else: ?>
                        <span style="background:#fef3c7;color:#92400e;padding:.25rem .625rem;border-radius:999px;font-size:.75rem;font-weight:700;">En attente</span>
                    <?php endif; ?>
                </td>
                <td style="padding:.875rem 1rem;text-align:right;">
                    <div style="display:flex;gap:.375rem;justify-content:flex-end;">
                        <?php if(!$product->is_active): ?>
                        <form method="POST" action="<?php echo e(route('admin.products.approve', $product)); ?>">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <button type="submit" style="padding:.375rem .75rem;background:#dcfce7;color:#166534;border:1px solid #bbf7d0;border-radius:8px;cursor:pointer;font-size:.75rem;font-weight:700;font-family:inherit;">
                                <i class="fa-solid fa-check"></i> Approuver
                            </button>
                        </form>
                        <?php else: ?>
                        <form method="POST" action="<?php echo e(route('admin.products.toggle', $product)); ?>">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <button type="submit" style="padding:.375rem .75rem;background:#fef3c7;color:#92400e;border:1px solid #fde68a;border-radius:8px;cursor:pointer;font-size:.75rem;font-weight:700;font-family:inherit;">
                                <i class="fa-solid fa-eye-slash"></i> Désactiver
                            </button>
                        </form>
                        <?php endif; ?>
                        <a href="<?php echo e(route('products.show', $product->slug)); ?>" target="_blank"
                           style="padding:.375rem .625rem;background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;border-radius:8px;font-size:.75rem;text-decoration:none;">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <form method="POST" action="<?php echo e(route('admin.products.delete', $product)); ?>" onsubmit="return confirm('Supprimer ce produit ?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" style="padding:.375rem .625rem;background:#fee2e2;color:#dc2626;border:1px solid #fecaca;border-radius:8px;cursor:pointer;font-size:.75rem;font-family:inherit;">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" style="padding:3rem;text-align:center;color:#94a3b8;">
                <i class="fa-solid fa-box-open" style="font-size:2rem;margin-bottom:.75rem;display:block;color:#cbd5e1;"></i>
                Aucun produit trouvé
            </td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php echo e($products->links('pagination.simple')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/admin/products.blade.php ENDPATH**/ ?>