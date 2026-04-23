@extends('layouts.admin')
@section('title', isset($category) ? 'Modifier la catégorie' : 'Nouvelle catégorie')

@section('content')
<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">{{ isset($category) ? 'Modifier' : 'Nouvelle catégorie' }}</h1>
    </div>
    <a href="{{ route('admin.categories.index') }}" class="admin-btn-sm"><i class="fa-solid fa-arrow-left"></i> Retour</a>
</div>

<div class="admin-card" style="max-width:560px;padding:2rem;">
    <form method="POST"
          action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
          enctype="multipart/form-data">
        @csrf
        @isset($category) @method('PUT') @endisset

        <div class="form-group">
            <label class="form-label">Nom *</label>
            <input type="text" name="name" class="form-control {{ $errors->has('name')?'is-invalid':'' }}"
                   value="{{ old('name', $category->name ?? '') }}" placeholder="Ex: Électronique" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="2">{{ old('description', $category->description ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Image</label>
            @isset($category) @if($category->image)
            <div style="margin-bottom:.5rem;"><img src="{{ $category->image_url }}" style="height:70px;border-radius:8px;object-fit:cover;"></div>
            @endif @endisset
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div style="display:flex;gap:1rem;justify-content:flex-end;padding-top:1rem;border-top:1px solid #f1f5f9;">
            <a href="{{ route('admin.categories.index') }}" class="admin-btn-sm">Annuler</a>
            <button type="submit" class="admin-btn-primary">
                <i class="fa-solid fa-check"></i> {{ isset($category) ? 'Sauvegarder' : 'Créer' }}
            </button>
        </div>
    </form>
</div>
@endsection
