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
                <h3>Gestion des Rendez-vous</h3>
                <a href="{{ route('prise-rdv.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Nouveau RDV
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

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('prise-rdv.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="prefecture_id" class="form-label">Préfecture</label>
                    <select class="form-select select2-filter" id="prefecture_id" name="prefecture_id">
                        <option value="">Toutes les préfectures</option>
                        @foreach($prefectures as $prefecture)
                            <option value="{{ $prefecture->id }}" {{ request('prefecture_id') == $prefecture->id ? 'selected' : '' }}>
                                {{ $prefecture->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="promoteur_id" class="form-label">Promoteur</label>
                    <select class="form-select select2-filter" id="promoteur_id" name="promoteur_id">
                        <option value="">Tous les promoteurs</option>
                        @foreach($promoteurs as $promoteur)
                            <option value="{{ $promoteur->id }}" {{ request('promoteur_id') == $promoteur->id ? 'selected' : '' }}>
                                {{ $promoteur->nom }} {{ $promoteur->prenom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="date_debut" class="form-label">Date début</label>
                    <input type="date" class="form-control" id="date_debut" name="date_debut"
                           value="{{ request('date_debut') }}">
                </div>
                <div class="col-md-2">
                    <label for="date_fin" class="form-label">Date fin</label>
                    <input type="date" class="form-control" id="date_fin" name="date_fin"
                           value="{{ request('date_fin') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Filtrer
                        </button>
                        <a href="{{ route('prise-rdv.index') }}" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Réinitialiser
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des RDV -->
    <div class="card">
        <div class="card-body">
            @if($rdvs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Préfecture</th>
                                <th>Promoteur</th>
                                <th>Événement</th>
                                <th>Date & Heure</th>
                                <th>Description</th>
                                <th>Fichier</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rdvs as $rdv)
                                <tr>
                                    <td>{{ $rdv->id }}</td>
                                    <td>{{ $rdv->prefectureDePolice->name ?? '-' }}</td>
                                    <td>{{ $rdv->promoteur->nom ?? '-' }} {{ $rdv->promoteur->prenom ?? '' }}</td>
                                    <td>{{ $rdv->demande->evenement->titre ?? 'Demande #' . $rdv->demande_id }}</td>
                                    <td>
                                        @if($rdv->date_et_heure)
                                            {{ \Carbon\Carbon::parse($rdv->date_et_heure)->format('d/m/Y H:i') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if(strlen($rdv->description) > 50)
                                            {{ substr($rdv->description, 0, 50) }}...
                                        @else
                                            {{ $rdv->description }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($rdv->fichier)
                                            <a href="{{ Storage::url($rdv->fichier) }}" target="_blank" class="btn btn-sm btn-info">
                                                <i class="fas fa-download"></i> Télécharger
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('prise-rdv.show', $rdv) }}" class="btn btn-sm btn-info" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('prise-rdv.edit', $rdv) }}" class="btn btn-sm btn-warning" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('prise-rdv.destroy', $rdv) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Supprimer"
                                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce rendez-vous ?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $rdvs->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                    <h4>Aucun rendez-vous trouvé</h4>
                    <p class="text-muted">Aucun rendez-vous ne correspond aux critères de recherche</p>
                    <a href="{{ route('prise-rdv.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Créer un nouveau RDV
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@include('layouts.footer')

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    console.log('Initialisation Select2 pour les filtres...');

    // Initialiser Select2 pour les filtres
    $('.select2-filter').select2({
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

    console.log('Select2 initialisé pour', $('.select2-filter').length, 'filtres');

    // Personnaliser le style des selects de filtres
    $('.select2-container--bootstrap-5 .select2-selection').css({
        'height': '38px',
        'border': '1px solid #ced4da'
    });
});
</script>
