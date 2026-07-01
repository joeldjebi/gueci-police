@include('layouts.header')
@include('layouts.menu')

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $title }}</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('promoteurs.index') }}" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-2">
                                <input type="text" name="nom" class="form-control" placeholder="Nom" value="{{ request('nom') }}">
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="prenom" class="form-control" placeholder="Prénom" value="{{ request('prenom') }}">
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="email" class="form-control" placeholder="Email" value="{{ request('email') }}">
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="mobile" class="form-control" placeholder="Mobile" value="{{ request('mobile') }}">
                            </div>
                            <div class="col-md-2">
                                <select name="status" class="form-control">
                                    <option value="">Statut</option>
                                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Actif</option>
                                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactif</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary" title="Rechercher">
                                    <i class="fas fa-search"></i>
                                </button>
                                <a href="{{ route('promoteurs.index') }}" class="btn btn-secondary" title="Réinitialiser">
                                    <i class="fas fa-redo"></i>
                                </a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Statut</th>
                                    <th>Demandes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($promoteurs as $promoteur)
                                <tr>
                                    <td>{{ $promoteur->id }}</td>
                                    <td>{{ $promoteur->nom }}</td>
                                    <td>{{ $promoteur->prenom }}</td>
                                    <td>{{ $promoteur->email }}</td>
                                    <td>{{ $promoteur->mobile }}</td>
                                    <td>
                                        @if($promoteur->status == 1)
                                            <span class="badge badge-success">Actif</span>
                                        @else
                                            <span class="badge badge-danger">Inactif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('promoteurs.demandes', $promoteur->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-list"></i> {{ $promoteur->demandes->count() }}
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $promoteurs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
