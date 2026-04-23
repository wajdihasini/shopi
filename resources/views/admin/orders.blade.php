@extends('layouts.admin')
@section('title', 'Commandes')
@section('content')
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Commandes</h1>
        <p class="admin-page-sub">{{ $orders->count() }} commande(s) affichées</p>
    </div>
</div>

<div class="admin-card" style="margin-bottom:1.5rem;padding:1rem 1.25rem;">
    <form method="GET" style="display:flex;gap:.75rem;align-items:center;flex-wrap:wrap;">
        <select name="status" onchange="this.form.submit()"
                style="width:200px;padding:.5rem .875rem;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.875rem;color:#1e293b;background:white;cursor:pointer;">
            <option value="">Tous les statuts</option>
            <option value="pending"   {{ request('status')=='pending'   ?'selected':'' }}>En attente</option>
            <option value="validated" {{ request('status')=='validated' ?'selected':'' }}>Validées</option>
            <option value="cancelled" {{ request('status')=='cancelled' ?'selected':'' }}>Annulées</option>
        </select>
        @if(request('status'))
        <a href="{{ route('admin.orders') }}" style="padding:.5rem 1rem;background:#f1f5f9;border:1px solid #e2e8f0;border-radius:8px;font-size:.875rem;color:#64748b;text-decoration:none;">Réinitialiser</a>
        @endif
    </form>
</div>

<div class="admin-card">
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="border-bottom:2px solid #f1f5f9;">
                <th style="padding:.875rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;">#</th>
                <th style="padding:.875rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Client</th>
                <th style="padding:.875rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Total</th>
                <th style="padding:.875rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Statut</th>
                <th style="padding:.875rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Date</th>
                <th style="padding:.875rem 1rem;text-align:right;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Changer statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr style="border-bottom:1px solid #f1f5f9;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                <td style="padding:.875rem 1rem;font-size:.875rem;color:#94a3b8;font-weight:600;">#{{ str_pad($order->id,5,'0',STR_PAD_LEFT) }}</td>
                <td style="padding:.875rem 1rem;">
                    <div style="font-weight:600;font-size:.875rem;color:#1e293b;">{{ $order->user?->name }}</div>
                    <div style="font-size:.75rem;color:#94a3b8;">{{ $order->user?->email }}</div>
                </td>
                <td style="padding:.875rem 1rem;font-weight:700;color:#FF2D20;font-size:.9375rem;">{{ $order->formatted_total }}</td>
                <td style="padding:.875rem 1rem;">
                    @if($order->status === 'validated')
                        <span style="background:#dcfce7;color:#166534;padding:.25rem .625rem;border-radius:999px;font-size:.75rem;font-weight:700;">Validée</span>
                    @elseif($order->status === 'pending')
                        <span style="background:#fef3c7;color:#92400e;padding:.25rem .625rem;border-radius:999px;font-size:.75rem;font-weight:700;">En attente</span>
                    @else
                        <span style="background:#fee2e2;color:#dc2626;padding:.25rem .625rem;border-radius:999px;font-size:.75rem;font-weight:700;">Annulée</span>
                    @endif
                </td>
                <td style="padding:.875rem 1rem;font-size:.75rem;color:#94a3b8;">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td style="padding:.875rem 1rem;text-align:right;">
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()"
                                style="padding:.375rem .625rem;background:white;border:1.5px solid #e2e8f0;border-radius:8px;color:#1e293b;font-size:.8125rem;cursor:pointer;font-family:inherit;">
                            <option value="pending"   {{ $order->status==='pending'   ?'selected':'' }}>En attente</option>
                            <option value="validated" {{ $order->status==='validated' ?'selected':'' }}>Validée</option>
                            <option value="cancelled" {{ $order->status==='cancelled' ?'selected':'' }}>Annulée</option>
                        </select>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="padding:3rem;text-align:center;color:#94a3b8;">Aucune commande trouvée</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $orders->links('pagination.simple') }}
@endsection
