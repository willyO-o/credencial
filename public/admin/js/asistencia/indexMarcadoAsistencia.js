$(function () {
    "use strict";





    let dataScroll = {
        'page': 1,
        'size': 15,
        'search': '',
        '_token': crfToken,
    }


    let scrollGrupoEntrenamiento = $('#tbodyListaAsistencia').scrollPagination({
        'url': baseUrl + '/admin/asistencia-estudiante-listar', // the url you are fetching the results
        'method': 'post',
        'data': getDataFilter(),
        'dataTemplateCallback': rowHtml,
        'elementCountSelector': '#contadorListaAsistencia',
        'elementCountTemplate': '<span  class=""> Listando <b> {count}  </b>elementos de <b> {total} </b> encontrados </span>',
        'loading': '#loadingAsistencia',
        'scroller': "#containerListaAsistencia",
        'loadingText': `<div  class=" text-center"><span class="loaderHttp"></span><span class="text-muted">Cargando...</span></div>`,
        'loadingNomoreText': '<h6 class="text-danger">No se encontraron más Resultados</h6>',

    });


    $("#filtroSucursal,#filtroCategoria")
        .on("change", function (e) {
            e.preventDefault();

            scrollGrupoEntrenamiento.resetScrollPagination(getDataFilter());

        })


    let timer = null;
    $("#inputBuscarGrupo")
        .on("input", function () {

            clearTimeout(timer);

            timer = setTimeout(() => {

                scrollGrupoEntrenamiento.resetScrollPagination(getDataFilter());

            }, 500);

        });

    function getDataFilter() {


        dataScroll.id_categoria = $("#filtroCategoria").val();
        dataScroll.id_sucursal = $("#filtroSucursal").val();

        dataScroll.search = $("#inputBuscarGrupo").val();

        return dataScroll;
    }









    function rowHtml(item, opacity = 0) {


        let html =/*html*/ `<tr data-id="${item.id_asistencia}" style='opacity:${opacity};-moz-opacity: ${opacity};filter: alpha(opacity=${opacity});'>

            <td class="nombre_grupo">
                ${item.numero}
            </td>
            <td class="nombre_sucursal">
                ${item.nombre || ""}  ${item.paterno || ""}  ${item.materno || ""}
            </td>
            <td class="descripcion_grupo">
                ${fomatDate(item.fecha_asistencia || "")}
            </td>
            <td class="dia">
                ${item.observacion || "-"}
            </td>
            <td class="fecha_creacion">
                ${fomatDate(item.ingreso || "", "fh")}
            </td>
            <td class="fecha_fin">
                ${fomatDate(item.salida || "", "fh")}
            </td>

            <td class="hora">
                ${item.nombre_grupo || ""}
            </td>

            <td class="dia_extra">
                ${item.nombre_sucursal || ""}
            </td>

            <td>
                <ul class="list-inline hstack gap-2 mb-0">

                    <li class="list-inline-item edit" >
                        <a href="javascript:void(0);" class="text-muted hover-warning d-inline-block edit-item-btn" tooltip="tooltip" data-bs-placement="top" title="Editar Sucursal">
                            <i class="ri-pencil-line fs-16"></i>
                        </a>
                    </li>
                    <li class="list-inline-item edit" >
                        <a href="javascript:void(0);" class="text-muted hover-danger d-inline-block remove-item-btn" tooltip="tooltip" data-bs-placement="top" title="Eliminar Sucursal">
                            <i class="ri-delete-bin-2-line fs-16"></i>
                        </a>
                    </li>

                </ul>
            </td>
        </tr>`;


        return html;

    }







    function onScanSuccess(decodedText, decodedResult) {
        // handle the scanned code as you like, for example:
        // console.log(`Code matched = ${decodedText}`, decodedResult);

        const codigo = decodedText;

        html5QrcodeScanner.pause();
        solicitarMarcadoEstudiante(codigo)

    }

    function onScanFailure(error) {
        // handle scan failure, usually better to ignore and keep scanning.
        // for example:
        // console.warn(`Code scan error = ${error}`);
    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        {
            fps: 10,
            qrbox: {
                width: 250,
                height: 250
            },
            rememberLastUsedCamera: true,
            // suportedScanningFormats: ["QR_CODE"],
            // suportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA],
        },
          /* verbose= */ false
    );

    html5QrcodeScanner.render(onScanSuccess, onScanFailure);



    function solicitarMarcadoEstudiante(codigo) {

        $.post(baseUrl + '/admin/asistencia-estudiante', { codigo: codigo, _token: crfToken })
            .done(function (res) {
                if (res.success) {

                    let nombre = res.data.inscripcion.nombre + " " + res.data.inscripcion.paterno + " " + res.data.inscripcion.materno;
                    let nroInscripcion = res.data.inscripcion.numero;

                    let estado = res.data.asistencia ? (res.data.asistencia.salida ? false : "La Salida") : "El Ingreso";

                    let idAsistencia = res.data.asistencia ? res.data.asistencia.id_asistencia : null;

                    const idInscripcion = res.data.inscripcion.id_inscripcion;

                    if (estado) {

                        Swal.fire({
                            title: `¿Desea Registrar <b class="text-${estado == "El Ingreso" ? "success" : "danger"} " > ${estado}  </b>   del estudiante?:`,
                            html: `<p>Nombre: <b>${nombre}  </b> </p> <p>Nro Inscripción: <b>${nroInscripcion} </b> </p>`,
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Si, registrar',
                            cancelButtonText: 'No, cancelar'
                        }).then((result) => {
                            if (result.isConfirmed) {

                                $.post(baseUrl + '/admin/asistencia-estudiante-registrar', { idInscripcion: idInscripcion, idAsistencia: idAsistencia, _token: crfToken })
                                    .done(function (res) {
                                        if (res.success) {
                                            Swal.fire({
                                                icon: 'success',
                                                title: ` <p class="text-${estado == "El Ingreso" ? "success" : "danger"} ">Se registró  ${estado} del estudiante: </p>  `,
                                                html: `<p>Nombre: <b>${nombre}  </b> </p> <p>Nro Inscripción: <b>${nroInscripcion} </b> </p> `,
                                                confirmButtonColor: '#3085d6',
                                                confirmButtonText: 'Aceptar'
                                            })

                                            scrollGrupoEntrenamiento.resetScrollPagination(getDataFilter());

                                        }
                                    })
                                    .fail(function (jqXHR) {
                                        processError(jqXHR);
                                    })
                                    .always(function () {
                                        html5QrcodeScanner.resume();
                                    })

                            }
                            html5QrcodeScanner.resume();
                        })
                        return;
                    }

                    Swal.fire({
                        icon: 'warning',
                        title: `El estudiante:`,
                        html: `<p>Nombre: <b>${nombre}  </b> </p> <p>Nro Inscripcion: <b>${nroInscripcion} </b> </p> <p class="text-danger">Ya tiene registrado la asistencia del dia de hoy</p>`,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Aceptar'
                    }).then((result) => {
                        html5QrcodeScanner.resume();
                    })

                }
            })
            .fail(function (jqXHR) {
                processError(jqXHR);
            })


    }







})


