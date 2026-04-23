@extends('layouts.admin')
@section('title', 'Avis & Commentaires')
@section('content')

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Avis & Commentaires</h1>
        <p class="admin-page-sub">{{ $stats['total'] }} avis au total</p>
    </div>
</div>

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1rem;margin-bottom:1.5rem;">
    <div class="admin-card" style="padding:1.25rem;display:flex;align-items:center;gap:1rem;">
        <div style="width:42px;height:42px;background:#eff6ff;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#1d4ed8;font-size:1.25rem;">
            <i class="fa-solid fa-star"></i>
        </div>
        <div>
            <div style="font-size:1.75rem;font-weight:900;color:#1e293b;">{{ $stats['total'] }}</div>
            <div style="font-size:.8rem;color:#94a3b8;">Total avis</div>
        </div>
    </div>
    <div class="admin-card" style="padding:1.25rem;display:flex;align-items:center;gap:1rem;">
        <div style="width:42px;height:42px;background:#fef3c7;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#92400e;font-size:1.25rem;">
            <i class="fa-solid fa-comment"></i>
        </div>
        <div>
            <div style="font-size:1.75rem;font-weight:900;color:#1e293b;">{{ $stats['pending'] }}</div>
            <div style="font-size:.8rem;color:#94a3b8;">Sans réponse admin</div>
        </div>
    </div>
</div>

{{-- Search --}}
<div class="admin-card" style="margin-bottom:1.5rem;padding:1rem 1.25rem;">
    <form method="GET" style="display:flex;gap:.75rem;align-items:center;flex-wrap:wrap;">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher par utilisateur..."
               style="flex:1;min-width:200px;padding:.5rem .875rem;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.875rem;color:#1e293b;outline:none;"
               onfocus="this.style.borderColor='#FF2D20'" onblur="this.style.borderColor='#e2e8f0'">
        <button type="submit" class="admin-btn-primary">
            <i class="fa-solid fa-magnifying-glass"></i> Chercher
        </button>
        @if(request('q'))
        <a href="{{ route('admin.reviews') }}" style="padding:.5rem 1rem;background:#f1f5f9;border:1px solid #e2e8f0;border-radius:8px;font-size:.875rem;color:#64748b;text-decoration:none;">
            Réinitialiser
        </a>
        @endif
    </form>
</div>

{{-- Reviews list --}}
<div style="display:flex;flex-direction:column;gap:1rem;">
    @forelse($reviews as $review)
    <div class="admin-card" style="padding:1.5rem;">
        <div style="display:flex;gap:1.5rem;flex-wrap:wrap;">

            {{-- Review info --}}
            <div style="flex:1;min-width:280px;">

                {{-- User + product + stars --}}
                <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.875rem;flex-wrap:wrap;">
                    <img src="{{ $review->user?->avatar_url }}"
                         style="width:38px;height:38px;border-radius:50%;object-fit:cover;border:2px solid #e2e8f0;">
                    <div>
                        <div style="font-weight:700;font-size:.9rem;color:#1e293b;">{{ $review->user?->name }}</div>
                        <div style="font-size:.75rem;color:#94a3b8;">
                            sur
                            <a href="{{ route('products.show', $review->product?->slug) }}" target="_blank"
                               style="color:#1d4ed8;text-decoration:none;font-weight:600;">
                                {{ Str::limit($review->product?->title, 40) }}
                            </a>
                            · {{ $review->created_at->diffForHumans() }}
                        </div>
                    </div>
                    {{-- Stars --}}
                    <div style="display:flex;gap:2px;">
                        @for($i=1;$i<=5;$i++)
                        <i class="fa-{{ $i<=$review->rating ? 'solid' : 'regular' }} fa-star"
                           style="color:#FBBF24;font-size:.8rem;"></i>
                        @endfor
                        <span style="font-size:.75rem;color:#94a3b8;margin-left:.25rem;">{{ $review->rating }}/5</span>
                    </div>
                </div>

                {{-- Comment --}}
                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-left:3px solid #cbd5e1;border-radius:8px;padding:.875rem;margin-bottom:.875rem;">
                    <p style="font-size:.875rem;color:#374151;line-height:1.65;margin:0;">
                        {{ $review->comment ?: '(Aucun commentaire)' }}
                    </p>
                </div>

                {{-- Admin reply if exists --}}
                @if($review->admin_reply)
                <div style="background:#eff6ff;border:1px solid #bfdbfe;border-left:3px solid #3b82f6;border-radius:8px;padding:.875rem;margin-bottom:.875rem;">
                    <div style="font-size:.75rem;font-weight:700;color:#1d4ed8;margin-bottom:.375rem;">
                        <i class="fa-solid fa-shield-halved"></i> Réponse de l'administrateur
                    </div>
                    <p style="font-size:.875rem;color:#1e293b;margin:0;">{{ $review->admin_reply }}</p>
                </div>
                @endif

                {{-- Reply form --}}
                <details {{ $review->admin_reply ? '' : '' }}>
                    <summary style="cursor:pointer;font-size:.8125rem;font-weight:700;color:#2563eb;display:inline-flex;align-items:center;gap:.375rem;padding:.25rem 0;list-style:none;">
                        <i class="fa-solid fa-reply"></i>
                        {{ $review->admin_reply ? 'Modifier la réponse' : 'Répondre à cet avis' }}
                    </summary>
                    <form method="POST" action="{{ route('admin.reviews.reply', $review) }}"
                          style="margin-top:.75rem;display:flex;flex-direction:column;gap:.5rem;">
                        @csrf
                        <textarea name="reply" rows="3"
                            placeholder="Rédigez votre réponse publique..."
                            style="width:100%;padding:.75rem;background:white;border:1.5px solid #e2e8f0;border-radius:8px;color:#1e293b;font-size:.875rem;font-family:inherit;resize:vertical;outline:none;"
                            onfocus="this.style.borderColor='#FF2D20'"
                            onblur="this.style.borderColor='#e2e8f0'">{{ $review->admin_reply }}</textarea>
                        <div style="display:flex;gap:.5rem;">
                            <button type="submit" class="admin-btn-primary">
                                <i class="fa-solid fa-paper-plane"></i> Envoyer la réponse
                            </button>
                        </div>
                    </form>
                </details>
            </div>

            {{-- Actions - ONLY delete --}}
            <div style="display:flex;flex-direction:column;gap:.5rem;min-width:120px;align-items:flex-end;">
                <form method="POST" action="{{ route('admin.reviews.delete', $review) }}"
                      onsubmit="return confirm('Supprimer définitivement cet avis ?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            style="padding:.5rem 1rem;background:#fee2e2;color:#dc2626;border:1px solid #fecaca;border-radius:8px;cursor:pointer;font-size:.8125rem;font-weight:700;font-family:inherit;white-space:nowrap;">
                        <i class="fa-solid fa-trash"></i> Supprimer
                    </button>
                </form>
            </div>

        </div>
    </div>
    @empty
    <div class="admin-card" style="padding:4rem;text-align:center;">
        <i class="fa-regular fa-star" style="font-size:3rem;color:#cbd5e1;display:block;margin-bottom:1rem;"></i>
        <p style="color:#94a3b8;font-size:.9375rem;">Aucun avis pour le moment.</p>
    </div>
    @endforelse
</div>

{{ $reviews->links('pagination.simple') }}
@endsection
