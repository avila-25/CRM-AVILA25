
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



    // Botón "Actualizar"
$("#btn_actualizar").on("click", function (e) {
    e.preventDefault();

    const updates = [];
    let validado = true;

    // Recorre TODOS los inputs de calificación (de todos los acordeones)
    $(".calificacion-input").each(function () {
        const $input = $(this);

        // id esperado: calificacion_calificacion_m{N}_{idParticipante}
        const idAttr = $input.attr("id") || "";
        const m = idAttr.match(/^calificacion_(calificacion_m(\d{1,2}))_(\d+)$/);

        if (!m) {
            console.warn("ID de input inesperado:", idAttr);
            return; // seguimos con los demás
        }

        const campo = m[1];           // ej. calificacion_m3
        const modulo = parseInt(m[2], 10); // ej. 3 (por si lo quieres usar)
        const idParticipante = parseInt(m[3], 10);

        // Busca el folio en su fila (primer <td>, oculto)
        const folio = $input.closest("tr").find("td:first").text().trim();

        // Valor capturado
        const calificacionStr = ($input.val() || "").trim();

        // Permitir vacío (se actualizará a NULL); si trae valor, validar 0..10 con 2 decimales
        if (calificacionStr !== "") {
            const num = Number(calificacionStr.replace(",", "."));
            const esNumeroValido = /^(10(\.\d{1,2})?|[0-9](\.\d{1,2})?)$/.test(calificacionStr) && num >= 0 && num <= 10;
            if (!esNumeroValido) {
                validado = false;
                Swal.fire({
                    title: "Error de validación",
                    text: `La calificación debe ser un número entre 0 y 10 (máx. 2 decimales). Revisa el módulo ${modulo} del participante ${idParticipante}.`,
                    icon: "error",
                    confirmButtonText: "Aceptar",
                    confirmButtonColor: "#CB383B",
                });
                return false; // rompe el each
            }
        }

        updates.push({
            folio: folio,
            idParticipante: idParticipante,
            campo: campo,                     // p.ej. "calificacion_m3"
            calificacion: calificacionStr,    // "" => se pondrá NULL
        });
    });

    if (!validado) return;

    if (updates.length === 0) {
        Swal.fire({
            title: "Sin cambios",
            text: "No se encontraron calificaciones para actualizar.",
            icon: "info",
            confirmButtonText: "Aceptar",
            confirmButtonColor: "#4CAF50",
        });
        return;
    }

    $.ajax({
        method: "POST",
        url: "../class/calificaciones/inscripcion_calificaciones_diplomados.php",
        dataType: "json",
        data: { calificaciones: JSON.stringify(updates) },
        success: function (resp) {
            if (resp && resp.status === "success") {
                Swal.fire({
                    title: "Éxito",
                    //text: `Se actualizaron ${resp.actualizadas} calificación(es).`,
                    text: `Se actualizaron las calificaciones.`,
                    icon: "success",
                    confirmButtonText: "Aceptar",
                    confirmButtonColor: "#4CAF50",
                });
            } else {
                Swal.fire({
                    title: "Error",
                    text: resp && resp.message ? resp.message : "No fue posible actualizar.",
                    icon: "error",
                    confirmButtonText: "Aceptar",
                    confirmButtonColor: "#CB383B",
                });
            }
        },
        error: function (xhr, status, err) {
            console.error("AJAX error:", status, err, xhr?.responseText);
            Swal.fire({
                title: "Error Información",
                text: "No fue posible actualizar las calificaciones. Intenta nuevamente.",
                icon: "error",
                confirmButtonText: "Aceptar",
                confirmButtonColor: "#CB383B",
            });
        },
    });
});

 /*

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
        url: "../class/calificaciones/inscripcion_calificaciones_diplomados.php",  // El archivo PHP donde se procesarán los datos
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

*/
//consultar_calificaciones 

