<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Shopi'); ?> — Boutique en ligne</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous">
    <style>
/* ══ Variables ══ */
:root {
    --red:    #FF2D20;
    --dark:   #0F172A;
    --dark2:  #1E293B;
    --white:  #FFFFFF;
    --border: rgba(255,255,255,0.08);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }

body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, Arial, sans-serif;
    background: #0F172A;
    color: #FFFFFF;
    min-height: 100vh;
    overflow-x: hidden;
}

.site-wrapper { min-height: 100vh; display: flex; flex-direction: column; }

/* ══ NAVBAR ══ */
.navbar {
    position: sticky; top: 0; z-index: 500;
    height: 68px;
    background: #0F172A;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    display: flex; align-items: center;
    padding: 0 2rem; gap: 2rem;
}

.navbar-brand { font-size: 1.625rem; font-weight: 900; letter-spacing: -1px; text-decoration: none; display: flex; align-items: center; gap: 0.5rem; }
.brand-icon { width: 34px; height: 34px; background: #FF2D20; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1rem; box-shadow: 0 4px 12px rgba(255,45,32,.4); }
.brand-text { color: #FFFFFF; }
.brand-text span { color: #FF2D20; }

.navbar-links { display: flex; align-items: center; gap: 0.25rem; flex: 1; }
.nav-link { padding: 0.5rem 0.875rem; border-radius: 8px; font-size: 0.875rem; font-weight: 600; color: rgba(255,255,255,.6); text-decoration: none; position: relative; }
.nav-link:hover, .nav-link.active { color: #FFFFFF; background: rgba(255,255,255,.07); }
.nav-link.active::after { content: ''; position: absolute; bottom: -2px; left: 50%; transform: translateX(-50%); width: 20px; height: 2px; background: #FF2D20; border-radius: 999px; }

/* Search */
.search-wrapper { position: relative; width: 300px; }
.search-input { width: 100%; padding: .5rem 1rem .5rem 2.5rem; background: rgba(255,255,255,.06); border: 1.5px solid rgba(255,255,255,.1); border-radius: 10px; font-size: .875rem; color: #fff; outline: none; font-family: inherit; }
.search-input::placeholder { color: rgba(255,255,255,.35); }
.search-input:focus { background: rgba(255,255,255,.1); border-color: #FF2D20; box-shadow: 0 0 0 3px rgba(255,45,32,.15); }
.search-icon { position: absolute; left: .75rem; top: 50%; transform: translateY(-50%); color: rgba(255,255,255,.35); font-size: .8rem; }
.search-results { position: absolute; top: calc(100% + 8px); left: 0; right: 0; background: #1E293B; border: 1px solid rgba(255,255,255,.1); border-radius: 14px; box-shadow: 0 20px 60px rgba(0,0,0,.5); z-index: 9999; overflow: hidden; display: none; }
.search-results.active { display: block; }
.search-result-item { display: flex; align-items: center; gap: .75rem; padding: .75rem 1rem; text-decoration: none; color: #fff; border-bottom: 1px solid rgba(255,255,255,.04); }
.search-result-item:hover { background: rgba(255,255,255,.05); }
.search-result-item img { width: 40px; height: 32px; object-fit: cover; border-radius: 6px; }

/* Navbar actions */
.navbar-actions { display: flex; align-items: center; gap: .5rem; margin-left: auto; }
.nav-btn { position: relative; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 10px; border: 1.5px solid rgba(255,255,255,.1); background: rgba(255,255,255,.05); color: rgba(255,255,255,.7); font-size: 1rem; cursor: pointer; text-decoration: none; }
.nav-btn:hover { border-color: #FF2D20; color: #FF2D20; background: rgba(255,45,32,.1); }
.cart-badge { position: absolute; top: -5px; right: -5px; background: #FF2D20; color: white; font-size: 9px; font-weight: 800; width: 17px; height: 17px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #0F172A; }

/* Dropdown */
.avatar-dropdown { position: relative; }
.avatar-btn { display: flex; align-items: center; gap: .5rem; padding: .375rem .75rem .375rem .375rem; background: rgba(255,255,255,.06); border: 1.5px solid rgba(255,255,255,.1); border-radius: 10px; cursor: pointer; font-size: .875rem; font-weight: 600; color: #fff; font-family: inherit; }
.avatar-btn:hover { border-color: #FF2D20; background: rgba(255,45,32,.08); }
.avatar-img { width: 28px; height: 28px; border-radius: 50%; object-fit: cover; border: 2px solid #FF2D20; }

.dropdown-menu {
    position: absolute;
    right: 0;
    top: calc(100% + 8px);
    background: #1E293B;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 14px;
    box-shadow: 0 20px 60px rgba(0,0,0,.6);
    min-width: 220px;
    overflow: hidden;
    opacity: 0;
    transform: translateY(-8px);
    pointer-events: none;
    transition: opacity .2s ease, transform .2s ease;
    z-index: 9999;
}
.dropdown-menu.open { opacity: 1; transform: translateY(0); pointer-events: all; }
.dropdown-item { display: flex; align-items: center; gap: .625rem; padding: .625rem 1rem; font-size: .875rem; color: rgba(255,255,255,.8); text-decoration: none; }
.dropdown-item:hover { background: rgba(255,255,255,.07); color: #fff; }
.dropdown-item.danger { color: #FF2D20; }
.dropdown-item.danger:hover { background: rgba(255,45,32,.1); }
.dropdown-divider { height: 1px; background: rgba(255,255,255,.07); margin: .25rem 0; }

/* ══ BUTTONS ══ */
.btn { display: inline-flex; align-items: center; gap: .5rem; padding: .625rem 1.375rem; border-radius: 10px; font-size: .875rem; font-weight: 700; border: none; cursor: pointer; text-decoration: none; white-space: nowrap; font-family: inherit; }
.btn-primary { background: #FF2D20; color: white; box-shadow: 0 4px 12px rgba(255,45,32,.35); }
.btn-primary:hover { background: #CC1F14; }
.btn-outline { background: transparent; color: #fff; border: 1.5px solid rgba(255,255,255,.2); }
.btn-outline:hover { border-color: #FF2D20; color: #FF2D20; }
.btn-ghost { background: rgba(255,255,255,.06); color: rgba(255,255,255,.8); border: 1.5px solid rgba(255,255,255,.08); }
.btn-ghost:hover { background: rgba(255,255,255,.1); color: #fff; }
.btn-sm  { padding: .375rem .875rem; font-size: .8125rem; border-radius: 8px; }
.btn-lg  { padding: .875rem 2rem; font-size: 1rem; border-radius: 14px; }
.btn-xl  { padding: 1rem 2.5rem; font-size: 1.0625rem; border-radius: 14px; }

/* ══ CARDS ══ */
.card { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.08); border-radius: 18px; overflow: hidden; }
.card:hover { border-color: rgba(255,45,32,.3); box-shadow: 0 16px 40px rgba(0,0,0,.3); }
.product-card { display: flex; flex-direction: column; }
.product-card-image { position: relative; aspect-ratio: 4/3; overflow: hidden; }
.product-card-image img { width: 100%; height: 100%; object-fit: cover; }
.product-card-overlay { position: absolute; inset: 0; background: rgba(0,0,0,0); display: flex; align-items: center; justify-content: center; gap: .5rem; }
.product-card:hover .product-card-overlay { background: rgba(0,0,0,.45); }
.product-card-overlay .btn { opacity: 0; }
.product-card:hover .product-card-overlay .btn { opacity: 1; }
.product-card-body { padding: 1.25rem; flex: 1; display: flex; flex-direction: column; }
.product-category { font-size: .7rem; font-weight: 800; color: #FF2D20; text-transform: uppercase; letter-spacing: 1px; margin-bottom: .375rem; }
.product-title { font-weight: 700; font-size: .9375rem; color: #fff; text-decoration: none; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: .5rem; }
.product-title:hover { color: #FF2D20; }
.product-rating { display: flex; align-items: center; gap: .375rem; margin-bottom: .75rem; font-size: .8125rem; }
.stars { color: #FBBF24; }
.rating-count { color: rgba(255,255,255,.4); }
.product-footer { display: flex; align-items: center; justify-content: space-between; margin-top: auto; }
.product-price { font-size: 1.25rem; font-weight: 900; color: #FF2D20; }

/* ══ BADGES ══ */
.badge { display: inline-flex; align-items: center; padding: .25rem .625rem; border-radius: 999px; font-size: .75rem; font-weight: 700; }
.badge-primary { background: rgba(255,45,32,.12); color: #FF2D20; }
.badge-success { background: rgba(16,185,129,.12); color: #34D399; }
.badge-danger  { background: rgba(255,45,32,.12); color: #FF6B63; }
.badge-warning { background: rgba(251,191,36,.12); color: #FCD34D; }
.badge-info    { background: rgba(99,102,241,.12); color: #A5B4FC; }

/* ══ FORMS ══ */
.form-group { margin-bottom: 1.25rem; }
.form-label { display: block; font-size: .875rem; font-weight: 700; color: rgba(255,255,255,.8); margin-bottom: .375rem; }
.form-control { width: 100%; padding: .75rem 1rem; background: rgba(255,255,255,.06); border: 1.5px solid rgba(255,255,255,.1); border-radius: 10px; font-size: .875rem; font-family: inherit; color: #fff; outline: none; }
.form-control::placeholder { color: rgba(255,255,255,.3); }
.form-control:focus { background: rgba(255,255,255,.09); border-color: #FF2D20; box-shadow: 0 0 0 3px rgba(255,45,32,.15); }
.form-control.is-invalid { border-color: #FF2D20; }
.invalid-feedback { font-size: .8125rem; color: #FF6B63; margin-top: .25rem; }
textarea.form-control { resize: vertical; min-height: 100px; }
select.form-control { cursor: pointer; }
select.form-control option { background: #1E293B; color: white; }

/* ══ ALERTS ══ */
.alert { padding: .875rem 1.25rem; border-radius: 12px; display: flex; align-items: center; gap: .75rem; font-size: .875rem; font-weight: 600; margin-bottom: 1rem; }
.alert-success { background: rgba(16,185,129,.12); color: #34D399; border: 1px solid rgba(16,185,129,.25); }
.alert-error   { background: rgba(255,45,32,.12);  color: #FF6B63; border: 1px solid rgba(255,45,32,.25); }
.alert-warning { background: rgba(251,191,36,.12); color: #FCD34D; border: 1px solid rgba(251,191,36,.25); }
.alert-info    { background: rgba(99,102,241,.12); color: #A5B4FC; border: 1px solid rgba(99,102,241,.25); }

/* ══ LAYOUT ══ */
.page-container { max-width: 1280px; margin: 0 auto; padding: 2.5rem 1.5rem; }
.grid { display: grid; }
.grid-cols-2 { grid-template-columns: repeat(2,1fr); }
.grid-cols-3 { grid-template-columns: repeat(3,1fr); }
.grid-cols-4 { grid-template-columns: repeat(4,1fr); }
.gap-4 { gap: 1rem; } .gap-6 { gap: 1.5rem; } .gap-8 { gap: 2rem; }
.page-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem; }
.page-title { font-size: 1.75rem; font-weight: 900; color: white; letter-spacing: -.5px; margin: 0; }
.page-subtitle { color: rgba(255,255,255,.45); font-size: .9rem; margin: .25rem 0 0; }
.section-tag { display: inline-flex; align-items: center; gap: .5rem; background: rgba(255,45,32,.12); border: 1px solid rgba(255,45,32,.3); color: #FF2D20; font-size: .75rem; font-weight: 800; padding: .375rem .875rem; border-radius: 999px; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 1rem; }
.section-title { font-size: clamp(1.5rem,3vw,2.5rem); font-weight: 900; color: #fff; letter-spacing: -1px; margin-bottom: .75rem; }
.section-title span { color: #FF2D20; }
.animate-in {}
.animate-fade {}
.text-glow {}
.glow-red {}

/* ══ STAR RATING ══ */
.star-rating { display: flex; flex-direction: row-reverse; gap: 4px; }
.star-rating input { display: none; }
.star-rating label { font-size: 1.75rem; color: rgba(255,255,255,.25); cursor: pointer; }
.star-rating label:hover, .star-rating label:hover ~ label, .star-rating input:checked ~ label { color: #FBBF24; }

/* ══ PAGINATION ══ */
nav[aria-label] { margin-top: 2rem; display: flex; justify-content: center; }
.pagination { gap: .375rem; }
.page-item .page-link { min-width: 38px; height: 38px; padding: 0 .625rem; display: flex; align-items: center; justify-content: center; border-radius: 10px !important; font-size: .875rem; font-weight: 600; border: 1.5px solid rgba(255,255,255,.1) !important; color: rgba(255,255,255,.6) !important; background: rgba(255,255,255,.04) !important; text-decoration: none; }
.page-item .page-link:hover { border-color: #FF2D20 !important; color: #FF2D20 !important; background: rgba(255,45,32,.08) !important; }
.page-item.active .page-link { background: #FF2D20 !important; border-color: #FF2D20 !important; color: white !important; }
.page-item.disabled .page-link { opacity: .3; }

/* ══ FOOTER ══ */
footer { background: #0a0f1a; border-top: 1px solid rgba(255,255,255,.06); padding: 3rem 2rem 1.5rem; margin-top: auto; }
.footer-grid { max-width: 1280px; margin: 0 auto; display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 2rem; margin-bottom: 2rem; }
.footer-link { display: block; color: rgba(255,255,255,.4); text-decoration: none; font-size: .875rem; padding: .25rem 0; }
.footer-link:hover { color: #FF2D20; }
.footer-bottom { max-width: 1280px; margin: 0 auto; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,.06); display: flex; align-items: center; justify-content: space-between; font-size: .8125rem; color: rgba(255,255,255,.3); }

/* ══ CHATBOT ══ */
#shop-chatbot-bubble {
    position: fixed;
    bottom: 1.5rem;
    right: 1.5rem;
    width: 56px;
    height: 56px;
    background: #FF2D20;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
    cursor: pointer;
    box-shadow: 0 4px 20px rgba(255,45,32,.5);
    z-index: 9000;
    border: none;
}
#shop-chatbot-bubble:hover { opacity: .9; }
.chat-notif-dot { position: absolute; top: -2px; right: -2px; width: 12px; height: 12px; background: #22C55E; border-radius: 50%; border: 2px solid #0F172A; }

#shop-chat-window {
    position: fixed;
    bottom: 5rem;
    right: 1.5rem;
    width: 360px;
    background: #1E293B;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,.6), 0 0 0 1px rgba(255,45,32,.2);
    z-index: 8999;
    display: none;
    flex-direction: column;
    overflow: hidden;
    max-height: 500px;
}
#shop-chat-window.open { display: flex; }
.sc-header { background: #FF2D20; padding: 1rem 1.25rem; display: flex; align-items: center; gap: .75rem; color: white; }
.sc-avatar { width: 36px; height: 36px; background: rgba(255,255,255,.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1rem; }
.sc-name { font-weight: 800; font-size: .9rem; }
.sc-status { font-size: .75rem; opacity: .85; display: flex; align-items: center; gap: .375rem; }
.sc-status::before { content: ''; width: 6px; height: 6px; background: #4ADE80; border-radius: 50%; display: inline-block; }
.sc-messages { flex: 1; overflow-y: auto; padding: 1rem; display: flex; flex-direction: column; gap: .75rem; background: rgba(0,0,0,.2); }
.sc-msg { max-width: 84%; padding: .625rem .875rem; border-radius: 14px; font-size: .875rem; line-height: 1.5; }
.sc-msg.bot { background: rgba(255,255,255,.08); color: rgba(255,255,255,.9); border-radius: 4px 14px 14px 14px; align-self: flex-start; }
.sc-msg.user { background: #FF2D20; color: white; border-radius: 14px 4px 14px 14px; align-self: flex-end; }
.sc-suggestions { display: flex; flex-wrap: wrap; gap: .375rem; padding: .75rem; border-top: 1px solid rgba(255,255,255,.06); }
.sc-suggest { padding: .375rem .75rem; background: rgba(255,45,32,.12); color: #FF6B63; border: 1px solid rgba(255,45,32,.25); border-radius: 999px; font-size: .8rem; font-weight: 600; cursor: pointer; font-family: inherit; }
.sc-suggest:hover { background: #FF2D20; color: white; }
.sc-input-area { display: flex; gap: .5rem; padding: .75rem; border-top: 1px solid rgba(255,255,255,.06); }
.sc-input { flex: 1; padding: .5rem .875rem; background: rgba(255,255,255,.07); border: 1.5px solid rgba(255,255,255,.1); border-radius: 10px; font-size: .875rem; outline: none; font-family: inherit; color: white; }
.sc-input::placeholder { color: rgba(255,255,255,.3); }
.sc-input:focus { border-color: #FF2D20; }
.sc-send { width: 36px; height: 36px; background: #FF2D20; color: white; border: none; border-radius: 10px; cursor: pointer; font-size: .875rem; display: flex; align-items: center; justify-content: center; }
.sc-typing { display: flex; gap: 4px; align-self: flex-start; background: rgba(255,255,255,.08); padding: .75rem 1rem; border-radius: 4px 14px 14px 14px; }
.sc-typing span { width: 7px; height: 7px; background: rgba(255,255,255,.4); border-radius: 50%; }

/* ══ RESPONSIVE ══ */
@media (max-width: 1024px) { .grid-cols-4 { grid-template-columns: repeat(3,1fr); } }
@media (max-width: 768px) { .navbar-links { display: none; } .search-wrapper { width: 180px; } .grid-cols-4,.grid-cols-3 { grid-template-columns: repeat(2,1fr); } .footer-grid { grid-template-columns: 1fr 1fr; } }
@media (max-width: 480px) { .navbar { padding: 0 1rem; } .grid-cols-4,.grid-cols-3,.grid-cols-2 { grid-template-columns: 1fr; } .search-wrapper { display: none; } #shop-chat-window { width: calc(100vw - 3rem); right: 1.5rem; } }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<div class="site-wrapper">


<nav class="navbar">
    <a href="<?php echo e(route('home')); ?>" class="navbar-brand">
        <div class="brand-icon"><i class="fa-solid fa-bolt"></i></div>
        <span class="brand-text">Sho<span>pi</span></span>
    </a>

    <div class="navbar-links">
        <a href="<?php echo e(route('home')); ?>" class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Accueil</a>
        <a href="<?php echo e(route('catalogue')); ?>" class="nav-link <?php echo e(request()->routeIs('catalogue') ? 'active' : ''); ?>">Catalogue</a>
        <?php if(auth()->guard()->check()): ?>
            <?php if(auth()->user()->isAdmin()): ?>
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link" style="color:var(--red);">
                    <i class="fa-solid fa-shield-halved"></i> Admin
                </a>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    
    <div class="search-wrapper">
        <i class="fa-solid fa-magnifying-glass search-icon"></i>
        <input type="text" class="search-input" id="searchInput" placeholder="Rechercher un produit...">
        <div class="search-results" id="searchResults"></div>
    </div>

    <div class="navbar-actions">
        
        <a href="<?php echo e(route('cart.index')); ?>" class="nav-btn" title="Panier">
            <i class="fa-solid fa-bag-shopping"></i>
            <?php $cartCount = count(session('cart', [])); ?>
            <?php if($cartCount > 0): ?>
                <span class="cart-badge"><?php echo e($cartCount); ?></span>
            <?php endif; ?>
        </a>

        <?php if(auth()->guard()->check()): ?>
            
            <a href="<?php echo e(route('wishlist.index')); ?>" class="nav-btn" title="Wishlist">
                <i class="fa-regular fa-heart"></i>
            </a>

            
            <div class="avatar-dropdown">
                <button class="avatar-btn" onclick="toggleDropdown()">
                    <img src="<?php echo e(auth()->user()->avatar_url); ?>" alt="" class="avatar-img">
                    <?php echo e(auth()->user()->name); ?>

                    <i class="fa-solid fa-chevron-down" style="font-size:.7rem;opacity:.6;"></i>
                </button>
                <div class="dropdown-menu" id="userDropdown">
                    <div style="padding:.875rem 1rem;border-bottom:1px solid rgba(255,255,255,.06);">
                        <div style="font-weight:800;font-size:.875rem;"><?php echo e(auth()->user()->name); ?></div>
                        <div style="font-size:.75rem;color:rgba(255,255,255,.4);"><?php echo e(auth()->user()->email); ?></div>
                    </div>
                    <a href="<?php echo e(route('profile.edit')); ?>" class="dropdown-item"><i class="fa-regular fa-user"></i> Mon profil</a>
                    <a href="<?php echo e(route('vendor.dashboard')); ?>" class="dropdown-item"><i class="fa-solid fa-store" style="color:#FF2D20;"></i> Espace vendeur</a>
                    <a href="<?php echo e(route('products.create')); ?>" class="dropdown-item"><i class="fa-solid fa-plus"></i> Publier produit / service</a>
                    <a href="<?php echo e(route('orders.index')); ?>" class="dropdown-item"><i class="fa-solid fa-box"></i> Mes commandes</a>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="dropdown-item danger" style="width:100%;background:none;border:none;cursor:pointer;text-align:left;">
                            <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="btn btn-ghost btn-sm">Connexion</a>
            <a href="<?php echo e(route('register')); ?>" class="btn btn-primary btn-sm">Inscription</a>
        <?php endif; ?>
    </div>
</nav>


<?php if(session('success') || session('error') || session('warning')): ?>
    <div style="max-width:1280px;margin:.75rem auto;padding:0 1.5rem;position:relative;z-index:10;">
        <?php if(session('success')): ?>
        <div class="alert alert-success animate-in">
            <i class="fa-solid fa-circle-check"></i> <?php echo e(session('success')); ?>

        </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
        <div class="alert alert-error animate-in">
            <i class="fa-solid fa-circle-exclamation"></i> <?php echo e(session('error')); ?>

        </div>
        <?php endif; ?>
        <?php if(session('warning')): ?>
        <div class="alert alert-warning animate-in">
            <i class="fa-solid fa-triangle-exclamation"></i> <?php echo e(session('warning')); ?>

        </div>
        <?php endif; ?>
    </div>
<?php endif; ?>


<main style="flex:1;position:relative;z-index:1;">
    <?php echo $__env->yieldContent('content'); ?>
</main>


<footer>
    <div class="footer-grid">
        <div>
            <div style="font-size:1.5rem;font-weight:900;color:var(--white);margin-bottom:.75rem;display:flex;align-items:center;gap:.5rem;">
                <div class="brand-icon" style="width:30px;height:30px;font-size:.875rem;"><i class="fa-solid fa-bolt"></i></div>
                Sho<span style="color:var(--red);">pi</span>
            </div>
            <p style="font-size:.875rem;color:rgba(255,255,255,.4);line-height:1.7;max-width:260px;">
                La boutique en ligne nouvelle génération. Achetez, vendez, découvrez.
            </p>
            <div style="display:flex;gap:.75rem;margin-top:1rem;">
                <a href="#" style="color:var(--red);font-size:1.125rem;transition:opacity .2s;" onmouseover="this.style.opacity='.7'" onmouseout="this.style.opacity='1'"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" style="color:var(--red);font-size:1.125rem;" onmouseover="this.style.opacity='.7'" onmouseout="this.style.opacity='1'"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" style="color:var(--red);font-size:1.125rem;" onmouseover="this.style.opacity='.7'" onmouseout="this.style.opacity='1'"><i class="fa-brands fa-twitter"></i></a>
            </div>
        </div>
        <div>
            <div style="font-weight:800;color:var(--white);margin-bottom:.875rem;font-size:.875rem;">Navigation</div>
            <a href="<?php echo e(route('home')); ?>" class="footer-link">Accueil</a>
            <a href="<?php echo e(route('catalogue')); ?>" class="footer-link">Catalogue</a>
            <?php if(auth()->guard()->check()): ?><a href="<?php echo e(route('products.create')); ?>" class="footer-link">Vendre / Proposer</a><?php endif; ?>
        </div>
        <div>
            <div style="font-weight:800;color:var(--white);margin-bottom:.875rem;font-size:.875rem;">Compte</div>
            <a href="<?php echo e(route('login')); ?>" class="footer-link">Connexion</a>
            <a href="<?php echo e(route('register')); ?>" class="footer-link">Inscription</a>
            <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('orders.index')); ?>" class="footer-link">Commandes</a>
            <a href="<?php echo e(route('profile.edit')); ?>" class="footer-link">Profil</a>
            <?php endif; ?>
        </div>
        <div>
            <div style="font-weight:800;color:var(--white);margin-bottom:.875rem;font-size:.875rem;">Contact</div>
            <span class="footer-link"><i class="fa-solid fa-envelope" style="color:var(--red);margin-right:.375rem;"></i> contact@shopi.tn</span>
            <span class="footer-link"><i class="fa-solid fa-phone" style="color:var(--red);margin-right:.375rem;"></i> +216 71 000 000</span>
            <span class="footer-link"><i class="fa-solid fa-location-dot" style="color:var(--red);margin-right:.375rem;"></i> Tunis, Tunisie</span>
        </div>
    </div>
    <div class="footer-bottom">
        <span>&copy; <?php echo e(date('Y')); ?> Shopi. Tous droits réservés.</span>
        
    </div>
</footer>

</div>


<button id="shop-chatbot-bubble" onclick="toggleShopChat()" title="Assistant Shopping">
    <i class="fa-solid fa-comments"></i>
    <span class="chat-notif-dot"></span>
</button>

<div id="shop-chat-window">
    <div class="sc-header">
        <div class="sc-avatar"><i class="fa-solid fa-robot"></i></div>
        <div>
            <div class="sc-name">Assistant Shopi IA</div>
            <div class="sc-status">En ligne — Je vous aide !</div>
        </div>
        <button onclick="toggleShopChat()" style="margin-left:auto;background:none;border:none;color:white;cursor:pointer;font-size:1rem;opacity:.8;"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="sc-messages" id="scMessages">
        <div class="sc-msg bot">👋 Bonjour ! Je suis l'assistant <strong>Shopi</strong>. Comment puis-je vous aider à trouver le produit parfait ?</div>
    </div>
    <div class="sc-suggestions" id="scSugg">
        <button class="sc-suggest" onclick="scSend(this.innerText)">💡 Recommande-moi</button>
        <button class="sc-suggest" onclick="scSend(this.innerText)">📱 Meilleure tech</button>
        <button class="sc-suggest" onclick="scSend(this.innerText)">💰 Moins de 200 DT</button>
        <button class="sc-suggest" onclick="scSend(this.innerText)">🛒 Comment commander ?</button>
        <button class="sc-suggest" onclick="scSend(this.innerText)">🚚 Délai livraison ?</button>
    </div>
    <div class="sc-input-area">
        <input type="text" class="sc-input" id="scInput" placeholder="Posez votre question..." onkeydown="if(event.key==='Enter') scSend()">
        <button class="sc-send" onclick="scSend()"><i class="fa-solid fa-paper-plane"></i></button>
    </div>
</div>





<script>
// Dropdown
function toggleDropdown() {
    var d = document.getElementById('userDropdown');
    if (d) d.classList.toggle('open');
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('.avatar-dropdown')) {
        var d = document.getElementById('userDropdown');
        if (d) d.classList.remove('open');
    }
});

// Search AJAX
var searchTimer;
var searchInput = document.getElementById('searchInput');
var searchResults = document.getElementById('searchResults');
if (searchInput) {
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimer);
        var q = this.value.trim();
        if (q.length < 2) {
            if (searchResults) searchResults.classList.remove('active');
            return;
        }
        searchTimer = setTimeout(function() {
            fetch('/search?q=' + encodeURIComponent(q))
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (!data.length) {
                        searchResults.classList.remove('active');
                        return;
                    }
                    var html = data.map(function(p) {
                        return '<a href="' + p.url + '" class="search-result-item">' +
                            '<img src="' + p.image + '" alt="">' +
                            '<div><div style="font-weight:700;font-size:.875rem;">' + p.title + '</div>' +
                            '<div style="font-size:.75rem;color:rgba(255,255,255,.4);">' + (p.category || '') + ' &middot; <span style="color:#FF2D20;">' + p.price + '</span></div></div></a>';
                    }).join('');
                    html += '<a href="/catalogue?q=' + encodeURIComponent(q) + '" class="search-result-item" style="color:#FF2D20;font-size:.8125rem;font-weight:700;"><i class="fa-solid fa-magnifying-glass"></i> Voir tous les resultats</a>';
                    searchResults.innerHTML = html;
                    searchResults.classList.add('active');
                });
        }, 300);
    });
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.search-wrapper') && searchResults) {
            searchResults.classList.remove('active');
        }
    });
}

// Auto-close alerts
document.querySelectorAll('.alert').forEach(function(el) {
    setTimeout(function() {
        el.style.opacity = '0';
        el.style.transition = 'opacity .5s';
        setTimeout(function() { if (el.parentNode) el.parentNode.removeChild(el); }, 500);
    }, 4000);
});

// Chatbot
function toggleShopChat() {
    var w = document.getElementById('shop-chat-window');
    if (!w) return;
    w.classList.toggle('open');
    var dot = document.querySelector('.chat-notif-dot');
    if (dot) dot.style.display = 'none';
    if (w.classList.contains('open')) {
        var msgs = document.getElementById('scMessages');
        if (msgs) msgs.scrollTop = 99999;
    }
}

var FAQ = [
    {k: ['recommand','conseil','choisir','aide'],   r: function() { return '🛍️ <a href="/catalogue" style="color:#FF6B63;font-weight:700;">Voir le catalogue</a>'; }},
    {k: ['electron','phone','tech','apple','samsung','laptop'], r: function() { return '📱 <a href="/catalogue" style="color:#FF6B63;font-weight:700;">Voir les produits tech</a>'; }},
    {k: ['200','budget','pas cher','moins'],        r: function() { return '💰 <a href="/catalogue?sort=price_asc" style="color:#FF6B63;font-weight:700;">Trier par prix</a>'; }},
    {k: ['commande','acheter','comment'],           r: function() { return '🛒 Ajoutez au panier, renseignez votre adresse et confirmez. Paiement a la livraison!'; }},
    {k: ['livrai','delai'],                        r: function() { return '🚚 Livraison 24-48h partout en Tunisie.'; }},
    {k: ['retour','annuler'],                      r: function() { return '↩️ Retours sous 30 jours.'; }},
    {k: ['inscri','compte'],                       r: function() { return '👤 <a href="/register" style="color:#FF6B63;">Créer un compte</a>'; }},
    {k: ['bonjour','salut','hello'],               r: function() { return '😊 Bonjour! Bienvenue sur Shopi!'; }},
    {k: ['vendre','publier'],                      r: function() { return '🏪 <a href="/products/create" style="color:#FF6B63;">Publier un produit</a>'; }},
];

function getResp(msg) {
    var m = msg.toLowerCase();
    for (var i = 0; i < FAQ.length; i++) {
        if (FAQ[i].k.some(function(k) { return m.indexOf(k) !== -1; })) {
            return FAQ[i].r();
        }
    }
    return '🤔 <a href="/catalogue" style="color:#FF6B63;">Voir le catalogue</a>';
}

function addMsg(content, type) {
    var msgs = document.getElementById('scMessages');
    if (!msgs) return;
    var div = document.createElement('div');
    div.className = 'sc-msg ' + type;
    div.innerHTML = content;
    msgs.appendChild(div);
    msgs.scrollTop = msgs.scrollHeight;
}

function scSend(text) {
    var input = document.getElementById('scInput');
    var msg = text || (input ? input.value.trim() : '');
    if (!msg) return;
    if (input) input.value = '';
    var sugg = document.getElementById('scSugg');
    if (sugg) sugg.style.display = 'none';
    addMsg(msg, 'user');
    var msgs = document.getElementById('scMessages');
    if (msgs) {
        var t = document.createElement('div');
        t.className = 'sc-typing';
        t.innerHTML = '<span></span><span></span><span></span>';
        msgs.appendChild(t);
        msgs.scrollTop = msgs.scrollHeight;
        setTimeout(function() {
            if (t.parentNode) t.parentNode.removeChild(t);
            addMsg(getResp(msg), 'bot');
        }, 700);
    }
}
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/layouts/app.blade.php ENDPATH**/ ?>