@include('layouts.header')
@include('layouts.menu')

<style>
    .steps-bar {
        display: flex;
        justify-content: center;
        margin-bottom: 2rem;
        gap: 1.5rem;
    }
    .step-indicator {
        display: flex;
        align-items: center;
        font-weight: bold;
        color: #888;
        background: none;
        border: none;
        padding: 0;
        font-size: 1rem;
    }
    .step-indicator .step-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        background: #e9ecef;
        color: #888;
        font-weight: bold;
        margin-right: 0.5rem;
        border: 2px solid #e9ecef;
        transition: background 0.2s, color 0.2s, border 0.2s;
    }
    .step-indicator.active .step-number {
        background: #0d6efd;
        color: #fff;
        border: 2px solid #0d6efd;
    }
    .step-indicator.active {
        color: #0d6efd;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Nouvelle Demande</h3>
                </div>

                <div class="card-body">
                    <div class="steps-bar">
                        <span class="step-indicator active"><span class="step-number">1</span> Informations générales</span>
                        <span class="step-indicator"><span class="step-number">2</span> Billets</span>
                        <span class="step-indicator"><span class="step-number">3</span> Organisation & quantification</span>
                        <span class="step-indicator"><span class="step-number">4</span> Billetterie</span>
                        <span class="step-indicator"><span class="step-number">5</span> Sécurité & notifications</span>
                    </div>
                    <form action="{{ route('demandes.store') }}" method="POST" id="multiStepForm">
                        @csrf
                        <!-- ÉTAPE 1 : Informations générales -->
                        <div class="form-step" id="step-1">
                            <h5>Informations générales</h5>
                            <div class="mb-3">
                                <label for="evenement_id" class="form-label">Événement</label>
                                <select class="form-select @error('evenement_id') is-invalid @enderror" id="evenement_id" name="evenement_id" required>
                                    <option value="">Sélectionnez un événement</option>
                                    @foreach($evenements as $evenement)
                                        <option value="{{ $evenement->id }}" {{ old('evenement_id') == $evenement->id ? 'selected' : '' }}>
                                            {{ $evenement->titre }} - {{ \Carbon\Carbon::parse($evenement->date)->format('d/m/Y') }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('evenement_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="genre" class="form-label">Genre</label>
                                <input type="text" class="form-control" id="genre" name="genre" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Artistes ou Intervenants</label>
                                <div id="artistes-list">
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" name="artistes[]" placeholder="Nom de l'artiste ou intervenant" required>
                                        <button type="button" class="btn btn-danger btn-remove-artiste" style="display:none;">Supprimer</button>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-secondary" id="add-artiste">Ajouter un artiste/intervenant</button>
                            </div>
                            <div class="mb-3 row">
                                <div class="col">
                                    <label for="date_debut" class="form-label">Date Début</label>
                                    <input type="date" class="form-control" id="date_debut" name="date_debut" required>
                                </div>
                                <div class="col">
                                    <label for="date_fin" class="form-label">Date Fin</label>
                                    <input type="date" class="form-control" id="date_fin" name="date_fin" required>
                                </div>
                            </div>
                            <div id="date-error" class="text-danger mb-2" style="display:none;"></div>
                            <div class="mb-3">
                                <label for="lieu" class="form-label">Dénomination du lieu</label>
                                <input type="text" class="form-control" id="lieu" name="lieu" required>
                            </div>
                            <div class="mb-3">
                                <label for="situation_geo" class="form-label">Situation géographique</label>
                                <input type="text" class="form-control" id="situation_geo" name="situation_geo" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Statut</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="statut" id="statut_payant" value="payant" required>
                                    <label class="form-check-label" for="statut_payant">Payant</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="statut" id="statut_gratuit" value="gratuit" required>
                                    <label class="form-check-label" for="statut_gratuit">Gratuit</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Y a-t-il des places debout ?</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="place_debout" id="place_debout_oui" value="oui" required>
                                    <label class="form-check-label" for="place_debout_oui">Oui</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="place_debout" id="place_debout_non" value="non" required>
                                    <label class="form-check-label" for="place_debout_non">Non</label>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary next-step float-end">Suivant</button>
                        </div>
                        <!-- ÉTAPE 2 : Billets -->
                        <div class="form-step d-none" id="step-2">
                            <h5>Billets</h5>
                            <div class="mb-3">
                                <label class="form-label">Catégorisation des billets</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="categories_billets[]" id="vvip" value="VVIP">
                                    <label class="form-check-label" for="vvip">VVIP</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="categories_billets[]" id="vip" value="VIP">
                                    <label class="form-check-label" for="vip">VIP</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="categories_billets[]" id="premium" value="PREMIUM">
                                    <label class="form-check-label" for="premium">PREMIUM</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="categories_billets[]" id="hospitalite" value="HOSPITALITE">
                                    <label class="form-check-label" for="hospitalite">HOSPITALITE</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="categories_billets[]" id="grand_public" value="GRAND PUBLIC">
                                    <label class="form-check-label" for="grand_public">GRAND PUBLIC</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="categories_billets[]" id="autre" value="AUTRE">
                                    <label class="form-check-label" for="autre">AUTRE</label>
                                </div>
                                <div id="cat-billets-error" class="text-danger mt-2" style="display:none;"></div>
                            </div>
                            <div class="mb-3" id="categorie-autre-group" style="display:none;">
                                <label for="categorie_autre" class="form-label">Définir autre catégorie</label>
                                <input type="text" class="form-control" id="categorie_autre" name="categorie_autre">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tarif des billets</label>
                                <div class="row">
                                    <div class="col"><input type="number" step="0.01" class="form-control" name="tarif_vvip" id="tarif_vvip" placeholder="VVIP"></div>
                                    <div class="col"><input type="number" step="0.01" class="form-control" name="tarif_vip" id="tarif_vip" placeholder="VIP"></div>
                                    <div class="col"><input type="number" step="0.01" class="form-control" name="tarif_premium" id="tarif_premium" placeholder="PREMIUM"></div>
                                    <div class="col"><input type="number" step="0.01" class="form-control" name="tarif_hospitalite" id="tarif_hospitalite" placeholder="HOSPITALITE"></div>
                                    <div class="col"><input type="number" step="0.01" class="form-control" name="tarif_grand_public" id="tarif_grand_public" placeholder="GRAND PUBLIC"></div>
                                    <div class="col"><input type="number" step="0.01" class="form-control" name="tarif_autre" id="tarif_autre" placeholder="AUTRE"></div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">N.B: indiquer TVA appliquée sur le prix ?</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="tva" id="tva_oui" value="oui" required>
                                    <label class="form-check-label" for="tva_oui">Oui</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="tva" id="tva_non" value="non" required>
                                    <label class="form-check-label" for="tva_non">Non</label>
                                </div>
                            </div>
                            <button type="button" class="btn btn-secondary prev-step">Précédent</button>
                            <button type="button" class="btn btn-primary next-step float-end">Suivant</button>
                        </div>
                        <!-- ÉTAPE 3 : Organisation & quantification -->
                        <div class="form-step d-none" id="step-3">
                            <h5>Organisation & quantification</h5>
                            <div class="mb-3 row">
                                <div class="col">
                                    <label for="heure_ouverture" class="form-label">Heure d'ouverture des portes</label>
                                    <input type="time" class="form-control" id="heure_ouverture" name="heure_ouverture" required>
                                </div>
                                <div class="col">
                                    <label for="heure_debut" class="form-label">Heure de début du spectacle</label>
                                    <input type="time" class="form-control" id="heure_debut" name="heure_debut" required>
                                </div>
                            </div>
                            <div id="heure-error" class="text-danger mb-2" style="display:none;"></div>
                            <div class="mb-3">
                                <label for="capacite_salle" class="form-label">Capacité de la salle ou du lieu</label>
                                <input type="number" class="form-control" id="capacite_salle" name="capacite_salle" required>
                            </div>
                            <div class="mb-3">
                                <label for="public_attendu" class="form-label">Estimation du public attendu</label>
                                <input type="number" class="form-control" id="public_attendu" name="public_attendu" required>
                            </div>
                            <button type="button" class="btn btn-secondary prev-step">Précédent</button>
                            <button type="button" class="btn btn-primary next-step float-end">Suivant</button>
                        </div>
                        <!-- ÉTAPE 4 : Billetterie -->
                        <div class="form-step d-none" id="step-4">
                            <h5>Billetterie</h5>
                            <div class="mb-3">
                                <label class="form-label"><strong>AGENCE DE BILLETTERIE</strong></label>
                                <p>Sélectionner la plateforme de billetterie</p>
                                @foreach($billetteries as $billetterie)
                                    <div class="row align-items-center mb-2">
                                        <div class="col-4">{{ $billetterie->libelle }}</div>
                                        <div class="col-8">
                                            <select class="form-select" name="agence_billetterie[{{ Str::slug($billetterie->libelle, '_') }}]" id="agence_billetterie_{{ Str::slug($billetterie->libelle, '_') }}">
                                                <option value="">Sélectionner le type</option>
                                                <option value="numérique">Numérique</option>
                                                <option value="physique">Physique</option>
                                            </select>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Billetterie physique informatisée</label><br>
                                <input class="form-check-input" type="radio" name="billetterie_physique" value="oui" required> Oui
                                <input class="form-check-input ms-2" type="radio" name="billetterie_physique" value="non" required> Non
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Billetterie Electronique et mobile</label><br>
                                <input class="form-check-input" type="radio" name="billetterie_elec" value="oui" required> Oui
                                <input class="form-check-input ms-2" type="radio" name="billetterie_elec" value="non" required> Non
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Billetterie hybride</label><br>
                                <input class="form-check-input" type="radio" name="billetterie_hybride" value="oui" required> Oui
                                <input class="form-check-input ms-2" type="radio" name="billetterie_hybride" value="non" required> Non
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Plateformes de billetterie</label>
                                <input type="text" class="form-control mb-2" name="plateforme_billetterie" placeholder="Nom de la plateforme" required>
                                <input type="text" class="form-control mb-2" name="type_billetterie" placeholder="Type choisi (Numérique/Physique)" required>
                            </div>
                            <div class="mb-3">
                                <label for="resp_billetterie" class="form-label">Responsable billetterie</label>
                                <input type="text" class="form-control mb-2" id="resp_billetterie" name="resp_billetterie" placeholder="Nom du responsable" required>
                                <input type="text" class="form-control mb-2" name="resp_billetterie_tel" placeholder="Téléphone" required>
                                <input type="text" class="form-control mb-2" name="resp_billetterie_whatsapp" placeholder="WhatsApp" required>
                                <input type="email" class="form-control mb-2" name="resp_billetterie_email" placeholder="E-mail" required>
                            </div>
                            <button type="button" class="btn btn-secondary prev-step">Précédent</button>
                            <button type="button" class="btn btn-primary next-step float-end">Suivant</button>
                        </div>
                        <!-- ÉTAPE 5 : Sécurité & notifications -->
                        <div class="form-step d-none" id="step-5">
                            <h5>Sécurité & notifications</h5>
                            <div class="mb-3">
                                <label for="resp_securite" class="form-label">Responsable sécurité</label>
                                <input type="text" class="form-control mb-2" id="resp_securite" name="resp_securite" placeholder="Nom du responsable" required>
                                <input type="text" class="form-control mb-2" name="resp_securite_tel" placeholder="Téléphone" required>
                                <input type="text" class="form-control mb-2" name="resp_securite_whatsapp" placeholder="WhatsApp" required>
                                <input type="email" class="form-control mb-2" name="resp_securite_email" placeholder="E-mail" required>
                            </div>
                            <button type="button" class="btn btn-secondary prev-step">Précédent</button>
                            <button type="submit" class="btn btn-success float-end">Envoyer la demande</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')

<script src="https://www.paiementpro.net/webservice/onlinepayment/js/paiementpro.v1.0.2.js"></script>
<script>
document.getElementById('multiStepForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    try {
        // 1. Récupérer les données du formulaire
        const formData = new FormData(this);

        // 2. Envoyer la demande au backend (store)
        const response = await fetch('{{ route("demandes.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
        const data = await response.json();

        if (data.success) {
            // 3. Appeler l'API de paiement pour créer le paiement
            const paiementResponse = await fetch('{{ route("paiement.initier") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    montant: data.montant,
                    email_client: '{{ Auth::user()->email }}',
                    prenom_client: '{{ Auth::user()->prenom }}',
                    nom_client: '{{ Auth::user()->nom }}',
                    telephone_client: '{{ Auth::user()->mobile }}',
                    description: data.description
                })
            });
            const paiementData = await paiementResponse.json();
            console.log('paiementData---->', paiementData);

            if (paiementData.success) {
                // 4. Initialiser PaiementPro avec la référence du paiement
                let paiementPro = new PaiementPro('PP-F5413'); // Remplace par ton ID marchand
                paiementPro.amount = data.montant;
                paiementPro.channel = 'OMCIV2';
                paiementPro.referenceNumber = paiementData.reference_number;
                paiementPro.customerEmail = '{{ Auth::user()->email }}';
                paiementPro.customerFirstName = '{{ Auth::user()->prenom }}';
                paiementPro.customerLastname = '{{ Auth::user()->nom }}';
                paiementPro.customerPhoneNumber = '{{ Auth::user()->mobile }}';
                paiementPro.description = data.description;

                await paiementPro.getUrlPayment();

                if (paiementPro.success) {
                    console.log(paiementPro.success); /* true si l'initialisation c'est bien passer */
                    console.log(paiementPro.url);
                    window.location = paiementPro.url;
                } else {
                    alert('Erreur lors de l\'initialisation du paiement');
                }
            } else {
                alert('Erreur lors de la création du paiement');
            }
        } else {
            alert('Erreur lors de la création de la demande');
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert('Une erreur est survenue');
    }
});
</script>

