      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="{{ url('/')}}" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="{{ url('/')}}/{{ $blogs[0]['icono'] }}"
              alt="Nuestras Apuestas Logo"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">Nuestras Apuestas</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->

        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main navigation">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              data-accordion="false"
              id="navigation">

              <li class="nav-item">
                <a href="{{ url('/')}}" class="nav-link">
                <i class="nav-icon bi bi-badge-ad-fill"></i>
                  <p>Blog</p>
                </a>
              </li>


              <li class="nav-item">
                <a href="{{ url('/administradores')}}" class="nav-link">
                <i class="nav-icon bi bi-badge-ad-fill"></i>
                  <p>Administradores</p>
                </a>
              </li>
  
               <li class="nav-item">
                <a href="{{ url('/nuevaapuesta')}}" class="nav-link">
                <i class="nav-icon bi bi-newspaper"></i>
                  <p>Nueva Apuesta</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ substr(url('/'),0, -11) }}" class="nav-link" target="_blank">
                <i class="nav-icon bi bi-house-door-fill"></i>
                  <p>Ver Sitio</p>
                </a>
              </li>

            </ul>
            <!--end::Sidebar Menu-->

          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>