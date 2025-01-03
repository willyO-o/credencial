@section('content')
    <!-- Privacy Policy-->

    @php

    @endphp

    <section class="section section-md bg-default">
        <div class="container">

            <div class="row">

                <div class="col-md-6 col-xl-3">

                    <div class="block-voting">
                        <div class="group-md">
                            <!-- Player Voting Item-->
                            <div class="player-voting-item">
                                <div class="player-voting-item-figure"><img
                                        src="{{ url('storage/'.$inscripcion->foto) }}" alt="Foto no  encontrada" width="160"
                                        height="152">
                                    <div class="player-number">
                                        <p>
                                            <span class="material-icons-star"></span>
                                        </p>
                                    </div>
                                </div>
                                <div class="player-voting-item-title">
                                    <p>
                                        {{ $inscripcion->nombre }} {{ $inscripcion->paterno }} {{ $inscripcion->materno }}
                                    </p>
                                </div>
                                <div class="player-voting-item-progress">
                                    <!-- Linear progress bar-->
                                    <article class="progress-linear progress-bar-modern progress-bar-modern-red animated">
                                        <div class="progress-header">
                                            <p>
                                                Edad:
                                                <b> {{ calcEdad($inscripcion->fecha_nacimiento) }} Años</b>
                                            </p>
                                        </div>
                                        <div class="progress-header">
                                            <p>
                                                Género:
                                                <b> {{ $inscripcion->genero }}</b>
                                            </p>
                                        </div>
                                        <div class="progress-header">
                                            <p>
                                                Estado:
                                                <b class="text-primary"> {{ $inscripcion->estado_inscripcion }}</b>
                                            </p>
                                        </div>

                                    </article>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-9">
                    <div class="player-info-corporate player-info-other-team">
                        <div class="player-info-main">
                            <h4 class="player-info-title">Inscripción</h4>
                            <p class="player-info-subtitle"> N° : {{ $inscripcion->numero }} </p>
                            <hr>
                            <div class="player-info-table">
                                <div class="table-custom-wrap">
                                    <table class="table-custom">
                                        <tbody>
                                            <tr>
                                                <th colspan="2">Sucursal</th>
                                                <th colspan="2">{{ $inscripcion->nombre_sucursal }}</th>

                                            </tr>
                                            <tr>
                                                <th colspan="2">Categoría</th>
                                                <th colspan="2">
                                                    {{ $inscripcion->nombre_categoria }}
                                                </th>
                                            </tr>
                                            <tr>
                                                <th colspan="2">Fecha de Inscripción</th>
                                                <th colspan="2">
                                                    {{ fechaMesLiteral($inscripcion->fecha_registro) }}
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Fecha Inicio</th>
                                                <th>
                                                    {{ fechaMesLiteral($inscripcion->fecha_inicio) }}
                                                </th>
                                                <th>Fecha Finalización</th>
                                                <th>
                                                    {{ fechaMesLiteral($inscripcion->fecha_fin) }}
                                                </th>
                                            </tr>
                                            <tr>
                                                <th colspan="2">Tipo de Inscripción</th>
                                                <th colspan="2">
                                                    {{ $inscripcion->tipo_inscripcion }}
                                                </th>
                                            </tr>
                                            <tr>
                                                <th colspan="2">Turno</th>
                                                <th colspan="2">
                                                    {{ $inscripcion->turno }}
                                                </th>
                                            </tr>
                                            <tr>
                                                <th colspan="2"> Dias de Entrenamiento</th>
                                                <th colspan="2">
                                                    {{ $inscripcion->dia }}
                                                </th>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="player-info-main">
                            <h4 class="player-info-title">Datos del Apoderado</h4>
                            <p class="player-info-subtitle">Referencia </p>
                            <hr>
                            <div class="player-info-table">
                                <div class="table-custom-wrap">
                                    <table class="table-custom">
                                        <tbody>
                                            <tr>
                                                <th>Nombre:</th>
                                                <th>{{ $inscripcion->apoderado ?? '-' }}</th>
                                            </tr>
                                            <tr>
                                                <th>Celular</th>
                                                <th>
                                                    {{ $inscripcion->celular ?? '-' }}
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Correo</th>
                                                <th>
                                                    {{ $inscripcion->correo ?? '-' }}
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Dirección</th>
                                                <th>
                                                    {{ $inscripcion->direccion }}
                                                </th>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <hr>
                            <dl class="list-terms">
                                <dt class="heading-6">Observaciones</dt>
                                <dd>
                                    {{ $inscripcion->observacion ?? 'Sin observaciones' }}
                                </dd>

                            </dl>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>



    <section class="section section-md bg-default">
        <div class="container">

            <div class="tabs-custom tabs-horizontal tabs-corporate product-single-additional">
                <!-- Nav tabs-->
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item" role="tab" aria-selected="false" tabindex="-1">
                        <a class="nav-link py-3 show active" href="#tabs-pagos" data-bs-toggle="tab" aria-selected="true"
                            role="tab">
                            Resumen de Pagos
                        </a>
                    </li>
                    <li class="nav-item d-none" role="tab" aria-selected="false" tabindex="-1">
                        <a class="nav-link py-3" href="#tabs-asistencia" data-bs-toggle="tab" aria-selected="false" role="tab"
                            tabindex="-1">
                            Control de Asistencia
                        </a>
                    </li>
                    <li class="nav-item d-none" role="tab" aria-selected="false" tabindex="-1">
                        <a class="nav-link py-3" href="#tabs-valoracion" data-bs-toggle="tab" aria-selected="false" role="tab"
                            tabindex="-1">
                            Valoración Física
                        </a>
                    </li>
                </ul>
                <!-- Tab panes-->
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="tabs-pagos" role="tabpanel">

                        <div class="table-responsive " style="height: 400px">
                            <table class="table  table-sm">
                                <thead class="sticky-top  table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Mes</th>
                                        <th>Gestión</th>
                                        <th>Monto (Bs.)</th>
                                        <th>Saldo (Bs.)</th>
                                        <th>Total (Bs.)</th>
                                        <th>Fecha de Pago</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pagos as $pago)
                                        <tr>
                                            <td> {{ $loop->iteration }} </td>
                                            <td>{{ $pago->mes }}</td>
                                            <td>{{ $pago->gestion }}</td>
                                            <td>{{ formatoMoneda($pago->monto) }}</td>
                                            <td>{{ formatoMoneda($pago->saldo) }}</td>
                                            <td>{{ formatoMoneda($pago->monto + $pago->saldo) }}</td>
                                            <td>{{ fechaMesLiteral($pago->fecha_pago) }}</td>
                                        </tr>
                                    @endforeach

                                    @if (count($pagos) == 0)
                                        <tr>
                                            <td colspan="100%" class="text-center text-danger p-5">No se encontraron registros</td>
                                        </tr>
                                    @endif

                                </tbody>
                            </table>
                        </div>

                    </div>
                    <div class="tab-pane fade" id="tabs-asistencia" role="tabpanel">
                        <!-- Product comment-->
                        <div class="product-comment">
                            <div class="product-comment-aside"><img class="img-circle" src="images/shop/thumb-1.jpg"
                                    width="66" height="66" alt=""></div>
                            <div class="product-comment-main">
                                <div class="product-comment-main-header">
                                    <div class="product-comment-title heading-5"><span>Emma peterson</span></div>
                                    <div class="product-comment-time"><span>2 days ago</span></div>
                                    <ul class="product-comment-rating">
                                        <li><span class="material-icons-star"></span></li>
                                        <li><span class="material-icons-star"></span></li>
                                        <li><span class="material-icons-star"></span></li>
                                        <li><span class="material-icons-star"></span></li>
                                        <li><span class="material-icons-star_half"></span></li>
                                    </ul>
                                </div>
                                <div class="product-comment-main-footer">
                                    <p>The product you delivered me has surpassed all my expectations. The item is one of
                                        the best,
                                        all-purpose items ever crafted. I love everything about my purchase. I have had a
                                        lot of
                                        such kind of items in my life, so it’s easy for me to compare and write this
                                        positive
                                        feedback. Reliable, secure, quirky, easy to clean in and out. My kinda stuff. I
                                        purchased
                                        it, used privately, nothing's gone wrong with it, it’s pretty easy to service
                                        yourself.</p>
                                </div>
                            </div>
                        </div>
                        <!-- Product comment-->
                        <div class="product-comment">
                            <div class="product-comment-aside"><img class="img-circle" src="images/shop/thumb-2.jpg"
                                    width="66" height="66" alt=""></div>
                            <div class="product-comment-main">
                                <div class="product-comment-main-header">
                                    <div class="product-comment-title heading-5"><span>Erika wood</span></div>
                                    <div class="product-comment-time"><span>2 days ago</span></div>
                                    <ul class="product-comment-rating">
                                        <li><span class="material-icons-star"></span></li>
                                        <li><span class="material-icons-star"></span></li>
                                        <li><span class="material-icons-star"></span></li>
                                        <li><span class="material-icons-star"></span></li>
                                        <li><span class="material-icons-star_half"></span></li>
                                    </ul>
                                </div>
                                <div class="product-comment-main-footer">
                                    <p>This saves so much time! Don't know how I managed without it before. First time use
                                        recently,
                                        have now used the item several times - a great way to have instant results. Great
                                        value,
                                        easy to follow instructions. I read the reviews and was pleased to see such positive
                                        reports
                                        of this company. I checked the website, prices looked very good, I could get service
                                        in my
                                        area. The communication is top notch, and the service has been good.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection




@extends('public.layouts.base')


@section('css')
@endsection

@section('breadcrumb')
    <section class="section parallax-container breadcrumbs-wrap" data-parallax-img="images/bg-breadcrumbs-1-1920x726.jpg">
        <div class="parallax-content breadcrumbs-custom context-dark">
            <div class="container">
                <h3 class="breadcrumbs-custom-title">Detalles de Inscripción</h3>
                <ul class="breadcrumbs-custom-path">
                    <li><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li class="active">Detalle inscripción</li>
                </ul>
            </div>
        </div>
    </section>
@endsection

@section('title')
@endsection

@section('js')
@endsection