<script>
// Navigation multi-step
const steps = document.querySelectorAll('.form-step');
const stepIndicators = document.querySelectorAll('.step-indicator');
let currentStep = 0;
function showStep(idx) {
    steps.forEach((step, i) => {
        step.classList.toggle('d-none', i !== idx);
        if (stepIndicators[i]) {
            stepIndicators[i].classList.toggle('active', i === idx);
        }
    });
}
document.querySelectorAll('.next-step').forEach(btn => {
    btn.addEventListener('click', function() {
        // Validation JS pour l'étape courante
        const currentForm = steps[currentStep];
        const requiredFields = currentForm.querySelectorAll('[required]');
        let valid = true;
        requiredFields.forEach(field => {
            if ((field.type === 'checkbox' || field.type === 'radio')) {
                // Pour les groupes de radio/checkbox, vérifier qu'au moins un est coché
                const group = currentForm.querySelectorAll(`[name='${field.name}']`);
                if (![...group].some(f => f.checked)) {
                    valid = false;
                    field.classList.add('is-invalid');
                } else {
                    group.forEach(f => f.classList.remove('is-invalid'));
                }
            } else if (!field.value) {
                valid = false;
                field.classList.add('is-invalid');
            } else {
                field.classList.remove('is-invalid');
            }
        });
        // Validation spécifique : au moins une catégorie de billet cochée
        if (currentForm.querySelectorAll('[name="categories_billets[]"]').length) {
            const checkboxes = currentForm.querySelectorAll('[name="categories_billets[]"]');
            const errorDiv = document.getElementById('cat-billets-error');
            if (![...checkboxes].some(cb => cb.checked)) {
                valid = false;
                errorDiv.textContent = 'Veuillez sélectionner au moins une catégorie de billet.';
                errorDiv.style.display = 'block';
                checkboxes.forEach(cb => cb.classList.add('is-invalid'));
            } else {
                errorDiv.textContent = '';
                errorDiv.style.display = 'none';
                checkboxes.forEach(cb => cb.classList.remove('is-invalid'));
            }
        }
        // Validation spécifique pour les dates
        if (currentForm.querySelector('#date_debut') && currentForm.querySelector('#date_fin')) {
            const dateDebut = currentForm.querySelector('#date_debut').value;
            const dateFin = currentForm.querySelector('#date_fin').value;
            const dateError = document.getElementById('date-error');
            if (dateDebut && dateFin && dateFin < dateDebut) {
                valid = false;
                dateError.textContent = 'La date de fin doit être postérieure ou égale à la date de début.';
                dateError.style.display = 'block';
                currentForm.querySelector('#date_debut').classList.add('is-invalid');
                currentForm.querySelector('#date_fin').classList.add('is-invalid');
            } else {
                dateError.textContent = '';
                dateError.style.display = 'none';
                currentForm.querySelector('#date_debut').classList.remove('is-invalid');
                currentForm.querySelector('#date_fin').classList.remove('is-invalid');
            }
        }
        // Validation spécifique pour les heures
        if (currentForm.querySelector('#heure_ouverture') && currentForm.querySelector('#heure_debut')) {
            const heureOuverture = currentForm.querySelector('#heure_ouverture').value;
            const heureDebut = currentForm.querySelector('#heure_debut').value;
            const heureError = document.getElementById('heure-error');
            if (heureOuverture && heureDebut && heureDebut < heureOuverture) {
                valid = false;
                heureError.textContent = "L'heure de début du spectacle doit être postérieure ou égale à l'heure d'ouverture des portes.";
                heureError.style.display = 'block';
                currentForm.querySelector('#heure_ouverture').classList.add('is-invalid');
                currentForm.querySelector('#heure_debut').classList.add('is-invalid');
            } else {
                heureError.textContent = '';
                heureError.style.display = 'none';
                currentForm.querySelector('#heure_ouverture').classList.remove('is-invalid');
                currentForm.querySelector('#heure_debut').classList.remove('is-invalid');
            }
        }
        if (!valid) {
            currentForm.scrollIntoView({behavior: 'smooth'});
            return;
        }
        if (currentStep < steps.length - 1) {
            currentStep++;
            showStep(currentStep);
        }
    });
});
document.querySelectorAll('.prev-step').forEach(btn => {
    btn.addEventListener('click', function() {
        if (currentStep > 0) {
            currentStep--;
            showStep(currentStep);
        }
    });
});
showStep(currentStep);

