@include('layouts.header')
@include('layouts.menu')

<div class="container">
    <div class="row mb-4">
        <div class="col-6 col-md-2 mb-2">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body p-2">
                    <div class="mb-1" style="font-size: 1.5rem; color: #6366f1;">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div class="fw-bold" style="font-size: 1.3rem;">{{ $stats['total'] }}</div>
                    <div class="text-muted small">Total</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2 mb-2">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body p-2">
                    <div class="mb-1" style="font-size: 1.5rem; color: #22c55e;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="fw-bold" style="font-size: 1.3rem;">{{ $stats['valide'] }}</div>
                    <div class="text-muted small">Validées</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2 mb-2">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body p-2">
                    <div class="mb-1" style="font-size: 1.5rem; color: #ef4444;">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="fw-bold" style="font-size: 1.3rem;">{{ $stats['refuse'] }}</div>
                    <div class="text-muted small">Refusées</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2 mb-2">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body p-2">
                    <div class="mb-1" style="font-size: 1.5rem; color: #f59e42;">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="fw-bold" style="font-size: 1.3rem;">{{ $stats['attente'] }}</div>
                    <div class="text-muted small">En attente</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2 mb-2">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body p-2">
                    <div class="mb-1" style="font-size: 1.5rem; color: #22c55e;">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div class="fw-bold" style="font-size: 1.3rem;">{{ $stats['paye'] }}</div>
                    <div class="text-muted small">Payées</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2 mb-2">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body p-2">
                    <div class="mb-1" style="font-size: 1.5rem; color: #64748b;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="fw-bold" style="font-size: 1.3rem;">{{ $stats['attente_paiement'] }}</div>
                    <div class="text-muted small">En attente paiement</div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $title }} - {{ $promoteur->nom }} {{ $promoteur->prenom }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('promoteurs.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" class="mb-3">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label mb-0">Statut Aproci</label>
                                <select name="statut" class="form-select">
                                    <option value="">Tous</option>
                                    <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                    <option value="valide_aproci" {{ request('statut') == 'valide_aproci' ? 'selected' : '' }}>Validé</option>
                                    <option value="refuse" {{ request('statut') == 'refuse' ? 'selected' : '' }}>Refusé</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label mb-0">Statut Police</label>
                                <select name="statut_police" class="form-select">
                                    <option value="">Tous</option>
                                    <option value="en_attente" {{ request('statut_police') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                    <option value="valide_police" {{ request('statut_police') == 'valide_police' ? 'selected' : '' }}>Validé</option>
                                    <option value="refuse" {{ request('statut_police') == 'refuse' ? 'selected' : '' }}>Refusé</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label mb-0">Statut Paiement</label>
                                <select name="statut_paiement" class="form-select">
                                    <option value="">Tous</option>
                                    <option value="en_attente" {{ request('statut_paiement') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                    <option value="success" {{ request('statut_paiement') == 'success' ? 'selected' : '' }}>Payé</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex gap-2">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filtrer</button>
                                <a href="{{ route('promoteurs.demandes', $promoteur->id) }}" class="btn btn-outline-secondary"><i class="fas fa-times"></i> Réinitialiser</a>
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Date de demande</th>
                                    <th>Événement</th>
                                    <th>Statut Aproci</th>
                                    <th>Statut Police</th>
                                    <th>Statut Paiement</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($demandes as $demande)
                                <tr>
                                    <td>{{ $demande->id }}</td>
                                    <td>{{ $demande->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $demande->evenement->titre ?? 'N/A' }}</td>
                                    <td>
                                        @if($demande->statut === 'valide_aproci')
                                            <span class="badge bg-success"><i class="fas fa-check-circle"></i> Validé</span>
                                        @elseif($demande->statut === 'refuse')
                                            <span class="badge bg-danger"><i class="fas fa-times-circle"></i> Refusé</span>
                                        @else
                                            <span class="badge bg-warning text-dark"><i class="fas fa-hourglass-half"></i> En attente</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($demande->statut_police === 'valide_police')
                                            <span class="badge bg-success"><i class="fas fa-check-circle"></i> Validé</span>
                                        @elseif($demande->statut_police === 'refuse')
                                            <span class="badge bg-danger"><i class="fas fa-times-circle"></i> Refusé</span>
                                        @else
                                            <span class="badge bg-warning text-dark"><i class="fas fa-hourglass-half"></i> En attente</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($demande->statut_paiement === 'success')
                                            <span class="badge bg-success"><i class="fas fa-check-circle"></i> Payé</span>
                                        @else
                                            <span class="badge bg-secondary"><i class="fas fa-hourglass-half"></i> En attente</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('demandes.show', $demande->id) }}" class="btn btn-sm btn-info" title="Voir détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($demande->statut == 'refuse' && $demande->motif_refus)
                                            <button type="button" class="btn btn-sm btn-danger" data-toggle="tooltip" title="{{ $demande->motif_refus }}">
                                                <i class="fas fa-exclamation-circle"></i>
                                            </button>
                                        @endif
                                        @if($demande->statut_police == 'refuse' && $demande->motif_refus_police)
                                            <button type="button" class="btn btn-sm btn-danger" data-toggle="tooltip" title="{{ $demande->motif_refus_police }}">
                                                <i class="fas fa-exclamation-triangle"></i>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $demandes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')

@push('scripts')
<script>
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@endpush
