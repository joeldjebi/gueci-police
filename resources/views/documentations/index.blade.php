@include('layouts.header')
@include('layouts.menu')

<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3>Liste des Documentations</h3>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('documentations.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Recherche</label>
                    <input type="text" class="form-control" id="search" name="search"
                           value="{{ request('search') }}" placeholder="Titre ou description...">
                </div>
                <div class="col-md-2">
                    <label for="statut" class="form-label">Statut</label>
                    <select class="form-select" id="statut" name="statut">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="valide" {{ request('statut') == 'valide' ? 'selected' : '' }}>Validé</option>
                        <option value="refuse" {{ request('statut') == 'refuse' ? 'selected' : '' }}>Refusé</option>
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
                <div class="col-md-3 d-flex align-items-end">
                    <div class="d-grid gap-2 d-flex w-100">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-search me-2"></i>Filtrer
                        </button>
                        <a href="{{ route('documentations.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Réinitialiser
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            @if($documentations->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <h4>Aucune documentation trouvée</h4>
                    <p class="text-muted">Commencez par créer votre première documentation</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Promoteur</th>
                                <th>Statut</th>
                                <th>Date de création</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($documentations as $documentation)
                                <tr>
                                    <td>{{ $documentation->titre }}</td>
                                    <td>{{ $documentation->promoteur->nom }} {{ $documentation->promoteur->prenom }}</td>
                                    <td>
                                        @switch($documentation->statut)
                                            @case('en_attente')
                                                <span class="badge bg-warning">En attente</span>
                                                @break
                                            @case('valide')
                                                <span class="badge bg-success">Validé</span>
                                                @break
                                            @case('refuse')
                                                <span class="badge bg-danger">Refusé</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>{{ $documentation->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('documentations.show', $documentation) }}"
                                               class="btn btn-sm btn-info" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-4">
                    {{ $documentations->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@include('layouts.footer')

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialisation des modals Bootstrap
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        new bootstrap.Modal(modal);
    });

    // Gérer l'affichage des champs de refus
    document.querySelectorAll('.statut-select').forEach(select => {
        const documentationId = select.dataset.documentationId;
        const refusFields = document.getElementById('refusFields' + documentationId);
        const motifRefus = document.getElementById('motif_refus' + documentationId);
        const form = document.getElementById('updateStatusForm' + documentationId);

        // Fonction pour gérer l'affichage des champs de refus
        function toggleRefusFields() {
            if (select.value === 'refuse') {
                refusFields.style.display = 'block';
                motifRefus.setAttribute('required', 'required');
            } else {
                refusFields.style.display = 'none';
                motifRefus.removeAttribute('required');
            }
        }

        // Appliquer l'état initial
        toggleRefusFields();

        // Gérer le changement de statut
        select.addEventListener('change', toggleRefusFields);

        // Validation du formulaire
        form.addEventListener('submit', function(e) {
            if (select.value === 'refuse' && motifRefus.value.length < 10) {
                e.preventDefault();
                alert('Le motif du refus doit contenir au moins 10 caractères.');
            }
        });
    });
});
</script>
