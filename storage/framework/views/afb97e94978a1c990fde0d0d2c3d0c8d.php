<?php $__env->startSection('title', 'Finaliser la commande'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-container" style="max-width:900px;">
    <h1 style="font-size:1.75rem;font-weight:900;color:var(--white);margin:0 0 2rem;letter-spacing:-.5px;">
        <i class="fa-solid fa-credit-card" style="color:var(--red);"></i> Finaliser la commande
    </h1>
    <div style="display:grid;grid-template-columns:1fr 340px;gap:2rem;align-items:start;">
        <div class="card" style="padding:2rem;">
            <form method="POST" action="<?php echo e(route('orders.store')); ?>">
                <?php echo csrf_field(); ?>
                <h3 style="font-size:1rem;font-weight:800;margin:0 0 1.25rem;color:var(--white);display:flex;align-items:center;gap:.5rem;">
                    <i class="fa-solid fa-location-dot" style="color:var(--red);"></i> Informations de livraison
                </h3>
                <div class="form-group">
                    <label class="form-label">Adresse de livraison *</label>
                    <textarea name="shipping_address" class="form-control <?php echo e($errors->has('shipping_address')?'is-invalid':''); ?>" rows="3"
                              placeholder="Numéro, rue, ville, code postal..."><?php echo e(old('shipping_address', auth()->user()->address)); ?></textarea>
                    <?php $__errorArgs = ['shipping_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="form-group">
                    <label class="form-label">Téléphone *</label>
                    <input type="text" name="phone" class="form-control <?php echo e($errors->has('phone')?'is-invalid':''); ?>"
                           value="<?php echo e(old('phone', auth()->user()->phone)); ?>" placeholder="+216 XX XXX XXX">
                    <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="form-group">
                    <label class="form-label">Notes (optionnel)</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Instructions particulières..."><?php echo e(old('notes')); ?></textarea>
                </div>
                <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:12px;padding:1rem;margin-bottom:1.5rem;">
                    <div style="font-size:.875rem;color:rgba(255,255,255,.6);display:flex;align-items:center;gap:.5rem;">
                        <i class="fa-solid fa-truck" style="color:var(--red);"></i>
                        <strong style="color:var(--white);">Paiement à la livraison</strong>
                    </div>
                    <div style="font-size:.8125rem;color:rgba(255,255,255,.35);margin-top:.375rem;">Vous réglez le montant au livreur à la réception.</div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">
                    <i class="fa-solid fa-check-circle"></i>
                    Confirmer — <?php echo e(number_format($total,2,',',' ')); ?> DT
                </button>
            </form>
        </div>

        <div class="card" style="padding:1.5rem;position:sticky;top:84px;">
            <h3 style="font-size:1rem;font-weight:800;margin:0 0 1.25rem;color:var(--white);">Votre commande</h3>
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display:flex;gap:.75rem;align-items:center;margin-bottom:.875rem;">
                <img src="<?php echo e($item['product']->image_url); ?>" style="width:50px;height:40px;object-fit:cover;border-radius:8px;flex-shrink:0;">
                <div style="flex:1;min-width:0;">
                    <div style="font-size:.8125rem;font-weight:700;color:var(--white);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?php echo e($item['product']->title); ?></div>
                    <div style="font-size:.75rem;color:rgba(255,255,255,.4);">Qté: <?php echo e($item['quantity']); ?></div>
                </div>
                <span style="font-size:.875rem;font-weight:700;color:var(--white);flex-shrink:0;"><?php echo e(number_format($item['subtotal'],2,',',' ')); ?> DT</span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div style="border-top:1px solid rgba(255,255,255,.08);padding-top:1rem;margin-top:.5rem;">
                <div style="display:flex;justify-content:space-between;font-size:.875rem;color:rgba(255,255,255,.5);margin-bottom:.5rem;">
                    <span>Livraison</span><span style="color:#34D399;font-weight:700;">Gratuite</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-weight:800;color:var(--white);">Total</span>
                    <span style="font-size:1.5rem;font-weight:900;color:var(--red);"><?php echo e(number_format($total,2,',',' ')); ?> DT</span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/orders/checkout.blade.php ENDPATH**/ ?>