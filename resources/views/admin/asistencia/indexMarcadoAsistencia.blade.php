@section('content')
    <div class="row">

        <div class="col-lg-4 mx-auto">
            <div id="reader" width="600px"></div>

        </div>

    </div>


    <div class="row mt-3">

        <div class="col-md-12">


            <div class="card">

                <div class="card-body ">
                    <div>
                        <div class="table-responsive table-card  overflow-auto scroll-style" style="height: 65vh;"
                            id="containerListaAsistencia">
                            <table class="table align-middle table-wrap table-sm  mb-0" id="tablaAsistencia">
                                <thead class="table-light sticky-top top-0 z-index-10 ">
                                    <tr>
                                        <th data-sort="nombre" scope="col">Nro. <br> Inscripción</th>
                                        <th data-sort="nombre" scope="col">Estudiante</th>
                                        <th data-sort="celular" scope="col">Fecha Asistencia</th>
                                        <th data-sort="oficina" scope="col" class="break-word">Observación</th>
                                        <th data-sort="tipoPersonal" scope="col"> Entrada</th>
                                        <th data-sort="tipoPersonal" scope="col"> Salida </th>
                                        <th data-sort="estado" scope="col">Grupo Entrenamiento</th>
                                        <th data-sort="estado" scope="col">Sucursal</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="small" id="tbodyListaAsistencia">

                                </tbody>
                                <tr>
                                    <td colspan="100%" class="text-center py-4" id="loadingAsistencia">
                                    </td>
                                </tr>
                            </table>


                        </div>

                    </div>




                </div>
            </div>


        </div>
    </div>
@endsection



@extends('admin.layouts.base')

@section('css')
    {{-- <link href="{{ url('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" /> --}}
    <link rel="stylesheet" href="{{ url('/assets/libs/glightbox/css/glightbox.min.css') }}">
    <link rel="stylesheet" href="{{ url('/css/croppie_2.6.5_croppie.min.css') }}">
@endsection

@section('breadcrumb')
    <div class="page-title-right">
        <ol class="breadcrumb m-0">
            <li class="breadcrumb-item"><a href="javascript: void(0);"></a>Inicio</li>
            <li class="breadcrumb-item active">Asistencia Estudiantil </li>
        </ol>
    </div>
@endsection

@section('title')
    Administración de Asistencia Estudiantil
@endsection

@section('js')
    {{-- <script src="{{ url('/assets/js/pages/qrCode.min.js') }}"></script> --}}

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <!-- list.js min js -->
    {{-- <script src="{{ url('assets/libs/list.js/list.min.js') }}"></script> --}}
    {{-- <script src="{{ url('assets/libs/list.pagination.js/list.pagination.min.js') }}"></script> --}}
    <script src="{{ url('/js/plugins/scrollpagination-container.js') }}"></script>


    <script src="{{ url('/assets/libs/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ url('/js/plugins/croppie_2.6.5_croppie.min.js') }}"></script>

    <script src="{{ url('/admin/js/asistencia/indexMarcadoAsistencia.js') }}"></script>

    <!-- Sweet Alerts js -->
@endsection
