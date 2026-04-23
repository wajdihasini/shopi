<?php $__env->startSection('title', 'Espace Vendeur'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-container" style="max-width:1200px;">

    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:2rem;">
        <div>
            <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.375rem;">
                <img src="<?php echo e(auth()->user()->avatar_url); ?>" style="width:44px;height:44px;border-radius:50%;object-fit:cover;border:2px solid #FF2D20;">
                <div>
                    <h1 style="font-size:1.5rem;font-weight:900;color:white;margin:0;letter-spacing:-.5px;">Espace Vendeur</h1>
                    <p style="color:rgba(255,255,255,.45);font-size:.875rem;margin:0;"><?php echo e(auth()->user()->name); ?></p>
                </div>
            </div>
        </div>
        <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
            <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nouveau produit</a>
            <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-ghost btn-sm"><i class="fa-solid fa-user"></i> Mon profil</a>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:1rem;margin-bottom:2rem;">
        <div class="card" style="padding:1.25rem;border-left:3px solid #FF2D20;">
            <div style="font-size:.75rem;font-weight:700;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.5px;margin-bottom:.5rem;">Revenus totaux</div>
            <div style="font-size:1.75rem;font-weight:900;color:#FF2D20;letter-spacing:-1px;"><?php echo e(number_format($totalRevenue, 2, ',', ' ')); ?></div>
            <div style="font-size:.8rem;color:rgba(255,255,255,.4);margin-top:.25rem;">DT validés</div>
        </div>
        <div class="card" style="padding:1.25rem;border-left:3px solid #34D399;">
            <div style="font-size:.75rem;font-weight:700;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.5px;margin-bottom:.5rem;">Unités vendues</div>
            <div style="font-size:1.75rem;font-weight:900;color:#34D399;letter-spacing:-1px;"><?php echo e($totalSold); ?></div>
            <div style="font-size:.8rem;color:rgba(255,255,255,.4);margin-top:.25rem;">commandes validées</div>
        </div>
        <div class="card" style="padding:1.25rem;border-left:3px solid #A5B4FC;">
            <div style="font-size:.75rem;font-weight:700;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.5px;margin-bottom:.5rem;">Produits actifs</div>
            <div style="font-size:1.75rem;font-weight:900;color:#A5B4FC;letter-spacing:-1px;"><?php echo e($activeProducts); ?></div>
            <div style="font-size:.8rem;color:rgba(255,255,255,.4);margin-top:.25rem;">/ <?php echo e($totalProducts); ?> total</div>
        </div>
        <div class="card" style="padding:1.25rem;border-left:3px solid #FCD34D;">
            <div style="font-size:.75rem;font-weight:700;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.5px;margin-bottom:.5rem;">En attente</div>
            <div style="font-size:1.75rem;font-weight:900;color:#FCD34D;letter-spacing:-1px;"><?php echo e($pendingProducts); ?></div>
            <div style="font-size:.8rem;color:rgba(255,255,255,.4);margin-top:.25rem;">validation admin</div>
        </div>
        <div class="card" style="padding:1.25rem;border-left:3px solid <?php echo e($outOfStock > 0 ? '#FF6B63' : 'rgba(255,255,255,.2)'); ?>;">
            <div style="font-size:.75rem;font-weight:700;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:.5px;margin-bottom:.5rem;">Rupture stock</div>
            <div style="font-size:1.75rem;font-weight:900;color:<?php echo e($outOfStock > 0 ? '#FF6B63' : 'rgba(255,255,255,.4)'); ?>;letter-spacing:-1px;"><?php echo e($outOfStock); ?></div>
            <div style="font-size:.8rem;color:rgba(255,255,255,.4);margin-top:.25rem;"><?php echo e($lowStock); ?> en stock faible</div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;margin-bottom:2rem;">
        <div>
            <h2 style="font-size:1rem;font-weight:800;color:white;margin:0 0 1rem;display:flex;align-items:center;gap:.5rem;">
                <i class="fa-solid fa-boxes-stacked" style="color:#FF2D20;"></i> Mes produits
            </h2>
            <?php if($products->isEmpty()): ?>
            <div class="card" style="padding:3rem;text-align:center;">
                <i class="fa-solid fa-box-open" style="font-size:2.5rem;color:rgba(255,255,255,.2);display:block;margin-bottom:1rem;"></i>
                <p style="color:rgba(255,255,255,.4);margin:0 0 1rem;">Vous n'avez pas encore de produits</p>
                <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Ajouter un produit</a>
            </div>
            <?php else: ?>
            <div class="card" style="overflow:hidden;">
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr style="border-bottom:1px solid rgba(255,255,255,.08);">
                                <th style="padding:.75rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;">Produit</th>
                                <th style="padding:.75rem 1rem;text-align:center;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;">Statut</th>
                                <th style="padding:.75rem 1rem;text-align:center;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;">Stock</th>
                                <th style="padding:.75rem 1rem;text-align:center;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;">Vendus</th>
                                <th style="padding:.75rem 1rem;text-align:right;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;">Revenus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr style="border-bottom:1px solid rgba(255,255,255,.04);" onmouseover="this.style.background='rgba(255,255,255,.03)'" onmouseout="this.style.background='transparent'">
                                <td style="padding:.75rem 1rem;">
                                    <div style="display:flex;align-items:center;gap:.75rem;">
                                        <img src="<?php echo e($product->image_url); ?>" style="width:40px;height:32px;object-fit:cover;border-radius:6px;flex-shrink:0;">
                                        <div>
                                            <a href="<?php echo e(route('products.show', $product->slug)); ?>" style="font-weight:700;font-size:.875rem;color:white;text-decoration:none;display:block;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="<?php echo e($product->title); ?>">
                                                <?php echo e($product->title); ?>

                                                <?php if(($product->type ?? 'product') === 'service'): ?>
                                                <span style="font-size:.65rem;background:rgba(99,102,241,.15);color:#a5b4fc;padding:.1rem .3rem;border-radius:4px;">SVC</span>
                                                <?php endif; ?>
                                            </a>
                                            <div style="font-size:.75rem;color:rgba(255,255,255,.35);"><?php echo e($product->formatted_price); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding:.75rem 1rem;text-align:center;">
                                    <?php if($product->is_active): ?>
                                        <span style="background:rgba(52,211,153,.15);color:#34D399;padding:.2rem .6rem;border-radius:999px;font-size:.7rem;font-weight:700;">Actif</span>
                                    <?php else: ?>
                                        <span style="background:rgba(252,211,77,.15);color:#FCD34D;padding:.2rem .6rem;border-radius:999px;font-size:.7rem;font-weight:700;">En attente</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding:.75rem 1rem;text-align:center;">
                                    <?php if(($product->type ?? 'product') === 'service'): ?>
                                        <span style="color:#a5b4fc;font-size:.75rem;font-weight:600;">Disponible</span>
                                    <?php elseif($product->stock == 0): ?>
                                        <span style="color:#FF6B63;font-weight:700;font-size:.875rem;">0 <i class="fa-solid fa-triangle-exclamation" style="font-size:.7rem;"></i></span>
                                    <?php elseif($product->stock <= 5): ?>
                                        <span style="color:#FCD34D;font-weight:700;font-size:.875rem;"><?php echo e($product->stock); ?></span>
                                    <?php else: ?>
                                        <span style="color:#34D399;font-weight:700;font-size:.875rem;"><?php echo e($product->stock); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding:.75rem 1rem;text-align:center;font-weight:700;color:white;font-size:.875rem;"><?php echo e($product->total_sold ?? 0); ?></td>
                                <td style="padding:.75rem 1rem;text-align:right;font-weight:700;color:#FF2D20;font-size:.875rem;"><?php echo e(number_format($product->total_revenue ?? 0, 2, ',', ' ')); ?> DT</td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot>
                            <tr style="border-top:1px solid rgba(255,255,255,.1);background:rgba(255,255,255,.03);">
                                <td colspan="3" style="padding:.875rem 1rem;font-size:.8125rem;color:rgba(255,255,255,.4);">Total (<?php echo e($totalProducts); ?> produits)</td>
                                <td style="padding:.875rem 1rem;text-align:center;font-weight:800;color:white;"><?php echo e($totalSold); ?></td>
                                <td style="padding:.875rem 1rem;text-align:right;font-weight:800;color:#FF2D20;"><?php echo e(number_format($totalRevenue, 2, ',', ' ')); ?> DT</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div style="display:flex;flex-direction:column;gap:1.5rem;">
            <div>
                <h2 style="font-size:1rem;font-weight:800;color:white;margin:0 0 1rem;display:flex;align-items:center;gap:.5rem;">
                    <i class="fa-solid fa-trophy" style="color:#FCD34D;"></i> Top ventes
                </h2>
                <div class="card" style="padding:1rem;">
                    <?php $__empty_1 = true; $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div style="display:flex;align-items:center;gap:.75rem;padding:.5rem 0;<?php echo e(!$loop->last ? 'border-bottom:1px solid rgba(255,255,255,.06);' : ''); ?>">
                        <span style="font-size:.75rem;font-weight:800;color:<?php echo e($i==0?'#FCD34D':($i==1?'rgba(255,255,255,.5)':($i==2?'#CD7F32':'rgba(255,255,255,.3)'))); ?>;width:16px;text-align:center;">#<?php echo e($i+1); ?></span>
                        <img src="<?php echo e($p->image_url); ?>" style="width:32px;height:26px;object-fit:cover;border-radius:4px;flex-shrink:0;">
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:.8125rem;font-weight:600;color:white;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo e($p->title); ?></div>
                            <div style="font-size:.7rem;color:rgba(255,255,255,.35);"><?php echo e($p->total_sold ?? 0); ?> vendus</div>
                        </div>
                        <span style="font-size:.8rem;font-weight:700;color:#FF2D20;flex-shrink:0;"><?php echo e(number_format($p->total_revenue ?? 0, 0, ',', ' ')); ?> DT</span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p style="color:rgba(255,255,255,.3);font-size:.875rem;text-align:center;padding:1rem 0;">Aucune vente pour le moment</p>
                    <?php endif; ?>
                </div>
            </div>

            <?php $alertProducts = $products->where('stock', '<=', 5)->where('stock', '>', 0)->sortBy('stock'); ?>
            <?php if($alertProducts->count() > 0): ?>
            <div>
                <h2 style="font-size:1rem;font-weight:800;color:white;margin:0 0 1rem;display:flex;align-items:center;gap:.5rem;">
                    <i class="fa-solid fa-triangle-exclamation" style="color:#FF6B63;"></i> Alertes stock
                </h2>
                <div class="card" style="padding:1rem;border-color:rgba(255,45,32,.2);">
                    <?php $__currentLoopData = $alertProducts->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:.5rem 0;<?php echo e(!$loop->last ? 'border-bottom:1px solid rgba(255,255,255,.06);' : ''); ?>">
                        <span style="font-size:.8125rem;color:rgba(255,255,255,.75);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:140px;"><?php echo e($p->title); ?></span>
                        <span style="background:rgba(252,211,77,.15);color:#FCD34D;padding:.2rem .5rem;border-radius:6px;font-size:.7rem;font-weight:700;flex-shrink:0;"><?php echo e($p->stock); ?> restant(s)</span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div style="margin-bottom:2rem;">
        <h2 style="font-size:1rem;font-weight:800;color:white;margin:0 0 1rem;display:flex;align-items:center;gap:.5rem;">
            <i class="fa-solid fa-clock-rotate-left" style="color:#FF2D20;"></i> Dernières ventes
        </h2>
        <?php if($recentSales->isEmpty()): ?>
        <div class="card" style="padding:2rem;text-align:center;">
            <p style="color:rgba(255,255,255,.4);margin:0;">Aucune vente validée pour le moment.</p>
        </div>
        <?php else: ?>
        <div class="card" style="overflow:hidden;">
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;">
                    <thead>
                        <tr style="border-bottom:1px solid rgba(255,255,255,.08);">
                            <th style="padding:.75rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;">Produit</th>
                            <th style="padding:.75rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;">Acheteur</th>
                            <th style="padding:.75rem 1rem;text-align:center;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;">Qté</th>
                            <th style="padding:.75rem 1rem;text-align:right;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;">Montant</th>
                            <th style="padding:.75rem 1rem;text-align:right;font-size:.75rem;font-weight:700;color:rgba(255,255,255,.4);text-transform:uppercase;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $recentSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr style="border-bottom:1px solid rgba(255,255,255,.04);" onmouseover="this.style.background='rgba(255,255,255,.03)'" onmouseout="this.style.background='transparent'">
                            <td style="padding:.75rem 1rem;">
                                <div style="display:flex;align-items:center;gap:.625rem;">
                                    <img src="<?php echo e($sale->product->image_url); ?>" style="width:36px;height:28px;object-fit:cover;border-radius:4px;flex-shrink:0;">
                                    <span style="font-size:.875rem;font-weight:600;color:white;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo e($sale->product->title); ?></span>
                                </div>
                            </td>
                            <td style="padding:.75rem 1rem;">
                                <div style="display:flex;align-items:center;gap:.5rem;">
                                    <img src="<?php echo e($sale->order->user->avatar_url); ?>" style="width:24px;height:24px;border-radius:50%;object-fit:cover;">
                                    <span style="font-size:.875rem;color:rgba(255,255,255,.7);"><?php echo e($sale->order->user->name); ?></span>
                                </div>
                            </td>
                            <td style="padding:.75rem 1rem;text-align:center;font-size:.875rem;font-weight:700;color:white;">× <?php echo e($sale->quantity); ?></td>
                            <td style="padding:.75rem 1rem;text-align:right;font-weight:700;color:#FF2D20;"><?php echo e($sale->formatted_subtotal); ?></td>
                            <td style="padding:.75rem 1rem;text-align:right;font-size:.75rem;color:rgba(255,255,255,.4);"><?php echo e($sale->created_at->diffForHumans()); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php if($monthlyRevenue->count() > 0): ?>
    <div>
        <h2 style="font-size:1rem;font-weight:800;color:white;margin:0 0 1rem;display:flex;align-items:center;gap:.5rem;">
            <i class="fa-solid fa-chart-line" style="color:#FF2D20;"></i> Revenus mensuels (6 derniers mois)
        </h2>
        <div class="card" style="padding:1.5rem;">
            <canvas id="revenueChart" style="max-height:250px;"></canvas>
        </div>
    </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script>
<?php if($monthlyRevenue->count() > 0): ?>
var labels = [<?php echo $monthlyRevenue->map(fn($m) => '"' . ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'][$m->month-1] . ' ' . $m->year . '"')->join(','); ?>];
var revenues = [<?php echo $monthlyRevenue->pluck('revenue')->map(fn($r) => round((float)$r, 2))->join(','); ?>];
var units = [<?php echo $monthlyRevenue->pluck('units')->join(','); ?>];
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Revenus (DT)',
            data: revenues,
            backgroundColor: 'rgba(255,45,32,0.7)',
            borderColor: '#FF2D20',
            borderWidth: 2,
            borderRadius: 6,
        },{
            label: 'Unités vendues',
            data: units,
            type: 'line',
            borderColor: '#34D399',
            backgroundColor: 'rgba(52,211,153,0.1)',
            borderWidth: 2,
            pointBackgroundColor: '#34D399',
            yAxisID: 'y1',
            tension: 0.3,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: true, labels: { color: 'rgba(255,255,255,.6)', font: { size: 12 } } } },
        scales: {
            x: { ticks: { color: 'rgba(255,255,255,.5)' }, grid: { color: 'rgba(255,255,255,.06)' } },
            y: { ticks: { color: 'rgba(255,255,255,.5)', callback: v => v + ' DT' }, grid: { color: 'rgba(255,255,255,.06)' } },
            y1: { position: 'right', ticks: { color: 'rgba(52,211,153,.7)' }, grid: { drawOnChartArea: false } }
        }
    }
});
<?php endif; ?>
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/vendor/dashboard.blade.php ENDPATH**/ ?>