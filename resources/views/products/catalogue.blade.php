@extends('layouts.app')
@section('title', 'Catalogue')

@section('content')
<div style="max-width:1280px;margin:0 auto;padding:2.5rem 1.5rem;display:grid;grid-template-columns:260px 1fr;gap:2rem;align-items:start;">

    <aside style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:18px;padding:1.5rem;position:sticky;top:84px;">
        <form method="GET" action="{{ route('catalogue') }}" id="filterForm">
            @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
            <div style="font-size:.75rem;font-weight:800;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.8px;margin-bottom:1rem;">
                <i class="fa-solid fa-sliders" style="color:var(--red);"></i> Filtres
            </div>
            <div style="margin-bottom:1.5rem;">
                <div style="font-size:.8125rem;font-weight:700;color:var(--white);margin-bottom:.75rem;">Categories</div>
                <a href="{{ route('catalogue') }}" style="display:block;padding:.5rem .75rem;border-radius:8px;text-decoration:none;font-size:.875rem;font-weight:600;margin-bottom:2px;">Toutes</a>
                @foreach($categories as $cat)
                <a href="{{ route('catalogue', ['category' => $cat->id]) }}" style="display:flex;justify-content:space-between;padding:.5rem .75rem;border-radius:8px;text-decoration:none;font-size:.875rem;font-weight:600;margin-bottom:2px;color:rgba(255,255,255,.6);">
                    {{ $cat->name }}
                    <span style="font-size:.7rem;background:rgba(255,45,32,.15);color:var(--red);padding:1px 6px;border-radius:999px;">{{ $cat->products_count }}</span>
                </a>
                @endforeach
            </div>
            <div style="margin-bottom:1.5rem;">
                <div style="font-size:.8125rem;font-weight:700;color:var(--white);margin-bottom:.75rem;">Prix (DT)</div>
                <div style="display:flex;gap:.5rem;align-items:center;">
                    <input type="number" name="price_min" class="form-control" style="padding:.5rem .625rem;font-size:.8125rem;" placeholder="Min" value="{{ request('price_min') }}" min="0">
                    <span style="color:rgba(255,255,255,.3);">-</span>
                    <input type="number" name="price_max" class="form-control" style="padding:.5rem .625rem;font-size:.8125rem;" placeholder="Max" value="{{ request('price_max') }}" min="0">
                </div>
                <button type="submit" class="btn btn-primary btn-sm" style="width:100%;justify-content:center;margin-top:.75rem;">Appliquer</button>
            </div>
            <div>
                <div style="font-size:.8125rem;font-weight:700;color:var(--white);margin-bottom:.75rem;">Trier par</div>
                <select name="sort" class="form-control" style="padding:.5rem .625rem;font-size:.8125rem;" onchange="document.getElementById('filterForm').submit()">
                    <option value="newest" {{ request('sort','newest')=='newest' ?'selected':'' }}>Plus recents</option>
                    <option value="oldest" {{ request('sort')=='oldest' ?'selected':'' }}>Plus anciens</option>
                    <option value="price_asc" {{ request('sort')=='price_asc' ?'selected':'' }}>Prix croissant</option>
                    <option value="price_desc" {{ request('sort')=='price_desc' ?'selected':'' }}>Prix decroissant</option>
                </select>
            </div>
        </form>
        @if(request()->hasAny(['q','category','price_min','price_max','sort']))
        <a href="{{ route('catalogue') }}" class="btn btn-ghost btn-sm" style="width:100%;justify-content:center;margin-top:1rem;">
            <i class="fa-solid fa-xmark"></i> Reinitialiser
        </a>
        @endif
    </aside>

    <div>
        <div style="margin-bottom:1.5rem;">
            <h1 style="font-size:1.5rem;font-weight:900;color:var(--white);margin:0 0 .25rem;">
                @if(request('q'))
                    Resultats pour {{ request('q') }}
                @else
                    Catalogue
                @endif
            </h1>
            <p style="color:rgba(255,255,255,.4);font-size:.875rem;margin:0;">{{ $products->count() }} produit(s) affichés</p>
        </div>
        @if($products->isEmpty())
        <div style="text-align:center;padding:5rem 2rem;">
            <h3 style="color:var(--white);">Aucun produit trouve</h3>
            <a href="{{ route('catalogue') }}" class="btn btn-primary">Voir tout le catalogue</a>
        </div>
        @else
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1.5rem;">
            @foreach($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
        {{ $products->links('pagination.simple') }}
        @endif
    </div>
</div>
@endsection