// Artistes dynamique (inchangé)
document.addEventListener('DOMContentLoaded', function() {
    const addBtn = document.getElementById('add-artiste');
    const artistesList = document.getElementById('artistes-list');
    addBtn.addEventListener('click', function() {
        const newInputGroup = document.createElement('div');
        newInputGroup.className = 'input-group mb-2';
        newInputGroup.innerHTML = `
            <input type="text" class="form-control" name="artistes[]" placeholder="Nom de l'artiste ou intervenant" required>
            <button type="button" class="btn btn-danger btn-remove-artiste">Supprimer</button>
        `;
        artistesList.appendChild(newInputGroup);
        updateRemoveButtons();
    });
    artistesList.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-remove-artiste')) {
            e.target.parentElement.remove();
            updateRemoveButtons();
        }
    });
    function updateRemoveButtons() {
        const allRemoveBtns = artistesList.querySelectorAll('.btn-remove-artiste');
        allRemoveBtns.forEach((btn, idx) => {
            btn.style.display = (artistesList.children.length > 1) ? 'inline-block' : 'none';
        });
    }
});

// Affichage dynamique du champ 'Définir autre catégorie'
document.addEventListener('DOMContentLoaded', function() {
    const autreCheckbox = document.getElementById('autre');
    const autreGroup = document.getElementById('categorie-autre-group');
    const autreInput = document.getElementById('categorie_autre');
    function updateAutreField() {
        if (autreCheckbox.checked) {
            autreGroup.style.display = '';
            autreInput.required = true;
        } else {
            autreGroup.style.display = 'none';
            autreInput.required = false;
            autreInput.value = '';
        }
    }
    autreCheckbox.addEventListener('change', updateAutreField);
    updateAutreField();
});

// Synchronisation Catégorisation <-> Tarif
function updateTarifRequired() {
    const mapping = [
        {cat: 'vvip', tarif: 'tarif_vvip'},
        {cat: 'vip', tarif: 'tarif_vip'},
        {cat: 'premium', tarif: 'tarif_premium'},
        {cat: 'hospitalite', tarif: 'tarif_hospitalite'},
        {cat: 'grand_public', tarif: 'tarif_grand_public'},
        {cat: 'autre', tarif: 'tarif_autre'}
    ];
    mapping.forEach(pair => {
        const cat = document.getElementById(pair.cat);
        const tarif = document.getElementById(pair.tarif);
        if (cat && tarif) {
            if (cat.checked) {
                tarif.required = true;
            } else {
                tarif.required = false;
                tarif.value = '';
            }
        }
    });
}
document.addEventListener('DOMContentLoaded', function() {
    // ... autres codes ...
    // Ajout de la synchronisation
    ['vvip','vip','premium','hospitalite','grand_public','autre'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('change', updateTarifRequired);
    });
    updateTarifRequired();
});
</script>
