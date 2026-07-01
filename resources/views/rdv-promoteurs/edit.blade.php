@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ $title }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('rdv-promoteurs.update', $rdv_promoteur) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="prefecture_de_police_id" class="form-label">Préfecture de police <span class="text-danger">*</span></label>
                                    <select name="prefecture_de_police_id" id="prefecture_de_police_id" class="form-select @error('prefecture_de_police_id') is-invalid @enderror" required>
                                        <option value="">Sélectionner une préfecture</option>
                                        @foreach($prefectures as $prefecture)
                                            <option value="{{ $prefecture->id }}" {{ old('prefecture_de_police_id', $rdv_promoteur->prefecture_de_police_id) == $prefecture->id ? 'selected' : '' }}>
                                                {{ $prefecture->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('prefecture_de_police_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="promoteur_id" class="form-label">Promoteur <span class="text-danger">*</span></label>
                                    <select name="promoteur_id" id="promoteur_id" class="form-select @error('promoteur_id') is-invalid @enderror" required>
                                        <option value="">Sélectionner un promoteur</option>
                                        @foreach($promoteurs as $promoteur)
                                            <option value="{{ $promoteur->id }}" {{ old('promoteur_id', $rdv_promoteur->promoteur_id) == $promoteur->id ? 'selected' : '' }}>
                                                {{ $promoteur->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('promoteur_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_et_heure" class="form-label">Date et heure <span class="text-danger">*</span></label>
                                    <input type="datetime-local" name="date_et_heure" id="date_et_heure" class="form-control @error('date_et_heure') is-invalid @enderror" value="{{ old('date_et_heure', $rdv_promoteur->date_et_heure) }}" required>
                                    @error('date_et_heure')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fichier" class="form-label">Fichier (Image ou PDF)</label>
                                    <input type="file" name="fichier" id="fichier" class="form-control @error('fichier') is-invalid @enderror" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf">
                                    <div class="form-text">Formats acceptés : JPG, JPEG, PNG, GIF, WEBP, PDF. Taille max : 2MB</div>
                                    @error('fichier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    @if($rdv_promoteur->fichier)
                                        <div class="mt-2">
                                            <strong>Fichier actuel :</strong>
                                            @if($rdv_promoteur->is_image)
                                                <a href="{{ $rdv_promoteur->fichier_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-image"></i> Voir image
                                                </a>
                                            @elseif($rdv_promoteur->is_pdf)
                                                <a href="{{ $rdv_promoteur->fichier_url }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-file-pdf"></i> Voir PDF
                                                </a>
                                            @else
                                                <a href="{{ $rdv_promoteur->fichier_url }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                    <i class="fas fa-file"></i> Voir fichier
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" rows="5" class="form-control @error('description') is-invalid @enderror" placeholder="Description du rendez-vous..." required>{{ old('description', $rdv_promoteur->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('rdv-promoteurs.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Retour
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