function consultar_calificaciones() {
    const id = $("#buscar_folio").val();

    if (!id) {
        Swal.fire({
            title: 'Ingrese un folio para buscar.',
            icon: 'warning',
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#dc3741'
        });
        return;
    }

    // Opcional: indicador de carga
    $("#tabla_calificaciones").html('<div class="text-center py-3">Cargando…</div>');

    $.ajax({
        method: "GET",
        url: "../class/calificaciones/muestra_lista_calificaciones_diplomados.php",
        dataType: "json",         // 👈 jQuery hará JSON.parse por ti
        cache: false,
        data: { id },
        success: function (data) {
            // Fallback: por si llega texto en vez de objeto
            let datos = data;
            if (typeof data === "string") {
                try { datos = JSON.parse(data); } 
                catch (e) {
                    console.error("Respuesta no es JSON válido:", data);
                    Swal.fire({
                        title: 'La respuesta no es JSON válido.',
                        text: 'Revisa que el PHP no imprima avisos/errores antes del json_encode.',
                        icon: 'error',
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#dc3741'
                    });
                    return;
                }
            }

            if (datos && datos.status === 'success') {
                $("#tabla_calificaciones").html(datos.data);  // Inserta el accordion/tablas
            } else {
                Swal.fire({
                    title: datos && datos.message ? datos.message : 'Ocurrió un error.',
                    icon: 'error',
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#dc3741'
                });
                $("#tabla_calificaciones").empty();
            }
        },
        error: function (xhr, status, err) {
            console.error("AJAX error:", status, err, xhr?.responseText);
            Swal.fire({
                title: 'Error al consultar las calificaciones.',
                text: 'Intenta nuevamente.',
                icon: 'error',
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#dc3741'
            });
            $("#tabla_calificaciones").empty();
        }
    });
}


