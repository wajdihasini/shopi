@extends('layouts.app')
@section('title', $product->title)

@push('styles')
<style>
.product-detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:3rem; align-items:start; }
.product-main-img { width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:20px; border:1px solid rgba(255,255,255,.08); }
.product-detail-price { font-size:2.25rem; font-weight:900; color:#6366f1; letter-spacing:-1px; }
.qty-control { display:flex; align-items:center; border:1.5px solid #e2e8f0; border-radius:10px; overflow:hidden; width:fit-content; }
.qty-btn { width:40px; height:40px; border:none; background:#f8fafc; font-size:1rem; cursor:pointer; display:flex; align-items:center; justify-content:center; }
.qty-btn:hover { background:#f1f5f9; }
.qty-input { width:52px; height:40px; border:none; border-left:1.5px solid #e2e8f0; border-right:1.5px solid #e2e8f0; text-align:center; font-size:.9375rem; font-weight:700; outline:none; background:rgba(255,255,255,.05); }
.review-card { background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.08); border-radius:14px; padding:1.25rem; margin-bottom:1rem; }
.admin-reply-box { margin-top:.75rem; padding:.75rem; background:linear-gradient(135deg,rgba(99,102,241,.05),rgba(139,92,246,.05)); border-left:3px solid #6366f1; border-radius:8px; font-size:.875rem; color:rgba(255,255,255,.85); }
.admin-reply-label { font-size:.75rem; font-weight:700; color:#6366f1; margin-bottom:.25rem; display:flex; align-items:center; gap:.375rem; }
.pending-review-notice { background:#fffbeb; border:1px solid #fde68a; border-radius:10px; padding:.875rem 1.25rem; font-size:.875rem; color:#92400e; margin-bottom:1.25rem; }
@media(max-width:768px){.product-detail-grid{grid-template-columns:1fr;gap:2rem;}}
</style>
@endpush

@section('content')
<div class="page-container">
    {{-- Breadcrumb --}}
    <nav style="font-size:.8125rem;color:rgba(255,255,255,.4);margin-bottom:1.5rem;display:flex;align-items:center;gap:.5rem;">
        <a href="{{ route('home') }}" style="color:#6366f1;text-decoration:none;">Accueil</a>
        <i class="fa-solid fa-chevron-right" style="font-size:.625rem;"></i>
        <a href="{{ route('catalogue') }}" style="color:#6366f1;text-decoration:none;">Catalogue</a>
        <i class="fa-solid fa-chevron-right" style="font-size:.625rem;"></i>
        <span>{{ $product->title }}</span>
    </nav>

    {{-- Admin preview notice --}}
    @if(!$product->is_active)
    <div class="alert alert-warning" style="margin-bottom:1.5rem;">
        <i class="fa-solid fa-eye"></i>
        <strong>Aperçu admin :</strong> Ce produit n'est pas encore visible publiquement. Il attend validation.
        @auth @if(auth()->user()->isAdmin())
        <form method="POST" action="{{ route('admin.products.approve', $product) }}" style="display:inline;margin-left:1rem;">
            @csrf @method('PATCH')
            <button type="submit" style="background:#10b981;color:white;border:none;padding:.25rem .75rem;border-radius:6px;cursor:pointer;font-weight:600;font-size:.8125rem;">✅ Approuver</button>
        </form>
        @endif @endauth
    </div>
    @endif

    {{-- Product Detail --}}
    <div class="product-detail-grid" style="margin-bottom:3rem;">
        <div>
            <img src="{{ $product->image_url }}" alt="{{ $product->title }}" class="product-main-img">
        </div>
        <div>
            <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.75rem;">
                <span class="badge badge-primary">{{ $product->category?->name }}</span>
                @if(!$product->in_stock)
                    <span class="badge badge-danger">Rupture</span>
                @else
                    <span class="badge badge-success">En stock ({{ $product->stock }})</span>
                @endif
            </div>

            <h1 style="font-size:1.875rem;font-weight:900;color:#0f172a;margin:0 0 1rem;letter-spacing:-.5px;line-height:1.2;">{{ $product->title }}</h1>

            <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.25rem;">
                <div class="stars" style="font-size:1rem;color:#f59e0b;">
                    @for($i=1;$i<=5;$i++)<i class="fa-{{ $i<=round($product->average_rating)?'solid':'regular' }} fa-star"></i>@endfor
                </div>
                <span style="font-weight:700;color:white;">{{ number_format($product->average_rating,1) }}</span>
                <span style="color:rgba(255,255,255,.4);font-size:.875rem;">{{ $product->reviews_count }} avis</span>
            </div>

            <div class="product-detail-price">{{ $product->formatted_price }}</div>

            <p style="color:rgba(255,255,255,.5);line-height:1.75;margin:1.25rem 0 1.75rem;font-size:.9375rem;">{{ $product->description }}</p>

            <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:1.5rem;">
                <img src="{{ $product->user->avatar_url }}" style="width:28px;height:28px;border-radius:50%;object-fit:cover;">
                <span style="font-size:.875rem;color:rgba(255,255,255,.5);">Vendu par <strong>{{ $product->user->name }}</strong></span>
            </div>

            @if($product->in_stock && $product->is_active)
            <form method="POST" action="{{ route('cart.add', $product) }}" style="display:flex;gap:1rem;align-items:center;flex-wrap:wrap;">
                @csrf
                <div class="qty-control">
                    <button type="button" class="qty-btn" onclick="changeQty(-1)">−</button>
                    <input type="number" name="quantity" class="qty-input" id="qty" value="1" min="1" max="{{ $product->stock }}">
                    <button type="button" class="qty-btn" onclick="changeQty(1)">+</button>
                </div>
                @auth
                <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-cart-plus"></i> Ajouter au panier</button>
                @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg"><i class="fa-solid fa-lock"></i> Connectez-vous</a>
                @endauth
            </form>
            @auth
            <form method="POST" action="{{ route('wishlist.toggle', $product) }}" style="margin-top:.75rem;">
                @csrf
                <button type="submit" class="btn btn-secondary" style="{{ $isWishlisted?'color:#ef4444;border-color:#fecaca;':'' }}">
                    <i class="fa-{{ $isWishlisted?'solid':'regular' }} fa-heart"></i>
                    {{ $isWishlisted ? 'Retirer de la wishlist' : 'Ajouter à la wishlist' }}
                </button>
            </form>
            @endauth
            @elseif(!$product->is_active)
            <div class="alert alert-warning"><i class="fa-solid fa-clock"></i> En attente de validation.</div>
            @else
            <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> Rupture de stock.</div>
            @endif

            @auth
            @if(auth()->id() === $product->user_id || auth()->user()->isAdmin())
            <div style="display:flex;gap:.5rem;margin-top:1.5rem;padding-top:1.5rem;border-top:1px solid #f1f5f9;">
                <a href="{{ route('products.edit', $product) }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-pen"></i> Modifier</a>
                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Supprimer ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Supprimer</button>
                </form>
                @if(auth()->user()->isAdmin() && !$product->is_active)
                <form method="POST" action="{{ route('admin.products.approve', $product) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-check"></i> Approuver</button>
                </form>
                @endif
            </div>
            @endif
            @endauth
        </div>
    </div>

    {{-- Reviews --}}
    <div style="background:rgba(255,255,255,.05);border-radius:20px;border:1px solid rgba(255,255,255,.08);padding:2rem;margin-bottom:2rem;">
        <h2 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 1.5rem;display:flex;align-items:center;gap:.625rem;">
            <i class="fa-solid fa-star" style="color:#f59e0b;"></i> Avis clients
            <span style="font-size:.875rem;font-weight:600;color:rgba(255,255,255,.4);">({{ $product->reviews_count }} avis)</span>
        </h2>

        @auth
        @if(!$userReview)
        <div style="background:rgba(255,255,255,.06);border-radius:14px;padding:1.5rem;margin-bottom:1.5rem;border:1px solid rgba(255,255,255,.1);">
            <h3 style="font-size:.9375rem;font-weight:700;margin:0 0 1rem;color:white;">Laisser un avis</h3>
            <p style="font-size:.8125rem;color:rgba(255,255,255,.5);margin-bottom:1rem;"><i class="fa-solid fa-info-circle"></i> Partagez votre expérience avec ce produit.</p>
            <form method="POST" action="{{ route('reviews.store', $product) }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Note</label>
                    <div class="star-rating">
                        @for($i=5;$i>=1;$i--)
                        <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}" {{ old('rating')==$i?'checked':'' }}>
                        <label for="star{{ $i }}"><i class="fa-solid fa-star"></i></label>
                        @endfor
                    </div>
                    @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Commentaire</label>
                    <textarea name="comment" class="form-control" rows="3" placeholder="Partagez votre expérience...">{{ old('comment') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Soumettre mon avis</button>
            </form>
        </div>
        @else
        <div class="pending-review-notice">
            <i class="fa-solid fa-clock"></i>
            Vous avez déjà soumis un avis.
        </div>
        @endif
        @else
        <div class="alert alert-info" style="margin-bottom:1.5rem;">
            <i class="fa-solid fa-circle-info"></i>
            <a href="{{ route('login') }}" style="color:#1d4ed8;font-weight:600;">Connectez-vous</a> pour laisser un avis.
        </div>
        @endauth

        @forelse($product->reviews as $review)
        <div class="review-card">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;">
                <div style="display:flex;align-items:center;gap:.75rem;">
                    <img src="{{ $review->user->avatar_url }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                    <div>
                        <div style="font-weight:700;font-size:.9375rem;">{{ $review->user->name }}</div>
                        <div style="color:rgba(255,255,255,.4);font-size:.75rem;">{{ $review->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:.75rem;">
                    <div style="color:#f59e0b;font-size:.875rem;">
                        @for($i=1;$i<=5;$i++)<i class="fa-{{ $i<=$review->rating?'solid':'regular' }} fa-star"></i>@endfor
                    </div>
                    @auth
                    @if(auth()->id()===$review->user_id || auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('reviews.destroy', $review) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-icon" style="color:#ef4444;" title="Supprimer">
                            <i class="fa-solid fa-trash-can" style="font-size:.875rem;"></i>
                        </button>
                    </form>
                    @endif
                    @endauth
                </div>
            </div>
            @if($review->comment)
            <p style="color:#475569;margin:.875rem 0 0;font-size:.9375rem;line-height:1.6;">{{ $review->comment }}</p>
            @endif
            {{-- Admin reply --}}
            @if($review->admin_reply)
            <div class="admin-reply-box">
                <div class="admin-reply-label"><i class="fa-solid fa-store"></i> Réponse de la boutique</div>
                {{ $review->admin_reply }}
            </div>
            @endif
        </div>
        @empty
        <p style="color:rgba(255,255,255,.4);text-align:center;padding:2rem;">Aucun avis pour ce produit. Soyez le premier !</p>
        @endforelse
    </div>

    @if($related->isNotEmpty())
    <div>
        <h2 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 1.5rem;">Produits similaires</h2>
        <div class="grid grid-cols-4 gap-6">
            @foreach($related as $rel)
            @include('partials.product-card', ['product' => $rel])
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
function changeQty(delta) {
    const input = document.getElementById('qty');
    const max = parseInt(input.max);
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > max) val = max;
    input.value = val;
}
</script>
@endsection
