console.log('Contratos Diplomados JS loaded');
$(document).ready(function() {

    let ourFak = $("#formContrato");
    console.log('Elemento ourFak:', ourFak);
    // ocultar sección de expertos al cargar la página
    ourFak.hide();
    let CONSEJOS_CACHE = [];
    // Boton buscar folio
    $('#btn_busca_folio').click(function() {
        var folio = $('#input_busca_folio').val().trim();
        if(folio === '') {
            Swal.fire({
                icon: 'warning',
                title: 'Advertencia',
                text: 'Por favor ingrese un número de folio para buscar.'
            });
            return;
        }
        
        // Aquí puedes agregar el código para realizar la búsqueda del folio
        $.ajax({
            url: '../app/api/reportes/buscar_folio_diplomado_contrato.php',
            method: 'POST',
            data: { folio: folio },
            success: function(response) {
                // Procesar la respuesta y llenar el formulario
                response = JSON.parse(response);
                /* Swal.fire({
                    icon: 'info',
                    title: 'Resultado de la búsqueda',
                    text: response.message || response.data 
                }); */
                // cache de consejos (para render de expertos)
                if (response?.data?.consejos) {
                    CONSEJOS_CACHE = response.data.consejos;
                } else {
                    CONSEJOS_CACHE = [];
                        $('#consejo_asesor').html('<option value="" selected disabled hidden>Seleccione consejo</option>');
                    Swal.fire({
                        icon: 'info',
                        title: 'Información',
                        text: 'No se encontraron consejos.'
                    });
                }
                
                if (response?.data?.expertos) {
                    renderExpertos(response.data.expertos, CONSEJOS_CACHE, "#contenedorExpertos");
                } else {
                    $("#contenedorExpertos").html("");
                    Swal.fire({ icon:'info', title:'Información', text:'No se encontraron expertos para este folio.' });
                }

                if (response?.data?.info_contrato_curso) {
                    renderInfoCursoContrato(response.data);
                } else {
                    $('#num_contrato').val('');
                    $('#folio_grupo').val('');
                    $('#status_contrato').val('');
                    Swal.fire({ icon:'info', title:'Información', text:'No se encontró información de contrato para este folio.' });
                }
                
                renderCurso(response.data);
                ourFak.show();
            },
            error: function() {
                // alert('Error al buscar el folio');
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Ocurrió un error al buscar el folio. Por favor, inténtelo de nuevo.'
                });
            }
        });
    });
    function renderCurso(data) {
        $('#nombre_curso').val(data.nombre || '');
        $('#categoria_curso').val(data.modalidad || '');
        $('#numero_horas').val(data.duracion_horas || '');
        $('#fecha_inicio_curso').val(data.fecha_inicio || '');
        $('#fecha_termino_curso').val(data.fecha_fin || '');
        $('#hora_inicio_curso').val(data.hora_inicio || '');
        $('#hora_fin_curso').val(data.hora_fin || '');
        $('#nombre_cuota').val(data.nombre_cuota || '');
        $('#honorarios_hora').val(data.cuota_hora || '');
        $('#honorarios').val(data.honorario_experto || '');
    }
    function renderInfoCursoContrato(data) {

        $('#num_contrato').val(data.info_contrato_curso.num_contrato || '');
        $('#folio_grupo').val(data.info_contrato_curso.folio_grupo || '');
        $('#status_contrato').val(data.info_contrato_curso.status || '');
    }

    function toTimeHHMM(hms) {
        // "18:00:00" -> "18:00" (input type="time" usa HH:MM)
        if (!hms || typeof hms !== "string") return "";
        return hms.length >= 5 ? hms.slice(0, 5) : hms;
    }

    function renderExpertos(expertosObj, consejosArr, containerSelector) {
        const $container = $(containerSelector);
        const expertosArr = Object.values(expertosObj || {}).slice(0, 5);

        const consejoOptions = (selectedId) => {
            const selId = (selectedId === null || selectedId === undefined || selectedId === '') ? '' : String(selectedId);

            let html = `<option value="" ${selId === '' ? 'selected' : ''}>Seleccione consejo</option>`;

            (consejosArr || []).forEach(c => {
                const cid = String(c.id);
                const selected = (cid === selId) ? 'selected' : '';
                html += `<option value="${cid}" ${selected}>${c.nombre}</option>`;
            });

            return html;
        };

        let html = "";

        expertosArr.forEach((e, i) => {
            const idx = i + 1;
            const nombre = e?.nombre ?? "";
            const categoria = e?.categoria ?? "";
            const ayudante = e?.ayudante ?? "";
            const horaInicio = toTimeHHMM(e?.hora_de_inicio);
            const horaFin = toTimeHHMM(e?.hora_de_fin);
            const horasImpartir = e?.horas_a_impartir ?? "";
            const diasImpartir = e?.dias_a_impartir ?? "";

            // NUEVOS CAMPOS (desde expertos_contrato_curso)
            const estatus = e?.status ?? "nuevo";
            const fechaEnvio = e?.fecha_envio ?? ""; // "YYYY-MM-DD"
            const observ = e?.observaciones ?? "";
            const consejoId = e?.consejo_id ?? "";

            // ids para post
            const userId = e?.user_id ?? e?.id ?? "";

            html += `
            <h5 class="form-section-title">Información del profesor ${idx}</h5>

            <input type="hidden" id="experto_user_id_${idx}" value="${userId}">
            <input type="hidden" id="experto_numero_${idx}" value="${e?.numero ?? idx}">

            <div class="row">
                <div class="col-md-4">
                <div class="form-group">
                    <label>Profesor</label>
                    <input type="text" class="form-control readonly-field" value="${nombre}" readonly>
                </div>
                </div>
                <div class="col-md-4">
                <div class="form-group">
                    <label>Categoría Profesor</label>
                    <input type="text" class="form-control readonly-field" value="${categoria}" readonly>
                </div>
                </div>
                <div class="col-md-4">
                <div class="form-group">
                    <label>Ayudante</label>
                    <input type="text" class="form-control readonly-field" value="${ayudante}" readonly>
                </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                <div class="form-group">
                    <label>Hora de Inicio</label>
                    <input type="time" class="form-control readonly-field" value="${horaInicio}" readonly>
                </div>
                </div>
                <div class="col-md-3">
                <div class="form-group">
                    <label>Hora de Fin</label>
                    <input type="time" class="form-control readonly-field" value="${horaFin}" readonly>
                </div>
                </div>
                <div class="col-md-3">
                <div class="form-group">
                    <label>Horas a impartir</label>
                    <input type="text" class="form-control readonly-field" value="${horasImpartir}" readonly>
                </div>
                </div>
                <div class="col-md-3">
                <div class="form-group">
                    <label>Días a impartir</label>
                    <input type="text" class="form-control readonly-field" value="${diasImpartir}" readonly>
                </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-2">
                <div class="form-group">
                    <label>Porcentaje</label>
                    <select class="form-control" id="experto_porcentaje_${idx}">
                    ${[5,10,15,20,25,30,35,40,45,50,55,60,65,70,75,80,85,90,95,100]
                        .map(p => `<option value="${p}" ${String(e?.porcentaje) === String(p) ? 'selected' : ''}>${p}</option>`)
                        .join('')}
                    </select>
                </div>
                </div>

                <div class="col-md-3">
                <div class="form-group">
                    <label>Estatus</label>
                    <select class="form-control" id="experto_status_${idx}">
                    ${['nuevo','pendiente','enviado','rechazado','aprobado','cancelado']
                        .map(s => `<option value="${s}" ${String(estatus).toLowerCase() === s ? 'selected' : ''}>${s}</option>`)
                        .join('')}
                    </select>
                </div>
                </div>

                <div class="col-md-3">
                <div class="form-group">
                    <label>Fecha de envío</label>
                    <input type="date" class="form-control" id="experto_fecha_envio_${idx}" value="${fechaEnvio}">
                </div>
                </div>

                <div class="col-md-4">
                <div class="form-group">
                    <label>Consejo</label>
                    <select class="form-control" id="experto_consejo_${idx}">
                    ${consejoOptions(consejoId)}
                    </select>
                </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                <div class="form-group">
                    <label>Observaciones</label>
                    <textarea class="form-control" id="experto_observaciones_${idx}" rows="2" placeholder="Ingrese observaciones">${observ}</textarea>
                </div>
                </div>
            </div>
            `;
        });
        

        $container.html(html);
    }
    // Submit: guardar contrato + expertos (expertos_contrato_curso)
    $('#formContrato').submit(function(e) {
    e.preventDefault();

    // 1) Validación básica (required)
    let isValid = true;
    $(this).find('[required]').each(function() {
        const v = $(this).val();
        if (v === '' || v === null || v === undefined) {
        $(this).addClass('is-invalid');
        isValid = false;
        } else {
        $(this).removeClass('is-invalid');
        }
    });

    if (!isValid) {
        Swal.fire({
        icon: 'warning',
        title: 'Faltan datos',
        text: 'Por favor complete todos los campos requeridos.'
        });
        return;
    }

    // 2) Armar payload
    const folio = $('#input_busca_folio').val().trim();

    const payload = {
        folio: folio,
        info_contrato_curso: {
        id: $('#info_contrato_id').val() || null, // si tienes hidden
        status: $('#status_contrato').val() || null
        },
        expertos: []
    };

    for (let idx = 1; idx <= 5; idx++) {
        const userId = $(`#experto_user_id_${idx}`).val();
        if (!userId) continue;

        payload.expertos.push({
        user_id: parseInt(userId, 10),
        numero: parseInt($(`#experto_numero_${idx}`).val() || idx, 10),
        porcentaje: $(`#experto_porcentaje_${idx}`).val() !== '' ? parseFloat($(`#experto_porcentaje_${idx}`).val()) : null,
        status: $(`#experto_status_${idx}`).val() || 'nuevo',
        fecha_envio: $(`#experto_fecha_envio_${idx}`).val() || null,
        consejo_id: $(`#experto_consejo_${idx}`).val() ? parseInt($(`#experto_consejo_${idx}`).val(), 10) : null,
        observaciones: ($(`#experto_observaciones_${idx}`).val() || '').trim() || null
        });
    }

    // 3) Confirmación
    Swal.fire({
        icon: 'question',
        title: 'Guardar cambios',
        text: '¿Deseas guardar la información del contrato y de los expertos?',
        showCancelButton: true,
        confirmButtonText: 'Sí, guardar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (!result.isConfirmed) return;

        // 4) Enviar al endpoint de guardado
        Swal.fire({
        title: 'Guardando...',
        text: 'Por favor espera',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
        });
        console.log('Enviando payload al servidor:', payload);

        $.ajax({
        url: '../app/api/reportes/guarda_folio_modulo_contrato.php',
        method: 'POST',
        contentType: 'application/json; charset=utf-8',
        dataType: 'json',
        data: JSON.stringify(payload),
        success: function(resp) {
            Swal.close();

            if (!resp || resp.ok !== true) {
            Swal.fire({
                icon: 'error',
                title: 'No se pudo guardar',
                text: resp?.message || 'Ocurrió un error al guardar.'
            });
            return;
            }

            // 5) Mostrar warnings (si hubo)
            const warnings = Array.isArray(resp.warnings) ? resp.warnings.filter(Boolean) : [];
            if (warnings.length > 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Guardado con avisos',
                html: `<div style="text-align:left;">${warnings.map(w => `• ${w}`).join('<br>')}</div>`
            });
            } else {
            Swal.fire({
                icon: 'success',
                title: 'Guardado',
                text: resp.message || 'Guardado correctamente.'
            });
            }

            // 6) Refrescar datos: volver a consultar el folio para re-render
            // (esto garantiza que se vean IDs/valores normalizados desde BD)
            $('#btn_busca_folio').click();
        },
        error: function(xhr) {
            Swal.close();

            let msg = 'Error de red o servidor.';
            try {
            // si el backend devuelve json aunque sea error
            const r = JSON.parse(xhr.responseText);
            if (r?.message) msg = r.message;
            if (r?.error) msg += ' - ' + r.error;
            } catch (_) {}

            Swal.fire({
            icon: 'error',
            title: 'Error',
            text: msg
            });
        }
        });
    });
    });

    // Validar formulario antes de enviar
    /* $('#formContrato').submit(function(e) {
        e.preventDefault();
        alert('Validando formulario...');
        // 1) Validación básica (tu misma lógica)
        let isValid = true;
        $(this).find('[required]').each(function() {
            if ($(this).val() === '' || $(this).val() === null) {
                $(this).addClass('is-invalid');
            isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (!isValid) {
            Swal.fire({ icon: 'warning', title: 'Faltan datos', text: 'Por favor complete todos los campos requeridos' });
            return;
        }

        // 2) Payload base: InfoContratoCurso
        const folio = $('#input_busca_folio').val().trim();

        const payload = {
            folio: folio,
            info_contrato_curso: {
                id: $('#info_contrato_id').val() || null, // (opcional) si guardas el id en hidden
                num_contrato: $('#num_contrato').val() || null,
                folio_grupo: $('#folio_grupo').val() || null,
                status: $('#status_contrato').val() || null
            },
            expertos: []
        };

        // 3) Recolectar expertos renderizados (1..5)
        for (let idx = 1; idx <= 5; idx++) {
            const userId = $(`#experto_user_id_${idx}`).val();
            if (!userId) continue; // no existe ese experto

            const porcentaje = $(`#experto_porcentaje_${idx}`).val();
            const status = $(`#experto_status_${idx}`).val();
            const fechaEnvio = $(`#experto_fecha_envio_${idx}`).val();
            const consejoId = $(`#experto_consejo_${idx}`).val();
            const observaciones = $(`#experto_observaciones_${idx}`).val();

            payload.expertos.push({
            user_id: parseInt(userId, 10),
            numero: parseInt($(`#experto_numero_${idx}`).val() || idx, 10),
            porcentaje: porcentaje !== null && porcentaje !== '' ? parseFloat(porcentaje) : null,
            status: status || 'nuevo',
            fecha_envio: fechaEnvio || null,
            consejo_id: consejoId ? parseInt(consejoId, 10) : null,
            observaciones: observaciones ? observaciones.trim() : null
            });
        }

        // 4) Debug (por ahora no enviamos)
        console.log('PAYLOAD CONTRATO', payload);

        Swal.fire({
            icon: 'success',
            title: 'Datos listos',
            text: 'Ya recolecté los datos. Revisa la consola (F12) para ver el payload.'
        });

        // Luego aquí metemos el $.ajax POST al endpoint de guardado
        
    }); */
});