/*
function consultar_calificaciones() {
    let id = $("#buscar_folio").val();

    $.ajax({  
        method: "GET", 
        url: "../class/calificaciones/muestra_lista_calificaciones_diplomados.php",     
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
*/
// fin consultar_calificaciones

    //Boton Buscar Folio
    $("#btn_buscar").on("click", function(){
        let id = $("#buscar_folio").val();
        $("#curso-nombre").val("");
        $("#curso-nombre").text("");
        $("#curso-nombre").attr("name", "");
        $.ajax({ 
            method: "GET", 
            url: "../class/calificaciones/muestra_lista_folios_arranques_calificaciones_diplomados.php",     
            async: false,
            data:{
                id: id
            },
            success: function(data){
                datos = JSON.parse(data);
                if(datos.estatus){
                    $("#curso-nombre").val(datos.nombre);
                    $("#curso-nombre").text(datos.nombre);
                    $("#curso-nombre").attr("name", datos.id_arranque_diplomado);


                     consultar_calificaciones ();
                    $("#btn_actualizar").show();
                      // Mostramos el boton de descarga cuando se carga el acordeon
                    $("#btn_pdf_completo").show();

                }else{
                    $("#tabla_calificaciones").html("");
                    $("#btn_actualizar").hide();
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

    //btn descargar pdf Por modulo 
$(document).on("click", ".btn-pdf", function(){
    const mod          = $(this).data("mod");
    const nombreModulo = $(this).data("nombre");
    const folio        = $("#buscar_folio").val();
    const $tbody       = $(this).closest(".accordion-body").find("table tbody");

    let calificaciones = []; 
    $tbody.find("tr").each(function(){
        const $tr    = $(this); // Busca el elemento y baja para acceder a su contendio
        const nombre = $tr.find("td:eq(1)").text().trim();
        const $input = $tr.find("input.calificacion-input"); //Accediendo al contenido, guardamos la data, nombre y calificacion, datos que ya fueron quemados por php 

        calificaciones.push({
            nombre:       nombre,
            calificacion: $input.val().trim()
        }); //Armamos el array para la tabla de calififcaciones y el payload
    });

    $.ajax({
        method:   "GET",
        url:      "../class/calificaciones/datos_pdf_diplomado.php", //Extraemos la data para el encabezado del pdf
        dataType: "json",
        data:     { folio },
        success: function(datosPdf){
            if(!datosPdf.estatus){
                Swal.fire({ title: "Error", text: datosPdf.mensaje, icon: "error", confirmButtonText: "Aceptar", confirmButtonColor: "#dc3741" });
                return;
            }

            const payload = {
                folio:            datosPdf.folio,
                nombre_diplomado: datosPdf.nombre_diplomado,
                programa:         datosPdf.programa,
                instructores:     datosPdf.instructores,
                periodo:          datosPdf.periodo,
                horario:          datosPdf.horario,
                duracion:         datosPdf.duracion,
                cupo_maximo:      datosPdf.cupo_maximo,
                sede:             datosPdf.sede,
                modulo:           mod,
                nombre_modulo:    nombreModulo,
                calificaciones:   calificaciones
            }; // Armamos el payload

            console.log("Payload diplomado PDF:", JSON.stringify(payload, null, 2));
            $("#pdf_payload_diplomado").val(JSON.stringify(payload));
            $("#formPdfDiplomado")[0].submit(); // Debug lanza el json
        },
        error: function(){
            Swal.fire({ title: "Error", text: "No fue posible obtener los datos.", icon: "error", confirmButtonText: "Aceptar", confirmButtonColor: "#dc3741" });
        }
        });
   });

   // PDF COMPLETO 
 
   // Evento del boton 
   $("#btn_pdf_completo").on("click", function(){
    const folio = $("#buscar_folio").val();

    // Recorrer los acrodeones 
    let modulos = [];

    $(".accordion-item").each(function(){
        const $item = $(this);
        const $btnPdf = $item.find(".btn-pdf");
        const mod = $btnPdf.data("mod");
        const nombreMod = $btnPdf.data("nombre");
        const $tbody = $item.find("table tbody");


        // Calififcaciones 
        let calificaciones = [];
        let tieneCalif = false;

        $tbody.find("tr").each(function(){
            const $tr = $(this);
            const nombre = $tr.find("td:eq(1)").text().trim();
            const calificacion = $tr.find("input.calificacion-input").val().trim();

            // Traera calififcaiones que no sean vacias
            if(calificacion !== "") tieneCalif = true;

            calificaciones.push({nombre, calificacion});
        });

        // Incluir solo los modulos con al menos una calificacion 
        if(tieneCalif){
            modulos.push({
                modulo: mod,
                nombre_modulo: nombreMod,
                calificaciones
            });
        }

    });

    if(modulos.length === 0){
        Swal.fire({
            title: "Sin calificaciones",
            text: "No hay calififcaciones capturadas",
            icon: "warning",
            confirmButtonText: "Aceptar",
            confirmButtonColor: "#dc3741"
        });
        return;
    }

    // Encabezado para armar el pdf 
    $.ajax({
        method: "GET",
        url: "../class/calificaciones/datos_pdf_diplomado.php",
        dataType: "json",
        data: {folio},
        success: function(datosPdf){
            if(!datosPdf.estatus){
                Swal.fire(
                    {
                        title: "Error", 
                        text: datosPdf.mensaje,
                        icon: "error",
                        confirmButtonText: "Aceptar",
                        confirmButtonColor: "##dc3741"
                    });
                    return;
            }
            const payload = {
                 folio:            datosPdf.folio,
                nombre_diplomado: datosPdf.nombre_diplomado,
                programa:         datosPdf.programa,
                instructores:     datosPdf.instructores,
                periodo:          datosPdf.periodo,
                horario:          datosPdf.horario,
                duracion:         datosPdf.duracion,
                cupo_maximo:      datosPdf.cupo_maximo,
                sede:             datosPdf.sede,
                modulos: modulos // Ya con el array completo 
            };
             console.log("Payload PDF completo:", payload); // debug temporal
            $("#pdf_payload_diplomado_completo").val(JSON.stringify(payload));
            $("#formPdfDiplomadoCompleto")[0].submit();
        },
         error: function(){
            Swal.fire({ title: "Error", text: "No fue posible obtener los datos.", icon: "error", confirmButtonText: "Aceptar", confirmButtonColor: "#dc3741" });
        }
    });
   });
});