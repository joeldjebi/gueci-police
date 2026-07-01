@include('layouts.header')
@include('layouts.menu')

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Préfectures /</span> Détails de la préfecture
        </h4>

        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Informations de la préfecture</h5>
                        <div>
                            <a href="{{ route('prefectures.edit', $prefecture) }}" class="btn btn-primary">
                                <i class="ti ti-pencil me-1"></i> Modifier
                            </a>
                            <a href="{{ route('prefectures.index') }}" class="btn btn-outline-secondary">
                                <i class="ti ti-arrow-left me-1"></i> Retour
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="fw-bold">Nom de la préfecture</h6>
                                <p>{{ $prefecture->name }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold">Email</h6>
                                <p>{{ $prefecture->email }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="fw-bold">Téléphone</h6>
                                <p>{{ $prefecture->mobile }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold">Administrateur</h6>
                                <p>{{ $prefecture->administrator->nom ?? 'Non assigné' }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <h6 class="fw-bold">Adresse</h6>
                                <p>{{ $prefecture->adresse }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="fw-bold">Statut</h6>
                                <p>
                                    @if($prefecture->status == 1)
                                        <span class="badge bg-success">Actif</span>
                                    @else
                                        <span class="badge bg-danger">Inactif</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <h6 class="fw-bold">Policiers associés</h6>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Nom</th>
                                                <th>Email</th>
                                                <th>Téléphone</th>
                                                <th>Rôle</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($prefecture->police as $police)
                                            <tr>
                                                <td>{{ $police->nom }} {{ $police->prenom }}</td>
                                                <td>{{ $police->email }}</td>
                                                <td>{{ $police->mobile }}</td>
                                                <td>
                                                    @if($police->role == 1)
                                                        <span class="badge bg-primary">Administrateur</span>
                                                    @elseif($police->role == 2)
                                                        <span class="badge bg-info">Rapporteur</span>
                                                    @else
                                                        <span class="badge bg-warning">Expert</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="4" class="text-center">Aucun policier associé</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
