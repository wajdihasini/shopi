@extends('layouts.app')
@section('title', isset($product) ? 'Modifier' : 'Publier un produit ou service')

@section('content')
<div class="page-container" style="max-width:760px;">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fa-solid fa-{{ isset($product) ? 'pen' : 'plus-circle' }}" style="color:#6366f1;"></i>
            {{ isset($product) ? 'Modifier' : 'Publier un produit / service' }}
        </h1>
        <p class="page-subtitle">{{ isset($product) ? 'Modifiez les informations.' : 'Ajoutez un produit physique ou un service à vendre.' }}</p>
    </div>

    <div class="card" style="padding:2rem;">
        <form method="POST"
              action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}"
              enctype="multipart/form-data">
            @csrf
            @isset($product) @method('PUT') @endisset

            {{-- Type: Produit ou Service --}}
            <div class="form-group">
                <label class="form-label">Type *</label>
                <div style="display:flex;gap:1rem;">
                    <label style="display:flex;align-items:center;gap:.5rem;padding:.75rem 1.25rem;background:rgba(255,255,255,.06);border:1.5px solid {{ old('type', $product->type ?? 'product') == 'product' ? '#FF2D20' : 'rgba(255,255,255,.1)' }};border-radius:10px;cursor:pointer;flex:1;" id="label-product">
                        <input type="radio" name="type" value="product" {{ old('type', $product->type ?? 'product') == 'product' ? 'checked' : '' }} onchange="updateTypeStyle(this)" style="accent-color:#FF2D20;">
                        <i class="fa-solid fa-box" style="color:#FF2D20;"></i>
                        <span style="font-weight:700;color:white;font-size:.875rem;">Produit</span>
                    </label>
                    <label style="display:flex;align-items:center;gap:.5rem;padding:.75rem 1.25rem;background:rgba(255,255,255,.06);border:1.5px solid {{ old('type', $product->type ?? 'product') == 'service' ? '#FF2D20' : 'rgba(255,255,255,.1)' }};border-radius:10px;cursor:pointer;flex:1;" id="label-service">
                        <input type="radio" name="type" value="service" {{ old('type', $product->type ?? 'product') == 'service' ? 'checked' : '' }} onchange="updateTypeStyle(this)" style="accent-color:#FF2D20;">
                        <i class="fa-solid fa-screwdriver-wrench" style="color:#FF2D20;"></i>
                        <span style="font-weight:700;color:white;font-size:.875rem;">Service</span>
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Titre *</label>
                <input type="text" name="title" class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                       value="{{ old('title', $product->title ?? '') }}"
                       placeholder="Ex: iPhone 15 Pro ou Réparation écran">
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
                <div class="form-group">
                    <label class="form-label">Prix (DT) *</label>
                    <input type="number" name="price" class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}"
                           value="{{ old('price', $product->price ?? '') }}"
                           step="0.01" min="0.01" placeholder="0.00">
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group" id="stock-field">
                    <label class="form-label">Stock *</label>
                    <input type="number" name="stock" class="form-control {{ $errors->has('stock') ? 'is-invalid' : '' }}"
                           value="{{ old('stock', $product->stock ?? '1') }}"
                           min="0" placeholder="0">
                    @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Catégorie *</label>
                <select name="category_id" class="form-control {{ $errors->has('category_id') ? 'is-invalid' : '' }}" style="background:#1E293B;color:white;">
                    <option value="">— Sélectionner une catégorie —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Description *</label>
                <textarea name="description" class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                          rows="5" placeholder="Décrivez votre produit en détail (caractéristiques, état, dimensions...)">{{ old('description', $product->description ?? '') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Image du produit</label>
                @isset($product)
                    @if($product->image)
                        <div style="margin-bottom:0.75rem;">
                            <img src="{{ $product->image_url }}" alt="Image actuelle"
                                 style="height:120px; border-radius:10px; object-fit:cover; border:1px solid #f1f5f9;">
                            <div style="font-size:0.75rem; color:#94a3b8; margin-top:0.25rem;">Image actuelle</div>
                        </div>
                    @endif
                @endisset
                <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp"
                       id="imageInput">
                <div style="font-size:0.75rem; color:#94a3b8; margin-top:0.25rem;">JPG, PNG, WEBP. Max 2 Mo.</div>
                <div id="imagePreview" style="margin-top:0.75rem; display:none;">
                    <img id="previewImg" style="height:120px; border-radius:10px; object-fit:cover; border:1px solid #f1f5f9;" alt="Aperçu">
                </div>
                @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div style="display:flex; gap:1rem; justify-content:flex-end; padding-top:1rem; border-top:1px solid #f1f5f9;">
                <a href="{{ route('catalogue') }}" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-{{ isset($product) ? 'check' : 'plus' }}"></i>
                    {{ isset($product) ? 'Sauvegarder' : 'Publier le produit' }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('imageInput').addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('previewImg').src = e.target.result;
        document.getElementById('imagePreview').style.display = 'block';
    };
    reader.readAsDataURL(file);
});
</script>

@push('scripts')
<script>
function updateTypeStyle(radio) {
    document.getElementById('label-product').style.borderColor = radio.value === 'product' ? '#FF2D20' : 'rgba(255,255,255,.1)';
    document.getElementById('label-service').style.borderColor = radio.value === 'service' ? '#FF2D20' : 'rgba(255,255,255,.1)';
    var stockField = document.getElementById('stock-field');
    if (stockField) {
        stockField.style.display = radio.value === 'service' ? 'none' : 'block';
        if (radio.value === 'service') {
            stockField.querySelector('input').value = '1';
        }
    }
}
document.addEventListener('DOMContentLoaded', function() {
    var checked = document.querySelector('input[name="type"]:checked');
    if (checked) updateTypeStyle(checked);
});
</script>
@endpush
@endsection