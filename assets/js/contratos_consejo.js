$(document).ready(function () {
    console.log('Contratos por consejo - JS sss');
    $("#sedesDrop").hide(); // ocultar dropdown de sedes inicialmente
    //Funcion inicial para ocultar el formulario al cargar la página y traer datos de api para llenar el dropdown de consejos
    function fetchConsejos() {
        $.ajax({
            url: '../app/api/entity/consejos.php',
            method: 'GET',
            success: function (response) {
                response = JSON.parse(response);
                if (response.ok) {
                    CONSEJOS_CACHE = response.data;
                    // Aquí puedes llenar el dropdown de consejos con CONSEJOS_CACHE
                    var options = '<option value="">-- Seleccione un consejo --</option>';
                    CONSEJOS_CACHE.forEach(function (consejo) {
                        options += '<option value="' + consejo.id_consejo + '">' + consejo.nombre + '</option>';
                    });
                    $('#consejoDrop').html(options);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudieron cargar los consejos. Por favor intenta de nuevo más tarde.'
                    });
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudieron cargar los consejos. Por favor intenta de nuevo más tarde.'
                });
            }
        });
    }
    function fetchCentros() {
        $.ajax({
            url: '../app/api/entity/centros.php',
            method: 'GET',
            success: function (response) {
                response = JSON.parse(response);
                if (response.ok) {
                    CENTROS_CACHE = response.data;
                    // Aquí puedes llenar el dropdown de consejos con CENTROS_CACHE
                    var options = '<option value="">-- Todos --</option>';
                    CENTROS_CACHE.forEach(function (centro) {
                        console.log('Centro:', centro); 
                        options += '<option value="' + centro.id_sede + '">' + centro.nombre + '</option>';
                    });
                    $('#sedesDrop').html(options);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudieron cargar las sede. Por favor intenta de nuevo más tarde.'
                    });
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudieron cargar las sedes. Por favor intenta de nuevo más tarde.'
                });
            }
        });
    }

    fetchConsejos();
    fetchCentros();


    function renderExpertosUI(expertosObj, consejosArr, containerSelector) {
        const $c = $(containerSelector);
        const expertosArr = Object.values(expertosObj || {});

        let html = '';

        expertosArr.forEach((e, idx0) => {
            const idx = idx0 + 1;

            /* const ecc = e.ecc || {};
            const nombre = e.nombre || '';
            const categoria = e.categoria || '';
            const sede = e.sede || '';
            const idx = idx0 + 1; */
            if (!e.sede) {
                console.warn(`Experto sin sede (ID usuario: ${e.id_usuario || 'desconocido'}, Nombre: ${e.nombre || 'desconocido'})`, e);
                e.sede = { id: '0', nombre: 'Desconocida' };
            }

            const nombre = e.nombre || e.nombre_experto || '';
            const categoria = e.categoria || '';
            const sede = e.sede.nombre || '';
            const idSede = e.sede.id || e.sede_id || '';
            const nombreCurso = e.nombre_curso || '';
            const tipoCurso = e.tipo || e.tipo_curso || '';
            const pagoProporcional = e.pago_proporcional ?? e.porcentaje ?? ''; // lo que estés usando
            const horas = (e.horas ?? '').toString();
            const periodo = e.periodo || '';
            const programa = e.programa || '';
            const horario = e.horario || '';
            const honorariosRaw = (e.honorarios ?? '').toString();
            const honorariosNumeric = parseFloat(honorariosRaw.replace(/[^0-9.-]/g, ''));
            const honorarios = Number.isFinite(honorariosNumeric) ? `$${honorariosNumeric.toFixed(2)}` : honorariosRaw;
            const observaciones = e.observaciones || '';
            const numeroContrato = e.numero_contrato || '';
            console.log(`Renderizando experto sede ${sede} (ID ${idSede}) - ${nombre} - ${categoria} - Curso: ${nombreCurso}`);

            html += `
                <div class="experto-card" data-idx="${idx}" data-sede-id="${escapeHtml(idSede)}" style="margin-bottom: 10px;">
                    <h5 class="form-section-title">Información del profesor ${idx}</h5>

                    <input type="hidden" id="experto_user_id_${idx}" value="${escapeHtml(e.id_usuario || '')}">
                    <input type="hidden" id="experto_folio_grupo_${idx}" value="${escapeHtml((e.info_contrato_curso && e.info_contrato_curso.folio_grupo) || '')}">
                    <input type="hidden" id="experto_clave_${idx}" value="${escapeHtml(e.clave || '')}">
                    <input type="hidden" id="experto_clave_arranque_${idx}" value="${escapeHtml(e.clave_arranque || '')}">
                    <input type="hidden" id="experto_curp_${idx}" value="${escapeHtml(e.curp || '')}">
                    <input type="hidden" id="experto_numero_contrato_${idx}" value="${escapeHtml(numeroContrato || '')}">
                    <input type="hidden" id="experto_honorarios_${idx}" value="${escapeHtml(honorariosRaw)}">
                    <input type="hidden" id="experto_txth_${idx}" value="${escapeHtml(e.datos_honorarios.aditional_text || '')}">
                    <input type="hidden" id="experto_sede_id_${idx}" value="${escapeHtml(idSede)}">

                    <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                        <label>Instructor</label>
                        <input id="experto_instructor_${idx}" type="text" class="form-control readonly-field" value="${escapeHtml(nombre)}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                        <label>Categoría</label>
                        <input id="experto_categoria_${idx}" type="text" class="form-control readonly-field" value="${escapeHtml(categoria)}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                        <label>Sede</label>
                        <input id="experto_sede_${idx}" type="text" class="form-control readonly-field" value="${escapeHtml(sede)}" readonly>
                        </div>
                    </div>
                    </div>

                    <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                        <label>Nombre del curso</label>
                        <input id="experto_nombre_curso_${idx}" type="text" class="form-control readonly-field" value="${escapeHtml(nombreCurso)}" readonly>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                        <label>Tipo Curso</label>
                        <input id="experto_tipo_curso_${idx}" type="text" class="form-control readonly-field" value="${escapeHtml(tipoCurso)}" readonly>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                        <label>Pago proporcional</label>
                        <input id="experto_pago_proporcional_${idx}" type="text" class="form-control readonly-field" value="${escapeHtml(pagoProporcional)}" readonly>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                        <label>Horas</label>
                        <input id="experto_horas_${idx}" type="text" class="form-control readonly-field" value="${escapeHtml(horas)}" readonly>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                        <label>Periodo</label>
                        <input id="experto_periodo_${idx}" type="text" class="form-control readonly-field" value="${escapeHtml(periodo)}" readonly>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                        <label>Programa</label>
                        <input id="experto_programa_${idx}" type="text" class="form-control readonly-field" value="${escapeHtml(programa)}" readonly>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                        <label>Horario</label>
                        <input id="experto_horario_${idx}" type="text" class="form-control readonly-field" value="${escapeHtml(horario)}" readonly>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                        <label>Honorarios</label>
                        <input id="experto_honorarios_visual_${idx}" type="text" class="form-control readonly-field" value="${escapeHtml(honorarios)}" readonly>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                        <label>Número de contrato</label>
                        <input id="experto_numero_contrato_${idx}" type="text" class="form-control readonly-field" value="${escapeHtml(numeroContrato)}" readonly>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                        <label>Observaciones</label>
                        <input id="experto_observaciones_${idx}" type="text" class="form-control" value="${escapeHtml(observaciones)}">
                        </div>
                    </div>
                    
                    

                    <div class="col-md-2">
                        <div class="form-group">
                        <label>Ocultar</label>
                        <select class="form-control" id="experto_ocultar_${idx}">
                            <option value="0" selected>No</option>
                            <option value="1">Sí</option>
                        </select>
                        </div>
                    </div>
                    </div>
                </div>
                `;
        });

        $c.html(html);
    }

    $(document).on('change', '#sedesDrop', function () {
     const idSede = $(this).val();
    const nombreSede = $(this).find('option:selected').text();
    
    let mensaje = '';
    let icono = 'success';

    // Condicional para personalizar el mensaje
    if (idSede === "" || idSede === null) {
        mensaje = 'Mostrando todos los expertos';
    } else {
        mensaje = 'Sede: ' + nombreSede;
    }

    // Configuración del aviso rápido (Toast)
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true
    });

    Toast.fire({
        icon: icono,
        title: mensaje
    });

    // Lógica original de filtrado
    filtrarExpertosPorSede();
});

    function filtrarExpertosPorSede() {
        const sedeSeleccionada = String($('#sedesDrop').val() || '').trim();

        $('.experto-card').each(function () {
            const $card = $(this);
            const sedeExperto = String($card.attr('data-sede-id') || '').trim();

            const mostrar = (sedeSeleccionada === '' || sedeExperto === sedeSeleccionada);
            $card.toggle(mostrar);

        });
    }

    // Helper para evitar romper HTML (mínimo)
    function escapeHtml(str) {
        return String(str ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function getExpertosSeleccionadosParaPdf() {
        const expertos = [];

        $('.experto-card').each(function () {
            const $card = $(this);
            const idx = $(this).data('idx');

            // ignorar los que están ocultos por filtro de sede
            if (!$card.is(':visible')) return;

            const ocultar = $(`#experto_ocultar_${idx}`).val(); // "0" o "1"
            if (String(ocultar) !== "0") return; // solo los visibles

            const userId = $(`#experto_user_id_${idx}`).val();

            expertos.push({
                idx: parseInt(idx, 10),
                user_id: userId ? parseInt(userId, 10) : null,

                instructor: $(`#experto_instructor_${idx}`).val() || '',
                categoria: $(`#experto_categoria_${idx}`).val() || '',
                sede: $(`#experto_sede_${idx}`).val() || '',

                nombre_curso: $(`#experto_nombre_curso_${idx}`).val() || '',
                tipo_curso: $(`#experto_tipo_curso_${idx}`).val() || '',
                pago_proporcional: $(`#experto_pago_proporcional_${idx}`).val() || '',
                horas: $(`#experto_horas_${idx}`).val() || '',
                periodo: $(`#experto_periodo_${idx}`).val() || '',
                programa: $(`#experto_programa_${idx}`).val() || '',
                horario: $(`#experto_horario_${idx}`).val() || '',
                honorarios: $(`#experto_honorarios_${idx}`).val() || '',

                observaciones: ($(`#experto_observaciones_${idx}`).val() || '').trim() || null,
                folio_grupo: $(`#experto_folio_grupo_${idx}`).val() || null,
                clave: $(`#experto_clave_${idx}`).val() || null,
                clave_arranque: $(`#experto_clave_arranque_${idx}`).val() || null,
                curp: $(`#experto_curp_${idx}`).val() || null,
                numero_contrato: $(`#experto_numero_contrato_${idx}`).val() || null,
                ocultar: 0,
                aditional_text_honorarios: $(`#experto_txth_${idx}`).val() || null,
                numeroContrato: $(`#experto_numero_contrato_${idx}`).val() || null,
            });
        });

        return expertos;
    }



    $('#buscarExpertos').click(function (e) {
        console.log('Buscar expertos por consejo');
        e.preventDefault();
        //traer expertos según el consejo seleccionado
        var consejoId = $('#consejoDrop').val();
        var sedeId = $('#sedesDrop').val() || '';
        if (!consejoId) {
            Swal.fire({
                icon: 'warning',
                title: 'Consejo no seleccionado',
                text: 'Por favor selecciona un consejo para buscar expertos.'
            });
            return;
        }
        // Aquí puedes agregar el código para realizar la búsqueda de expertos por consejoId
        $.ajax({
            url: '../app/api/reportes/buscar_expertos_consejo.php',
            method: 'POST',
            data: {
                consejo_id: consejoId,
                sede_id: sedeId
            },
            success: function (response) {
                response = JSON.parse(response);
                if (response.ok) {
                    // Aquí puedes procesar la lista de expertos y mostrarlos en el formulario
                    console.log(response.data); // Lista de expertos

                    renderExpertosUI(response.data, CONSEJOS_CACHE, "#contenedorExpertos");
                    $('#sedesDrop').show();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudieron cargar los expertos. Por favor intenta de nuevo más tarde.'
                    });
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Ocurrió un error al buscar expertos. Por favor intenta de nuevo más tarde.'
                });
            }
        });
    });

    // Validar formulario antes de enviar
    $('#formContrato').submit(function (e) {
        e.preventDefault();

        const expertos = getExpertosSeleccionadosParaPdf();

        if (expertos.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Sin expertos para imprimir',
                text: 'Deja al menos un experto con "Ocultar = No".'
            });
            return;
        }

        const payload = {
            consejo_id: $('#consejoDrop').val() || null,
            consejo_nombre: $('#consejoDrop option:selected').text() || null,
            expertos: expertos,
            generado_en: new Date().toISOString()
        };

        $('#pdf_payload').val(JSON.stringify(payload));
        console.log('Payload para PDF:', payload);  // <- Descomentar para debug 
        $('#formPdf')[0].submit();
    });
});