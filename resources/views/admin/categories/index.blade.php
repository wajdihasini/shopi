@extends('layouts.admin')
@section('title', 'Catégories')

@section('content')
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Catégories</h1>
        <p class="admin-page-sub">{{ $categories->total() }} catégorie(s)</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="admin-btn-primary">
        <i class="fa-solid fa-plus"></i> Nouvelle catégorie
    </a>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1.25rem;">
    @forelse($categories as $cat)
    <div class="admin-card" style="padding:1.25rem;display:flex;align-items:center;gap:1rem;">
        <div style="width:48px;height:48px;border-radius:14px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;color:white;font-size:1.125rem;flex-shrink:0;">
            <i class="fa-solid fa-tag"></i>
        </div>
        <div style="flex:1;min-width:0;">
            <div style="font-weight:700;color:#1e293b;">{{ $cat->name }}</div>
            <div style="font-size:.8125rem;color:#94a3b8;">{{ $cat->products_count }} produit(s)</div>
        </div>
        <div style="display:flex;gap:.375rem;">
            <a href="{{ route('admin.categories.edit', $cat) }}" class="action-btn btn-info"><i class="fa-solid fa-pen"></i></a>
            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Supprimer ?')">
                @csrf @method('DELETE')
                <button type="submit" class="action-btn btn-danger"><i class="fa-solid fa-trash"></i></button>
            </form>
        </div>
    </div>
    @empty
    <div style="grid-column:span 3;text-align:center;padding:3rem;color:#94a3b8;">Aucune catégorie</div>
    @endforelse
</div>
<div class="pagination">{{ $categories->links() }}</div>
@endsection
