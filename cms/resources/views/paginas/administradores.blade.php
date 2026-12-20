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
              
                  <table class="table table-bordered table-striped align-middle" width="100%" id="tablaAdministradores">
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


                    {{-- @foreach($administradores as $key => $administrador)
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
                            <a class="btn btn-warning btn-sm" href="{{ url('/') }}/administradores/{{ $administrador->id }}"><i class="bi bi-pencil-fill text-white"></i></a>
                            <button class="btn btn-danger btn-sm eliminarRegistro" action="{{ url('/') }}/administradores/{{ $administrador->id }}" method="DELETE" pagina="administradores">
                              @csrf
                              <i class="bi bi-trash-fill text-white"></i>
                            </button>

                          </div>
                        </td>
                      </tr>
                      @endforeach
                  --}}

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
            <form action="{{ url('/') }}/administradores" method="POST" enctype="multipart/form-data">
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

      <!-- Editar Administrador Modal -->
      @if (isset($status))
        @if ($status === 200)

          @foreach ($administradores as $key => $value)
            <div class="modal fade" id="editarAdministrador" tabindex="-1" aria-labelledby="editarAdministradorLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form action="{{url('/')}}/administradores/{{ $value->id }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                      <h5 class="modal-title" id="editarAdministradorLabel">Editar Administrador</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                      <!-- Nombre -->
                      <div class="input-group mb-3">
                          <div class="input-group-prepend input-group-text">
                              <i class="bi bi-person-fill"></i>
                          </div>
                          <!-- <label for="name" class="form-label">Nombre</label> -->
                          <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ $value->name }}" required autocomplete="name" placeholder="Nombre completo" autofocus>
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
                          <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ $value->email }}" required autocomplete="email" placeholder="">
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
                          <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="new-password">
                          @error('password')
                          <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                          </span>
                          @enderror
                      </div>
                      <input type="hidden" name="password_actual" value="{{ $value->password }}">

                      <!-- Rol -->
                      <div class="input-group mb-3">
                        <div class="input-group-prepend input-group-text">
                          <i class="bi bi-list-ul"></i>
                        </div>
                        <select class="form-control" name="rol" required>
                          if ($value->rol == 'administrador' || $value->rol == '') {
                            <option value="administrador">Administrador</option>
                            <option value="editor">Editor</option>
                          } else {
                            <option value="editor">Editor</option>
                            <option value="administrador">Administrador</option>
                          }
                        </select>
                      </div>

                      <!-- Foto -->
                      <hr class="pb-2">
                      <div class="form-group my-2 text-center">
                        <div class="btn btn-default btn-file">
                          <i class="bi bi-image-fill"></i> Adjuntar foto
                          <input type="file" name="foto" id="foto">
                        </div>
                        @if($value->foto == null)
                          <image src="{{ url('/')}}/img/administradores/admin.png" class="previsualizarImg_foto img-fluid py-2 w-25 rounded-circle">
                        @else
                          <image src="{{ url('/')}}/{{ $value->foto }}" class="previsualizarImg_foto img-fluid py-2 w-25 rounded-circle">
                        @endif
                        <input type="hidden" name="imagen_actual" value="{{ $value->foto }}">
                        <p class="help-block small mt-3">Dimensiones recomendadas: 200x200 px | Peso máximo: 2MB | Formatos aceptados: JPG, PNG</p>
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
            @endforeach

            <script>
              document.addEventListener('DOMContentLoaded', () => {
              // Abrir el modal de edición automáticamente si hay un administrador seleccionado
              var editarModal = new bootstrap.Modal(document.getElementById('editarAdministrador'));
              editarModal.show(); 
              });
            </script> 

        @else
          <div class="alert alert-danger" role="alert">
            Error al cargar los datos del administrador.
          </div>
        @endif
      @endif

  </main>

  @if(session('no-validacion'))
      <script>
        document.addEventListener('DOMContentLoaded', () => {
          notie.alert({
            type: 2, // optional, default = 4, enum: [1, 2, 3, 4, 5, 'success', 'warning', 'error', 'info', 'neutral']
            text: 'Existen campos no válidos. Por favor, verifique los datos ingresados.', // required
            stay: false, // optional, default = false
            time: 7, // optional, default = 3, minimum = 1,
            position: 'bottom' // optional, default = 'top', enum: ['top', 'bottom']
          })
        });
    </script>
  @endif

  @if(session('error'))
      <script>
        document.addEventListener('DOMContentLoaded', () => {
          notie.alert({
            type: 3, // optional, default = 4, enum: [1, 2, 3, 4, 5, 'success', 'warning', 'error', 'info', 'neutral']
            text: 'Error en el gestor de administradores.', // required
            stay: false, // optional, default = false
            time: 7, // optional, default = 3, minimum = 1,
            position: 'bottom' // optional, default = 'top', enum: ['top', 'bottom']
          })
        });
    </script>
  @endif

  @if(session('ok-editar'))
      <script>
        document.addEventListener('DOMContentLoaded', () => {
          notie.alert({
            type: 1, // optional, default = 4, enum: [1, 2, 3, 4, 5, 'success', 'warning', 'error', 'info', 'neutral']
            text: 'Registro actualizado correctamente', // required
            stay: false, // optional, default = false
            time: 7, // optional, default = 3, minimum = 1,
            position: 'bottom' // optional, default = 'top', enum: ['top', 'bottom']
          })
        });
    </script>
  @endif

  @if(session('ok-eliminar'))
      <script>
        document.addEventListener('DOMContentLoaded', () => {
          notie.alert({
            type: 1,                                      // optional, default = 4, enum: [1, 2, 3, 4, 5, 'success', 'warning', 'error', 'info', 'neutral']
            text: 'Registro eliminado correctamente',     // required
            stay: false, // optional, default = false
            time: 7, // optional, default = 3, minimum = 1,
            position: 'bottom' // optional, default = 'top', enum: ['top', 'bottom']
          })
        });
    </script>
  @endif

  @if(session('no-borrar'))
      <script>
        document.addEventListener('DOMContentLoaded', () => {
          notie.alert({
            type: 2, // optional, default = 4, enum: [1, 2, 3, 4, 5, 'success', 'warning', 'error', 'info', 'neutral']
            text: 'Este registro no se puede borrar', // required
            stay: false, // optional, default = false
            time: 7, // optional, default = 3, minimum = 1,
            position: 'bottom' // optional, default = 'top', enum: ['top', 'bottom']
          })
        });
    </script>
  @endif


  @endsection
