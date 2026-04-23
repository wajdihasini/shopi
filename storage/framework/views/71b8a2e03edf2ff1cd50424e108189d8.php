<?php if($paginator->hasPages()): ?>
<div style="display:flex;align-items:center;justify-content:center;gap:1rem;margin-top:1.5rem;flex-wrap:wrap;">
    <?php if($paginator->onFirstPage()): ?>
        <span style="padding:.5rem 1.5rem;border-radius:8px;border:1.5px solid #e2e8f0;color:#cbd5e1;font-size:.875rem;font-weight:600;cursor:not-allowed;">← Précédent</span>
    <?php else: ?>
        <a href="<?php echo e($paginator->previousPageUrl()); ?>"
           style="padding:.5rem 1.5rem;border-radius:8px;border:1.5px solid #e2e8f0;color:#64748b;text-decoration:none;font-size:.875rem;font-weight:600;transition:all .2s;"
           onmouseover="this.style.borderColor='#FF2D20';this.style.color='#FF2D20'"
           onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#64748b'">← Précédent</a>
    <?php endif; ?>
    <span style="font-size:.8125rem;color:#94a3b8;padding:.5rem .75rem;background:#f8fafc;border-radius:8px;border:1px solid #e2e8f0;">Page <?php echo e($paginator->currentPage()); ?></span>
    <?php if($paginator->hasMorePages()): ?>
        <a href="<?php echo e($paginator->nextPageUrl()); ?>"
           style="padding:.5rem 1.5rem;border-radius:8px;background:#FF2D20;color:white;text-decoration:none;font-size:.875rem;font-weight:700;box-shadow:0 2px 8px rgba(255,45,32,.3);transition:all .2s;"
           onmouseover="this.style.background='#CC1F14'"
           onmouseout="this.style.background='#FF2D20'">Suivant →</a>
    <?php else: ?>
        <span style="padding:.5rem 1.5rem;border-radius:8px;background:#f1f5f9;color:#cbd5e1;font-size:.875rem;font-weight:600;cursor:not-allowed;">Suivant →</span>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/pagination/simple.blade.php ENDPATH**/ ?>