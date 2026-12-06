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
                <h1 class="mb-0 fs-3">Blog</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ url('/')}}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Blog</li>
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

                  @foreach($blogs as $element)
                        
                  @endforeach


                <!--begin::FORM-->
                <form action="{{ url('/') }}/blog/{{ $element->id }}" method="POST" enctype="multipart/form-data">

                @method('PUT')
                @csrf

                <!--begin::Card-->
                  <div class="card card-primary card-outline">
                    
                    <div class="card-header">

                      <button type="submit" class="btn btn-primary">Guardar cambios</button>

                  </div>
                    <!-- /.card-header -->
                    <div class="card-body">

                      <div class="row">

                        <div class="col-lg-7">

                          <div class="card">

                            <div class="card-body">

                              <!-- Dominio -->
                              <div class="input-group mb-3">

                                    <span class="input-group-text">Dominio</span>
                                    <input type="text" class="form-control" name="dominio" value="{{ $element->dominio }}" placeholder="Dominio" required>

                              </div>

                              <!-- Servidor -->
                              <div class="input-group mb-3">

                                    <span class="input-group-text">Servidor</span>
                                    <input type="text" class="form-control" name="servidor" value="{{ $element->servidor }}" placeholder="Servidor" required>

                              </div>

                              <!-- Título -->
                              <div class="input-group mb-3">

                                    <span class="input-group-text">Título</span>
                                    <input type="text" class="form-control" name="titulo" value="{{ $element->titulo }}" placeholder="Título" required>

                              </div>

                              <!-- Descripción -->
                              <div class="input-group mb-3">

                                    <span class="input-group-text">Descripción</span>
                                    <textarea class="form-control" rows="5" name="descripcion" placeholder="Descripción" required>{{ $element->descripcion }}</textarea>

                              </div>

                              <hr class="pb-2">

                              <!-- Palabras clave -->
                              <div class="form-group mb-3">

                                  <label>Palabras clave</label>

                                  @php
                                  
                                    $tags = json_decode($element->palabras_claves, true);

                                    $palabras_claves = '';
                                    foreach ($tags as $key => $value) {
                                      $palabras_claves .= $value . ',';
                                    }

                                  @endphp

                                  <input type="text" class="form-control" name="palabras_claves" value="{{ $palabras_claves }}" data-role="tagsinput" required>

                              </div>

                              <hr class="pb-2">

                              <!-- Redes sociales -->
                              <div class="form-group mb-3">

                                <label>Redes sociales</label>

                                <!-- Inicio del row -->
                                <div class="row">
                                  <!-- Inicio cinco columnas -->
                                  <div class="col-5">
                                    <div class="input-group mb-3">
                                      <div class="input-group-append">
                                        <span class="input-group-text">Icono</span>
                                      </div>
                                      <select class="form-control" id="icono_red">
                                        <option value="bi bi-facebook, #1475E0">Facebook</option>
                                        <option value="bi bi-instagram, #B18768">Instagram</option>
                                        <option value="bi bi-twitter, #00A6FF" >Twitter</option>
                                        <option value="bi bi-youtube, #FF0000">YouTube</option>
                                        <option value="bi bi-linkedin, #0077B5">LinkedIn</option>
                                      </select> 
                                    </div>
                                  </div>
                                  <!-- Fin cinco columnas -->
                                  <!-- Inicio cinco columnas -->
                                  <div class="col-5">
                                    <div class="input-group mb-3">
                                      <div class="input-group-append">
                                        <span class="input-group-text">Url</span>
                                      </div>
                                      <input type="text" class="form-control" id="url_red" placeholder="Url">
                                    </div>
                                  </div>
                                  <!-- Fin cinco columnas -->
                                  <!-- Inicio dos columnas -->
                                  <div class="col-2">
                                    <button type="button" class="btn btn-primary agregarRed" id="agregar_red">Agregar</button>
                                  </div>
                                  <!-- Fin dos columnas -->
                                </div>
                                <!-- Fin del row -->

                                <!-- Inicio del row -->
                                <div class="row listadoRed">

                                  @php

                                    echo '<input type="hidden" name="redes_sociales" id="listaRed" value=\''.$element->redes_sociales.'\'>';
                                  
                                    $redes = json_decode($element->redes_sociales, true);

                                    foreach ($redes as $key => $value) {
                                      
                                      echo '<div class="col-lg-12">
                                        <div class="input-group mb-3">
                                          <div class="input-group-append">
                                            <span class="input-group-text text-white" style="background:'.$value["background"].' ;"><i class="'.$value["icono"].'"></i></span>
                                          </div>
                                          <input type="text" class="form-control" value="'.$value["url"].'">

                                          <div class="input-group-prepend">
                                            <div class="input-group-text" style="cursor: pointer;">
                                              <span class="bg-danger px-2 rounded-circle eliminarRed" red="'.$value["icono"].'" url="'.$value["url"].'">&times;</span>
                                            </div>
                                          </div>

                                        </div>
                                      </div>';

                                    }

                                  @endphp

                                </div>
                                <!-- Fin del row -->


                              </div>

                            </div>

                          </div>

                        </div>

                        <div class="col-lg-5">

                          <div class="card">
                            
                            <div class="card-body">
                              
                              <div class="row">

                                <div class="col-lg-12">

                                  <!-- Cambiar Logo -->
                                  <div class="input-group my-2 text-center">

                                    <div class="btn btn-default btn-file mb-3">
                                      <i class="bi bi-folder2-open"></i> Adjuntar Imagen de Logo
                                      <input class="form-control" type="file" name="logo" accept="image/*">
                                      <input type="hidden" name="logo_actual" value="{{ $element->logo }}" required>
                                    </div>
                                    <br>
                                    <img src="{{url('/')}}/{{ $element->logo }}" class="img-fluid previsualizarImg_logo">
                                    <p class="help-block small mt-3">Dimensiones recomendadas: 700x200 px | Peso máximo: 2MB | Formatos aceptados: JPG, PNG</p>

                                  </div>
                                  
                                  <hr class="pb-2">

                                  <!-- Cambiar icono -->
                                  <div class="input-group my-2 text-center">

                                    <div class="btn btn-default btn-file mb-3">
                                      <i class="bi bi-folder2-open"></i> Adjuntar Imagen de Icono
                                      <input class="form-control" type="file" name="icono" accept="image/*">
                                      <input type="hidden" name="icono_actual" value="{{ $element->icono }}" required>
                                    </div>
                                    <br>
                                    <img src="{{url('/')}}/{{ $element->icono }}" class="img-fluid previsualizarImg_icono">
                                    <p class="help-block small mt-3">Dimensiones recomendadas: 150x150 px | Peso máximo: 2MB | Formatos aceptados: JPG, PNG</p>

                                  </div>

                                </div>

                              </div>

                            </div>

                          </div>

                        </div>

                        <!-- /.Sobre Mi -->
                        <div class="col-lg-6">
                          <div class="card">
                            <div class="card-body">
                              <!-- Sobre Mi -->
                              <span class="input-group-text">Sobre Mi</span>
                              <textarea class="form-control" id="editor_mi" name="sobre_mi"  placeholder="Sobre Mi" required>
                                {{ $element->sobre_mi }}
                              </textarea>
                            </div>
                          </div>      
                        </div>
                        <!-- end::Sobre Mi -->
                        <!-- /.Sobre Mi Completo-->
                        <div class="col-lg-6">
                          <div class="card">
                            <div class="card-body">
                              <!-- Sobre Mi Completo -->
                              <span class="input-group-text">Sobre Mi Completo</span>
                              <textarea class="form-control" id="editor_mic" name="sobre_mi_completo" placeholder="Sobre Mi Completo" required>
                                {{ $element->sobre_mi_completo }}
                              </textarea>
                            </div>
                          </div>      
                        </div>
                        <!-- end::Sobre Mi -->

                        <!-- Slider's -->
                        <div class="col-lg-12">

                          <div class="row">

                            <div class="col-lg-6">

                              <div class="card">

                                <div class="card-body">

                                  <!-- Slider's 1 (Para Pensar)-->
                                  <div class="input-group my-2 text-center">
                                    <div class="btn btn-default btn-file mb-3">
                                      <i class="bi bi-folder2-open"></i> Adjuntar Imagen de Slider's "Para Pensar [avisos-img-mensa]"
                                      <input class="form-control" type="file" name="slider1" accept="image/*">
                                      <input type="hidden" name="slider1_actual" value="{{ $element->slider1 }}" required>
                                    </div>
                                    <br>
                                    <img src="{{url('/')}}/{{ $element->slider1 }}" class="img-fluid previsualizarImg_slider1">
                                    <p class="help-block small mt-3">Dimensiones recomendadas: 800x450 px | Peso máximo: 2MB | Formatos aceptados: JPG, PNG</p>
                                  </div>

                                </div>
                                <!-- end::card body -->
                            
                              </div>
                              <!-- end::card -->

                            </div>
                            <!-- end::col-lg-6-->

                            <div class="col-lg-6">

                              <div class="card">

                                <div class="card-body">

                                  <!-- Slider's 2 -->
                                  <div class="input-group my-2 text-center">
                                    <div class="btn btn-default btn-file mb-3">
                                      <i class="bi bi-folder2-open"></i> Adjuntar Imagen de Slider's Segundo [avisos-img-primitiva]
                                      <input class="form-control" type="file" name="slider2" accept="image/*">
                                      <input type="hidden" name="slider2_actual" value="{{ $element->slider2 }}" required>
                                    </div>
                                    <br>
                                    <img src="{{url('/')}}/{{ $element->slider2 }}" class="img-fluid previsualizarImg_slider2">
                                    <p class="help-block small mt-3">Dimensiones recomendadas: 800x450 px | Peso máximo: 2MB | Formatos aceptados: JPG, PNG</p>
                                  </div>

                                </div>
                                <!-- end::card body -->
                            
                              </div>
                              <!-- end::card -->

                            </div>
                            <!-- end::col-lg-6-->

                          </div>
                          <!-- end::row -->

                        </div>
                        <!-- end::col-lg-12-->

                        <!-- Slider's -->
                        <div class="col-lg-12">

                          <div class="row">

                            <div class="col-lg-6">

                              <div class="card">

                                <div class="card-body">

                                  <!-- Slider's 3 -->
                                  <div class="input-group my-2 text-center">
                                    <div class="btn btn-default btn-file mb-3">
                                      <i class="bi bi-folder2-open"></i> Adjuntar Imagen de Slider's Tercero [avisos-img-loteria]
                                      <input class="form-control" type="file" name="slider3" accept="image/*">
                                      <input type="hidden" name="slider3_actual" value="{{ $element->slider3 }}" required>
                                    </div>
                                    <br>
                                    <img src="{{url('/')}}/{{ $element->slider3 }}" class="img-fluid previsualizarImg_slider3">
                                    <p class="help-block small mt-3">Dimensiones recomendadas: 800x450 px | Peso máximo: 2MB | Formatos aceptados: JPG, PNG</p>
                                  </div>

                                </div>
                                <!-- end::card body -->
                            
                              </div>
                              <!-- end::card -->

                            </div>
                            <!-- end::col-lg-6-->

                            <div class="col-lg-6">

                              <div class="card">

                                <div class="card-body">

                                  <!-- Slider's 4 -->
                                  <div class="input-group my-2 text-center">
                                    <div class="btn btn-default btn-file mb-3">
                                      <i class="bi bi-folder2-open"></i> Adjuntar Imagen de Slider's Cuarto [avisos-img-euromillones]
                                      <input class="form-control" type="file" name="slider4" accept="image/*">
                                      <input type="hidden" name="slider4_actual" value="{{ $element->slider4 }}" required>
                                    </div>
                                    <br>
                                    <img src="{{url('/')}}/{{ $element->slider4 }}" class="img-fluid previsualizarImg_slider4">
                                    <p class="help-block small mt-3">Dimensiones recomendadas: 800x450 px | Peso máximo: 2MB | Formatos aceptados: JPG, PNG</p>
                                  </div>

                                </div>
                                <!-- end::card body -->
                            
                              </div>
                              <!-- end::card -->

                            </div>
                            <!-- end::col-lg-6-->

                          </div>
                          <!-- end::row -->

                        </div>
                        <!-- end::col-lg-12-->


                      </div>
                      <!-- end::row -->
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                      <button type="submit" class="btn btn-primary">Guardar cambios</button>
                    </div>
                    <!-- /.card-footer -->
                  </div>
                  <!--end::Card-->
                </div>


                </form>
                <!--end::FORM-->
              </div>
              <!--end:;col-12 -->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->

  </main>

  @if(session('no-validacion'))
      <script>
        notie.alert({
          type: 3, // optional, default = 4, enum: [1, 2, 3, 4, 5, 'success', 'warning', 'error', 'info', 'neutral']
          text: 'Existen campos no válidos. Por favor, verifique los datos ingresados.', // required
          stay: false, // optional, default = false
          time: 7, // optional, default = 3, minimum = 1,
          position: 'bottom' // optional, default = 'top', enum: ['top', 'bottom']
        })

    </script>
  @endif

  @if(session('ok-editar'))
      <script>
        notie.alert({
          type: 1, // optional, default = 4, enum: [1, 2, 3, 4, 5, 'success', 'warning', 'error', 'info', 'neutral']
          text: 'Registro actualizado correctamente', // required
          stay: false, // optional, default = false
          time: 7, // optional, default = 3, minimum = 1,
          position: 'bottom' // optional, default = 'top', enum: ['top', 'bottom']
        })
    </script>
  @endif

@endsection