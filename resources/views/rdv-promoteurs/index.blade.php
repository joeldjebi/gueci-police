@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">{{ $title }}</h4>
                    <a href="{{ route('rdv-promoteurs.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouveau RDV
                    </a>
                </div>
                <div class="card-body">
                    <!-- Filtres -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form method="GET" action="{{ route('rdv-promoteurs.index') }}" class="row g-3">
                                <div class="col-md-2">
                                    <label for="prefecture_id" class="form-label">Préfecture</label>
                                    <select name="prefecture_id" id="prefecture_id" class="form-select">
                                        <option value="">Toutes</option>
                                        @foreach($prefectures as $prefecture)
                                            <option value="{{ $prefecture->id }}" {{ request('prefecture_id') == $prefecture->id ? 'selected' : '' }}>
                                                {{ $prefecture->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="promoteur_id" class="form-label">Promoteur</label>
                                    <select name="promoteur_id" id="promoteur_id" class="form-select">
                                        <option value="">Tous</option>
                                        @foreach($promoteurs as $promoteur)
                                            <option value="{{ $promoteur->id }}" {{ request('promoteur_id') == $promoteur->id ? 'selected' : '' }}>
                                                {{ $promoteur->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="date_debut" class="form-label">Date début</label>
                                    <input type="date" name="date_debut" id="date_debut" class="form-control" value="{{ request('date_debut') }}">
                                </div>
                                <div class="col-md-2">
                                    <label for="date_fin" class="form-label">Date fin</label>
                                    <input type="date" name="date_fin" id="date_fin" class="form-control" value="{{ request('date_fin') }}">
                                </div>
                                <div class="col-md-2">
                                    <label for="per_page" class="form-label">Par page</label>
                                    <select name="per_page" id="per_page" class="form-select">
                                        <option value="10" {{ request('per_page') == '10' ? 'selected' : '' }}>10</option>
                                        <option value="25" {{ request('per_page') == '25' ? 'selected' : '' }}>25</option>
                                        <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50</option>
                                        <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>Tous</option>
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> Filtrer
                                        </button>
                                        <a href="{{ route('rdv-promoteurs.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> Réinitialiser
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Tableau -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Préfecture</th>
                                    <th>Promoteur</th>
                                    <th>Date et heure</th>
                                    <th>Description</th>
                                    <th>Fichier</th>
                                    <th>Créé par</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rdv_promoteurs as $rdv)
                                    <tr>
                                        <td>{{ $rdv->id }}</td>
                                        <td>{{ $rdv->prefecture->nom ?? 'N/A' }}</td>
                                        <td>{{ $rdv->promoteur->nom ?? 'N/A' }}</td>
                                        <td>{{ $rdv->date_et_heure }}</td>
                                        <td>
                                            <span class="text-truncate d-inline-block" style="max-width: 200px;" title="{{ $rdv->description }}">
                                                {{ Str::limit($rdv->description, 50) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($rdv->fichier)
                                                @if($rdv->is_image)
                                                    <a href="{{ $rdv->fichier_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-image"></i> Voir image
                                                    </a>
                                                @elseif($rdv->is_pdf)
                                                    <a href="{{ $rdv->fichier_url }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-file-pdf"></i> Voir PDF
                                                    </a>
                                                @else
                                                    <a href="{{ $rdv->fichier_url }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                        <i class="fas fa-file"></i> Voir fichier
                                                    </a>
                                                @endif
                                            @else
                                                <span class="text-muted">Aucun fichier</span>
                                            @endif
                                        </td>
                                        <td>{{ $rdv->createdBy->name ?? 'N/A' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('rdv-promoteurs.show', $rdv) }}" class="btn btn-sm btn-info" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('rdv-promoteurs.edit', $rdv) }}" class="btn btn-sm btn-warning" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('rdv-promoteurs.destroy', $rdv) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce rendez-vous ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Aucun rendez-vous promoteur trouvé.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($rdv_promoteurs instanceof \Illuminate\Pagination\LengthAwarePaginator)
                        <div class="d-flex justify-content-center">
                            {{ $rdv_promoteurs->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
