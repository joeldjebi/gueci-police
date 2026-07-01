@include('layouts.header')
@include('layouts.menu')

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Préfectures /</span> Modifier la préfecture
        </h4>

        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Informations de la préfecture</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('prefectures.update', $prefecture) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="name">Nom de la préfecture</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                           id="name" name="name" value="{{ old('name', $prefecture->name) }}" required />
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="email">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                           id="email" name="email" value="{{ old('email', $prefecture->email) }}" required />
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="mobile">Téléphone</label>
                                    <input type="text" class="form-control @error('mobile') is-invalid @enderror"
                                           id="mobile" name="mobile" value="{{ old('mobile', $prefecture->mobile) }}" required />
                                    @error('mobile')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="police_id">Administrateur</label>
                                    <select class="form-select @error('police_id') is-invalid @enderror"
                                            id="police_id" name="police_id" required>
                                        <option value="">Sélectionner un administrateur</option>
                                        @foreach($polices as $police)
                                            <option value="{{ $police->id }}"
                                                {{ old('police_id', $prefecture->police_id) == $police->id ? 'selected' : '' }}>
                                                {{ $police->nom }} {{ $police->prenom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('police_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label" for="adresse">Adresse</label>
                                    <textarea class="form-control @error('adresse') is-invalid @enderror"
                                              id="adresse" name="adresse" rows="3" required>{{ old('adresse', $prefecture->adresse) }}</textarea>
                                    @error('adresse')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="status">Statut</label>
                                    <select class="form-select @error('status') is-invalid @enderror"
                                            id="status" name="status" required>
                                        <option value="1" {{ old('status', $prefecture->status) == '1' ? 'selected' : '' }}>Actif</option>
                                        <option value="0" {{ old('status', $prefecture->status) == '0' ? 'selected' : '' }}>Inactif</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary me-2">Mettre à jour</button>
                                <a href="{{ route('prefectures.index') }}" class="btn btn-outline-secondary">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
