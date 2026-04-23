@extends('layouts.app')
@section('title', 'Ma wishlist')

@section('content')
<div class="page-container">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;">
        <div>
            <h1 style="font-size:1.75rem;font-weight:900;color:white;margin:0 0 .25rem;letter-spacing:-.5px;">
                <i class="fa-solid fa-heart" style="color:#FF2D20;"></i> Ma Wishlist
            </h1>
            <p style="color:rgba(255,255,255,.45);margin:0;">{{ $products->count() }} produit(s) sauvegardé(s)</p>
        </div>
        <a href="{{ route('catalogue') }}" class="btn btn-outline">
            <i class="fa-solid fa-magnifying-glass"></i> Explorer le catalogue
        </a>
    </div>

    @if($products->isEmpty())
    <div style="text-align:center;padding:5rem 2rem;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.08);border-radius:20px;">
        <div style="font-size:4rem;margin-bottom:1.25rem;">❤️</div>
        <h3 style="color:white;margin:0 0 .5rem;">Votre wishlist est vide</h3>
        <p style="color:rgba(255,255,255,.4);margin:0 0 1.5rem;">Ajoutez des produits à votre wishlist pour les retrouver facilement.</p>
        <a href="{{ route('catalogue') }}" class="btn btn-primary">Explorer le catalogue</a>
    </div>
    @else
    <div class="grid grid-cols-4 gap-6">
        @foreach($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
    {{ $products->links('pagination.simple') }}
    @endif
</div>
@endsection
