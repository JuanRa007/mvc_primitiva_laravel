<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primitivas de tres y nueves | CMS</title>

    <link rel="icon" href="{{ $blog[0]['icono'] }}" type="image/x-icon" />

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(Tags Inputs)-->
    <link rel="stylesheet" href="{{ url('/') }}/css/plugins/tagsinput.css" />
    <!--end::Required Plugin(Tags Inputs)-->

    <!--begin::Required Plugin(Sun Editor)-->
    <link href="https://cdn.jsdelivr.net/npm/suneditor@3.4.3/dist/suneditor.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/suneditor@3.4.3/src/themes/dark.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/codemirror@6.65.7/lib/codemirror.min.css" rel="stylesheet">
    <!--end::Required Plugin(Sun Editor)-->

    <!--begin::Required Plugin(Notie)-->
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/notie/dist/notie.min.css">
    <!--end::Required Plugin(Notie)-->

    <!--begin::Required Plugin(DataTables)-->
    <link rel="stylesheet" href="https://cdn.datatables.net/v/dt/dt-3.1.8/datatables.min.css">
    <!--begin::Required Plugin(DataTables)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="{{ url('/') }}/css/plugins/adminlte.min.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <!--begin::Required Plugin(Notie)-->
    <script src="https://unpkg.com/notie"></script>
    <!--end::Required Plugin(Notie)-->


</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <!--begin::App Wrapper-->
    <div class="app-wrapper">
    

      <!--begin::Header-->
      @include('modulos.header')
      <!--end::Header-->
        
      <!--begin::Sidebar-->
      @include('modulos.sidebar')
      <!--end::Sidebar-->

      <!--begin::App Main-->
      @yield('content')
      <!--end::App Main-->

      <!--begin::Footer-->
      @include('modulos.footer')
      <!--end::Footer-->

    </div>
    <!--end::App Wrapper-->

    // Ruta de mi CMS
    <input type="hidden" id="ruta" value="{{url('/')}}">

    <!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)-->
    <!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)-->

    <!--begin::Required Plugin(Tags Inputs)-->
    <script src="{{ url('/') }}/js/plugins/tagsinput-vanilla.js"></script>
    <!--end::Required Plugin(Tags Inputs)-->

    <!--begin::Required Plugin(Sun Editor)-->
    <script src="https://cdn.jsdelivr.net/npm/codemirror@6.65.7/lib/codemirror.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/codemirror@6.65.7/mode/xml/xml.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/codemirror@6.65.7/mode/css/css.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/codemirror@6.65.7/mode/javascript/javascript.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/codemirror@6.65.7/mode/htmlmixed/htmlmixed.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/katex@0.16.38/dist/katex.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/katex@0.16.38/dist/katex.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/suneditor@3.4.3/dist/suneditor.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/suneditor@3.4.3/src/langs/es.js"></script>
    <!--end::Required Plugin(Sun Editor)-->

    <!--begin::Required Plugin(Sweet Alert)-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!--end::Required Plugin(Sweet Alert)-->

    <!--begin::Required Plugin(DataTables)-->
    <script src="https://cdn.datatables.net/v/dt/dt-3.1.8/datatables.min.js"></script>
    <!--begin::Required Plugin(DataTables)-->

    <!--begin::Required Plugin(Mis Códigos)-->
    <script src="{{ url('/') }}/js/codigo.js"></script>
    <!--end::Required Plugin(Mis Códigos)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <script src="{{ url('/') }}/js/plugins/adminlte.min.js"></script>
    <!--end::Required Plugin(AdminLTE)-->

</body>
</html>