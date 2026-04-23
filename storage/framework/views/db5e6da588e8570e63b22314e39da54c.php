<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Dashboard</h1>
        <p class="admin-page-sub">Bienvenue, <?php echo e(auth()->user()->name); ?> — <?php echo e(now()->format('d/m/Y')); ?></p>
    </div>
</div>


<div class="stats-grid">
    <div class="stat-card s-indigo">
        <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
        <div class="stat-body">
            <div class="stat-value"><?php echo e(number_format($stats['users'])); ?></div>
            <div class="stat-label">Utilisateurs</div>
        </div>
        <div class="stat-trend">+12%</div>
    </div>
    <div class="stat-card s-violet">
        <div class="stat-icon"><i class="fa-solid fa-box-open"></i></div>
        <div class="stat-body">
            <div class="stat-value"><?php echo e(number_format($stats['products'])); ?></div>
            <div class="stat-label">Produits</div>
        </div>
        <?php if($stats['pending_products'] > 0): ?>
        <div class="stat-badge"><?php echo e($stats['pending_products']); ?> en attente</div>
        <?php endif; ?>
    </div>
    <div class="stat-card s-emerald">
        <div class="stat-icon"><i class="fa-solid fa-bag-shopping"></i></div>
        <div class="stat-body">
            <div class="stat-value"><?php echo e(number_format($stats['orders'])); ?></div>
            <div class="stat-label">Commandes</div>
        </div>
        <div class="stat-trend">+8%</div>
    </div>
    <div class="stat-card s-amber">
        <div class="stat-icon"><i class="fa-solid fa-coins"></i></div>
        <div class="stat-body">
            <div class="stat-value"><?php echo e(number_format($stats['revenue'], 0, ',', ' ')); ?></div>
            <div class="stat-label">Revenu (DT)</div>
        </div>
        <div class="stat-trend">+24%</div>
    </div>
</div>


<?php if($stats['pending_products'] > 0): ?>
<div class="admin-alert alert-warning">
    <i class="fa-solid fa-triangle-exclamation"></i>
    <span><strong><?php echo e($stats['pending_products']); ?> produit(s)</strong> en attente de validation.</span>
    <a href="<?php echo e(route('admin.products', ['status'=>'pending'])); ?>" class="alert-action">Valider maintenant →</a>
</div>
<?php endif; ?>
<?php if($stats['pending_reviews'] > 0): ?>
<div class="admin-alert alert-info">
    <i class="fa-solid fa-comments"></i>
    <span><strong><?php echo e($stats['pending_reviews']); ?> avis</strong> en attente de modération.</span>
    <a href="<?php echo e(route('admin.reviews', ['status'=>'pending'])); ?>" class="alert-action">Modérer →</a>
</div>
<?php endif; ?>

<div class="admin-two-col">
    
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="fa-solid fa-bag-shopping"></i> Commandes récentes</h3>
            <a href="<?php echo e(route('admin.orders')); ?>" class="admin-btn-sm">Voir tout</a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>#</th><th>Client</th><th>Total</th><th>Statut</th><th>Date</th></tr></thead>
                <tbody>
                    <?php $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><span class="order-id">#<?php echo e(str_pad($order->id,4,'0',STR_PAD_LEFT)); ?></span></td>
                        <td><div class="user-cell"><img src="<?php echo e($order->user->avatar_url); ?>" class="mini-avatar"><?php echo e($order->user->name); ?></div></td>
                        <td><strong><?php echo e($order->formatted_total); ?></strong></td>
                        <td><span class="status-pill pill-<?php echo e($order->status_color); ?>"><?php echo e($order->status_label); ?></span></td>
                        <td class="text-muted"><?php echo e($order->created_at->format('d/m/Y')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div style="display:flex;flex-direction:column;gap:1.5rem;">
        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="fa-solid fa-fire"></i> Top produits</h3>
            </div>
            <div style="padding:0 1.25rem 1.25rem;">
                <?php $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="top-product-row">
                    <span class="top-rank rank-<?php echo e($i+1); ?>"><?php echo e($i+1); ?></span>
                    <img src="<?php echo e($product->image_url); ?>" class="top-img">
                    <div class="top-info">
                        <div class="top-name"><?php echo e(Str::limit($product->title,30)); ?></div>
                        <div class="top-sales"><?php echo e($product->order_items_count); ?> ventes</div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="fa-solid fa-star"></i> Avis récents</h3>
                <a href="<?php echo e(route('admin.reviews')); ?>" class="admin-btn-sm">Tous les avis</a>
            </div>
            <div style="padding:0 1.25rem 1.25rem;">
                <?php $__currentLoopData = $recentReviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="review-mini">
                    <img src="<?php echo e($review->user->avatar_url); ?>" class="mini-avatar">
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:.8125rem;font-weight:700;color:#1e293b;"><?php echo e($review->user->name); ?></div>
                        <div style="font-size:.75rem;color:#94a3b8;"><?php echo e(Str::limit($review->comment ?? 'Aucun commentaire', 40)); ?></div>
                    </div>
                    <div class="stars-mini">
                        <?php for($s=1;$s<=5;$s++): ?><i class="fa-<?php echo e($s<=$review->rating?'solid':'regular'); ?> fa-star"></i><?php endfor; ?>
                    </div>
                    <?php if(!$review->is_approved): ?>
                    <span class="status-pill pill-warning" style="font-size:.7rem;">Attente</span>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>