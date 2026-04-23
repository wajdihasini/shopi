<?php $__env->startSection('title', 'Accueil'); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* ══ HERO ══ */
.hero-section {
    min-height: calc(100vh - 68px);
    display: flex;
    align-items: center;
    padding: 3rem 2rem;
    position: relative;
}

.hero-grid {
    max-width: 1280px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 5rem;
    align-items: center;
    width: 100%;
}

/* ── Floating product cards ── */
.products-showcase {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
    position: relative;
}

.showcase-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    text-decoration: none;
    display: block;
}

.showcase-card:hover {
    
    border-color: rgba(255,45,32,0.5);
    box-shadow: 0 25px 60px rgba(0,0,0,0.4), 0 0 0 1px rgba(255,45,32,0.2), 0 0 40px rgba(255,45,32,0.1);
}

.showcase-card:nth-child(1) {  }
.showcase-card:nth-child(2) {  }
.showcase-card:nth-child(3) {  }
.showcase-card:nth-child(4) {  }


    50%      {  }
}

.showcase-card:hover {  }

.showcase-img {
    width: 100%;
    aspect-ratio: 4/3;
    object-fit: cover;
    display: block;
    transition: transform 0.5s ease;
}

.showcase-card:hover .showcase-img {  }

.showcase-body {
    padding: 1rem 1.125rem 1.125rem;
}

.showcase-cat {
    font-size: 0.65rem;
    font-weight: 800;
    color: var(--red);
    text-
    letter-spacing: 1.5px;
    margin-bottom: 0.375rem;
}

.showcase-name {
    font-size: 0.875rem;
    font-weight: 700;
    color: white;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 0.375rem;
}

.showcase-price {
    font-size: 1rem;
    font-weight: 900;
    color: var(--red);
    letter-spacing: -0.5px;
}

.showcase-badge {
    position: absolute;
    top: 0.75rem;
    right: 0.75rem;
    background: var(--red);
    color: white;
    font-size: 0.6rem;
    font-weight: 900;
    padding: 0.25rem 0.5rem;
    border-radius: 999px;
    text-
    letter-spacing: 1px;
    box-shadow: 0 4px 12px rgba(255,45,32,0.5);
    
}


    50%      { box-shadow: 0 4px 20px rgba(255,45,32,0.8); }
}

/* ── Hero center glow ── */
.products-showcase::before {
    content: '';
    position: absolute;
    top: 50%; left: 50%;
    
    width: 300px; height: 300px;
    background: radial-gradient(circle, rgba(255,45,32,0.15) 0%, transparent 70%);
    pointer-events: none;
    z-index: 0;
}

/* ── Animated counter ── */
.stat-item { text-align: left; }

.stat-number {
    font-size: 2rem;
    font-weight: 900;
    color: white;
    letter-spacing: -1.5px;
    line-height: 1;
    display: block;
}

.stat-label {
    font-size: 0.8rem;
    color: rgba(255,255,255,0.45);
    font-weight: 600;
    margin-top: 0.25rem;
}

/* ══ CATEGORIES ══ */
.cat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px,1fr));
    gap: 1rem;
}

.cat-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
    padding: 1.5rem 1rem;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 16px;
    text-decoration: none;
    color: white;
    font-weight: 700;
    font-size: 0.875rem;
    text-align: center;
    transition: all 0.25s cubic-bezier(0.34,1.56,0.64,1);
    position: relative;
    overflow: hidden;
}

.cat-item::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(255,45,32,0.1), transparent);
    opacity: 0;
    transition: opacity 0.25s;
}

.cat-item:hover {
    border-color: rgba(255,45,32,0.4);
    
    box-shadow: 0 15px 40px rgba(0,0,0,0.3), 0 0 20px rgba(255,45,32,0.1);
    color: white;
}

.cat-item:hover::before { opacity: 1; }

