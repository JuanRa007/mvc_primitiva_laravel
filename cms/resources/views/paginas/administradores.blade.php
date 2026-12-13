@extends('plantilla')

@section('content')

  <main class="app-main">

      <!--begin::App Content Header-->
      <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Row-->
          <div class="row">
            <div class="col-sm-6">
              <h1 class="mb-0 fs-3">Administradores</h1>
            </div>
            <div class="col-sm-6">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="{{ url('/')}}">Inicio</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Administradores</li>
                </ol>
              </nav>
            </div>
          </div>
          <!--end::Row-->
        </div>
        <!--end::Container-->
      </div>
      <!--end::App Content Header-->
      <!--begin::App Content-->
      <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Row-->
          <div class="row">
            <div class="col-12">
              <!--begin::Card-->
              <div class="card card-primary card-outline">
                <div class="card-header">
                  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#crearAdministrador">Crear Administrador</button>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
              
                  <table class="table table-bordered table-striped align-middle" width="100%">
                    <thead>
                      <tr>
                        <th style="width: 10px">#</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th class="text-center">Foto</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                      </tr>
                    </thead>
                    <tbody>

                    @foreach($administradores as $key => $administrador)
                      <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $administrador->name }}</td>
                        <td>{{ $administrador->email }}</td>
                        <td class="text-center">
                          @if($administrador->foto)
                            <img src="{{ $administrador->foto }}" alt="Foto" class="img-circle" width="50" height="50">
                          @else
                            <img src="{{ asset('dist/img/user2-160x160.jpg') }}" alt="Foto" class="img-circle" width="50" height="50">
                          @endif
                        </td>
                        <td>{{ $administrador->rol }}</td>
                        <td>
                          <div class="btn-group">
                            <!-- Aquí puedes agregar botones de acción, como editar o eliminar -->
                            <button class="btn btn-warning btn-sm"><i class="bi bi-pencil-fill text-white"></i></button>
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash-fill text-white"></i></button>
                          </div>
                        </td>
                      </tr>
                    @endforeach

                    </tbody>
                  </table>

                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  The footer of the card
                </div>
                <!-- /.card-footer -->
              </div>
              <!--end::Card-->
            </div>
            <!-- /.col -->
          </div>
          <!--end::Row-->
        </div>
        <!--end::Container-->
      </div>
      <!--end::App Content-->

      <!-- Crear Administrador Modal -->
      <div class="modal fade" id="crearAdministrador" tabindex="-1" aria-labelledby="crearAdministradorLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <form action="{{ route('administradores.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="modal-header">
                <h5 class="modal-title" id="crearAdministradorLabel">Crear Administrador</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">

                <!-- Nombre -->
                <div class="input-group mb-3">
                    <div class="input-group-prepend input-group-text">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <!-- <label for="name" class="form-label">Nombre</label> -->
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Nombre completo" autofocus>
                    @error('name')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <!-- Correo -->
                <div class="input-group mb-3">
                    <div class="input-group-prepend input-group-text">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <!-- <label for="email" class="form-label">Correo</label> -->
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="">
                    @error('email')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <!-- Contraseña -->
                <div class="input-group mb-3">
                    <div class="input-group-prepend input-group-text">
                        <i class="bi bi-key-fill"></i>
                    </div>
                    <!-- <label for="password" class="form-label">Contraseña</label> -->
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="new-password">
                    @error('password')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <!-- Confirmar Contraseña -->
                <div class="input-group mb-3">
                    <div class="input-group-prepend input-group-text">
                        <i class="bi bi-key-fill"></i>
                    </div>
                    <!-- <label for="password_confirmation" class="form-label">Confirmar Contraseña</label> -->
                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirm" name="password_confirmation" required autocomplete="new-password">
                    @error('password_confirmation')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>




                <!-- Rol -->
                <div class="input-group mb-3">
                  <label for="rol" class="form-label">Rol</label>
                  <select class="form-select" id="rol" name="rol" required>
                    <option value="">Seleccione un rol</option>
                    <option value="admin">Administrador</option>
                    <option value="editor">Editor</option>
                    <!-- Agrega más roles según sea necesario -->
                  </select>
                </div>





                <!-- Foto -->
                <div class="input-group mb-3">
                  <label for="foto" class="form-label">Foto</label>
                  <input type="file" class="form-control" id="foto" name="foto">
                </div>



              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
              </div>
            </form>
          </div>
        </div>
      </div>

  </main>
@endsection