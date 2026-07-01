@php
use Illuminate\Support\Facades\Storage;
@endphp

@include('layouts.header')
@include('layouts.menu')

<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3>Détails du Rendez-vous</h3>
                <div>
                    <a href="{{ route('prise-rdv.edit', $rdv) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Modifier
                    </a>
                    <a href="{{ route('prise-rdv.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Retour
                    </a>
                </div>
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

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informations du Rendez-vous</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">ID du RDV</label>
                                <p class="form-control-plaintext">{{ $rdv->id }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Date et Heure</label>
                                <p class="form-control-plaintext">
                                    @if($rdv->date_et_heure)
                                        {{ \Carbon\Carbon::parse($rdv->date_et_heure)->format('d/m/Y H:i') }}
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Préfecture de Police</label>
                                <p class="form-control-plaintext">{{ $rdv->prefectureDePolice->name ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Promoteur</label>
                                <p class="form-control-plaintext">
                                    {{ $rdv->promoteur->nom ?? '-' }} {{ $rdv->promoteur->prenom ?? '' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Événement</label>
                        <p class="form-control-plaintext">
                            {{ $rdv->demande->evenement->titre ?? 'Demande #' . $rdv->demande_id }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <div class="form-control-plaintext" style="white-space: pre-wrap;">{{ $rdv->description }}</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Créé par</label>
                                <p class="form-control-plaintext">
                                    {{ $rdv->createdBy->nom ?? '-' }} {{ $rdv->createdBy->prenom ?? '' }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Date de création</label>
                                <p class="form-control-plaintext">
                                    {{ $rdv->created_at ? $rdv->created_at->format('d/m/Y H:i') : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Fichier associé</h5>
                </div>
                <div class="card-body">
                    @if($rdv->fichier)
                        <div class="text-center">
                            <i class="fas fa-file-alt fa-3x text-primary mb-3"></i>
                            <p class="mb-3">Fichier joint au rendez-vous</p>
                            <a href="{{ Storage::url($rdv->fichier) }}" target="_blank" class="btn btn-primary">
                                <i class="fas fa-download me-2"></i>Télécharger le fichier
                            </a>
                        </div>
                    @else
                        <div class="text-center">
                            <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucun fichier associé</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('prise-rdv.edit', $rdv) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Modifier le RDV
                        </a>
                        <form action="{{ route('prise-rdv.destroy', $rdv) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce rendez-vous ?')">
                                <i class="fas fa-trash me-2"></i>Supprimer le RDV
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
