@include('layouts.header')
@include('layouts.menu')

<div class="row justify-content-center">
    <div class="col-md-8">
        <h4 class="mb-0">Détails de l'Événement</h4>
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <a href="{{ route('evenements.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h4 class="mb-3">{{ $evenement->titre }}</h4>
                        <p class="text-muted">{{ $evenement->description }}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h5 class="text-muted">Lieu</h5>
                            <p>{{ $evenement->lieu }}</p>
                        </div>

                        <div class="mb-3">
                            <h5 class="text-muted">Date et Heure</h5>
                            <p>
                                {{ \Carbon\Carbon::parse($evenement->date)->locale('fr')->isoFormat('dddd D MMMM YYYY') }} à
                                {{ \Carbon\Carbon::parse($evenement->heure)->format('H:i') }}
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <h5 class="text-muted">Ville</h5>
                            <p>{{ $evenement->ville->nom }}</p>
                        </div>

                        <div class="mb-3">
                            <h5 class="text-muted">Commune</h5>
                            <p>{{ $evenement->commune->nom }}</p>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h5 class="text-muted">Statut</h5>
                            <span class="badge {{ $evenement->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $evenement->status ? 'Actif' : 'Inactif' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h5 class="text-muted">Catégorie</h5>
                            {{ $evenement->categorie_evenement->libelle}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
