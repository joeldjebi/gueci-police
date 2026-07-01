@include('layouts.header')
@include('layouts.menu')

@php
$contenu = json_decode($documentation->contenu, true) ?? [];
$docs = [
    'copie_rccm' => "Copie du RCCM",
    'copie_dfe' => "Copie de la DFE",
    'copie_statuts' => "Copie des statuts",
    'copie_annonce_legale' => "Copie de la publication de l'annonce légale",
    'copie_cnps' => "Copie de l'immatriculation à la CNPS",
    'copie_rib' => "Copie du RIB ou d'un chèque",
    'copie_cni_representant' => "Copie de la CNI ou récépissé du représentant légal",
    'copie_cmu' => "Copie carte CMU ou récépissé représentant légal",
    'certificat_residence' => "Certificat de résidence du représentant légal",
    'photo_identite' => "Photo d'identité du représentant légal",
    'casier_judiciaire' => "Casier judiciaire du représentant légal",
];
@endphp

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white d-flex align-items-center">
                    <i class="fas fa-eye fa-lg me-2"></i>
                    <h3 class="mb-0">Détail de la documentation</h3>
                </div>
                <div class="card-body p-4">
                    <h4 class="mb-3 text-primary">{{ $documentation->titre }}</h4>
                    <ul class="list-group mb-4">
                        <li class="list-group-item"><b>Email :</b> {{ $contenu['email_doc'] ?? '-' }}</li>
                        <li class="list-group-item"><b>Téléphones :</b> {{ $contenu['numeros_telephone'] ?? '-' }}</li>
                        <li class="list-group-item"><b>WhatsApp :</b> {{ $contenu['numero_whatsapp'] ?? '-' }}</li>
                    </ul>
                    <h5 class="mb-3 text-primary"><i class="fas fa-file-alt me-2"></i>Documents fournis</h5>
                    <ul class="list-group mb-4">
                        @foreach($docs as $key => $label)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $label }}</span>
                                @if(!empty($contenu[$key]))
                                    <a href="{{ asset('storage/'.$contenu[$key]) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-download me-1"></i>Voir/Télécharger
                                    </a>
                                @else
                                    <span class="badge bg-danger">Non fourni</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('documentations.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')
