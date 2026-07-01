@include('layouts.header')
@include('layouts.menu')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Créer un utilisateur</h4>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="prenoms" class="form-label">Prénoms</label>
                            <input type="text" class="form-control" id="prenoms" name="prenoms" value="{{ old('prenoms') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="mobile" class="form-label">Téléphone</label>
                            <div class="input-group">
                                <span class="input-group-text">+225</span>
                                <input type="text" class="form-control" id="mobile" name="mobile" value="{{ old('mobile') }}" required>
                            </div>
                            <input type="hidden" name="indicatif" value="225">
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">Rôle</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">Sélectionnez un rôle</option>
                                <option value="2" {{ old('role') == '2' ? 'selected' : '' }}>Rapporteur</option>
                                <option value="3" {{ old('role') == '3' ? 'selected' : '' }}>Expert</option>
                            </select>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Un mot de passe aléatoire sera généré et envoyé par SMS à l'utilisateur.
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Créer l'utilisateur</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
