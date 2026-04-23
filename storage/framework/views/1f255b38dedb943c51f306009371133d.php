<?php $__env->startSection('title', 'Mes commandes'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-container">
    <h1 style="font-size:1.75rem;font-weight:900;color:var(--white);margin:0 0 .375rem;letter-spacing:-.5px;">
        <i class="fa-solid fa-box" style="color:var(--red);"></i> Mes commandes
    </h1>
    <p style="color:rgba(255,255,255,.4);margin:0 0 2rem;">Historique de toutes vos commandes</p>

    <?php if($orders->isEmpty()): ?>
    <div style="text-align:center;padding:5rem;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.08);border-radius:20px;">
        <div style="font-size:4rem;margin-bottom:1.25rem;">📦</div>
        <h3 style="color:var(--white);margin:0 0 .5rem;">Aucune commande</h3>
        <p style="color:rgba(255,255,255,.4);margin:0 0 1.5rem;">Vous n'avez pas encore passé de commande.</p>
        <a href="<?php echo e(route('catalogue')); ?>" class="btn btn-primary">Explorer le catalogue</a>
    </div>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:1rem;">
        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card" style="padding:1.5rem;">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                <div>
                    <div style="font-size:.75rem;color:rgba(255,255,255,.35);margin-bottom:.25rem;">Commande #<?php echo e(str_pad($order->id,6,'0',STR_PAD_LEFT)); ?></div>
                    <div style="font-weight:900;color:var(--white);font-size:1.125rem;"><?php echo e($order->formatted_total); ?></div>
                    <div style="font-size:.8125rem;color:rgba(255,255,255,.4);margin-top:.125rem;">
                        <?php echo e($order->created_at->format('d/m/Y à H:i')); ?> · <?php echo e($order->items->count()); ?> article(s)
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:1rem;">
                    <span class="badge badge-<?php echo e($order->status_color); ?>"><?php echo e($order->status_label); ?></span>
                    <a href="<?php echo e(route('orders.show', $order)); ?>" class="btn btn-ghost btn-sm">Détails <i class="fa-solid fa-arrow-right"></i></a>
                    <?php if($order->canBeCancelled()): ?>
                    <form method="POST" action="<?php echo e(route('orders.cancel', $order)); ?>" onsubmit="return confirm('Annuler ?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--red);">
                            <i class="fa-solid fa-xmark"></i> Annuler
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
            <div style="display:flex;gap:.5rem;margin-top:1rem;flex-wrap:wrap;">
                <?php $__currentLoopData = $order->items->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <img src="<?php echo e($item->product->image_url); ?>" style="width:50px;height:40px;object-fit:cover;border-radius:8px;border:1px solid rgba(255,255,255,.08);" title="<?php echo e($item->product->title); ?>">
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="pagination"><?php echo e($orders->links('pagination.simple')); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/orders/index.blade.php ENDPATH**/ ?>