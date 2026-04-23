@extends('layouts.app')
@section('title', 'Mes commandes')
@section('content')
<div class="page-container">
    <h1 style="font-size:1.75rem;font-weight:900;color:var(--white);margin:0 0 .375rem;letter-spacing:-.5px;">
        <i class="fa-solid fa-box" style="color:var(--red);"></i> Mes commandes
    </h1>
    <p style="color:rgba(255,255,255,.4);margin:0 0 2rem;">Historique de toutes vos commandes</p>

    @if($orders->isEmpty())
    <div style="text-align:center;padding:5rem;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.08);border-radius:20px;">
        <div style="font-size:4rem;margin-bottom:1.25rem;">📦</div>
        <h3 style="color:var(--white);margin:0 0 .5rem;">Aucune commande</h3>
        <p style="color:rgba(255,255,255,.4);margin:0 0 1.5rem;">Vous n'avez pas encore passé de commande.</p>
        <a href="{{ route('catalogue') }}" class="btn btn-primary">Explorer le catalogue</a>
    </div>
    @else
    <div style="display:flex;flex-direction:column;gap:1rem;">
        @foreach($orders as $order)
        <div class="card" style="padding:1.5rem;">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                <div>
                    <div style="font-size:.75rem;color:rgba(255,255,255,.35);margin-bottom:.25rem;">Commande #{{ str_pad($order->id,6,'0',STR_PAD_LEFT) }}</div>
                    <div style="font-weight:900;color:var(--white);font-size:1.125rem;">{{ $order->formatted_total }}</div>
                    <div style="font-size:.8125rem;color:rgba(255,255,255,.4);margin-top:.125rem;">
                        {{ $order->created_at->format('d/m/Y à H:i') }} · {{ $order->items->count() }} article(s)
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:1rem;">
                    <span class="badge badge-{{ $order->status_color }}">{{ $order->status_label }}</span>
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-ghost btn-sm">Détails <i class="fa-solid fa-arrow-right"></i></a>
                    @if($order->canBeCancelled())
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Annuler ?')">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--red);">
                            <i class="fa-solid fa-xmark"></i> Annuler
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            <div style="display:flex;gap:.5rem;margin-top:1rem;flex-wrap:wrap;">
                @foreach($order->items->take(5) as $item)
                <img src="{{ $item->product->image_url }}" style="width:50px;height:40px;object-fit:cover;border-radius:8px;border:1px solid rgba(255,255,255,.08);" title="{{ $item->product->title }}">
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
    <div class="pagination">{{ $orders->links('pagination.simple') }}</div>
    @endif
</div>
@endsection
