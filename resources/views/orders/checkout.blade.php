@extends('layouts.app')
@section('title', 'Finaliser la commande')
@section('content')
<div class="page-container" style="max-width:900px;">
    <h1 style="font-size:1.75rem;font-weight:900;color:var(--white);margin:0 0 2rem;letter-spacing:-.5px;">
        <i class="fa-solid fa-credit-card" style="color:var(--red);"></i> Finaliser la commande
    </h1>
    <div style="display:grid;grid-template-columns:1fr 340px;gap:2rem;align-items:start;">
        <div class="card" style="padding:2rem;">
            <form method="POST" action="{{ route('orders.store') }}">
                @csrf
                <h3 style="font-size:1rem;font-weight:800;margin:0 0 1.25rem;color:var(--white);display:flex;align-items:center;gap:.5rem;">
                    <i class="fa-solid fa-location-dot" style="color:var(--red);"></i> Informations de livraison
                </h3>
                <div class="form-group">
                    <label class="form-label">Adresse de livraison *</label>
                    <textarea name="shipping_address" class="form-control {{ $errors->has('shipping_address')?'is-invalid':'' }}" rows="3"
                              placeholder="Numéro, rue, ville, code postal...">{{ old('shipping_address', auth()->user()->address) }}</textarea>
                    @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Téléphone *</label>
                    <input type="text" name="phone" class="form-control {{ $errors->has('phone')?'is-invalid':'' }}"
                           value="{{ old('phone', auth()->user()->phone) }}" placeholder="+216 XX XXX XXX">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Notes (optionnel)</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Instructions particulières...">{{ old('notes') }}</textarea>
                </div>
                <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:12px;padding:1rem;margin-bottom:1.5rem;">
                    <div style="font-size:.875rem;color:rgba(255,255,255,.6);display:flex;align-items:center;gap:.5rem;">
                        <i class="fa-solid fa-truck" style="color:var(--red);"></i>
                        <strong style="color:var(--white);">Paiement à la livraison</strong>
                    </div>
                    <div style="font-size:.8125rem;color:rgba(255,255,255,.35);margin-top:.375rem;">Vous réglez le montant au livreur à la réception.</div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">
                    <i class="fa-solid fa-check-circle"></i>
                    Confirmer — {{ number_format($total,2,',',' ') }} DT
                </button>
            </form>
        </div>

        <div class="card" style="padding:1.5rem;position:sticky;top:84px;">
            <h3 style="font-size:1rem;font-weight:800;margin:0 0 1.25rem;color:var(--white);">Votre commande</h3>
            @foreach($items as $item)
            <div style="display:flex;gap:.75rem;align-items:center;margin-bottom:.875rem;">
                <img src="{{ $item['product']->image_url }}" style="width:50px;height:40px;object-fit:cover;border-radius:8px;flex-shrink:0;">
                <div style="flex:1;min-width:0;">
                    <div style="font-size:.8125rem;font-weight:700;color:var(--white);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $item['product']->title }}</div>
                    <div style="font-size:.75rem;color:rgba(255,255,255,.4);">Qté: {{ $item['quantity'] }}</div>
                </div>
                <span style="font-size:.875rem;font-weight:700;color:var(--white);flex-shrink:0;">{{ number_format($item['subtotal'],2,',',' ') }} DT</span>
            </div>
            @endforeach
            <div style="border-top:1px solid rgba(255,255,255,.08);padding-top:1rem;margin-top:.5rem;">
                <div style="display:flex;justify-content:space-between;font-size:.875rem;color:rgba(255,255,255,.5);margin-bottom:.5rem;">
                    <span>Livraison</span><span style="color:#34D399;font-weight:700;">Gratuite</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-weight:800;color:var(--white);">Total</span>
                    <span style="font-size:1.5rem;font-weight:900;color:var(--red);">{{ number_format($total,2,',',' ') }} DT</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
