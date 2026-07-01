@include('layouts.header')
@include('layouts.menu')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Détails de la Demande</h3>
                    <div>
                        <a href="{{ route('demandes.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-2"></i>Retour
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Événement</h5>
                            <p>{{ $demande->evenement->titre }}</p>
                            <p class="text-muted">
                                <i class="fas fa-calendar me-2"></i>
                                {{ \Carbon\Carbon::parse($demande->evenement->date)->format('d/m/Y') }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h5>Statut</h5>
                            @switch($demande->statut)
                                @case('en_attente')
                                    <span class="badge bg-warning">En attente</span>
                                    @break
                                @case('valide_aproci')
                                    <span class="badge bg-info">Validé par APROCI</span>
                                    @break
                                @case('valide_police')
                                    <span class="badge bg-success">Validé par la Police</span>
                                    @break
                                @case('refuse')
                                    <span class="badge bg-danger">Refusé</span>
                                    @break
                            @endswitch
                        </div>
                    </div>

                    @php
                        $contenu = json_decode($demande->contenu, true);
                        $billetteries = $demande->evenement->billetteries ?? [];
                        // Récupérer la liste des agences cochées (par id)
                        $agencesIds = [];
                        if (isset($contenu['types_billets']) && is_array($contenu['types_billets'])) {
                            $agencesIds = array_keys($contenu['types_billets']);
                        } elseif (isset($contenu['responsable_billetterie']) && is_array($contenu['responsable_billetterie'])) {
                            $agencesIds = array_keys($contenu['responsable_billetterie']);
                        }
                        // Récupérer les noms d'agences depuis la base
                        $agenceNoms = [];
                        if (!empty($agencesIds)) {
                            $agenceNoms = \App\Models\Billetterie::whereIn('id', $agencesIds)->pluck('libelle', 'id')->toArray();
                        }
                        function renderValue($value) {
                            if (is_array($value)) {
                                if (empty($value)) {
                                    echo '<span class="text-muted">-</span>';
                                }
                                elseif (array_keys($value) !== range(0, count($value) - 1)) {
                                    echo '<ul class="list-group mb-2">';
                                    foreach ($value as $k => $v) {
                                        echo '<li class="list-group-item">';
                                        echo '<b>' . ucfirst(str_replace('_', ' ', $k)) . ' :</b> ';
                                        renderValue($v);
                                        echo '</li>';
                                    }
                                    echo '</ul>';
                                } else {
                                    $out = [];
                                    foreach ($value as $v) {
                                        if (is_array($v)) {
                                            ob_start();
                                            renderValue($v);
                                            $out[] = ob_get_clean();
                                        } else {
                                            $out[] = e($v);
                                        }
                                    }
                                    echo implode(', ', $out);
                                }
                            } else {
                                echo e($value);
                            }
                        }
                        // Si $billetteries est vide ou non exploitable, on le récupère via la relation
                        if (empty($billetteries) && isset($demande->evenement)) {
                            $billetteries = $demande->evenement->billetteries ?? [];
                        }
                        // Si c'est un tableau d'IDs, on récupère les objets
                        if (isset($agencesIds) && !empty($agencesIds) && isset($billetteries) && is_array($billetteries) && is_numeric($billetteries[0] ?? null)) {
                            $billetteries = \App\Models\Billetterie::whereIn('id', $agencesIds)->get();
                        }
                    @endphp

                    <div class="mb-4">
                        <h5 class="mb-3">Informations générales</h5>
                        <div class="card shadow-sm">
                            <div class="card-body p-4">
                                <div class="table-responsive">
                                    <table class="table table-borderless align-middle mb-0">
                                        <tbody>
                                        @foreach($contenu as $key => $value)
                                            @if(!in_array($key, ['types_billets','billetterie_hybride','billetterie_physique','billetterie_electronique','plateformes_billetterie','responsable_billetterie','contact_responsable_billetterie','email_responsable_billetterie','responsable_securite']))
                                                <tr>
                                                    <th class="text-end text-secondary" style="width: 35%;">
                                                        <i class="fas fa-info-circle me-1"></i>
                                                        {{ ucfirst(str_replace('_', ' ', $key)) }}
                                                    </th>
                                                    <td>
                                                        @php renderValue($value); @endphp
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if(!empty($agencesIds))
                        <div class="mb-4">
                            <h5 class="mb-3">Détails par agence de billetterie</h5>
                            @foreach($agencesIds as $agenceId)
                                <div class="card mb-4 border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <b>Agence #{{ $agenceNoms[$agenceId] ?? 'Agence #'.$agenceId }}</b>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <h6 class="text-secondary">Types de billets</h6>
                                                <div>
                                                    @php
                                                        if(isset($contenu['types_billets'][$agenceId])) renderValue($contenu['types_billets'][$agenceId]);
                                                        else echo '<span class="text-muted">-</span>';
                                                    @endphp
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <h6 class="text-secondary">Billetterie</h6>
                                                <div>
                                                    @php
                                                        $fields = ['billetterie_hybride','billetterie_physique','billetterie_electronique','plateformes_billetterie','responsable_billetterie','contact_responsable_billetterie','email_responsable_billetterie'];
                                                        foreach($fields as $f) {
                                                            if(isset($contenu[$f][$agenceId])) {
                                                                echo '<b>' . ucfirst(str_replace('_',' ',$f)) . ' :</b> ';
                                                                renderValue($contenu[$f][$agenceId]);
                                                                echo '<br>';
                                                            }
                                                        }
                                                    @endphp
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-2">
                                                <h6 class="text-secondary">Responsable sécurité</h6>
                                                <div>
                                                    @php
                                                        if(isset($contenu['responsable_securite'][$agenceId])) renderValue($contenu['responsable_securite'][$agenceId]);
                                                        else echo '<span class="text-muted">-</span>';
                                                    @endphp
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <h5>Date de création</h5>
                            <p>{{ \Carbon\Carbon::parse($demande->created_at)->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Dernière mise à jour</h5>
                            <p>{{ \Carbon\Carbon::parse($demande->updated_at)->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
