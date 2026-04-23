<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> — Shopi Admin</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
:root {
    --primary: #FF2D20;
    --primary-dark: #CC1F14;
    --primary-light: rgba(255,45,32,0.1);
    --sidebar-bg: #0f172a;
    --sidebar-width: 250px;
    --topbar-h: 64px;
    --emerald: #10b981;
    --amber: #f59e0b;
    --red: #ef4444;
    --violet: #FF2D20;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, Arial, sans-serif;
    background: #f8fafc;
    color: #1e293b;
    min-height: 100vh;
    display: flex;
}

/* ═══════════ SIDEBAR ═══════════ */
.admin-sidebar {
    width: var(--sidebar-width);
    background: var(--sidebar-bg);
    height: 100vh;
    position: fixed;
    top: 0; left: 0;
    display: flex;
    flex-direction: column;
    z-index: 100;
    overflow-y: auto;
    overflow-x: hidden;
}

.sidebar-brand {
    padding: 1.5rem 1.25rem 1rem;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    display: flex;
    align-items: center;
    gap: .75rem;
    text-decoration: none;
}

.brand-icon {
    width: 36px; height: 36px;
    background: #FF2D20;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; color: white; flex-shrink: 0;
}

.brand-text { font-size: .9375rem; font-weight: 800; color: white; line-height: 1.2; }
.brand-sub  { font-size: .6875rem; color: #475569; font-weight: 500; }

.sidebar-section-label {
    padding: 1.25rem 1rem .375rem;
    font-size: .6875rem;
    font-weight: 700;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: .8px;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .625rem 1.25rem;
    margin: 1px .625rem;
    border-radius: 10px;
    text-decoration: none;
    font-size: .875rem;
    font-weight: 500;
    color: #94a3b8;
    transition: all .15s ease;
    position: relative;
}

.nav-item:hover { background: rgba(255,255,255,.06); color: #e2e8f0; }

.nav-item.active {
    background: rgba(255,45,32,.15);
    color: #FF6B63;
    font-weight: 600;
}

.nav-item .nav-icon {
    width: 32px; height: 32px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 8px;
    font-size: .875rem;
    flex-shrink: 0;
    transition: all .15s;
}

.nav-item.active .nav-icon { background: rgba(255,45,32,.2); color: #FF2D20; }
.nav-item:hover  .nav-icon { background: rgba(255,255,255,.08); }

.nav-badge {
    margin-left: auto;
    background: #ef4444;
    color: white;
    font-size: .6875rem;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 999px;
    min-width: 20px;
    text-align: center;
}

.sidebar-footer {
    margin-top: auto;
    padding: 1rem;
    border-top: 1px solid rgba(255,255,255,.06);
}

.sidebar-user {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .625rem .75rem;
    border-radius: 10px;
    background: rgba(255,255,255,.04);
}

.sidebar-user img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
.sidebar-user-name { font-size: .8125rem; font-weight: 700; color: #e2e8f0; }
.sidebar-user-role { font-size: .6875rem; color: #64748b; }

/* ═══════════ MAIN ═══════════ */
.admin-main {
    margin-left: var(--sidebar-width);
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* ── Topbar ── */
.admin-topbar {
    height: var(--topbar-h);
    background: white;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    padding: 0 1.75rem;
    gap: 1rem;
    position: sticky;
    top: 0;
    z-index: 50;
    box-shadow: 0 1px 3px rgba(0,0,0,.04);
}

.topbar-title {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
}

.topbar-actions { margin-left: auto; display: flex; align-items: center; gap: .75rem; }

.topbar-btn {
    display: flex; align-items: center; justify-content: center;
    width: 36px; height: 36px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1px solid #f1f5f9;
    color: #64748b;
    cursor: pointer;
    transition: all .15s;
    text-decoration: none;
    font-size: .9rem;
    position: relative;
}
.topbar-btn:hover { background: #f8fafc; color: #FF2D20; }

.topbar-notif {
    position: absolute;
    top: -3px; right: -3px;
    width: 14px; height: 14px;
    background: #ef4444;
    border-radius: 50%;
    border: 2px solid white;
    font-size: .5rem;
    color: white;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700;
}

/* ── Content area ── */
.admin-content {
    padding: 1.75rem;
    flex: 1;
}

/* ── Page header ── */
.admin-page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.75rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.admin-page-title {
    font-size: 1.5rem;
    font-weight: 900;
    color: #0f172a;
    letter-spacing: -.5px;
}

.admin-page-sub { color: #94a3b8; font-size: .875rem; margin-top: .25rem; }

/* ── Stats ── */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.25rem;
    margin-bottom: 1.75rem;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 1.25rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    border: 1px solid #f1f5f9;
    box-shadow: 0 1px 3px rgba(0,0,0,.03);
    position: relative;
    overflow: hidden;
    transition: transform .2s, box-shadow .2s;
}
.stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,.08); }

.stat-icon {
    width: 48px; height: 48px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.125rem;
    flex-shrink: 0;
}

.s-indigo .stat-icon  { background: rgba(255,45,32,.12);  color: #FF2D20; }
.s-violet .stat-icon  { background: rgba(139,92,246,.12);  color: #FF2D20; }
.s-emerald .stat-icon { background: rgba(16,185,129,.12);  color: #10b981; }
.s-amber .stat-icon   { background: rgba(245,158,11,.12);  color: #f59e0b; }

.stat-value { font-size: 1.625rem; font-weight: 900; color: #0f172a; letter-spacing: -.5px; }
.stat-label { font-size: .8125rem; color: #94a3b8; font-weight: 500; }

.stat-trend {
    margin-left: auto;
    font-size: .75rem;
    font-weight: 700;
    color: #10b981;
    background: #f0fdf4;
    padding: .25rem .5rem;
    border-radius: 999px;
    align-self: flex-start;
}

.stat-badge {
    position: absolute;
    top: .75rem; right: .75rem;
    background: #fef3c7;
    color: #92400e;
    font-size: .6875rem;
    font-weight: 700;
    padding: .2rem .5rem;
    border-radius: 999px;
}

/* ── Alert ── */
.admin-alert {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .875rem 1.25rem;
    border-radius: 12px;
    font-size: .875rem;
    font-weight: 500;
    margin-bottom: 1rem;
}
.alert-warning { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
.alert-info    { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
.alert-action  { margin-left: auto; font-weight: 700; color: inherit; text-decoration: none; border: 1px solid currentColor; padding: .25rem .625rem; border-radius: 6px; font-size: .8125rem; }
.alert-action:hover { opacity: .8; }

/* ── Card ── */
.admin-card {
    background: white;
    border-radius: 16px;
    border: 1px solid #f1f5f9;
    box-shadow: 0 1px 3px rgba(0,0,0,.03);
    overflow: hidden;
}

.admin-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.125rem 1.25rem;
    border-bottom: 1px solid #f8fafc;
}

.admin-card-header h3 {
    font-size: .9375rem;
    font-weight: 800;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: .5rem;
}

.admin-card-header h3 i { color: #FF2D20; }

.admin-two-col {
    display: grid;
    grid-template-columns: 1.4fr 1fr;
    gap: 1.5rem;
    margin-top: 1.5rem;
}

/* ── Table ── */
.admin-table-wrap { overflow-x: auto; }

.admin-table {
    width: 100%;
    border-collapse: collapse;
    font-size: .875rem;
}

.admin-table thead tr {
    background: #f8fafc;
    border-bottom: 1px solid #f1f5f9;
}

.admin-table th {
    padding: .75rem 1rem;
    text-align: left;
    font-size: .7rem;
    font-weight: 700;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: .5px;
    white-space: nowrap;
}

.admin-table td {
    padding: .875rem 1rem;
    border-bottom: 1px solid #f8fafc;
    vertical-align: middle;
}

.admin-table tbody tr:hover { background: #fafbfc; }
.admin-table tbody tr:last-child td { border-bottom: none; }

/* ── Status Pills ── */
.status-pill {
    display: inline-flex;
    align-items: center;
    padding: .25rem .625rem;
    border-radius: 999px;
    font-size: .75rem;
    font-weight: 700;
    white-space: nowrap;
}

.pill-success, .pill-validated { background: #f0fdf4; color: #15803d; }
.pill-warning, .pill-pending   { background: #fffbeb; color: #b45309; }
.pill-danger,  .pill-cancelled { background: #fef2f2; color: #b91c1c; }
.pill-info                     { background: #eff6ff; color: #1d4ed8; }
.pill-primary                  { background: rgba(255,45,32,.1); color: #FF2D20; }

/* ── Action Buttons ── */
.action-btn {
    width: 30px; height: 30px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: .8125rem;
    transition: all .15s;
}

.btn-approve { background: #f0fdf4; color: #15803d; }
.btn-approve:hover { background: #dcfce7; }
.btn-danger  { background: #fef2f2; color: #b91c1c; }
.btn-danger:hover  { background: #fee2e2; }
.btn-warn    { background: #fffbeb; color: #b45309; }
.btn-warn:hover    { background: #fef3c7; }
.btn-info    { background: rgba(255,45,32,.1); color: #FF2D20; }
.btn-info:hover    { background: rgba(255,45,32,.18); }

/* ── Buttons ── */
.admin-input {
    padding: .5rem .875rem;
    background: white;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    color: #1e293b;
    font-size: .875rem;
    font-family: inherit;
    outline: none;
    transition: border-color .2s;
    width: 100%;
}
.admin-input:focus { border-color: #FF2D20; box-shadow: 0 0 0 3px rgba(255,45,32,.1); }
.admin-input option { background: white; color: #1e293b; }

.admin-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .625rem 1.25rem;
    background: #FF2D20;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: .875rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all .2s;
    box-shadow: 0 4px 12px rgba(255,45,32,.3);
    font-family: inherit;
}
.admin-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(255,45,32,.4); }

.admin-btn-sm {
    display: inline-flex;
    align-items: center;
    gap: .375rem;
    padding: .375rem .875rem;
    background: #f8fafc;
    color: #FF2D20;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    font-size: .8125rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all .15s;
}
.admin-btn-sm:hover { border-color: #FF2D20; background: var(--primary-light); }

/* ── User cell ── */
.user-cell { display: flex; align-items: center; gap: .625rem; }
.mini-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; flex-shrink: 0; }
.order-id { font-weight: 700; color: #FF2D20; font-family: monospace; }
.text-muted { color: #94a3b8; }

/* ── Top product row ── */
.top-product-row {
    display: flex;
    align-items: center;
    gap: .875rem;
    padding: .625rem 0;
    border-bottom: 1px solid #f8fafc;
}
.top-product-row:last-child { border: none; }
.top-rank { width: 24px; text-align: center; font-weight: 900; font-size: 1rem; }
.rank-1 { color: #f59e0b; }
.rank-2 { color: #94a3b8; }
.rank-3 { color: #cd7c2f; }
.rank-4, .rank-5 { color: #cbd5e1; }
.top-img  { width: 44px; height: 36px; border-radius: 8px; object-fit: cover; flex-shrink: 0; }
.top-name { font-size: .8125rem; font-weight: 700; color: #1e293b; }
.top-sales { font-size: .75rem; color: #94a3b8; }

/* ── Stars ── */
.stars-mini { color: #f59e0b; font-size: .75rem; display: flex; gap: 1px; }

/* ── Review mini ── */
.review-mini {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .625rem 0;
    border-bottom: 1px solid #f8fafc;
}
.review-mini:last-child { border: none; }

/* ── Flash ── */
.flash-container {
    position: fixed;
    top: 1rem; right: 1rem;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: .5rem;
}
.flash-msg {
    display: flex;
    align-items: center;
    gap: .625rem;
    padding: .875rem 1.25rem;
    border-radius: 12px;
    font-size: .875rem;
    font-weight: 600;
    box-shadow: 0 8px 25px rgba(0,0,0,.12);
    
    min-width: 280px;
    max-width: 380px;
}
.flash-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
.flash-error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
 to { transform: translateX(0); opacity: 1; } }

/* ── Pagination ── */
.pagination { display: flex; align-items: center; justify-content: center; gap: .25rem; margin-top: 1.5rem; }
.pagination a, .pagination span {
    display: flex; align-items: center; justify-content: center;
    width: 34px; height: 34px;
    border-radius: 8px;
    font-size: .875rem; font-weight: 500;
    text-decoration: none;
    border: 1.5px solid #e2e8f0;
    color: #64748b;
    transition: all .15s;
}
.pagination a:hover { border-color: #FF2D20; color: #FF2D20; }
.pagination .active span { background: #FF2D20; border-color: #FF2D20; color: white; }
.pagination .disabled span { opacity: .4; }

/* ── Form controls ── */
.form-control {
    width: 100%; padding: .625rem .875rem;
    background: #f8fafc; border: 1.5px solid #e2e8f0;
    border-radius: 10px; font-size: .875rem; font-family: inherit;
    color: #1e293b; outline: none; transition: all .2s;
}
.form-control:focus { background: white; border-color: #FF2D20; box-shadow: 0 0 0 3px rgba(255,45,32,.15); }
.form-label { display: block; font-size: .875rem; font-weight: 600; color: #374151; margin-bottom: .375rem; }
.form-group { margin-bottom: 1.125rem; }
.invalid-feedback { color: #ef4444; font-size: .8125rem; margin-top: .25rem; }
.is-invalid { border-color: #ef4444 !important; }

/* ═══════════ CHATBOT ═══════════ */
#chatbot-bubble {
    position: fixed;
    bottom: 2rem; right: 2rem;
    width: 56px; height: 56px;
    background: #FF2D20;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 1.25rem;
    cursor: pointer;
    box-shadow: 0 8px 25px rgba(255,45,32,.45);
    z-index: 9000;
    transition: transform .2s;
    border: none;
}
#chatbot-bubble:hover { transform: scale(1.1); }

#chatbot-window {
    position: fixed;
    bottom: 6rem; right: 2rem;
    width: 370px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 25px 60px rgba(0,0,0,.15);
    z-index: 8999;
    display: none;
    flex-direction: column;
    overflow: hidden;
    border: 1px solid #f1f5f9;
    max-height: 520px;
}
#chatbot-window.open { display: flex; }

.chatbot-header {
    background: #FF2D20;
    padding: 1rem 1.25rem;
    display: flex; align-items: center; gap: .75rem;
    color: white;
}
.chatbot-avatar {
    width: 36px; height: 36px;
    background: rgba(255,255,255,.2);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
}
.chatbot-name { font-weight: 700; font-size: .9375rem; }
.chatbot-status { font-size: .75rem; opacity: .8; display: flex; align-items: center; gap: .375rem; }
.chatbot-status::before { content:''; width:8px;height:8px;background:#4ade80;border-radius:50%;display:inline-block; }

.chatbot-messages {
    flex: 1;
    overflow-y: auto;
    padding: 1rem;
    display: flex;
    flex-direction: column;
    gap: .75rem;
    background: #f8fafc;
}

.chat-msg {
    max-width: 80%;
    padding: .625rem .875rem;
    border-radius: 14px;
    font-size: .875rem;
    line-height: 1.5;
    
}
 to{opacity:1;transform:translateY(0)} }

.chat-msg.bot { background: white; color: #1e293b; border-radius: 4px 14px 14px 14px; align-self: flex-start; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
.chat-msg.user { background: #FF2D20; color: white; border-radius: 14px 4px 14px 14px; align-self: flex-end; }

.chatbot-suggestions {
    display: flex; flex-wrap: wrap; gap: .375rem; padding: .75rem 1rem;
    background: white; border-top: 1px solid #f1f5f9;
}
.suggest-btn {
    padding: .375rem .75rem;
    background: var(--primary-light);
    color: #FF2D20;
    border: 1.5px solid rgba(255,45,32,.2);
    border-radius: 999px;
    font-size: .8125rem; font-weight: 600;
    cursor: pointer; transition: all .15s;
    font-family: inherit;
}
.suggest-btn:hover { background: #FF2D20; color: white; }

.chatbot-input {
    display: flex; gap: .5rem;
    padding: .75rem 1rem;
    background: white;
    border-top: 1px solid #f1f5f9;
}
.chatbot-input input {
    flex: 1;
    padding: .5rem .875rem;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: .875rem;
    outline: none;
    font-family: inherit;
    transition: border-color .2s;
}
.chatbot-input input:focus { border-color: #FF2D20; }
.chatbot-send {
    width: 36px; height: 36px;
    background: #FF2D20;
    color: white; border: none; border-radius: 10px;
    cursor: pointer; font-size: .875rem;
    display: flex; align-items: center; justify-content: center;
    transition: all .15s;
}
.chatbot-send:hover { transform: scale(1.05); }

.typing-indicator { display: flex; gap: 4px; padding: .5rem .75rem; }
.typing-indicator span { width: 7px; height: 7px; background: #94a3b8; border-radius: 50%;  }
.typing-indicator span:nth-child(2) { animation-delay: .2s; }
.typing-indicator span:nth-child(3) { animation-delay: .4s; }
 40%{transform:scale(1.1);opacity:1} }

/* ── Responsive ── */
@media (max-width: 1024px) {
    .stats-grid { grid-template-columns: repeat(2,1fr); }
    .admin-two-col { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
    .admin-sidebar { transform: translateX(-100%); }
    .admin-main { margin-left: 0; }
    #chatbot-window { width: calc(100vw - 2rem); right: 1rem; }
}
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>


<aside class="admin-sidebar">
    <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-brand">
        <div class="brand-icon"><i class="fa-solid fa-bolt"></i></div>
        <div>
            <div class="brand-text">Shopi</div>
            <div class="brand-sub">Administration</div>
        </div>
    </a>

    <div class="sidebar-section-label">Principal</div>

    <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
        <div class="nav-icon"><i class="fa-solid fa-gauge-high"></i></div>
        Dashboard
    </a>

    <div class="sidebar-section-label">Catalogue</div>

    <a href="<?php echo e(route('admin.products')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.products*') ? 'active' : ''); ?>">
        <div class="nav-icon"><i class="fa-solid fa-box-open"></i></div>
        Produits
        <?php $pendingP = \App\Models\Product::where('is_active',false)->count(); ?>
        <?php if($pendingP > 0): ?><span class="nav-badge"><?php echo e($pendingP); ?></span><?php endif; ?>
    </a>

    <a href="<?php echo e(route('admin.categories.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.categories*') ? 'active' : ''); ?>">
        <div class="nav-icon"><i class="fa-solid fa-tags"></i></div>
        Catégories
    </a>

    <div class="sidebar-section-label">Commerce</div>

    <a href="<?php echo e(route('admin.orders')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.orders*') ? 'active' : ''); ?>">
        <div class="nav-icon"><i class="fa-solid fa-bag-shopping"></i></div>
        Commandes
    </a>

    <div class="sidebar-section-label">Communauté</div>

    <a href="<?php echo e(route('admin.reviews')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.reviews*') ? 'active' : ''); ?>">
        <div class="nav-icon"><i class="fa-solid fa-comments"></i></div>
        Avis & Modération
        <?php $pendingR = \App\Models\Review::where('is_approved',false)->count(); ?>
        <?php if($pendingR > 0): ?><span class="nav-badge"><?php echo e($pendingR); ?></span><?php endif; ?>
    </a>

    <a href="<?php echo e(route('admin.users')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.users*') ? 'active' : ''); ?>">
        <div class="nav-icon"><i class="fa-solid fa-users"></i></div>
        Utilisateurs
    </a>

    <div class="sidebar-section-label">Système</div>

    <a href="<?php echo e(route('home')); ?>" class="nav-item" target="_blank">
        <div class="nav-icon"><i class="fa-solid fa-store"></i></div>
        Voir la boutique
    </a>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <img src="<?php echo e(auth()->user()->avatar_url); ?>" alt="avatar">
            <div>
                <div class="sidebar-user-name"><?php echo e(auth()->user()->name); ?></div>
                <div class="sidebar-user-role">Administrateur</div>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin-left:auto;">
                <?php echo csrf_field(); ?>
                <button type="submit" style="background:none;border:none;cursor:pointer;color:#475569;font-size:.875rem;" title="Déconnexion">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>
</aside>


<div class="admin-main">

    
    <header class="admin-topbar">
        <span class="topbar-title"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></span>
        <div class="topbar-actions">
            <?php if($pendingP + $pendingR > 0): ?>
            <a href="<?php echo e(route('admin.products', ['status'=>'pending'])); ?>" class="topbar-btn" title="Produits en attente">
                <i class="fa-solid fa-box-open"></i>
                <span class="topbar-notif"><?php echo e($pendingP); ?></span>
            </a>
            <?php endif; ?>
            <a href="<?php echo e(route('home')); ?>" class="topbar-btn" target="_blank" title="Voir la boutique">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
            <div style="width:1px;height:24px;background:#f1f5f9;"></div>
            <img src="<?php echo e(auth()->user()->avatar_url); ?>" style="width:32px;height:32px;border-radius:50%;object-fit:cover;cursor:pointer;" title="<?php echo e(auth()->user()->name); ?>">
        </div>
    </header>

    
    <div class="flash-container">
        <?php if(session('success')): ?>
        <div class="flash-msg flash-success" id="flash-s">
            <i class="fa-solid fa-circle-check"></i> <?php echo e(session('success')); ?>

        </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
        <div class="flash-msg flash-error" id="flash-e">
            <i class="fa-solid fa-circle-exclamation"></i> <?php echo e(session('error')); ?>

        </div>
        <?php endif; ?>
    </div>

    
    <div class="admin-content">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>


<button id="chatbot-bubble" onclick="toggleChat()" title="Assistant IA">
    <i class="fa-solid fa-robot"></i>
</button>

<div id="chatbot-window">
    <div class="chatbot-header">
        <div class="chatbot-avatar"><i class="fa-solid fa-robot"></i></div>
        <div>
            <div class="chatbot-name">Assistant Admin IA</div>
            <div class="chatbot-status">En ligne</div>
        </div>
        <button onclick="toggleChat()" style="margin-left:auto;background:none;border:none;color:white;cursor:pointer;font-size:1rem;opacity:.8;">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="chatbot-messages" id="chatMessages">
        <div class="chat-msg bot">
            👋 Bonjour ! Je suis votre assistant admin. Comment puis-je vous aider aujourd'hui ?
        </div>
    </div>

    <div class="chatbot-suggestions" id="chatSuggestions">
        <button class="suggest-btn" onclick="sendSuggestion('Combien de produits en attente ?')">📦 Produits en attente</button>
        <button class="suggest-btn" onclick="sendSuggestion('Voir les avis non approuvés')">⭐ Avis à modérer</button>
        <button class="suggest-btn" onclick="sendSuggestion('Résumé des commandes du jour')">📊 Commandes</button>
        <button class="suggest-btn" onclick="sendSuggestion('Statistiques globales')">📈 Stats</button>
    </div>

    <div class="chatbot-input">
        <input type="text" id="chatInput" placeholder="Posez votre question..." onkeydown="if(event.key==='Enter') sendChat()">
        <button class="chatbot-send" onclick="sendChat()"><i class="fa-solid fa-paper-plane"></i></button>
    </div>
</div>

<script>
// ── Flash auto-hide
document.querySelectorAll('.flash-msg').forEach(el => {
    setTimeout(() => { el.style.opacity='0'; el.style.transition='opacity .5s'; setTimeout(()=>el.remove(),500); }, 4000);
});

// ── Chatbot
function toggleChat() {
    const w = document.getElementById('chatbot-window');
    w.classList.toggle('open');
}

const adminData = {
    pendingProducts: <?php echo e(\App\Models\Product::where('is_active',false)->count()); ?>,
    pendingReviews:  <?php echo e(\App\Models\Review::where('is_approved',false)->count()); ?>,
    totalOrders:     <?php echo e(\App\Models\Order::count()); ?>,
    totalUsers:      <?php echo e(\App\Models\User::count()); ?>,
    revenue:         <?php echo e(\App\Models\Order::where('status','validated')->sum('total')); ?>,
};

const responses = {
    'produits en attente': () => adminData.pendingProducts > 0
        ? `📦 Vous avez <strong>${adminData.pendingProducts} produit(s)</strong> en attente de validation. <a href="<?php echo e(route('admin.products', ['status'=>'pending'])); ?>" style="color:#FF2D20;">Valider maintenant →</a>`
        : '✅ Aucun produit en attente ! Tout est à jour.',
    'avis': () => adminData.pendingReviews > 0
        ? `⭐ <strong>${adminData.pendingReviews} avis</strong> attendent votre modération. <a href="<?php echo e(route('admin.reviews', ['status'=>'pending'])); ?>" style="color:#FF2D20;">Modérer →</a>`
        : '✅ Tous les avis ont été modérés !',
    'commandes': () => `📊 Total commandes : <strong>${adminData.totalOrders}</strong>. <a href="<?php echo e(route('admin.orders')); ?>" style="color:#FF2D20;">Voir les commandes →</a>`,
    'statistiques': () => `📈 <strong>Résumé :</strong><br>• Utilisateurs : ${adminData.totalUsers}<br>• Commandes : ${adminData.totalOrders}<br>• Revenu : ${adminData.revenue.toLocaleString()} DT`,
    'default': () => `Je peux vous aider avec :<br>• Validation des produits<br>• Modération des avis<br>• Suivi des commandes<br><br>Posez-moi une question spécifique 😊`,
};

function getResponse(msg) {
    const m = msg.toLowerCase();
    if (m.includes('produit') || m.includes('attente')) return responses['produits en attente']();
    if (m.includes('avis') || m.includes('commentaire') || m.includes('modér')) return responses['avis']();
    if (m.includes('commande')) return responses['commandes']();
    if (m.includes('stat') || m.includes('résumé') || m.includes('global')) return responses['statistiques']();
    return responses['default']();
}

function addMsg(content, type) {
    const msgs = document.getElementById('chatMessages');
    const div = document.createElement('div');
    div.className = `chat-msg ${type}`;
    div.innerHTML = content;
    msgs.appendChild(div);
    msgs.scrollTop = msgs.scrollHeight;
}

function showTyping() {
    const msgs = document.getElementById('chatMessages');
    const typing = document.createElement('div');
    typing.className = 'chat-msg bot';
    typing.id = 'typing';
    typing.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
    msgs.appendChild(typing);
    msgs.scrollTop = msgs.scrollHeight;
    return typing;
}

function sendSuggestion(text) { sendChat(text); }

function sendChat(text) {
    const input = document.getElementById('chatInput');
    const msg = text || input.value.trim();
    if (!msg) return;
    input.value = '';
    document.getElementById('chatSuggestions').style.display = 'none';
    addMsg(msg, 'user');
    const typing = showTyping();
    setTimeout(() => {
        typing.remove();
        addMsg(getResponse(msg), 'bot');
    }, 900);
}
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\wamp64\www\Shopi-WITH-SERVICE\shopi_vendor\Shopi-FINAL-V10-FIX\shopi_work\shopi_v3\resources\views/layouts/admin.blade.php ENDPATH**/ ?>