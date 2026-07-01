@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">{{ $title }}</h4>
                    <div class="btn-group">
                        <a href="{{ route('rdv-promoteurs.edit', $rdv_promoteur) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <form action="{{ route('rdv-promoteurs.destroy', $rdv_promoteur) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce rendez-vous ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">ID :</label>
                                        <p class="form-control-plaintext">{{ $rdv_promoteur->id }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Préfecture de police :</label>
                                        <p class="form-control-plaintext">{{ $rdv_promoteur->prefecture->nom ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Promoteur :</label>
                                        <p class="form-control-plaintext">{{ $rdv_promoteur->promoteur->nom ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Date et heure :</label>
                                        <p class="form-control-plaintext">{{ $rdv_promoteur->date_et_heure }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Description :</label>
                                <div class="form-control-plaintext" style="min-height: 100px; background-color: #f8f9fa; padding: 15px; border-radius: 5px;">
                                    {!! nl2br(e($rdv_promoteur->description)) !!}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Créé par :</label>
                                        <p class="form-control-plaintext">{{ $rdv_promoteur->createdBy->name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Date de création :</label>
                                        <p class="form-control-plaintext">{{ $rdv_promoteur->created_at->format('d/m/Y H:i') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Dernière modification :</label>
                                        <p class="form-control-plaintext">{{ $rdv_promoteur->updated_at->format('d/m/Y H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Fichier associé</h5>
                                </div>
                                <div class="card-body text-center">
                                    @if($rdv_promoteur->fichier)
                                        @if($rdv_promoteur->is_image)
                                            <div class="mb-3">
                                                <img src="{{ $rdv_promoteur->fichier_url }}" alt="Image du rendez-vous" class="img-fluid rounded" style="max-height: 200px;">
                                            </div>
                                            <a href="{{ $rdv_promoteur->fichier_url }}" target="_blank" class="btn btn-primary">
                                                <i class="fas fa-image"></i> Voir l'image complète
                                            </a>
                                        @elseif($rdv_promoteur->is_pdf)
                                            <div class="mb-3">
                                                <i class="fas fa-file-pdf fa-4x text-danger"></i>
                                            </div>
                                            <a href="{{ $rdv_promoteur->fichier_url }}" target="_blank" class="btn btn-danger">
                                                <i class="fas fa-file-pdf"></i> Voir le PDF
                                            </a>
                                        @else
                                            <div class="mb-3">
                                                <i class="fas fa-file fa-4x text-secondary"></i>
                                            </div>
                                            <a href="{{ $rdv_promoteur->fichier_url }}" target="_blank" class="btn btn-secondary">
                                                <i class="fas fa-file"></i> Voir le fichier
                                            </a>
                                        @endif
                                    @else
                                        <div class="text-muted">
                                            <i class="fas fa-file fa-4x"></i>
                                            <p class="mt-2">Aucun fichier associé</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('rdv-promoteurs.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour à la liste
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
