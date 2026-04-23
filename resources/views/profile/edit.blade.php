@extends('layouts.app')
@section('title', 'Mon profil')

@section('content')
<div class="page-container" style="max-width:760px;">

    <h1 style="font-size:1.75rem;font-weight:900;color:white;margin:0 0 2rem;letter-spacing:-.5px;">
        <i class="fa-regular fa-user" style="color:#FF2D20;"></i> Mon profil
    </h1>

    <div style="display:grid;gap:1.5rem;">

        {{-- Espace Vendeur --}}
        <div class="card" style="padding:1.5rem;border:1px solid rgba(255,45,32,.25);background:rgba(255,45,32,.05);">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                <div style="display:flex;align-items:center;gap:1rem;">
                    <div style="width:48px;height:48px;background:rgba(255,45,32,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.25rem;color:#FF2D20;">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <div>
                        <h3 style="font-size:1rem;font-weight:800;color:white;margin:0 0 .25rem;">Espace Vendeur</h3>
                        <p style="font-size:.8125rem;color:rgba(255,255,255,.45);margin:0;">Suivez vos ventes, revenus et stocks en temps réel</p>
                    </div>
                </div>
                <a href="{{ route('vendor.dashboard') }}" class="btn btn-primary">
                    <i class="fa-solid fa-chart-line"></i> Voir mon tableau de bord
                </a>
            </div>
        </div>

        {{-- Avatar --}}
        <div class="card" style="padding:2rem;">
            <h3 style="font-size:1rem;font-weight:800;margin:0 0 1.5rem;color:white;">Photo de profil</h3>
            <div style="display:flex;align-items:center;gap:1.5rem;flex-wrap:wrap;">

                {{-- Avatar preview --}}
                <div style="position:relative;">
                    <img src="{{ $user->avatar_url }}" alt="Avatar" id="avatarPreview"
                         style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid #FF2D20;">
                </div>

                <div>
                    <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" id="avatarForm">
                        @csrf
                        <label style="display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1.25rem;background:rgba(255,45,32,.12);border:1.5px solid rgba(255,45,32,.3);border-radius:10px;cursor:pointer;font-size:.875rem;font-weight:700;color:#FF2D20;transition:all .2s;"
                               onmouseover="this.style.background='rgba(255,45,32,.2)'"
                               onmouseout="this.style.background='rgba(255,45,32,.12)'">
                            <i class="fa-solid fa-upload"></i> Changer la photo
                            <input type="file" name="avatar" accept="image/*" style="display:none;"
                                   onchange="previewAvatar(this)">
                        </label>
                        <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-top:.5rem;">JPG, PNG, WebP. Max 1 Mo.</div>
                        @error('avatar')<div style="color:#FF6B63;font-size:.8rem;margin-top:.25rem;">{{ $message }}</div>@enderror
                    </form>
                </div>
            </div>
        </div>

        {{-- Infos personnelles --}}
        <div class="card" style="padding:2rem;">
            <h3 style="font-size:1rem;font-weight:800;margin:0 0 1.5rem;color:white;">Informations personnelles</h3>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf @method('PATCH')
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
                    <div class="form-group">
                        <label class="form-label">Nom complet *</label>
                        <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
                    <div class="form-group">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="+216 XX XXX XXX">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Adresse</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}" placeholder="Tunis, Tunisie">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Bio</label>
                    <textarea name="bio" class="form-control" rows="3" placeholder="Quelques mots sur vous...">{{ old('bio', $user->bio) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                </button>
            </form>
        </div>

        {{-- Mot de passe --}}
        <div class="card" style="padding:2rem;">
            <h3 style="font-size:1rem;font-weight:800;margin:0 0 1.5rem;color:white;">Changer le mot de passe</h3>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf @method('PATCH')
                <input type="hidden" name="name" value="{{ $user->name }}">
                <input type="hidden" name="email" value="{{ $user->email }}">
                <div class="form-group">
                    <label class="form-label">Mot de passe actuel</label>
                    <input type="password" name="current_password" class="form-control {{ $errors->has('current_password') ? 'is-invalid' : '' }}" placeholder="••••••••">
                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
                    <div class="form-group">
                        <label class="form-label">Nouveau mot de passe</label>
                        <input type="password" name="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" placeholder="Min. 8 caractères">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirmer</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Répéter le mot de passe">
                    </div>
                </div>
                <button type="submit" class="btn btn-ghost">
                    <i class="fa-solid fa-key"></i> Mettre à jour
                </button>
            </form>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('avatarPreview').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
        // Auto submit
        document.getElementById('avatarForm').submit();
    }
}
</script>
@endpush
