@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Dashboard</h1>
        <p class="admin-page-sub">Bienvenue, {{ auth()->user()->name }} — {{ now()->format('d/m/Y') }}</p>
    </div>
</div>

{{-- Stats Grid --}}
<div class="stats-grid">
    <div class="stat-card s-indigo">
        <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
        <div class="stat-body">
            <div class="stat-value">{{ number_format($stats['users']) }}</div>
            <div class="stat-label">Utilisateurs</div>
        </div>
        <div class="stat-trend">+12%</div>
    </div>
    <div class="stat-card s-violet">
        <div class="stat-icon"><i class="fa-solid fa-box-open"></i></div>
        <div class="stat-body">
            <div class="stat-value">{{ number_format($stats['products']) }}</div>
            <div class="stat-label">Produits</div>
        </div>
        @if($stats['pending_products'] > 0)
        <div class="stat-badge">{{ $stats['pending_products'] }} en attente</div>
        @endif
    </div>
    <div class="stat-card s-emerald">
        <div class="stat-icon"><i class="fa-solid fa-bag-shopping"></i></div>
        <div class="stat-body">
            <div class="stat-value">{{ number_format($stats['orders']) }}</div>
            <div class="stat-label">Commandes</div>
        </div>
        <div class="stat-trend">+8%</div>
    </div>
    <div class="stat-card s-amber">
        <div class="stat-icon"><i class="fa-solid fa-coins"></i></div>
        <div class="stat-body">
            <div class="stat-value">{{ number_format($stats['revenue'], 0, ',', ' ') }}</div>
            <div class="stat-label">Revenu (DT)</div>
        </div>
        <div class="stat-trend">+24%</div>
    </div>
</div>

{{-- Alerts --}}
@if($stats['pending_products'] > 0)
<div class="admin-alert alert-warning">
    <i class="fa-solid fa-triangle-exclamation"></i>
    <span><strong>{{ $stats['pending_products'] }} produit(s)</strong> en attente de validation.</span>
    <a href="{{ route('admin.products', ['status'=>'pending']) }}" class="alert-action">Valider maintenant →</a>
</div>
@endif
@if($stats['pending_reviews'] > 0)
<div class="admin-alert alert-info">
    <i class="fa-solid fa-comments"></i>
    <span><strong>{{ $stats['pending_reviews'] }} avis</strong> en attente de modération.</span>
    <a href="{{ route('admin.reviews', ['status'=>'pending']) }}" class="alert-action">Modérer →</a>
</div>
@endif

<div class="admin-two-col">
    {{-- Recent Orders --}}
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="fa-solid fa-bag-shopping"></i> Commandes récentes</h3>
            <a href="{{ route('admin.orders') }}" class="admin-btn-sm">Voir tout</a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>#</th><th>Client</th><th>Total</th><th>Statut</th><th>Date</th></tr></thead>
                <tbody>
                    @foreach($recentOrders as $order)
                    <tr>
                        <td><span class="order-id">#{{ str_pad($order->id,4,'0',STR_PAD_LEFT) }}</span></td>
                        <td><div class="user-cell"><img src="{{ $order->user->avatar_url }}" class="mini-avatar">{{ $order->user->name }}</div></td>
                        <td><strong>{{ $order->formatted_total }}</strong></td>
                        <td><span class="status-pill pill-{{ $order->status_color }}">{{ $order->status_label }}</span></td>
                        <td class="text-muted">{{ $order->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Top Products + Recent Reviews --}}
    <div style="display:flex;flex-direction:column;gap:1.5rem;">
        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="fa-solid fa-fire"></i> Top produits</h3>
            </div>
            <div style="padding:0 1.25rem 1.25rem;">
                @foreach($topProducts as $i => $product)
                <div class="top-product-row">
                    <span class="top-rank rank-{{ $i+1 }}">{{ $i+1 }}</span>
                    <img src="{{ $product->image_url }}" class="top-img">
                    <div class="top-info">
                        <div class="top-name">{{ Str::limit($product->title,30) }}</div>
                        <div class="top-sales">{{ $product->order_items_count }} ventes</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="fa-solid fa-star"></i> Avis récents</h3>
                <a href="{{ route('admin.reviews') }}" class="admin-btn-sm">Tous les avis</a>
            </div>
            <div style="padding:0 1.25rem 1.25rem;">
                @foreach($recentReviews as $review)
                <div class="review-mini">
                    <img src="{{ $review->user->avatar_url }}" class="mini-avatar">
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:.8125rem;font-weight:700;color:#1e293b;">{{ $review->user->name }}</div>
                        <div style="font-size:.75rem;color:#94a3b8;">{{ Str::limit($review->comment ?? 'Aucun commentaire', 40) }}</div>
                    </div>
                    <div class="stars-mini">
                        @for($s=1;$s<=5;$s++)<i class="fa-{{ $s<=$review->rating?'solid':'regular' }} fa-star"></i>@endfor
                    </div>
                    @if(!$review->is_approved)
                    <span class="status-pill pill-warning" style="font-size:.7rem;">Attente</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
