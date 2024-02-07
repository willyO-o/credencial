@section('content')
<div class="row">

    <!--end col-->
    <div class="col-lg-12">
        <div class="card d-none" id="contactList">
            <div class="card-header">
                <div class="row py-2">

                    <div class="col-md-6">
                        <div class="search-box">
                            <input type="search" class="form-control" placeholder="Buscar Nro. Inscripción, nombre o C.I." id="inputBuscarPersona">
                            <i class="ri-search-line search-icon"></i>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" id="filtroSelectTipoPersona">
                            <option value="">Todos</option>

                        </select>
                    </div>


                    <div class="col-md-2">
                        <select class="form-select" id="filtroEstadoPersona">
                            <option value="">Todos</option>

                        </select>
                    </div>

                </div>

                <div id="contadorListaPersonal"></div>

            </div>
            <div class="card-body ">
                <div>
                    <div class="table-responsive table-card  overflow-auto scroll-style" style="height: 65vh;" id="containerListaAsistencia">
                        <table class="table align-middle table-bordered border-primary table-sm  mb-0" id="tablaAsistencia">
                            <thead class="table-light sticky-top top-0 z-index-10 ">
                                <tr>
                                    <th data-sort="nombre" scope="col">Nro. </th>
                                    <th data-sort="nombre" scope="col">Estudiante</th>
                                    <th data-sort="celular" scope="col">Fecha Inicio/Fin</th>

                                </tr>
                            </thead>
                            <tbody class="small" id="tbodyEstudiantesAsistencia">

                            </tbody>
                            <tr>
                                <td colspan="100%" class="text-center py-4" id="loadingPersonal">
                                </td>
                            </tr>
                        </table>


                    </div>

                </div>



                <!--end add modal-->


            </div>

        </div>
        <!--end card-->
    </div>
    <!--end col-->

    <!--end col-->
</div>

<div class="row justify-content-center mt-5">
    <div class="col-sm-4 shadow p-3">
        <h5 class="text-center">Escanear codigo QR</h5>
        <div class="row text-center">
            <a id="btn-scan-qr" href="#">
                <img src="https://dab1nmslvvntp.cloudfront.net/wp-content/uploads/2017/07/1499401426qr_icon.svg" class="img-fluid text-center" width="175">
            </a >
                <canvas  id="qr-canvas" class="" autoplay></canvas>

                <video id="video" autoplay></video>
        </div>
        <div class="row mx-5 my-3">
            <button class="btn btn-success btn-sm rounded-3 mb-2"  id="encender">Encender camara</button>
            <button class="btn btn-danger btn-sm rounded-3" onclick="cerrarCamara()">Detener camara</button>
        </div>
    </div>
</div>

<div id="reader" width="600px"></div>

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

{{-- <script src="{{ url('/admin/js/asistencia/indexMarcadoAsistencia.js') }}"></script> --}}

<!-- Sweet Alerts js -->
@endsection
