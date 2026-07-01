<div class="row g-6">
    <!-- Card Border Shadow -->
    <div class="col-lg-3 col-sm-6">
      <div class="card card-border-shadow-primary h-100">
        <div class="card-body">
          <div class="d-flex align-items-center mb-2">
            <div class="avatar me-4">
              <span class="avatar-initial rounded bg-label-primary"
                ><i class="ti ti-clock ti-28px"></i
              ></span>
            </div>
            <h4 class="mb-0">{{ $statistiques['total'] }}</h4>
          </div>
          <p class="mb-1">Demandes d'autorisations</p>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-sm-6">
      <div class="card card-border-shadow-warning h-100">
        <div class="card-body">
          <div class="d-flex align-items-center mb-2">
            <div class="avatar me-4">
              <span class="avatar-initial rounded bg-label-warning"
                ><i class="ti ti-clock ti-28px"></i>
            </span>
            </div>
            <h4 class="mb-0">{{ $statistiques['en_attente'] }}</h4>
          </div>
          <p class="mb-1">Demandes d'autorisations en cours</p>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-sm-6">
      <div class="card card-border-shadow-danger h-100">
        <div class="card-body">
          <div class="d-flex align-items-center mb-2">
            <div class="avatar me-4">
              <span class="avatar-initial rounded bg-label-danger"
                ><i class="ti ti-clock ti-28px"></i
              ></span>
            </div>
            <h4 class="mb-0">{{ $statistiques['approuve'] }}</h4>
          </div>
          <p class="mb-1">Demandes d'autorisations validées</p>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-sm-6">
      <div class="card card-border-shadow-info h-100">
        <div class="card-body">
          <div class="d-flex align-items-center mb-2">
            <div class="avatar me-4">
              <span class="avatar-initial rounded bg-label-info">
                <i class="ti ti-clock ti-28px"></i></span>
            </div>
            <h4 class="mb-0">{{ $statistiques['refuse'] }}</h4>
          </div>
          <p class="mb-1">Demandes d'autorisations refusées</p>
        </div>
      </div>
    </div>
    <!--/ Card Border Shadow -->
  </div>
