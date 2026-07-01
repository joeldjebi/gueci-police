@include('layouts.header')
@include('layouts.menu')


    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Créer un Nouvel Événement</h3>
                </div>

                <div class="card-body">
                    <form action="{{ route('evenements.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="titre" class="form-label">Titre</label>
                            <input type="text" class="form-control @error('titre') is-invalid @enderror" id="titre" name="titre" value="{{ old('titre') }}" required>
                            @error('titre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="categorie_evenement_id" class="form-label">Catégorie</label>
                            <select class="form-select @error('categorie_evenement_id') is-invalid @enderror" id="categorie_evenement_id" name="categorie_evenement_id" required>
                                <option value="">Sélectionnez une catégorie</option>
                                @foreach($categories as $categorie)
                                    <option value="{{ $categorie->id }}" {{ old('categorie_evenement_id') == $categorie->id ? 'selected' : '' }}>
                                        {{ $categorie->libelle }}
                                    </option>
                                @endforeach
                            </select>
                            @error('categorie_evenement_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="lieu" class="form-label">Lieu</label>
                            <input type="text" class="form-control @error('lieu') is-invalid @enderror" id="lieu" name="lieu" value="{{ old('lieu') }}" required>
                            @error('lieu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="date" class="form-label">Date</label>
                                <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date') }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="heure" class="form-label">Heure</label>
                                <input type="time" class="form-control @error('heure') is-invalid @enderror" id="heure" name="heure" value="{{ old('heure') }}" required>
                                @error('heure')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="ville_id" class="form-label">Ville</label>
                                <select class="form-select @error('ville_id') is-invalid @enderror" id="ville_id" name="ville_id" required>
                                    <option value="">Sélectionnez une ville</option>
                                    @foreach($villes as $ville)
                                        <option value="{{ $ville->id }}" {{ old('ville_id') == $ville->id ? 'selected' : '' }}>
                                            {{ $ville->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ville_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="commune_id" class="form-label">Commune</label>
                                <select class="form-select @error('commune_id') is-invalid @enderror" id="commune_id" name="commune_id" required>
                                    <option value="">Sélectionnez une commune</option>
                                    @if(old('ville_id'))
                                        @foreach($communes as $commune)
                                            <option value="{{ $commune->id }}" {{ old('commune_id') == $commune->id ? 'selected' : '' }}>
                                                {{ $commune->nom }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('commune_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Créer l'Événement</button>
                            <a href="{{ route('evenements.index') }}" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<!-- Test de débogage -->
<script>
    console.log('Test de débogage - Script chargé');
</script>

@push('scripts')
<script>
$(document).ready(function() {
    const villeSelect = $('#ville_id');
    const communeSelect = $('#commune_id');

    function chargerCommunes(villeId) {
        if (!villeId) {
            communeSelect.html('<option value="">Sélectionnez une commune</option>');
            return;
        }

        communeSelect.html('<option value="">Chargement...</option>').prop('disabled', true);

        // Utilisation de l'URL directe au lieu de route()
        $.ajax({
            url: '/villes/' + villeId + '/communes',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                let options = '<option value="">Sélectionnez une commune</option>';

                if (response && response.length > 0) {
                    response.forEach(function(commune) {
                        options += '<option value="' + commune.id + '">' + commune.nom + '</option>';
                    });
                }

                communeSelect.html(options).prop('disabled', false);

                const oldCommuneId = "{{ old('commune_id') }}";
                if (oldCommuneId) {
                    communeSelect.val(oldCommuneId);
                }
            },
            error: function(xhr, status, error) {
                console.error('Erreur:', error);
                communeSelect.html('<option value="">Erreur de chargement</option>').prop('disabled', false);
            }
        });
    }

    villeSelect.on('change', function() {
        chargerCommunes($(this).val());
    });

    if (villeSelect.val()) {
        chargerCommunes(villeSelect.val());
    }
});
</script>
@endpush
@include('layouts.footer')
