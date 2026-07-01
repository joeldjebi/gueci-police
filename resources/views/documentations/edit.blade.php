@include('layouts.header')
@include('layouts.menu')

@php
$contenu = json_decode($documentation->contenu, true) ?? [];
@endphp

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white d-flex align-items-center">
                    <i class="fas fa-folder-open fa-lg me-2"></i>
                    <h3 class="mb-0">Modifier la documentation</h3>
                </div>
                <div class="card-body p-4">
                    <!-- Steps navigation -->
                    <ul class="nav nav-pills mb-4 justify-content-center" id="docSteps">
                        <li class="nav-item"><a class="nav-link active" id="step1-tab" data-bs-toggle="pill" href="#step1">1. Infos générales</a></li>
                        <li class="nav-item"><a class="nav-link" id="step2-tab" data-bs-toggle="pill" href="#step2">2. Documents administratifs</a></li>
                        <li class="nav-item"><a class="nav-link" id="step3-tab" data-bs-toggle="pill" href="#step3">3. Représentant légal</a></li>
                        <li class="nav-item"><a class="nav-link" id="step4-tab" data-bs-toggle="pill" href="#step4">4. Récapitulatif</a></li>
                    </ul>
                    <div class="progress mb-4" style="height: 8px;">
                        <div class="progress-bar bg-primary" id="stepProgress" role="progressbar" style="width: 25%;"></div>
                    </div>
                    <form action="{{ route('documentations.update', $documentation) }}" method="POST" enctype="multipart/form-data" id="docForm">
                        @csrf
                        @method('PUT')
                        <div class="tab-content">
                            <!-- Step 1 -->
                            <div class="tab-pane fade show active" id="step1">
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label for="titre" class="form-label fw-bold"><i class="fas fa-heading me-1 text-primary"></i> Titre</label>
                                        <input type="text" class="form-control @error('titre') is-invalid @enderror" id="titre" name="titre" value="{{ old('titre', $documentation->titre) }}" required>
                                        @error('titre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label"><i class="fas fa-envelope me-1"></i> E-mail</label>
                                        <input type="email" class="form-control @error('email_doc') is-invalid @enderror" name="email_doc" value="{{ old('email_doc', $contenu['email_doc'] ?? '') }}" required>
                                        @error('email_doc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label"><i class="fas fa-phone me-1"></i> Numéros de téléphone</label>
                                        <input type="text" class="form-control @error('numeros_telephone') is-invalid @enderror" name="numeros_telephone" value="{{ old('numeros_telephone', $contenu['numeros_telephone'] ?? '') }}" required>
                                        @error('numeros_telephone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label"><i class="fab fa-whatsapp me-1"></i> Numéro WhatsApp</label>
                                        <input type="text" class="form-control @error('numero_whatsapp') is-invalid @enderror" name="numero_whatsapp" value="{{ old('numero_whatsapp', $contenu['numero_whatsapp'] ?? '') }}" required>
                                        @error('numero_whatsapp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-primary px-4" onclick="validateStepEdit(1)">Suivant <i class="fas fa-arrow-right ms-2"></i></button>
                                </div>
                            </div>
                            <!-- Step 2 -->
                            <div class="tab-pane fade" id="step2">
                                <div class="row g-3 mb-4">
                                    @foreach(['copie_rccm'=>'Copie du RCCM','copie_dfe'=>'Copie de la DFE','copie_statuts'=>'Copie des statuts','copie_annonce_legale'=>'Copie de la publication de l\'annonce légale','copie_cnps'=>'Copie de l\'immatriculation à la CNPS','copie_rib'=>'Copie du RIB ou d\'un chèque'] as $name=>$label)
                                    <div class="col-md-6">
                                        <label class="form-label"><i class="fas fa-file-alt me-1"></i> {{ $label }}</label>
                                        @if(!empty($contenu[$name]))
                                            <div class="mb-1"><a href="{{ asset('storage/'.$contenu[$name]) }}" target="_blank" class="text-success"><i class="fas fa-check-circle me-1"></i>Fichier existant</a></div>
                                        @endif
                                        <input type="file" class="form-control" name="{{ $name }}">
                                    </div>
                                    @endforeach
                                </div>
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary px-4" onclick="prevStep(1)"><i class="fas fa-arrow-left me-2"></i>Précédent</button>
                                    <button type="button" class="btn btn-primary px-4" onclick="validateStepEdit(2)">Suivant <i class="fas fa-arrow-right ms-2"></i></button>
                                </div>
                            </div>
                            <!-- Step 3 -->
                            <div class="tab-pane fade" id="step3">
                                <div class="row g-3 mb-4">
                                    @foreach([
                                        'copie_cni_representant'=>'Copie de la CNI ou récépissé du représentant légal',
                                        'copie_cmu'=>'Copie carte CMU ou récépissé représentant légal',
                                        'certificat_residence'=>'Certificat de résidence du représentant légal',
                                        'photo_identite'=>'Photo d\'identité du représentant légal',
                                        'casier_judiciaire'=>'Casier judiciaire du représentant légal',
                                    ] as $name=>$label)
                                    <div class="col-md-6">
                                        <label class="form-label"><i class="fas fa-file-alt me-1"></i> {{ $label }}</label>
                                        @if(!empty($contenu[$name]))
                                            <div class="mb-1"><a href="{{ asset('storage/'.$contenu[$name]) }}" target="_blank" class="text-success"><i class="fas fa-check-circle me-1"></i>Fichier existant</a></div>
                                        @endif
                                        <input type="file" class="form-control" name="{{ $name }}">
                                    </div>
                                    @endforeach
                                </div>
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary px-4" onclick="prevStep(2)"><i class="fas fa-arrow-left me-2"></i>Précédent</button>
                                    <button type="button" class="btn btn-primary px-4" onclick="validateStepEdit(3)">Suivant <i class="fas fa-arrow-right ms-2"></i></button>
                                </div>
                            </div>
                            <!-- Step 4 -->
                            <div class="tab-pane fade" id="step4">
                                <div class="alert alert-info mb-4">
                                    <i class="fas fa-info-circle me-2"></i>Veuillez vérifier toutes les informations avant de valider.
                                </div>
                                <div id="recapContent">
                                    <!-- Le récapitulatif sera généré dynamiquement en JS -->
                                </div>
                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-outline-secondary px-4" onclick="prevStep(3)"><i class="fas fa-arrow-left me-2"></i>Précédent</button>
                                    <button type="submit" class="btn btn-success px-4"><i class="fas fa-save me-2"></i>Enregistrer</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function validateStepEdit(step) {
    let valid = true;
    let fields = [];
    if(step === 1) {
        fields = [
            document.getElementById('titre'),
            document.querySelector('[name=email_doc]'),
            document.querySelector('[name=numeros_telephone]'),
            document.querySelector('[name=numero_whatsapp]')
        ];
        fields.forEach(function(field) {
            if(!field.value) {
                field.classList.add('is-invalid');
                valid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });
    } else if(step === 2) {
        [
            'copie_rccm','copie_dfe','copie_statuts','copie_annonce_legale','copie_cnps','copie_rib'
        ].forEach(function(name) {
            let input = document.querySelector('[name='+name+']');
            let hasFile = input && input.files && input.files.length > 0;
            let alreadyExists = @json($contenu)[name] !== undefined && @json($contenu)[name] !== '';
            if(!hasFile && !alreadyExists) {
                input.classList.add('is-invalid');
                valid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });
    } else if(step === 3) {
        [
            'copie_cni_representant','copie_cmu','certificat_residence','photo_identite','casier_judiciaire'
        ].forEach(function(name) {
            let input = document.querySelector('[name='+name+']');
            let hasFile = input && input.files && input.files.length > 0;
            let alreadyExists = @json($contenu)[name] !== undefined && @json($contenu)[name] !== '';
            if(!hasFile && !alreadyExists) {
                input.classList.add('is-invalid');
                valid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });
    }
    if(valid) nextStep(step+1);
}
function nextStep(step) {
    const tabs = document.querySelectorAll('#docSteps .nav-link');
    const panes = document.querySelectorAll('.tab-pane');
    tabs.forEach(t => t.classList.remove('active'));
    panes.forEach(p => p.classList.remove('show', 'active'));
    document.getElementById('step'+step+'-tab').classList.add('active');
    document.getElementById('step'+step).classList.add('show', 'active');
    document.getElementById('stepProgress').style.width = (step*25) + '%';
    if(step === 4) fillRecap();
}
function prevStep(step) { nextStep(step); }
function fillRecap() {
    let recap = '<ul class="list-group">';
    recap += '<li class="list-group-item"><b>Titre :</b> ' + document.getElementById('titre').value + '</li>';
    recap += '<li class="list-group-item"><b>Email :</b> ' + document.querySelector('[name=email_doc]').value + '</li>';
    recap += '<li class="list-group-item"><b>Téléphones :</b> ' + document.querySelector('[name=numeros_telephone]').value + '</li>';
    recap += '<li class="list-group-item"><b>WhatsApp :</b> ' + document.querySelector('[name=numero_whatsapp]').value + '</li>';
    [
        'copie_rccm','copie_dfe','copie_statuts','copie_annonce_legale','copie_cnps','copie_rib',
        'copie_cni_representant','copie_cmu','certificat_residence','photo_identite','casier_judiciaire'
    ].forEach(function(name) {
        let input = document.querySelector('[name='+name+']');
        if(input && input.files && input.files[0]) {
            recap += '<li class="list-group-item"><b>'+input.previousElementSibling.innerText+'</b> : <span class="text-success">Fichier sélectionné</span></li>';
        } else {
            recap += '<li class="list-group-item"><b>'+input.previousElementSibling.innerText+'</b> : <span class="text-danger">Non modifié</span></li>';
        }
    });
    recap += '</ul>';
    document.getElementById('recapContent').innerHTML = recap;
}
</script>

@include('layouts.footer')
