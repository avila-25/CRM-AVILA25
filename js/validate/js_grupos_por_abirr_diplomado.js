// Sccript para cargar datos de los temarios cursos/modulos en tablas dependiendo de su estado Borrador, Revisión, Validado
// Carga los datos en los formularios para su edición cursos/módulos
$(document).ready(function() {
cargarTabla();
    // Función para obtner los datos de la BD
    function cargarTabla() {
        $.ajax({
            url: '../class/fetch_grupos_por_abrir_diplomados.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                if(data.estado === 'success'){
                    populateTable(data.diplomados);
                } else {
                    alert ('No hay grupos por abrir: ' + data.mensaje);
                }
            },
            error: function(xhr, status, error) {
                alert('Error: ' + error);
            }
        });
    }

    function populateTable(diplomados){
        var tableBody = $('#tablaDiplomados' + ' tbody');
        tableBody.empty();
        $.each(diplomados, function(index, diplomado){
            var row = '<tr>' +
                '<td>' + diplomado.nombre + '</td>' +
                '<td>' + diplomado.folio + '</td>' +
                '<td>' + diplomado.total_inscripciones + '</td>' +
                '<td>' + diplomado.inscripciones_pagadas + '</td>' +
                /* '<td><button class="btn btn-primary btn-sm edit-btn" data-id="' + diplomado.id + '">' + 'Editar' + '</button></td>' + */
                '</tr>';
            tableBody.append(row);
        });
    }

    function populateModulos(data){
        var tableBody = $('#tablaModulos tbody');
        tableBody.empty();
        
        // Revisa si existen los módulos
        if (data.modulos && data.modulos.length > 0) {
            // Itera en todos los módulos
            data.modulos.forEach(function(modulo) {
                var row = '<tr>' +
                    '<td>' + modulo.modulo + '</td>' +
                    '<td>' + modulo.duracion + ' horas </td>' +
                    '</tr>';
                tableBody.append(row);
            });
        } else {
            // Cuando no existen módulos
            var row = '<tr><td colspan="2">No hay módulos disponibles</td></tr>';
            tableBody.append(row);
        }
    }

    // Enviar id desde la tabla Diplomados para editar diplomados  y redirecciónamiento 
    $('#tablaDiplomados').on('click', '.edit-btn', function(){
        var id = $(this).data('id');
        //Guardar los datos en sessionStorage
        sessionStorage.setItem('diplomadoID', id);
        //Enviar datos con fetch
        fetch('../class/fetch_diplomados.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json',
                       'Accept': 'application/json'
             },
            body: JSON.stringify({id: id})
        })
        .then(response => response.json())
        .then(data => {
            if (data.estado === 'success'){
                window.location.href = 'editar_diplomado.php';
            } else {
                console.log('Error al obtener los datos: ' + data.mensaje);
            }
        })
        .catch(error => console.error('Error: ' + error));
    });

    // Función para cargar la información en el formulario
    function cargarDiplomado(id) {
        if (!id) {
            console.error('No se proporcionó el ID.');
            return;
        }
    
        $.ajax({
            url: '../class/fetch_diplomados.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ id: id }),
            dataType: 'json',
            success: function(data) {
                if (data.estado === 'success' && data.temario) {
                    populateDiplomado(data.temario);
                    populateModulos(data.temario);
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: data.mensaje || 'No se pudieron cargar los datos del diplomado',
                        icon: 'error'
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                Swal.fire({
                    title: 'Error de Conexión',
                    text: 'No se pudo cargar la información del diplomado',
                    icon: 'error'
                });
            }
        });
    }

    //Función para cargar los formularios con los datos de la BD para edición/ revisión de cursos
    function populateDiplomado(data) {
        $('#area').val(data.fk_id_area_diplomado);
        $('#clasificacion').val(data.fk_id_clasificacion_diplomado);
        var fechaEmision = data.fecha_emision.split(' de ');
        var mes = fechaEmision[0];
        var year = fechaEmision[1];
        $('#mes').val(mes);
        $('#year').val(year);
        $('#duracion').val(data.duracion_horas);
        $('#presentacion').val(data.presentacion);
        $('#descripcion').val(data.descripcion);
        $('#objetivo').val(data.objetivo);
        $('#perfil_ingreso').val(data.perfil_ingreso);
        $("#oferta").val(data.oferta);
        $('#habilidades').val(data.habilidades);
        $('#perfil_egreso').val(data.perfil_egreso);
        $('#recursos_tecnicos').val(data.recursos_tecnicos_generales),
        $('#modulos').val(data.numero_modulos);
    }

    //Función para mostrar la fecha en el formulario curso
    function inicializarFecha() {
        var yearSelect = document.getElementById('year');
        var currentYear = new Date().getFullYear();
        var startYear = currentYear - 1;
        var endYear = currentYear + 10;

        for (var year = startYear; year <= endYear; year++) {
            var option = document.createElement('option');
            option.value = year;
            option.textContent = year;
            yearSelect.appendChild(option);
        }
    }

    //Función para mostrar el select de área del curso
    function muestraArea() {
        $.ajax({
            method: "GET",
            url: "../class/busca_areas_diplomado.php",
            dataType: 'json',
            success: function(response) {
                $("#area").html(response.select_html);
            },
            error: function(xhr, status, error) {
                console.error("Error fetching data: ", error);
            }
        });
    }

    //Función para mostrar la clasificación del curso
    function muestraClasificacion() {
        $.ajax({
            method: "GET",
            url: "../class/busca_clasificacion_diplomado.php",
            async: false,
            success: function(data) {
                let lista_areas = JSON.parse(data);
                $("#clasificacion").html(lista_areas);
            }
        });
    }

    //Validación datos diplomado
    function validarDiplomado(area, clasificacion, mes, year, duracion,  presentacion, objetivo, perfil_ingreso, perfil_egreso, recursos_tecnicos) {
        const campos = [
            { valor: area, id: "area", mensaje: 'El campo "Nombre del diplomado" está vacío' },
            { valor: clasificacion, id: "clasificacion", mensaje: 'El campo "Clasificación del diplomado" está vacío' },
            { valor: mes, id: "mes", mensaje: 'El campo "Mes de emisión del diplomado" está vacío' },
            { valor: year, id: "year", mensaje: 'El campo "Año de emisión del diplomado" está vacío' },
            { valor: duracion, id: "duracion", mensaje: 'El campo "Duración del diplomado" está vacío' },
            { valor: presentacion?.trim(), id: "presentacion", mensaje: 'El campo "Presentación del diplomado" está vacío' },
            { valor: objetivo?.trim(), id: "objetivo", mensaje: 'El campo "Objetivo del diplomado" está vacío' },
            { valor: perfil_ingreso?.trim(), id: "perfil_ingreso", mensaje: 'El campo "Perfil de ingreso del diplomado" está vacío' },
            { valor: perfil_egreso?.trim(), id: "perfil_egreso", mensaje: 'El campo "Perfil de egreso del diplomado" está vacío' },
            { valor: recursos_tecnicos?.trim(), id: "recursos_tecnicos", mensaje: 'El campo "Recursos informáticos generales del diplomado" está vacío' }
        ];

        for (let campo of campos) {
            if (!campo.valor || (typeof campo.valor === 'string' && campo.valor.trim() === '')) {
                $(`#${campo.id}`).focus();
                Swal.fire({
                    title: campo.mensaje,
                    text: "Favor de ingresar los datos.",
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
    function guardarDiplomado() {
        const id = sessionStorage.getItem('diplomadoID');
        let areaText = $("#area option:selected").text();
        let areaId = $("#area").val();
        let formData = {
            id: id,
            nombre: areaText,
            area: areaId,
            clasificacion: $("#clasificacion").val(),
            mes: $("#mes").val(),
            year: $("#year").val(),
            duracion: $("#duracion").val(),
            presentacion: $("#presentacion").val(),
            descripcion: $("#descripcion").val(),
            objetivo: $("#objetivo").val(),
            ingreso: $("#perfil_ingreso").val(),
            oferta: $("#oferta").val(),
            habilidades: $("#habilidades").val(),
            egreso: $("#perfil_egreso").val(),
            expertos: $("#recursos_tecnicos").val()
        };
    //        let estatus_curso = $('input[name="estatus_curso"]:checked').val(); 

        if(validarDiplomado(formData.nombre, formData.clasificacion, formData.mes, formData.year, formData.duracion, 
            formData.presentacion, formData.objetivo, formData.ingreso, formData.egreso,formData.expertos)) {
            $.ajax({
                method: "POST",
                url: "../class/crear_diplomado.php",
                data: formData,
                dataType: 'json',
                success: function(response){
                    if(response.estatus){
                        Swal.fire({
                            title: `El diplomado "${formData.nombre}" ha sido actualizado correctamente.` ,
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

    // Función para hacer el formulario de solo lectura según el parámetro Estado
    function soloLectura() {
        // Ajustes generales de solo lectura
            $('textarea').prop('readonly', true);
            $('select').prop('disabled', true);
            $('input').prop('readonly', true);
    }

    // Inicialización en carga de la página
    document.addEventListener('DOMContentLoaded', function() {
        soloLectura();
    });

    // Guardar y salir
     $('#btn_guardar').on('click', function(){
        const id = sessionStorage.getItem('diplomadoID');
            guardarDiplomado(id);
    });


    // Revisar en qué página está para ejecutar la función apropiada
    if (window.location.pathname.includes('editar_diplomado.php')) {
        const id = sessionStorage.getItem('diplomadoID');
        if (id) {
            muestraArea();
            muestraClasificacion();
            inicializarFecha();
            cargarDiplomado(id);
        } else {
            Swal.fire({
                title: 'Error',
                text: 'No se encontró el ID del diplomado',
                icon: 'error'
            });
        }
    }
});