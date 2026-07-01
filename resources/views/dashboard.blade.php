@include('layouts.header')
@include('layouts.menu')



    <div class="row mt-4">
        <!-- Statistiques des demandes -->
        <div class="col-md-12 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Statistiques des demandes
                    </h5>
                    <a href="{{ route('demandes.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-arrow-right me-1"></i>Voir plus
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <canvas id="demandesChart"></canvas>
                        </div>
                        <div class="col-md-4">
                            <div class="list-group">
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>En attente</span>
                                    <span class="badge bg-warning rounded-pill">{{ $statistiques['en_attente'] }}</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Approuvées</span>
                                    <span class="badge bg-success rounded-pill">{{ $statistiques['approuve'] }}</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Refusées</span>
                                    <span class="badge bg-danger rounded-pill">{{ $statistiques['refuse'] }}</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Total</strong>
                                    <strong>{{ $statistiques['total'] }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dernières demandes et événements -->
    <div class="row mt-4">
        <!-- Dernières demandes -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Dernières demandes
                    </h5>
                    <a href="{{ route('demandes.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-arrow-right me-1"></i>Voir plus
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Événement</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dernieres_demandes as $demande)
                                    <tr>
                                        <td>{{ $demande->evenement->titre }}</td>
                                        <td>
                                            @if($demande->statut == 'en_attente')
                                                <span class="badge bg-warning">En attente</span>
                                            @elseif($demande->statut == 'valide_aproci')
                                                <span class="badge bg-success">Validé APROCI</span>
                                            @else
                                                <span class="badge bg-danger">Refusé</span>
                                            @endif
                                        </td>
                                        <td>{{ $demande->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Derniers événements -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-alt me-2"></i>Derniers événements
                    </h5>
                    <a href="{{ route('evenements.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-arrow-right me-1"></i>Voir plus
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($derniers_evenements as $evenement)
                                    <tr>
                                        <td>{{ $evenement->titre }}</td>
                                        <td>{{ \Carbon\Carbon::parse($evenement->date)->format('d/m/Y') }}</td>
                                        <td>
                                            @if($evenement->status == 1)
                                                <span class="badge bg-success">Actif</span>
                                            @else
                                                <span class="badge bg-danger">Inactif</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Graphique des demandes
    const demandesCtx = document.getElementById('demandesChart').getContext('2d');
    new Chart(demandesCtx, {
        type: 'bar',
        data: {
            labels: ['En attente', 'Approuvées', 'Refusées'],
            datasets: [{
                label: 'Nombre de demandes',
                data: [
                    {{ $statistiques['en_attente'] }},
                    {{ $statistiques['approuve'] }},
                    {{ $statistiques['refuse'] }}
                ],
                backgroundColor: [
                    '#ffc107', // Jaune pour en attente
                    '#28a745', // Vert pour approuvé
                    '#dc3545'  // Rouge pour refusé
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Graphique des paiements
    const paiementsCtx = document.getElementById('paiementsChart').getContext('2d');
    new Chart(paiementsCtx, {
        type: 'bar',
        data: {
            labels: ['En attente', 'Réussis', 'Échoués'],
            datasets: [{
                label: 'Nombre de paiements',
                data: [
                    {{ $paiements['en_attente'] }},
                    {{ $paiements['success'] }},
                    {{ $paiements['failed'] }}
                ],
                backgroundColor: [
                    '#ffc107', // Jaune pour en attente
                    '#28a745', // Vert pour réussi
                    '#dc3545'  // Rouge pour échoué
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
@endpush

@include('layouts.footer')
