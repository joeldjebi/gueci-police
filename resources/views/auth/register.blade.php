<!doctype html>

<html
  lang="en"
  class="light-style layout-wide customizer-hide"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../../assets/"
  data-template="vertical-menu-template"
  data-style="light">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>{{ $title }}</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap"
      rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="../../assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="../../assets/vendor/fonts/tabler-icons.css" />
    <link rel="stylesheet" href="../../assets/vendor/fonts/flag-icons.css" />

    <!-- Core CSS -->

    <link rel="stylesheet" href="../../assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../../assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />

    <link rel="stylesheet" href="../../assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../../assets/vendor/libs/node-waves/node-waves.css" />

    <link rel="stylesheet" href="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="../../assets/vendor/libs/typeahead-js/typeahead.css" />
    <!-- Vendor -->
    <link rel="stylesheet" href="../../assets/vendor/libs/@form-validation/form-validation.css" />

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="../../assets/vendor/css/pages/page-auth.css" />

    <!-- Helpers -->
    <script src="../../assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="../../assets/vendor/js/template-customizer.js"></script>

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="../../assets/js/config.js"></script>
	  <style>
span.app-brand-logo.demo img {
    width: 100%;
}
		  span.app-brand-logo.demo {
    width: 100px;
    height: 100px;
}
	  </style>
  </head>

  <body>
    <!-- Content -->

    <div class="authentication-wrapper authentication-cover">
      <!-- Logo -->
      <a href="index.html" class="app-brand auth-cover-brand">
        <span class="app-brand-logo demo">
          <img src="{{ asset('assets/img/logo1.png') }}" alt="logo">
        </span>
      </a>
      <!-- /Logo -->
      <div class="authentication-inner row m-0">
        <!-- /Left Text -->
        <div class="d-none d-lg-flex col-lg-8 p-0">
          <div class="auth-cover-bg auth-cover-bg-color d-flex justify-content-center align-items-center">
            <img
              src="../../assets/img/illustrations/auth-register-illustration-light.png"
              alt="auth-register-cover"
              class="my-5 auth-illustration"
              data-app-light-img="illustrations/auth-register-illustration-light.png"
              data-app-dark-img="illustrations/auth-register-illustration-dark.png" />

            <img
              src="../../assets/img/illustrations/bg-shape-image-light.png"
              alt="auth-register-cover"
              class="platform-bg"
              data-app-light-img="illustrations/bg-shape-image-light.png"
              data-app-dark-img="illustrations/bg-shape-image-dark.png" />
          </div>
        </div>
        <!-- /Left Text -->

        <!-- Register -->
        <div class="d-flex col-12 col-lg-4 align-items-center authentication-bg p-sm-12 p-6">
          <div class="w-px-400 mx-auto mt-12 pt-3">
            <h4 class="mb-1">Création de compte! 👋</h4>
            <p class="mb-6">Veuillez remplir le formulaire pour créer votre compte</p>

            @if($errors->any())
              <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form id="formAuthentication" class="mb-4" action="{{ route('auth.register') }}" method="POST">
              @csrf
              <div class="mb-6">
                <label for="nom" class="form-label">Nom</label>
                <input
                  type="text"
                  class="form-control @error('nom') is-invalid @enderror"
                  id="nom"
                  name="nom"
                  value="{{ old('nom') }}"
                  placeholder="Entrez votre nom"
                  autofocus />
                @error('nom')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-6">
                <label for="prenoms" class="form-label">Prénom</label>
                <input
                  type="text"
                  class="form-control @error('prenoms') is-invalid @enderror"
                  id="prenoms"
                  name="prenoms"
                  value="{{ old('prenoms') }}"
                  placeholder="Entrez votre prénom" />
                @error('prenoms')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-6">
                <label for="email" class="form-label">Email</label>
                <input
                  type="email"
                  class="form-control @error('email') is-invalid @enderror"
                  id="email"
                  name="email"
                  value="{{ old('email') }}"
                  placeholder="Entrez votre email" />
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="mb-6">
                <label for="mobile" class="form-label">Numéro de téléphone</label>
                <div class="input-group">
                  <select class="form-select" name="indicatif" style="max-width: 80px;">
                    <option value="225" selected>+225</option>
                  </select>
                  <input
                    type="text"
                    class="form-control @error('mobile') is-invalid @enderror"
                    id="mobile"
                    name="mobile"
                    value="{{ old('mobile') }}"
                    placeholder="Entrez votre numéro de téléphone"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    maxlength="10" />
                  @error('mobile')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <small class="text-muted">Format: 07 07 07 07 07</small>
              </div>
              <div class="mb-6 form-password-toggle">
                <label class="form-label" for="password">Mot de passe</label>
                <div class="input-group input-group-merge">
                  <input
                    type="password"
                    id="password"
                    class="form-control @error('password') is-invalid @enderror"
                    name="password"
                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                    aria-describedby="password" />
                  <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                  @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              <div class="mb-6 form-password-toggle">
                <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
                <div class="input-group input-group-merge">
                  <input
                    type="password"
                    id="password_confirmation"
                    class="form-control @error('password_confirmation') is-invalid @enderror"
                    name="password_confirmation"
                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                    aria-describedby="password_confirmation" />
                  <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                  @error('password_confirmation')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="mb-3">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms" required />
                  <label class="form-check-label" for="terms-conditions">
                    J'accepte les
                    <a href="javascript:void(0);">conditions d'utilisation</a>
                  </label>
                </div>
              </div>
              <button type="submit" id="submitButton" class="btn btn-primary d-grid w-100" disabled>S'inscrire</button>
            </form>

            <p class="text-center">
              <span>Vous avez déjà un compte ?</span>
              <a href="{{ route('login') }}">
                <span>Connectez-vous</span>
              </a>
            </p>

            <script>
              document.addEventListener('DOMContentLoaded', function() {
                const form = document.getElementById('formAuthentication');
                const submitButton = document.getElementById('submitButton');
                const requiredFields = form.querySelectorAll('input[required]');
                const termsCheckbox = document.getElementById('terms-conditions');
                const password = document.getElementById('password');
                const passwordConfirmation = document.getElementById('password_confirmation');
                const mobileInput = document.getElementById('mobile');

                function validatePassword() {
                  return password.value === passwordConfirmation.value && password.value.length >= 8;
                }

                function validateForm() {
                  let isValid = true;
                  let isTermsChecked = termsCheckbox.checked;

                  // Vérifier tous les champs requis
                  requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                      isValid = false;
                    }
                  });

                  // Validation du numéro de téléphone
                  if (mobileInput.value.length !== 10) {
                    isValid = false;
                  }

                  // Validation du mot de passe
                  if (!validatePassword()) {
                    isValid = false;
                  }

                  // Activer/désactiver le bouton en fonction de la validation
                  submitButton.disabled = !isValid || !isTermsChecked;
                }

                // Écouter les changements sur tous les champs
                form.addEventListener('input', validateForm);
                termsCheckbox.addEventListener('change', validateForm);

                // Écouter spécifiquement les changements de mot de passe
                password.addEventListener('input', validateForm);
                passwordConfirmation.addEventListener('input', validateForm);
                mobileInput.addEventListener('input', validateForm);

                // Validation initiale
                validateForm();
              });
            </script>
          </div>
        </div>
        <!-- /Register -->
      </div>
    </div>

    <!-- / Content -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

    <script src="../../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../../assets/vendor/libs/popper/popper.js"></script>
    <script src="../../assets/vendor/js/bootstrap.js"></script>
    <script src="../../assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../../assets/vendor/libs/hammer/hammer.js"></script>
    <script src="../../assets/vendor/libs/i18n/i18n.js"></script>
    <script src="../../assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="../../assets/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="../../assets/vendor/libs/@form-validation/popular.js"></script>
    <script src="../../assets/vendor/libs/@form-validation/bootstrap5.js"></script>
    <script src="../../assets/vendor/libs/@form-validation/auto-focus.js"></script>

    <!-- Main JS -->
    <script src="../../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../../assets/js/pages-auth.js"></script>
  </body>
</html>
