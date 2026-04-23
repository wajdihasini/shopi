@extends('layouts.app')
@section('title', 'Commande #' . str_pad($order->id, 6, '0', STR_PAD_LEFT))

@section('content')
<div class="page-container" style="max-width:800px;">
    <div style="display:flex; align-items:center; gap:1rem; margin-bottom:2rem; flex-wrap:wrap;">
        <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-arrow-left"></i> Retour
        </a>
        <div>
            <h1 class="page-title" style="margin:0;">
                Commande #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
            </h1>
            <p style="color:#64748b; font-size:0.875rem; margin:0.25rem 0 0;">
                Passée le {{ $order->created_at->format('d/m/Y à H:i') }}
            </p>
        </div>
        <span class="badge badge-{{ $order->status_color }}" style="font-size:0.875rem; padding:0.375rem 0.875rem;">
            {{ $order->status_label }}
        </span>
    </div>

    <div style="display:grid; gap:1.5rem;">

        {{-- Produits --}}
        <div class="card" style="padding:1.5rem;">
            <h3 style="font-weight:800; margin:0 0 1.25rem; font-size:1rem; color:#0f172a;">
                <i class="fa-solid fa-box" style="color:#6366f1;"></i> Articles commandés
            </h3>

            @foreach($order->items as $item)
                <div style="display:flex; gap:1rem; align-items:center; padding:0.875rem 0; border-bottom:1px solid #f8fafc;">
                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->title }}"
                         style="width:70px; height:55px; object-fit:cover; border-radius:10px; border:1px solid #f1f5f9; flex-shrink:0;">
                    <div style="flex:1;">
                        <div style="font-weight:700; color:#1e293b; font-size:0.9375rem;">
                            {{ $item->product->title }}
                        </div>
                        <div style="font-size:0.8125rem; color:#94a3b8;">
                            {{ $item->product->category?->name }}
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:0.875rem; color:#64748b;">{{ number_format($item->unit_price, 2, ',', ' ') }} DT × {{ $item->quantity }}</div>
                        <div style="font-weight:800; color:#1e293b;">{{ $item->formatted_subtotal }}</div>
                    </div>
                </div>
            @endforeach

            <div style="display:flex; justify-content:space-between; align-items:center; padding-top:1rem; margin-top:0.5rem;">
                <span style="font-weight:800; color:#0f172a; font-size:1rem;">Total de la commande</span>
                <span style="font-size:1.5rem; font-weight:900; color:#6366f1;">{{ $order->formatted_total }}</span>
            </div>
        </div>

        {{-- Livraison --}}
        <div class="card" style="padding:1.5rem;">
            <h3 style="font-weight:800; margin:0 0 1.25rem; font-size:1rem; color:#0f172a;">
                <i class="fa-solid fa-truck" style="color:#6366f1;"></i> Informations de livraison
            </h3>
            <div style="display:grid; gap:0.75rem; font-size:0.875rem;">
                <div style="display:flex; gap:0.5rem;">
                    <span style="color:#94a3b8; width:100px; flex-shrink:0;">Adresse :</span>
                    <span style="color:#1e293b; font-weight:500;">{{ $order->shipping_address }}</span>
                </div>
                <div style="display:flex; gap:0.5rem;">
                    <span style="color:#94a3b8; width:100px; flex-shrink:0;">Téléphone :</span>
                    <span style="color:#1e293b; font-weight:500;">{{ $order->phone }}</span>
                </div>
                @if($order->notes)
                    <div style="display:flex; gap:0.5rem;">
                        <span style="color:#94a3b8; width:100px; flex-shrink:0;">Notes :</span>
                        <span style="color:#1e293b;">{{ $order->notes }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Actions --}}
        @if($order->canBeCancelled())
            <div style="display:flex; gap:1rem;">
                <form method="POST" action="{{ route('orders.cancel', $order) }}"
                      onsubmit="return confirm('Annuler cette commande ?')">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-danger">
                        <i class="fa-solid fa-xmark"></i> Annuler la commande
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