.cat-icon {
    width: 54px; height: 54px;
    background: linear-gradient(135deg, var(--red), #CC1F14);
    border-radius: 15px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.375rem;
    box-shadow: 0 8px 20px rgba(255,45,32,0.4);
    transition: transform 0.25s;
    position: relative;
    z-index: 1;
}

.cat-item:hover .cat-icon {  }

.cat-name { position: relative; z-index: 1; }

.cat-count {
    font-size: 0.7rem;
    color: rgba(255,255,255,0.35);
    font-weight: 400;
    position: relative;
    z-index: 1;
}

/* ══ PRODUCTS SECTION ══ */
.products-section { padding: 4rem 2rem 5rem; }

.section-header {
    max-width: 1280px;
    margin: 0 auto 2.5rem;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
}

/* ══ TRUST STRIP ══ */
.trust-strip {
    background: rgba(0,0,0,0.35);
    border-top: 1px solid rgba(255,255,255,0.05);
    border-bottom: 1px solid rgba(255,255,255,0.05);
    padding: 2rem;
}

.trust-grid {
    max-width: 1280px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(4,1fr);
    gap: 1.5rem;
}

.trust-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 14px;
    transition: all 0.2s;
}

.trust-item:hover {
    border-color: rgba(255,45,32,0.25);
    background: rgba(255,45,32,0.05);
}

.trust-icon {
    width: 44px; height: 44px;
    background: rgba(255,45,32,0.12);
    border: 1px solid rgba(255,45,32,0.25);
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    color: var(--red); font-size: 1.125rem;
    flex-shrink: 0;
}

@media (max-width: 1024px) {
    .hero-grid { grid-template-columns: 1fr; gap: 3rem; }
    .trust-grid { grid-template-columns: repeat(2,1fr); }
}

@media (max-width: 640px) {
    .hero-section { padding: 2rem 1rem; min-height: auto; }
    .trust-grid { grid-template-columns: 1fr; }
    .cat-grid { grid-template-columns: repeat(3,1fr); }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<section class="hero-section">
    <div class="hero-grid">

        
        <div class="animate-in">
            <div class="section-tag">
                <i class="fa-solid fa-fire"></i> Nouvelle saison — Jusqu'à -50%
            </div>

            <h1 style="font-size:clamp(2.75rem,5vw,4.25rem);font-weight:900;line-height:1.05;letter-spacing:-2.5px;margin-bottom:1.5rem;">
                Découvrez les<br>
                <span style="color:var(--red);text-shadow:0 0 40px rgba(255,45,32,.4);">meilleures</span><br>
                offres en ligne
            </h1>

            <p style="color:rgba(255,255,255,.5);font-size:1.0625rem;line-height:1.8;max-width:440px;margin-bottom:2.5rem;">
                <strong style="color:white;">Shopi</strong> — votre destination shopping ultime. Des milliers de produits, des vendeurs de confiance.
            </p>

            <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:3.5rem;">
                <a href="<?php echo e(route('catalogue')); ?>" class="btn btn-primary btn-xl">
                    <i class="fa-solid fa-magnifying-glass"></i> Explorer le catalogue
                </a>
                <?php if(auth()->guard()->guest()): ?>
                <a href="<?php echo e(route('register')); ?>" class="btn btn-outline btn-xl">
                    <i class="fa-solid fa-store"></i> Vendre sur Shopi
                </a>
                <?php endif; ?>
            </div>

            
            <div style="display:flex;gap:3rem;padding-top:2rem;border-top:1px solid rgba(255,255,255,.07);">
                <div class="stat-item">
                    <span class="stat-number" data-target="<?php echo e(\App\Models\Product::active()->count()); ?>" id="cnt-products">0</span>
                    <span class="stat-label">Produits</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" data-target="<?php echo e(\App\Models\User::count()); ?>" id="cnt-users">0</span>
                    <span class="stat-label">Vendeurs</span>
                </div>
                
                <div class="stat-item">
                    <span class="stat-number">4.9★</span>
                    <span class="stat-label">Note moyenne</span>
                </div>
            </div>
        </div>

        
        <div class="products-showcase animate-in" style="">
            <?php $__currentLoopData = $featuredProducts->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="showcase-card">
                <div style="position:relative;overflow:hidden;">
                    <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->title); ?>" class="showcase-img" loading="<?php echo e($i > 1 ? 'lazy' : 'eager'); ?>">
                    <?php if($i === 0): ?>
                    <span class="showcase-badge">New</span>
                    <?php elseif($i === 1): ?>
                    <span class="showcase-badge" style="background:linear-gradient(135deg,#f59e0b,#d97706);">Top</span>
                    <?php endif; ?>
                    <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.6) 0%,transparent 60%);pointer-events:none;"></div>
                </div>
                <div class="showcase-body">
                    <div class="showcase-cat"><?php echo e($product->category?->name); ?> <?php if(($product->type ?? 'product') === 'service'): ?><span style="margin-left:.25rem;font-size:.65rem;background:rgba(99,102,241,.15);color:#a5b4fc;padding:.1rem .35rem;border-radius:4px;font-weight:700;">SVC</span><?php endif; ?></div>
                    <div class="showcase-name"><?php echo e($product->title); ?></div>
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <span class="showcase-price"><?php echo e($product->formatted_price); ?></span>
                        <?php if($product->average_rating > 0): ?>
                        <span style="font-size:.75rem;color:rgba(255,255,255,.5);display:flex;align-items:center;gap:.25rem;">
                            <i class="fa-solid fa-star" style="color:#fbbf24;font-size:.7rem;"></i>
                            <?php echo e($product->average_rating); ?>

                        </span>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

    </div>
