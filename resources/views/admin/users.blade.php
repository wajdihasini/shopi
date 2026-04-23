@extends('layouts.admin')
@section('title', 'Utilisateurs')
@section('content')
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Utilisateurs</h1>
        <p class="admin-page-sub">{{ $users->count() }} utilisateur(s) affichés</p>
    </div>
</div>

<div class="admin-card" style="margin-bottom:1.5rem;padding:1rem 1.25rem;">
    <form method="GET" style="display:flex;gap:.75rem;align-items:center;flex-wrap:wrap;">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Nom ou email..."
               style="flex:1;min-width:250px;padding:.5rem .875rem;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.875rem;color:#1e293b;outline:none;"
               onfocus="this.style.borderColor='#FF2D20'" onblur="this.style.borderColor='#e2e8f0'">
        <button type="submit" class="admin-btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Chercher</button>
        @if(request('q'))
        <a href="{{ route('admin.users') }}" style="padding:.5rem 1rem;background:#f1f5f9;border:1px solid #e2e8f0;border-radius:8px;font-size:.875rem;color:#64748b;text-decoration:none;">Réinitialiser</a>
        @endif
    </form>
</div>

<div class="admin-card">
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="border-bottom:2px solid #f1f5f9;">
                <th style="padding:.875rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Utilisateur</th>
                <th style="padding:.875rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Rôle</th>
                <th style="padding:.875rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Produits</th>
                <th style="padding:.875rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Commandes</th>
                <th style="padding:.875rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Inscrit le</th>
                <th style="padding:.875rem 1rem;text-align:right;font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;">Rôle</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr style="border-bottom:1px solid #f1f5f9;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                <td style="padding:.875rem 1rem;">
                    <div style="display:flex;align-items:center;gap:.75rem;">
                        <img src="{{ $user->avatar_url }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid #e2e8f0;">
                        <div>
                            <div style="font-weight:600;font-size:.875rem;color:#1e293b;">{{ $user->name }}</div>
                            <div style="font-size:.75rem;color:#94a3b8;">{{ $user->email }}</div>
                        </div>
                    </div>
                </td>
                <td style="padding:.875rem 1rem;">
                    @if($user->isAdmin())
                        <span style="background:#fee2e2;color:#dc2626;padding:.25rem .625rem;border-radius:999px;font-size:.75rem;font-weight:700;">Admin</span>
                    @else
                        <span style="background:#eff6ff;color:#1d4ed8;padding:.25rem .625rem;border-radius:999px;font-size:.75rem;font-weight:700;">Utilisateur</span>
                    @endif
                </td>
                <td style="padding:.875rem 1rem;font-size:.875rem;color:#64748b;">{{ $user->products_count }}</td>
                <td style="padding:.875rem 1rem;font-size:.875rem;color:#64748b;">{{ $user->orders_count }}</td>
                <td style="padding:.875rem 1rem;font-size:.75rem;color:#94a3b8;">{{ $user->created_at->format('d/m/Y') }}</td>
                <td style="padding:.875rem 1rem;text-align:right;">
                    @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.users.role', $user) }}" style="display:inline;">
                        @csrf @method('PATCH')
                        <select name="role" onchange="this.form.submit()"
                                style="padding:.375rem .625rem;background:white;border:1.5px solid #e2e8f0;border-radius:8px;color:#1e293b;font-size:.8125rem;cursor:pointer;font-family:inherit;">
                            <option value="user"  {{ $user->role==='user'  ?'selected':'' }}>Utilisateur</option>
                            <option value="admin" {{ $user->role==='admin' ?'selected':'' }}>Admin</option>
                        </select>
                    </form>
                    @else
                        <span style="font-size:.75rem;color:#94a3b8;font-style:italic;">Vous</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="padding:3rem;text-align:center;color:#94a3b8;">Aucun utilisateur trouvé</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $users->links('pagination.simple') }}
@endsection
