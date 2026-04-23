@if ($paginator->hasPages())
<div style="display:flex;align-items:center;justify-content:center;gap:1rem;margin-top:1.5rem;flex-wrap:wrap;">
    @if ($paginator->onFirstPage())
        <span style="padding:.5rem 1.5rem;border-radius:8px;border:1.5px solid #e2e8f0;color:#cbd5e1;font-size:.875rem;font-weight:600;cursor:not-allowed;">← Précédent</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}"
           style="padding:.5rem 1.5rem;border-radius:8px;border:1.5px solid #e2e8f0;color:#64748b;text-decoration:none;font-size:.875rem;font-weight:600;transition:all .2s;"
           onmouseover="this.style.borderColor='#FF2D20';this.style.color='#FF2D20'"
           onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#64748b'">← Précédent</a>
    @endif
    <span style="font-size:.8125rem;color:#94a3b8;padding:.5rem .75rem;background:#f8fafc;border-radius:8px;border:1px solid #e2e8f0;">Page {{ $paginator->currentPage() }}</span>
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}"
           style="padding:.5rem 1.5rem;border-radius:8px;background:#FF2D20;color:white;text-decoration:none;font-size:.875rem;font-weight:700;box-shadow:0 2px 8px rgba(255,45,32,.3);transition:all .2s;"
           onmouseover="this.style.background='#CC1F14'"
           onmouseout="this.style.background='#FF2D20'">Suivant →</a>
    @else
        <span style="padding:.5rem 1.5rem;border-radius:8px;background:#f1f5f9;color:#cbd5e1;font-size:.875rem;font-weight:600;cursor:not-allowed;">Suivant →</span>
    @endif
</div>
@endif