</section>


<div class="trust-strip">
    <div class="trust-grid">
        <?php $__currentLoopData = [
            ['fa-truck-fast',    'Livraison rapide',   '24-48h partout en Tunisie'],
            ['fa-shield-halved', 'Paiement sécurisé',  'Transactions protégées'],
            ['fa-rotate-left',   'Retour gratuit',     '30 jours garantis'],
            ['fa-headset',       'Support 24/7',       'Toujours à votre écoute'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="trust-item">
            <div class="trust-icon"><i class="fa-solid <?php echo e($t[0]); ?>"></i></div>
            <div>
                <div style="font-weight:700;font-size:.9rem;color:white;"><?php echo e($t[1]); ?></div>
                <div style="font-size:.8rem;color:rgba(255,255,255,.4);margin-top:.125rem;"><?php echo e($t[2]); ?></div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>


<section style="padding:4rem 2rem;">
    <div style="max-width:1280px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:2.5rem;">
            <div class="section-tag"><i class="fa-solid fa-tags"></i> Catégories</div>
            <h2 class="section-title">Parcourir par <span>catégorie</span></h2>
        </div>

        <?php
        $catIcons = [
            'Électronique'     => 'fa-microchip',
            'Mode & Vêtements' => 'fa-shirt',
            'Maison & Déco'    => 'fa-couch',
            'Livres'           => 'fa-book',
            'Sport & Loisirs'  => 'fa-dumbbell',
            'Beauté & Santé'   => 'fa-spa',
        ];
        ?>

        <div class="cat-grid">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('catalogue', ['category' => $cat->id])); ?>" class="cat-item">
                <div class="cat-icon">
                    <i class="fa-solid <?php echo e($catIcons[$cat->name] ?? 'fa-tag'); ?>"></i>
                </div>
                <span class="cat-name"><?php echo e($cat->name); ?></span>
                <span class="cat-count"><?php echo e($cat->products_count); ?> produit(s)</span>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section class="products-section">
    <div class="section-header">
        <div>
            <div class="section-tag"><i class="fa-solid fa-sparkles"></i> Sélection</div>
            <h2 class="section-title" style="margin:0;">Nouveaux <span>arrivages</span></h2>
        </div>
        <a href="<?php echo e(route('catalogue')); ?>" class="btn btn-outline">
            Voir tout <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

    <div style="max-width:1280px;margin:0 auto;">
        <div class="grid grid-cols-4 gap-6">
            <?php $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('partials.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// ── Animated counters
function animateCounter(el, target, suffix = '') {
    const duration = 1800;
    const start = performance.now();
    const startVal = 0;

    function update(now) {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3); // easeOutCubic
        const current = Math.floor(eased * target);
        el.textContent = current.toLocaleString('fr-FR') + (progress === 1 ? suffix : '');
        if (progress < 1) requestAnimationFrame(update);
    }
    requestAnimationFrame(update);
}

// Trigger on scroll into view
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            document.querySelectorAll('[data-target]').forEach(el => {
                animateCounter(el, parseInt(el.dataset.target));
            });
            observer.disconnect();
        }
    });
}, { threshold: 0.3 });

const statsEl = document.querySelector('[data-target]');
if (statsEl) observer.observe(statsEl.closest('.stat-item') || statsEl);
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/home.blade.php ENDPATH**/ ?>