<div class="card product-card">
    <div class="product-card-image">
        <img src="{{ $product->image_url }}" alt="{{ $product->title }}" loading="lazy"
             onerror="this.src='https://placehold.co/400x300/1e293b/FF2D20?text=Shopi'">

        <div class="product-card-overlay">
            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-eye"></i> Voir
            </a>
            @auth
            <form method="POST" action="{{ route('cart.add', $product) }}" style="display:inline">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm">
                    <i class="fa-solid fa-cart-plus"></i>
                </button>
            </form>
            @endauth
        </div>

        @if(!$product->in_stock)
        <div style="position:absolute;top:.75rem;left:.75rem;">
            <span class="badge badge-danger">Rupture</span>
        </div>
        @endif
    </div>

    <div class="product-card-body">
        <div class="product-category" style="display:flex;align-items:center;gap:.375rem;">
                @if(($product->type ?? 'product') === 'service')<span style="background:rgba(99,102,241,.15);color:#a5b4fc;font-size:.65rem;padding:.1rem .4rem;border-radius:4px;font-weight:700;">SERVICE</span>@endif{{ $product->category?->name }}</div>

        <a href="{{ route('products.show', $product->slug) }}" class="product-title">
            {{ $product->title }}
        </a>

        <div class="product-rating">
            <span class="stars">
                <span style="color:#FBBF24;">{{ str_repeat("★", (int)round($product->average_rating)) }}{{ str_repeat("☆", 5 - (int)round($product->average_rating)) }}</span>
            </span>
            <span class="rating-count">({{ $product->reviews_count }})</span>
        </div>

        <div class="product-footer">
            <span class="product-price">{{ $product->formatted_price }}</span>
            @auth
            @php $wishlisted = isset($wishlistIds) ? in_array($product->id, $wishlistIds) : false; @endphp
            <form method="POST" action="{{ route('wishlist.toggle', $product) }}">
                @csrf
                <button type="submit" style="background:none;border:1px solid rgba(255,255,255,.1);width:32px;height:32px;border-radius:8px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .2s;color:{{ $wishlisted?'var(--red)':'rgba(255,255,255,.4)' }};"
                        onmouseover="this.style.borderColor='var(--red)'" onmouseout="this.style.borderColor='rgba(255,255,255,.1)'">
                    <i class="fa-{{ $wishlisted?'solid':'regular' }} fa-heart" style="font-size:.875rem;"></i>
                </button>
            </form>
            @endauth
        </div>
    </div>
</div>