@include('layouts.header')
@include('layouts.menu')

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Préfectures /</span> Liste des préfectures
        </h4>

        <!-- Filtres -->
        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('prefectures.index') }}" method="GET" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="search" placeholder="Rechercher..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="status">
                            <option value="">Tous les statuts</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Actif</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactif</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Filtrer</button>
                    </div>
                    @if(auth()->user()->role == 1)
                    <div class="col-md-3 text-end">
                        <a href="{{ route('prefectures.create') }}" class="btn btn-success">
                            <i class="ti ti-plus me-1"></i> Nouvelle préfecture
                        </a>
                    </div>
                    @endif
                </form>
            </div>
        </div>

        <!-- Liste des préfectures -->
        <div class="card">
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Adresse</th>
                            <th>Administrateur</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @forelse($prefectures as $prefecture)
                        <tr>
                            <td>{{ $prefecture->name }}</td>
                            <td>{{ $prefecture->email }}</td>
                            <td>{{ $prefecture->mobile }}</td>
                            <td>{{ $prefecture->adresse }}</td>
                            <td>{{ $prefecture->administrator->nom ?? 'Non assigné' }}</td>
                            <td>
                                @if($prefecture->status == 1)
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-danger">Inactif</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="ti ti-dots-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('prefectures.show', $prefecture) }}">
                                            <i class="ti ti-eye me-1"></i> Voir
                                        </a>
                                        @if(auth()->user()->role == 1)
                                        <a class="dropdown-item" href="{{ route('prefectures.edit', $prefecture) }}">
                                            <i class="ti ti-pencil me-1"></i> Modifier
                                        </a>
                                        <form action="{{ route('prefectures.destroy', $prefecture) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette préfecture ?')">
                                                <i class="ti ti-trash me-1"></i> Supprimer
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Aucune préfecture trouvée</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $prefectures->links() }}
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
