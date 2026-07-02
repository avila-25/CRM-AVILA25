// Sccript para cargar datos de los temarios cursos/modulos en tablas dependiendo de su estado Borrador, Revisión, Validado
// Carga los datos en los formularios para su edición cursos/módulos
$(document).ready(function () {

    fetchRevisores();
    fetchRevisoresM();
    let cursoData = null;
    
    function obtenerDatosCurso(callback) {
        if (cursoData) {
            callback(cursoData);
            return;
        }
        $.ajax({
            url: '../class/fetch_curso.php',
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                if (data.estado === 'success') {
                    cursoData = data;
                    callback(data);
                } else {
                    alert('Error al cargar los datos:' + data.mensaje);
                }
            },
            error: function (xhr, status, error) {
                console.log('Error: ' + error);
            }
        });
    }

    //Events listeners para los divs Validar temarios y Temarios autorizados en inicio.php
    $(document).on('click', 'a[data-table-type]', function (e) {
        e.preventDefault(); // Evita el redireccionamiento
        const tableType = $(this).data('table-type');
        sessionStorage.setItem('tableType', tableType);
        window.location.href = 'validar_temarios.php'

    });

    // Función para obtner los datos de la BD
    function cargarTablas() {
        obtenerDatosCurso(function (data) {
            const estado = sessionStorage.getItem('tableType');
            let temarios;
            // Seleccionar la tabla y los temarios según el estado actual
            switch (estado) {
                case 'borrador':
                    temarios = data.temarios_borrador;
                    populateDataTable('tBorrador', temarios, 'Editar');
                    break;
                case 'revisar':
                    temarios = data.temarios_revisar;
                    populateDataTable('tRevisar', temarios, 'Revisar');
                    break;
                case 'validar':
                    temarios = data.temarios_validar;
                    populateDataTable('tValidar', temarios, 'Ver');
                    break;
                default:
                    console.error('Estado desconocido:', estado);
            }
        });

    }

    function populateDataTable(tableId, temarios, buttonText) {
        const $table = $('#' + tableId);
        const tableBody = $table.find('tbody');
        tableBody.empty();
    
        temarios.forEach(function (temario) {
            const tipoDisplay = temario.tipo === 'curso' ? 'Curso' :
                                temario.tipo === 'modulo' ? 'Módulo' :
                                temario.tipo;
    
            const row = `
                <tr>
                <td>${tipoDisplay}</td>
                <td>${temario.nombre}</td>
                <td>${temario.area}</td>
                <td>${temario.fecha_emision}</td>
                <td>
                    <button class="btn btn-primary btn-sm edit-btn" data-id="${temario.id}" data-tipo="${temario.tipo}">
                    ${buttonText}
                    </button>
                </td>
                </tr>`;
            tableBody.append(row);
        });

        // Only initialize DataTable for 'tValidar'
        if (tableId === 'tValidar') {
            if ($.fn.DataTable) {
                $table.DataTable({
                    language: {
                        "sProcessing":     "Procesando...",
                        "sLengthMenu":     "Mostrar _MENU_ registros por página",
                        "sZeroRecords":    "No se encontraron resultados",
                        "sEmptyTable":     "Ningún dato disponible en esta tabla",
                        "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                        "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
                        "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
                        "sInfoPostFix":    "",
                        "sSearch":         "Buscar:",
                        "sUrl":            "",
                        "sInfoThousands":  ",",
                        "sLoadingRecords": "Cargando...",
                        "oPaginate": {
                            "sFirst":    "Primero",
                            "sLast":     "Último",
                            "sNext":     "Siguiente",
                            "sPrevious": "Anterior"
                        },
                        "oAria": {
                            "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                            "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                        }
                    },
                    // Configuraciones opcionales
                    pageLength: 10,
                    responsive: true,
                    columnDefs: [
                        { width: '10%', targets: 0 },  // Tipo
                        { width: '40%', targets: 1 },  // Nombre
                        { width: '15%', targets: 2 },  // Área
                        { width: '10%', targets: 3 },  // Fecha de emisión
                        { width: '7%', targets: 4 }   // Acción
                    ],
                    order: []
                });
            } else {
                console.error('Librería DataTables no cargada.');
            }
        }
    }

    // Editar/ Revisar botón y redirecciónamiento 
    $('#tBorrador, #tRevisar, #tValidar').on('click', '.edit-btn', function () {
        var id = $(this).data('id');
        var tipo = $(this).data('tipo');

        //Guardar los datos en sessionStorage
        sessionStorage.setItem('temarioId', id);
        sessionStorage.setItem('temarioTipo', tipo);

        //enviar datos con fetch
        fetch('../class/fetch_curso.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id, tipo: tipo })
        })
            .then(response => response.json())
            .then(data => {
                if (data.estado === 'success') {
                    window.location.href = 'editar_temario.php';
                } else {
                    console.log('Error al obtener los datos: ' + data.mensaje);
                }
            })
            .catch(error => console.log('Error: ' + error));
    });

    // Función para cargar la información en el formulario
    function cargarDatosTemario(id, tipo) {
        $.ajax({
            url: '../class/fetch_curso.php',
            type: 'POST',
            data: JSON.stringify({ id: id, tipo: tipo }),
            dataType: 'json',
            success: function (data) {
                if (data.estado === 'success') {
                    if (tipo === 'curso') {
                        populateCursoForm(data.temario);
                        $('#seccion_curso').removeClass('d-none');
                        $('#seccion_modulo').addClass('d-none');
                    } else if (tipo === 'modulo') {
                        populateModuloForm(data.temario);
                        $('#seccion_modulo').removeClass('d-none');
                        $('#seccion_curso').addClass('d-none');
                    }
                } else {
                    console.log('Error al cargar los datos: ' + data.mensaje);
                }
            },
            error: function (xhr, status, error) {
                console.log('Error: ' + error);
            }
        });
    }

    //Función para cargar los formularios con los datos de la BD para edición/ revisión de cursos
    function populateCursoForm(data) {
        $('#revisor_curso').val(data.fk_id_usuario);
        $('#nombre_curso').val(data.nombre);
        $('#area_curso').val(data.fk_id_area_curso);
        $('#clasificacion_curso').val(data.fk_id_clasificacion_curso);
        var fechaEmision = data.fecha_emision.split(' de ');
        var mes = fechaEmision[0];
        var year = fechaEmision[1];
        $('#mes_curso').val(mes);
        $('#year_curso').val(year);
        $('#duracion_curso').val(data.duracion_horas);
        $('#presentacion_curso').val(data.presentacion);
        $('#objetivo_curso').val(data.objetivo);
        $('#perfil_ingreso_curso').val(data.perfil_ingreso);
        $('#habilidades_curso').val(data.habilidades);
        $('#habilidades_especialista_curso').val(data.habilidades_especialista);
        $('#perfil_egreso_curso').val(data.perfil_egreso);
        $('#recursos_tecnicos_esp').val(data.recurso_tecnico_especialista);
        $('#recursos_tecnicos_al').val(data.recurso_tecnico_alumno);
        $('#contenido_curso').summernote('code', data.contenido);
        $('#bibliografia_curso').val(data.bibliografia);
        $('#comentarios_curso').val(data.comentarios);
    }

    //Función para cargar los formularios con los datos de la BD para edición/ revisión de móduios
    function populateModuloForm(data) {
        $('#revisor_modulo').val(data.fk_id_usuario);
        $('#nombre_modulo').val(data.nombre);
        $('#nivel_modulo').val(data.nivel);
        $('#duracion_modulo').val(data.duracion_horas);
        $('#presentacion_modulo').val(data.presentacion);
        $('#objetivo_modulo').val(data.objetivos);
        $('#ingreso_modulo').val(data.perfil_ingreso);
        $('#habilidades_modulo').val(data.habilidades);
        $('#egreso_modulo').val(data.perfil_egreso);
        $('#rtee_modulo').val(data.recurso_tecnico_especialista);
        $('#rta_modulo').val(data.recurso_tecnico_alumno);
        $('#contenido_modulo').summernote('code', data.contenido);
        $('#bibliografia_modulo').val(data.bibliografia);
        $('#comentarios_modulo').val(data.comentarios);
    }

    //Función para mostrar la fecha en el formulario curso
    function inicializarFecha() {
        var yearSelect = document.getElementById('year_curso');
        var currentYear = new Date().getFullYear();
        var startYear = currentYear - 3;
        var endYear = currentYear + 10;

        for (var year = startYear; year <= endYear; year++) {
            var option = document.createElement('option');
            option.value = year;
            option.textContent = year;
            yearSelect.appendChild(option);
        }
    }

    //Función para mostrar el select de área del curso
    function muestraAreaCurso() {
        $.ajax({
            method: "GET",
            url: "../class/busca_areas_curso.php",
            async: false,
            success: function (data) {
                let lista_areas = JSON.parse(data);
                $("#area_curso").html(lista_areas);
            }
        });
    }

    //Función para mostrar la clasificación del curso
    function muestraClasificacionCurso() {
        $.ajax({
            method: "GET",
            url: "../class/busca_clasificacion_curso.php",
            async: false,
            success: function (data) {
                let lista_areas = JSON.parse(data);
                $("#clasificacion_curso").html(lista_areas);
            }
        });
    }

    //Función para validar los datos del curso cuando se está editando
    function validarCurso(nombre_curso, area_curso, clasificacion_curso, mes_curso, year_curso, duracion_curso, presentacion_curso, objetivo_curso, perfil_ingreso_curso, habilidades_especialista, perfil_egreso_curso, recursos_tecnicos_esp, recursos_tecnicos_al, contenido_curso, bibliografia_curso) {
        const campos = [
            { id: "nombre_curso", valor: nombre_curso, mensaje: "Nombre del curso" },
            { id: "area_curso", valor: area_curso, mensaje: "Área temática del curso" },
            { id: "clasificacion_curso", valor: clasificacion_curso, mensaje: "Clasificación del curso" },
            { id: "mes_curso", valor: mes_curso, mensaje: "Mes de emisión del curso" },
            { id: "year_curso", valor: year_curso, mensaje: "Año de emisión del curso" },
            { id: "duracion_curso", valor: duracion_curso, mensaje: "Duración del curso" },
            { id: "presentacion_curso", valor: presentacion_curso, mensaje: "Presentación del curso" },
            { id: "objetivo_curso", valor: objetivo_curso, mensaje: "Objetivo del curso" },
            { id: "perfil_ingreso_curso", valor: perfil_ingreso_curso, mensaje: "Perfil de ingreso del curso" },
            { id: "habilidades_especialista_curso", valor: habilidades_especialista, mensaje: "Habilidades del experto especialista" },
            { id: "perfil_egreso_curso", valor: perfil_egreso_curso, mensaje: "Perfil de egreso del curso" },
            { id: "recursos_tecnicos_esp", valor: recursos_tecnicos_esp, mensaje: "Recursos informáticos del experto especialista" },
            { id: "recursos_tecnicos_al", valor: recursos_tecnicos_al, mensaje: "Recursos informáticos del alumno" },
            { id: "contenido_curso", valor: contenido_curso, mensaje: "Contenido del curso" },
            { id: "bibliografia_curso", valor: bibliografia_curso, mensaje: "Bibliografía del curso" },
        ];

        for (let campo of campos) {
            if (campo.id === "contenido_curso") {
                if (campo.valor === "" || campo.valor === "<pr></br></p>") {
                    $('#contenido_curso').summernote('focus');
                    $('.note-editable').focus();
                    Swal.fire({
                        title: `El campo "${campo.mensaje}" está vacío`,
                        text: `Favor de ingresar los datos`,
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                    return false;
                }
                let tempDiv = $('<div>').html(campo.valor);

                // Separar las líneas considerando <br>, </p>, </li> como delimitadores
                let lines = tempDiv.html().split(/<br\s*\/?>|<\/p>|<\/li>/)
                    .map(line => $('<div>').html(line).text().trim())
                    .filter(line => line);

                // Patrón de numeración: 1. Título, 1.1. Subtítulo, etc.
                let numerationPattern = /^\d+(\.\d+)*\.?\s*[A-Z]/;

                for (let lineNum = 0; lineNum < lines.length; lineNum++) {
                    if (!numerationPattern.test(lines[lineNum])) {
                        $('#contenido_curso').summernote('focus');
                        Swal.fire({
                            title: `Formato incorrecto en el "${campo.mensaje}"`,
                            text: `La línea ${lineNum + 1} no cumple con el formato de numeración (ej: 1. Título, 1.1. Subtítulo, etc.).`,
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                        return false;
                    }
                }

            } else if (!campo.valor || (typeof campo.valor === 'string' && campo.valor.trim() === '')) {
                $(`#${campo.id}`).focus();
                Swal.fire({
                    title: `El campo "${campo.mensaje}" está vacío`,
                    text: `Favor de ingresar los datos`,
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                return false;
            }
        }
        return true;
    }

    // Función para guardar los cambios realizados en el formulario desde el revisor
    function guardarCurso(action = 'guardar') {
        const id = sessionStorage.getItem('temarioId');
        const estado = sessionStorage.getItem('tableType');
        let formData = {
            id: id,
            revisorA: $("#revisor_curso").val(),
            nombreA: $("#nombre_curso").val(),
            areaA: $("#area_curso").val(),
            clasificacionA: $("#clasificacion_curso").val(),
            mesA: $("#mes_curso").val(),
            yearA: $("#year_curso").val(),
            duracionA: $("#duracion_curso").val(),
            presentacionA: $("#presentacion_curso").val(),
            objetivoA: $("#objetivo_curso").val(),
            ingresoA: $("#perfil_ingreso_curso").val(),
            habilidadesA: $("#habilidades_curso").val(),
            habilidadesEspecialistaA: $("#habilidades_especialista_curso").val(),
            egresoA: $("#perfil_egreso_curso").val(),
            rTecnicosEA: $("#recursos_tecnicos_esp").val(),
            rTecnicosAA: $("#recursos_tecnicos_al").val(),
            contenidoA: $('#contenido_curso').summernote('code'),
            bibliografiaA: $("#bibliografia_curso").val(),
            comentariosA: $("#comentarios_curso").val(),
            accion: action,
            estado: estado
        };
        //        let estatus_curso = $('input[name="estatus_curso"]:checked').val(); 

        if (validarCurso(formData.nombreA, formData.areaA, formData.clasificacionA, formData.mesA, formData.yearA, formData.duracionA,
            formData.presentacionA, formData.objetivoA, formData.ingresoA, formData.habilidadesEspecialistaA, formData.egresoA, formData.rTecnicosEA, formData.rTecnicosAA,
            formData.contenidoA, formData.bibliografiaA, formData.rolA)) {
            $.ajax({
                method: "POST",
                url: "../class/crear_curso.php",
                data: formData,
                dataType: 'json',
                success: function (response) {
                    if (response.estatus) {
                        let titulo = '';
                        switch (action) {
                            case 'validar':
                                titulo = `El curso "${formData.nombreA}" ha sido validado.`;
                                break;
                            case 'rechazar':
                                titulo = `El curso "${formData.nombreA}" ha sido devuelto a borrador.`;
                                break;
                            case 'revisar':
                                titulo = `El curso "${formData.nombreA}" ha sido enviado a revisión.`;
                                break;
                            default:
                                titulo = `El curso "${formData.nombreA}" ha sido actualizado correctamente.`;
                        }

                        Swal.fire({
                            title: titulo,
                            confirmButtonText: 'Aceptar',
                            icon: 'success',
                            confirmButtonColor: '#28a745'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "inicio.php";
                            }
                        });
                    } else {
                        Swal.fire({
                            title: 'Error al guardar',
                            text: response.mensaje,
                            icon: 'error',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    Swal.fire({
                        title: 'Error en la llamada AJAX',
                        text: textStatus + ", " + errorThrown,
                        icon: 'error',
                        confirmButtonColor: '#dc3741'
                    });
                }
            });
        }
    }

    //Función para guadar módulos
    function guardarModulo(action = 'guardar') {
        const id = sessionStorage.getItem('temarioId');
        const estado = sessionStorage.getItem('tableType');
        let formData = {
            id: id,
            revisorM: $("#revisor_modulo").val(),
            nombreM: $("#nombre_modulo").val(),
            nivelM: $("#nivel_modulo").val(),
            duracionM: $("#duracion_modulo").val(),
            presentacionM: $("#presentacion_modulo").val(),
            objetivoM: $("#objetivo_modulo").val(),
            ingresoM: $("#ingreso_modulo").val(),
            egresoM: $("#egreso_modulo").val(),
            habilidadesM: $("#habilidades_modulo").val(),
            expertoM: $("#rtee_modulo").val(),
            alumnoM: $("#rta_modulo").val(),
            contenidoM: $('#contenido_modulo').summernote('code'),
            bibliografiaM: $("#bibliografia_modulo").val(),
            comentariosM: $("#comentarios_modulo").val(),
            rolM: $("#rol_modulo").val(),
            accion: action,
            estado: estado
        };
        //console.log("ID: ", formData.id);

        //        let estatus_curso = $('input[name="estatus_curso"]:checked').val(); 
        if (validarModulo(formData.nombreM, formData.nivelM, formData.duracionM, formData.presentacionM,
            formData.objetivoM, formData.habilidadesM, formData.expertoM, formData.alumnoM, formData.contenidoM, formData.bibliografiaM, formData.rolM)) {
            $.ajax({
                method: "POST",
                url: "../class/crear_diplomado.php",
                data: formData,
                dataType: 'json',
                success: function (response) {
                    if (response.estatus) {
                        let titulo = '';
                        switch (action) {
                            case 'validar':
                                titulo = `El módulo "${formData.nombreM}" ha sido validado.`;
                                break;
                            case 'rechazar':
                                titulo = `El módulo "${formData.nombreM}" ha sido devuelto a borrador.`;
                                break;
                            case 'revisar':
                                titulo = `El módulo "${formData.nombreM}" ha sido enviado a revisión.`;
                                break;
                            default:
                                titulo = `El módulo "${formData.nombreM}" ha sido actualizado correctamente.`;
                        }

                        Swal.fire({
                            title: titulo,
                            confirmButtonText: 'Aceptar',
                            icon: 'success',
                            confirmButtonColor: '#28a745'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "inicio.php";
                            }
                        });
                    } else {
                        Swal.fire({
                            title: 'Error al guardar',
                            text: response.mensaje,
                            icon: 'error',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    Swal.fire({
                        title: 'Error en la llamada AJAX',
                        text: textStatus + ", " + errorThrown,
                        icon: 'error',
                        confirmButtonColor: '#dc3741'
                    });
                }
            });
        }
    }

    //Función para validar módulos
    function validarModulo(nombre_modulo, nivel_modulo, duracion_modulo, presentacion_modulo, objetivo_modulo, habilidades_modulo,
        rtee_modulo, rta_modulo, contenido_modulo, bibliografia_modulo) {

        const campos = [
            { id: "nombre_modulo", valor: nombre_modulo, mensaje: "Nombre del módulo" },
            { id: "nivel_modulo", valor: nivel_modulo, mensaje: "Nivel del módulo" },
            { id: "duracion_modulo", valor: duracion_modulo, mensaje: "Duración del módulo" },
            { id: "presentacion_modulo", valor: presentacion_modulo, mensaje: "Presentación del módulo" },
            { id: "objetivo_modulo", valor: objetivo_modulo, mensaje: "Objetivo del módulo" },
            { id: "habilidades_modulo", valor: habilidades_modulo, mensaje: "Habilidades del experto especialista" },
            { id: "rtee_modulo", valor: rtee_modulo, mensaje: "Recursos informáticos del experto especialista" },
            { id: "rta_modulo", valor: rta_modulo, mensaje: "Recursos informáticos del alumno" },
            { id: "contenido_modulo", valor: contenido_modulo, mensaje: "Contenido del módulo" },
            { id: "bibliografia_modulo", valor: bibliografia_modulo, mensaje: "Bibliografía del módulo" }
        ];

        for (let campo of campos) {
            if (campo.id === "contenido_modulo") {

                if (campo.valor === "" || campo.valor === "<p><br></p>") {
                    $('#contenido_modulo').summernote('focus');
                    $('.note-editable').focus();
                    Swal.fire({
                        title: `El campo "${campo.mensaje}" está vacío`,
                        text: `Favor de ingresar los datos`,
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                    return false;
                }

                let tempDiv = $('<div>').html(campo.valor);

                // Separar las líneas considerando <br>, </p>, </li> como delimitadores
                let lines = tempDiv.html().split(/<br\s*\/?>|<\/p>|<\/li>/)
                    .map(line => $('<div>').html(line).text().trim())
                    .filter(line => line);

                // Patrón de numeración: 1. Título, 1.1. Subtítulo, etc.
                let numerationPattern = /^\d+(\.\d+)*\.?\s*[A-Z]/;

                for (let lineNum = 0; lineNum < lines.length; lineNum++) {
                    if (!numerationPattern.test(lines[lineNum])) {
                        $('#contenido_modulo').summernote('focus');
                        Swal.fire({
                            title: `Formato incorrecto en el "${campo.mensaje}"`,
                            text: `La línea ${lineNum + 1} no cumple con el formato de numeración (ej: 1. Título, 1.1. Subtítulo, etc.).`,
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                        return false;
                    }
                }

            } else if (!campo.valor || (typeof campo.valor === 'string' && campo.valor.trim() === '')) {
                $(`#${campo.id}`).focus();
                Swal.fire({
                    title: `El campo "${campo.mensaje}" está vacío`,
                    text: `Favor de ingresar los datos`,
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                return false;

            } else if (campo.id === "habilidades_modulo" && campo.valor.length > 150) {
                $('#habilidades_modulo').focus();
                Swal.fire({
                    title: `El campo "Habilidades del experto especialista" excede el límite`,
                    text: `El texto debe tener máximo 150 caracteres. Actualmente tiene ${campo.valor.length} caracteres.`,
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                return false;
            }
        }
        return true;
    }

    // Función para hacer el formulario de solo lectura según el parámetro Estado
    function soloLectura() {
        obtenerDatosCurso(function (data) {
            const estado = sessionStorage.getItem('tableType');
            // Ajustes generales de solo lectura
            const hacerSoloLectura = (readonly, disabled, summernoteDisable) => {
                $('textarea, input').prop('readonly', readonly);
                $('select').prop('disabled', disabled);

                if (summernoteDisable) {
                    $('#contenido_curso, #contenido_modulo').each(function () {
                        if ($(this).length) $(this).summernote('disable');
                    });
                }
            };

            // Aplicar configuración según el estado
            switch (estado) {
                case 'revisar':
                    hacerSoloLectura(true, true, true);
                    $('#comentarios_curso, #comentarios_modulo').prop('readonly', false);
                    $('#revisor_curso, #revisor_modulo').prop('disabled', false);

                    $('#seccion_revisores, #seccion_revisores_modulos, #seccion_roles_modulos').removeClass('d-none');
                    break;
                case 'borrador':
                    $('#comentarios_curso, #comentarios_modulo').prop('readonly', true);
                    break;
                case 'validar':
                    hacerSoloLectura(true, true, true);
                    mostrarBotonesDescarga(true);
                    break;
                default:
                    mostrarBotonesDescarga(false);
                    break;
            }
        });
    }

    // Función para mostrar u ocultar botones de descarga según el estado
    function mostrarBotonesDescarga(mostrar) {
        const downloadDiv = document.getElementById('downloadDiv');
        downloadDiv.style.display = mostrar ? 'block' : 'none';
    }

    function actualizarEstadoBotones(estado, userRole) {
        const rolesPermitidos = [8, 1];
        if (estado === 'revisar' && rolesPermitidos.includes(userRole)) {
            $('#btn_guardar').show();
            $('#btn_validar').text('Aprobar').show();
            $('#btn_rechazar').text('Asignar').show();

        } else if (estado === 'borrador') {
            $('#btn_guardar, #btn_validar').show();
            $('#btn_rechazar').hide();

            $('#divButtons').removeClass('col-md-4');
            $('#divButtons').addClass('col-md-3');
        } else if (estado === 'validar') {
            $('#btn_guardar, #btn_validar, #btn_rechazar').hide();
        }
    }


    //Actualizar los botones dependiendo del estado del temario borrador/revisión
    function actualizarBotones() {
        obtenerDatosCurso(function (data) {
            const estado = sessionStorage.getItem('tableType');
            const userRole = data.rol_user[0];
            actualizarEstadoBotones(estado, userRole);
        });
    }

    // Guardar y salir
    $('#btn_guardar').on('click', function () {
        const tipo = sessionStorage.getItem('temarioTipo');
        const revisorCampo = tipo === 'curso' ? $("#revisor_curso") : $("#revisor_modulo");
        const revisor = revisorCampo.val();
    
        if (!revisor) {
            revisorCampo.focus();
            Swal.fire({
                title: 'Revisor requerido',
                text: `Por favor seleccione un revisor antes de guardar el ${tipo}`,
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
            return;
        }
    
        tipo === 'curso' ? guardarCurso() : guardarModulo();
    });
    
    //Guardar y enviar a Validación
    $('#btn_validar').on('click', function () {
        obtenerDatosCurso(function (data) {
            const estado = sessionStorage.getItem('tableType');
            const tipo = sessionStorage.getItem('temarioTipo');
            const opciones = {
                curso: {
                    titulo: '¿Estás seguro?',
                    texto: 'El curso será validado y no podrán realizarse más cambios.',
                    funcion: guardarCurso
                },
                modulo: {
                    titulo: '¿Estás seguro?',
                    texto: 'El módulo será validado y no podrán realizarse más cambios.',
                    funcion: guardarModulo
                }
            };
            if (estado === 'revisar' && opciones[tipo]) {
                Swal.fire({
                    title: opciones[tipo].titulo,
                    text: opciones[tipo].texto,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, validar',
                    confirmButtonColor: '#3085d6',
                    cancelButtonText: 'Cancelar',
                    cancelButtonColor: '#fa071ec9'
                }).then(result => {
                    if (result.isConfirmed) {
                        opciones[tipo].funcion('validar');
                    }
                });
            } else if (estado === 'borrador') {
                if (tipo === 'curso') {
                    Swal.fire({
                        title: '¿Estás seguro?',
                        text: 'El curso volverá con el Responsable Catálogo.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Sí, regresar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            guardarCurso('revisar');
                        }
                    });

                } else if (tipo === 'modulo') {
                    Swal.fire({
                        title: '¿Estás seguro?',
                        text: 'El módulo volverá con el Responsable Catálogo.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Sí, regresar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            guardarModulo('revisar');
                        }
                    });
                }
            }
        });
    });

    //Botón para regresar a borrador 
    $('#btn_rechazar').on('click', function () {
        const tipo = sessionStorage.getItem('temarioTipo');

        if (!$("#revisor_curso").val() && tipo === 'curso') {
            Swal.fire({
                title: 'Revisor requerido',
                text: 'Por favor seleccione un revisor antes de asignar el curso',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
            return;
        }

        if (!$("#revisor_modulo").val() && tipo === 'modulo') {
            Swal.fire({
                title: 'Revisor requerido',
                text: 'Por favor seleccione un revisor antes de asignar el modulo',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
            return;
        }


        const opciones = {
            curso: {
                titulo: '¿Estás seguro?',
                texto: 'El curso volverá a ser editable',
                funcion: guardarCurso
            },
            modulo: {
                titulo: '¿Estás seguro?',
                texto: 'El módulo volverá a ser editable',
                funcion: guardarModulo
            }
        };

        if (opciones[tipo]) {
            Swal.fire({
                title: opciones[tipo].titulo,
                text: opciones[tipo].texto,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, regresar al revisor',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    opciones[tipo].funcion('rechazar');
                }
            });
        }
    });

    // Revisar en qué página está para ejecutar la función apropiada
    if (window.location.pathname.includes('validar_temarios.php')) {
        obtenerDatosCurso(function (data) {
            const estado = sessionStorage.getItem('tableType');
            if (estado === 'revisar') {
                mostrarTabla(estado);
                $('#tituloRevisar').removeClass('d-none');
            } else if (estado === 'borrador') {
                mostrarTabla(estado);
                $('#tituloValidar').removeClass('d-none');
            } else {
                mostrarTabla(estado);
                $('#tituloValidados').removeClass('d-none');
            }
        });

        function mostrarTabla(tableType) {
            const tablaId = tableType === 'revisar'
                ? 'tablaRevisar'
                : tableType === 'borrador'
                    ? 'tablaBorrador'
                    : 'tablaValidar';
            $('#' + tablaId).removeClass('d-none');
            cargarTablas(tableType);
        }
    } else if (window.location.pathname.includes('editar_temario.php')) {
        muestraAreaCurso();
        muestraClasificacionCurso();
        inicializarFecha();
        soloLectura();
        actualizarBotones();
        $('#contenido_modulo, #contenido_curso').summernote({
            height: 200,
            toolbar: [
                ['para', ['paragraph']]
            ]
        });
        // Se obtienen los parámetros de sessionStorage
        const id = sessionStorage.getItem('temarioId');
        const tipo = sessionStorage.getItem('temarioTipo');
        if (id && tipo) {
            cargarDatosTemario(id, tipo);
        }
    }
    //const id = new URLSearchParams(window.location.search).get('id');

       function fetchRevisores() {
        $.ajax({
            url: '../class/busca_revisor_curso.php',
            method: 'GET',
            dataType: 'json',
            success: function (response) {

                if (response?.estado === 'success' && Array.isArray(response.revisores)) {
                    response.revisores.forEach(function(revisor) {
                    $('#revisor_curso').append(
                        $('<option>', {
                            value: revisor.id_usuario,
                            text: revisor.nombre_completo
                        })
                    );
                });
                } else {
                    $('#revisor_curso').append('<option value="" disabled>No hay revisores disponibles</option>');
                    $('#revisor_curso').prop('disabled', true); // Deshabilitar el select si no hay revisores
                }
            },
            error: function (xhr, status, error) {
                console.error('Error al cargar a los revisores:', error);
                $('#revisor_curso').empty().append(
                    $('<option>', {
                        value: '',
                        text: 'Error al cargar revisores',
                        selected: true,
                        disabled: true
                    })
                );
            }
        });
    }

    function fetchRevisoresM() {
        $.ajax({
            url: '../class/busca_revisor_diplomado.php',
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                if (response.estado === 'success' && response.revisores) {
                    const $revisorModulo = $('#revisor_modulo');
                    $revisorModulo.empty();
                    if (!window.location.pathname.includes('editar_temario.php')) {
                        $revisorModulo.append(
                            $('<option>', {
                                value: 'validado',
                                text: 'Validado'
                            })
                        );
                    }
                    response.revisores.forEach(function (revisor) {
                        $revisorModulo.append(
                            $('<option>', {
                                value: revisor.id_usuario,
                                text: revisor.nombre_completo
                            })
                        );
                    });
                } else {
                    console.error('Error: Formato de respuesta inválida');
                    $('#revisor_modulo').append(
                        $('<option>', {
                            text: 'No se pudieron cargar los revisores',
                            disabled: true
                        })
                    );
                }
            },
            error: function (xhr, status, error) {
                console.error('Error al cargar a los revisores:', error);
                $('#revisor_modulo').append(
                    $('<option>', {
                        text: 'Error al cargar revisores',
                        disabled: true
                    })
                );
            }
        });
    }

});