
$(document).ready(function(){


   
   
    function datosValidados(id_folio, apellido_paterno, apellido_materno, nombres, email, curp){
        if(id_folio != ""){
           return true;
        }else{      
            $("#buscar_folio").focus();
            Swal.fire({
                title: '"Folio" no seleccionado',
                text: "Favor de elegir el folio del curso",
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
        }
        return false;
    }


 

// Boton "Actualizar"
$("#btn_actualizar").on("click", function(e){
    e.preventDefault();  // Evitar el comportamiento por defecto del botón

    // Inicializamos una variable para almacenar los datos
    let calificaciones = [];
    let validado = true;  // Variable para verificar si las calificaciones son válidas

    // Recorremos todas las filas de la tabla
    $("#tabla_calificaciones tbody tr").each(function() {
        // Obtenemos el folio de la primera columna
        let folio = $(this).find("td:first").text();

        // Obtenemos el id_participante de cada input (el id está basado en id_participante)
        let idParticipante = $(this).find("input[type='text']").attr("id").split('_')[1];

        // Obtenemos la calificación del input
        let calificacion = $(this).find("input[type='text']").val();

        // Validar que la calificación esté entre 0 y 10 y sea un número
        if (!/^(10(\.0{1,2})?|[0-9](\.\d{1,2})?)$/.test(calificacion) || parseFloat(calificacion) < 0 || parseFloat(calificacion) > 10) {
            validado = false;  // Si no es válido, se marca como no válido
            // Mostrar alerta para indicar el error
            Swal.fire({
                title: "Error de validación",
                text: "La calificación debe ser un número entre 0 y 10.",
                icon: 'error',
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#CB383B'
            });
            return false;  // Detener la ejecución
        }

        // Guardamos el resultado en el arreglo
        calificaciones.push({ idParticipante: idParticipante, folio: folio, calificacion: calificacion });
    });

    // Si las calificaciones no son válidas, no se hace la solicitud AJAX
    if (!validado) return;

    // Ahora enviamos los datos al PHP con AJAX
    $.ajax({
        method: "POST",
        url: "../class/calificaciones/inscripcion_calificaciones.php",  // El archivo PHP donde se procesarán los datos
        data: { calificaciones: JSON.stringify(calificaciones) },  // Enviamos las calificaciones como JSON
        success: function(response) {
            // Mostrar mensaje de éxito
            Swal.fire({
                title: "Éxito",
                text: "Las calificaciones se han actualizado correctamente.",
                icon: 'success',
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#4CAF50'  // Puedes cambiar el color del botón de acuerdo a tu preferencia
            });
        },
        error: function() {
            // Mostrar mensaje de error
            Swal.fire({
                title: "Error Información",
                text: "No fue posible actualizar las calificaciones. Por favor, intenta nuevamente.",
                confirmButtonText: 'Aceptar',
                icon: 'error',
                confirmButtonColor: '#CB383B'
            });
        }
    });
});


//consultar_calificaciones

function consultar_calificaciones() {
    let id = $("#buscar_folio").val();

    $.ajax({
        method: "GET",
        url: "../class/calificaciones/muestra_lista_calificaciones_cursos.php",    
        async: false,
        data: {
            id: id
        },
        success: function(data) {
            // Parseamos la respuesta JSON
            let datos = JSON.parse(data);

            if (datos.status === 'success') {
                // Si el estado es success, insertamos la tabla en el div
                $("#tabla_calificaciones").html(datos.data);
            } else {
                // Si el estado es error, mostramos la alerta de error
                Swal.fire({
                    title: datos.message,
                    confirmButtonText: 'Aceptar',
                    icon: 'error',
                    confirmButtonColor: '#dc3741'
                });
            }
        },
        error: function() {
            // En caso de error en la solicitud AJAX
            Swal.fire({
                title: 'Error al consultar las calificaciones.',
                confirmButtonText: 'Aceptar',
                icon: 'error',
                confirmButtonColor: '#dc3741'
            });
        }
    });
}

// fin consultar_calificaciones

    //Boton Buscar Folio
    $("#btn_buscar").on("click", function(){
        let id = $("#buscar_folio").val();
        $("#curso-nombre").val("");
        $("#curso-nombre").text("");
        $("#curso-nombre").attr("name", "");
        $.ajax({
            method: "GET",
            url: "../class/calificaciones/muestra_lista_folios_arranques_calificaciones.php",    
            async: false,
            data:{
                id: id
            },
            success: function(data){
                datos = JSON.parse(data);
                if(datos.estatus){
                    $("#curso-nombre").val(datos.nombre);
                    $("#curso-nombre").text(datos.nombre);
                    $("#curso-nombre").attr("name", datos.id_arranque_curso);


                     consultar_calificaciones ();
                    $("#btn_actualizar").show();
                    $("#btn_descargar").show();

                }else{
                    $("#tabla_calificaciones").html("");
                    $("#btn_actualizar").hide();
                    $("#btn_descargar").hide();
                    Swal.fire({
                        title: datos.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#dc3741'
                    })
                }
            }
        });
    });
    //Boton Buscar Folio
    console.log("Script de inscripcion_calificaciones cargado correctamente.");

    $("#btn_descargar").on("click", function(e){
    e.preventDefault();

    if ($("#tabla_calificaciones tbody tr").length === 0) {
        Swal.fire({
            title: "Sin información",
            text: "Primero busca un folio para cargar las calificaciones.",
            icon: "warning",
            confirmButtonText: "Aceptar",
            confirmButtonColor: "#dc3741"
        });
        return;
    }

    let folio = $("#buscar_folio").val();

    // CAMBIO: Se consulta nuevo PHP exclusivo para PDF con campos separados
    $.ajax({
        method: "GET",
        url: "../class/calificaciones/datos_pdf_calificaciones.php",
        data: { folio: folio },
        success: function(data) {
            let datosPdf = JSON.parse(data);
            if(datosPdf.estatus) {

                let payload = getCalificacionesParaPdf(datosPdf);

                if (!payload.calificaciones || payload.calificaciones.length === 0) {
                    Swal.fire({
                        title: "Sin datos para imprimir",
                        text: "No hay calificaciones cargadas para generar el PDF.",
                        icon: "warning",
                        confirmButtonText: "Aceptar",
                        confirmButtonColor: "#dc3741"
                    });
                    return;
                }

                $("#pdf_payload").val(JSON.stringify(payload));
                // console.log("Payload PDF:", payload); <- Para debug, imprime los datos en consola
                $("#formPdfCalificaciones")[0].submit();

            } else {
                Swal.fire({
                    title: "Error",
                    text: datosPdf.mensaje,
                    icon: "error",
                    confirmButtonText: "Aceptar",
                    confirmButtonColor: "#dc3741"
                });
            }
        },
        error: function() {
            Swal.fire({
                title: "Error",
                text: "No fue posible obtener los datos del curso.",
                icon: "error",
                confirmButtonText: "Aceptar",
                confirmButtonColor: "#dc3741"
            });
        }
    });
});

    // CAMBIO: Recibe datosPdf del nuevo PHP con campos separados
function getCalificacionesParaPdf(datosPdf) {
    let calificaciones = [];

    $("#tabla_calificaciones tbody tr").each(function () {
        let $tr = $(this);
        let folioFila = $tr.find("td:eq(0)").text().trim();
        let nombre = $tr.find("td:eq(1)").text().trim();
        let $input = $tr.find("input[type='text']");
        let calificacion = $input.val().trim();
        let idParticipante = ($input.attr("id") || "").split('_')[1] || "";

        calificaciones.push({
            folio: folioFila,
            id_participante: idParticipante,
            nombre: nombre,
            calificacion: calificacion
        });
    });

    return {
        folio:          datosPdf.folio,
        nombre_curso:   datosPdf.nombre_curso,
        periodo:        datosPdf.periodo,
        horario:        datosPdf.horario,
        programa:       datosPdf.programa,
        sede:           datosPdf.sede,
        duracion:       datosPdf.duracion,
        cupo_maximo:    datosPdf.cupo_maximo,
        instructores:   datosPdf.instructores,
        grupo:          datosPdf.grupo,
        calificaciones: calificaciones
    };
}
});

