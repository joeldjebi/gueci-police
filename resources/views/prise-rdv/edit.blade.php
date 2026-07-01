@php
use Illuminate\Support\Facades\Storage;
@endphp

@include('layouts.header')
@include('layouts.menu')

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3>Modifier le RDV</h3>
                <a href="{{ route('prise-rdv.show', $rdv) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('prise-rdv.update', $rdv) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="prefecture_de_police_id" class="form-label">Préfecture de Police <span class="text-danger">*</span></label>
                            <select class="form-select select2 @error('prefecture_de_police_id') is-invalid @enderror" id="prefecture_de_police_id" name="prefecture_de_police_id" required>
                                <option value="">Sélectionner une préfecture</option>
                                @foreach($prefectures as $prefecture)
                                    <option value="{{ $prefecture->id }}" {{ old('prefecture_de_police_id', $rdv->prefecture_de_police_id) == $prefecture->id ? 'selected' : '' }}>
                                        {{ $prefecture->name }}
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
                            <select class="form-select select2 @error('promoteur_id') is-invalid @enderror" id="promoteur_id" name="promoteur_id" required>
                                <option value="">Sélectionner un promoteur</option>
                                @foreach($promoteurs as $promoteur)
                                    <option value="{{ $promoteur->id }}" {{ old('promoteur_id', $rdv->promoteur_id) == $promoteur->id ? 'selected' : '' }}>
                                        {{ $promoteur->nom }} {{ $promoteur->prenom }}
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
                            <label for="demande_id" class="form-label">Demande d'autorisation <span class="text-danger">*</span></label>
                            <select class="form-select select2 @error('demande_id') is-invalid @enderror" id="demande_id" name="demande_id" required>
                                <option value="">Sélectionner une demande</option>
                                @foreach($demandes as $demande)
                                    <option value="{{ $demande->id }}" {{ old('demande_id', $rdv->demande_id) == $demande->id ? 'selected' : '' }}>
                                        {{ $demande->evenement->titre ?? 'Demande #' . $demande->id }}
                                    </option>
                                @endforeach
                            </select>
                            @error('demande_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="date_rdv" class="form-label">Date du RDV <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('date_rdv') is-invalid @enderror"
                                   id="date_rdv" name="date_rdv" required
                                   value="{{ old('date_rdv', $rdv->date_et_heure ? $rdv->date_et_heure->format('Y-m-d') : '') }}">
                            @error('date_rdv')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="heure_rdv" class="form-label">Heure du RDV <span class="text-danger">*</span></label>
                            <input type="time" class="form-control @error('heure_rdv') is-invalid @enderror"
                                   id="heure_rdv" name="heure_rdv" required
                                   value="{{ old('heure_rdv', $rdv->date_et_heure ? $rdv->date_et_heure->format('H:i') : '') }}">
                            @error('heure_rdv')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="fichier" class="form-label">Nouveau fichier (optionnel)</label>
                            <input type="file" class="form-control @error('fichier') is-invalid @enderror"
                                   id="fichier" name="fichier" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            <small class="form-text text-muted">Formats acceptés : PDF, DOC, DOCX, JPG, JPEG, PNG (max 2 Mo)</small>
                            @if($rdv->fichier)
                                <div class="mt-2">
                                    <small class="text-muted">Fichier actuel :
                                        <a href="{{ Storage::url($rdv->fichier) }}" target="_blank">
                                            <i class="fas fa-download"></i> Télécharger
                                        </a>
                                    </small>
                                </div>
                            @endif
                            @error('fichier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('description') is-invalid @enderror"
                              id="description" name="description" rows="4"
                              placeholder="Décrivez le motif et les détails de ce rendez-vous..." required>{{ old('description', $rdv->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('prise-rdv.show', $rdv) }}" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Mettre à jour le RDV
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('layouts.footer')

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    console.log('Initialisation Select2...');

    // Initialiser Select2 pour tous les selects avec la classe select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        placeholder: 'Sélectionner...',
        allowClear: true,
        width: '100%',
        language: {
            noResults: function() {
                return "Aucun résultat trouvé";
            },
            searching: function() {
                return "Recherche en cours...";
            }
        }
    });

    console.log('Select2 initialisé pour', $('.select2').length, 'éléments');

    // Personnaliser le style des selects
    $('.select2-container--bootstrap-5 .select2-selection').css({
        'height': '38px',
        'border': '1px solid #ced4da'
    });
});
</script>
