        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
            <div class="app-brand demo">
              <a href="index.html" class="app-brand-link">

                <img src="{{ asset('assets/img/logo1.png') }}" alt="logo">
              </a>

              <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
                <i class="ti menu-toggle-icon d-none d-xl-block align-middle"></i>
                <i class="ti ti-x d-block d-xl-none ti-md align-middle"></i>
              </a>
            </div>

            <div class="menu-inner-shadow"></div>

            <ul class="menu-inner py-1">
              <!-- Dashboards -->
              @if(auth()->check() && in_array(auth()->user()->role, [1, 2, 3]))
              <li class="menu-item {{ isset($menu) && $menu == 'dashboard' ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}" class="menu-link">
                  <i class="menu-icon tf-icons ti ti-smart-home"></i>
                  <div data-i18n="Dashboards">Dashboards</div>
                </a>
              </li>
              @endif

              <!-- Apps & Pages -->
              <li class="menu-header small">
                <span class="menu-header-text" data-i18n="Apps & Pages">Apps &amp; Pages</span>
              </li>
              @if(auth()->check() && in_array(auth()->user()->role, [1, 2, 3]))
              <li class="menu-item {{ isset($menu) && $menu == 'documentation' ? 'active' : '' }}">
                <a href="{{ route('documentations.index') }}" class="menu-link">
                  <i class="menu-icon tf-icons ti ti-messages"></i>
                  <div data-i18n="Documentations">Documentations</div>
                </a>
              </li>
              @endif
              @if(auth()->check() && in_array(auth()->user()->role, [1, 2, 3]))
              <li class="menu-item {{ isset($menu) && $menu == 'demandes' ? 'active' : '' }}">
                <a href="{{ route('demandes.index') }}" class="menu-link">
                  <i class="menu-icon tf-icons ti ti-mail"></i>
                  <div data-i18n="Demandes d'autorisations">Demandes d'autorisations</div>
                </a>
              </li>
              @endif
              @if(auth()->check() && in_array(auth()->user()->role, [1, 2, 3]))
              <li class="menu-item {{ $menu == 'prise_rdv' ? 'active' : '' }}">
                    <a href="{{ route('prise-rdv.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-calendar-time"></i>
                    <div data-i18n="Prise de RDV">Prise de RDV</div>
                    </a>
                </li>
              @endif
              @if(auth()->check() && in_array(auth()->user()->role, [1, 2, 3]))
              <li class="menu-item {{ isset($menu) && $menu == 'evenements' ? 'active' : '' }}">
                <a href="{{ route('evenements.index') }}" class="menu-link">
                  <i class="menu-icon tf-icons ti ti-messages"></i>
                  <div data-i18n="Évènements">Évènements</div>
                </a>
              </li>
              @endif
              @if(auth()->check() && in_array(auth()->user()->role, [1, 2, 3]))
              <li class="menu-item {{ isset($menu) && $menu == 'visas' ? 'active' : '' }}">
                <a href="{{ route('visas.index') }}" class="menu-link">
                  <i class="menu-icon tf-icons ti ti-calendar"></i>
                  <div data-i18n="Visa">Visa</div>
                </a>
              </li>
              @endif
              @if(auth()->check() && auth()->user()->role == 1)
              <li class="menu-item {{ isset($menu) && $menu == 'notifications' ? 'active' : '' }}">
                <a href="{{ route('notifications.index') }}" class="menu-link">
                  <i class="menu-icon tf-icons ti ti-layout-kanban"></i>
                  <div data-i18n="Notifications">Notifications</div>
                </a>
              </li>
              @endif
              @if(auth()->check() && in_array(auth()->user()->role, [1, 2, 3]))
              <li class="menu-item {{ isset($menu) && $menu == 'promoteurs' ? 'active' : '' }}">
                <a href="{{ route('promoteurs.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-users"></i>
                    <div data-i18n="Promoteurs">Promoteurs</div>
                </a>
              </li>
              @endif
              @if(auth()->check() && in_array(auth()->user()->role, [1, 2, 3]))
              <li class="menu-item {{ isset($menu) && $menu == 'prefectures' ? 'active' : '' }}">
                <a href="{{ route('prefectures.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-building"></i>
                    <div data-i18n="Prefectures de police">Prefectures de police</div>
                </a>
              </li>
              @endif
              @if(auth()->check() && auth()->user()->role == 1)
              <li class="menu-item">
                <a href="#" class="menu-link menu-toggle">
                  <i class="menu-icon tf-icons ti ti-users"></i>
                  <div data-i18n="Utilisateurs">Utilisateurs</div>
                </a>
                <ul class="menu-sub">
                  <li class="menu-item {{ isset($menu) && $menu == 'users' ? 'active' : '' }}">
                    <a href="{{ route('users.index') }}" class="menu-link">
                      <div data-i18n="Liste des utilisateurs">Liste des utilisateurs</div>
                    </a>
                  </li>
                  <li class="menu-item {{ isset($menu) && $menu == 'rapporteurs' ? 'active' : '' }}">
                    <a href="{{ route('users.rapporteurs') }}" class="menu-link">
                      <div data-i18n="Rapporteurs">Rapporteurs</div>
                    </a>
                  </li>
                  <li class="menu-item {{ isset($menu) && $menu == 'experts' ? 'active' : '' }}">
                    <a href="{{ route('users.experts') }}" class="menu-link">
                      <div data-i18n="Experts">Experts</div>
                    </a>
                  </li>
                </ul>
              </li>
              @endif
              <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <i class="menu-icon tf-icons ti ti-settings"></i>
                  <div data-i18n="Paramètres">Paramètres</div>
                </a>
                <ul class="menu-sub">
                  <li class="menu-item {{ isset($menu) && $menu == 'profil' ? 'active' : '' }}">
                    <a href="{{ route('profil.edit') }}" class="menu-link">
                      <div data-i18n="Mon compte">Mon compte</div>
                    </a>
                  </li>
                  <li class="menu-item {{ isset($menu) && $menu == 'profil_password' ? 'active' : '' }}">
                    <a href="{{ route('profil.password') }}" class="menu-link">
                      <div data-i18n="Mon mot de passe">Mon mot de passe</div>
                    </a>
                  </li>
                </ul>
              </li>
            </ul>
          </aside>
          <!-- / Menu -->

                  <!-- Layout container -->
        <div class="layout-page">

            @include('layouts.nav')
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
                @if(isset($menu) && $menu == 'dashboard')
                @include('layouts.stat')
                @endif
