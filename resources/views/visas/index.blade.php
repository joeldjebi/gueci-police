@include('layouts.header')
@include('layouts.menu')

<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Mes visas</h2>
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

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Filtres</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('visas.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="numero" class="form-label">Numéro de visa</label>
                    <input type="text" class="form-control" id="numero" name="numero" value="{{ request('numero') }}">
                </div>

                <div class="col-md-3">
                    <label for="evenement_id" class="form-label">Événement</label>
                    <select class="form-select" id="evenement_id" name="evenement_id">
                        <option value="">Tous les événements</option>
                        @foreach($evenements as $evenement)
                            <option value="{{ $evenement->id }}" {{ request('evenement_id') == $evenement->id ? 'selected' : '' }}>
                                {{ $evenement->titre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="prefecture_id" class="form-label">Préfecture</label>
                    <select class="form-select" id="prefecture_id" name="prefecture_id">
                        <option value="">Toutes les préfectures</option>
                        @foreach($prefectures as $prefecture)
                            <option value="{{ $prefecture->id }}" {{ request('prefecture_id') == $prefecture->id ? 'selected' : '' }}>
                                {{ $prefecture->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="date_emission_debut" class="form-label">Date d'émission (début)</label>
                    <input type="date" class="form-control" id="date_emission_debut" name="date_emission_debut" value="{{ request('date_emission_debut') }}">
                </div>

                <div class="col-md-3">
                    <label for="date_emission_fin" class="form-label">Date d'émission (fin)</label>
                    <input type="date" class="form-control" id="date_emission_fin" name="date_emission_fin" value="{{ request('date_emission_fin') }}">
                </div>

                <div class="col-md-3">
                    <label for="date_expiration_debut" class="form-label">Date d'expiration (début)</label>
                    <input type="date" class="form-control" id="date_expiration_debut" name="date_expiration_debut" value="{{ request('date_expiration_debut') }}">
                </div>

                <div class="col-md-3">
                    <label for="date_expiration_fin" class="form-label">Date d'expiration (fin)</label>
                    <input type="date" class="form-control" id="date_expiration_fin" name="date_expiration_fin" value="{{ request('date_expiration_fin') }}">
                </div>

                <div class="col-md-2">
                    <label for="per_page" class="form-label">Résultats par page</label>
                    <select class="form-select" id="per_page" name="per_page" onchange="this.form.submit()">
                        @foreach([10, 20, 50, 100] as $size)
                            <option value="{{ $size }}" {{ request('per_page', 10) == $size ? 'selected' : '' }}>{{ $size }}</option>
                        @endforeach
                        <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>Tout</option>
                    </select>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filtrer
                    </button>
                    <a href="{{ route('visas.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Réinitialiser
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if($visas->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-passport fa-3x text-muted mb-3"></i>
                    <h4>Aucun visa trouvé</h4>
                    <p class="text-muted">Vous n'avez pas encore de visa délivré.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Numéro</th>
                                <th>Événement</th>
                                <th>Date émission</th>
                                <th>Date expiration</th>
                                <th>Préfecture de police</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($visas as $visa)
                                <tr>
                                    <td>{{ $visa->numero }}</td>
                                    <td>{{ $visa->evenement->titre ?? '-' }}</td>
                                    <td>{{ $visa->date_emission ? \Carbon\Carbon::parse($visa->date_emission)->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $visa->date_expiration ? \Carbon\Carbon::parse($visa->date_expiration)->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $visa->prefecture->name ?? '-' }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a  href="{{ route('visas.showHtml', $visa->id) }}" class="btn btn-sm btn-info" target="_blank" title="Aperçu HTML">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            {{-- <a href="{{ route('visas.pdf', $visa->id) }}" class="btn btn-sm btn-primary" target="_blank" title="Télécharger">
                                                <i class="fas fa-file-pdf"></i>
                                            </a> --}}
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if(request('per_page') !== 'all')
                    <div class="d-flex justify-content-center mt-4">
                        {{ $visas->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

@include('layouts.footer')
