
$(document).ready(function(){



function consultar_docentes() {
    let id = $("#buscar_folio").val();
    $.ajax({ 
        method: "GET", 
        url: "../class/cuestionarios/inscripcion_calificaciones_diplomados.php",     
        async: false,
        data: { id: id },
        dataType: "json",
        success: function(datos) {
            if (datos.status === 'success') {
                $("#div_expertos").html(datos.data);
                initExpertSelect(); // inicializa la lógica del comboselect
            } else {
                Swal.fire({ 
                    title: datos.message,
                    confirmButtonText: 'Aceptar', 
                    icon: 'error',
                    confirmButtonColor: '#dc3741'
                });
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            Swal.fire({ 
                title: 'Error al consultar los expertos.',
                text: textStatus + ": " + errorThrown,
                confirmButtonText: 'Aceptar', 
                icon: 'error',
                confirmButtonColor: '#dc3741'
            });
        }
    });
}

function initExpertSelect() {
    let select = document.getElementById("selectExperto");
    let bloques = document.querySelectorAll(".expert-block");

    if (!select) {
        // Solo hay un experto, ya está visible por defecto
        return;
    }

    // Ocultamos todos los bloques
    bloques.forEach(block => block.style.display = "none");

    // Evento al cambiar el select
    select.addEventListener("change", function() {
        let selectedId = this.value;

        // Ocultar todos los bloques
        bloques.forEach(block => block.style.display = "none");

        // Mostrar el bloque seleccionado
        if (selectedId !== "") {
            let selectedBlock = document.getElementById(selectedId);
            if (selectedBlock) selectedBlock.style.display = "block";
        }
    });
}













// Botón Buscar Folio
$("#btn_buscar").on("click", function(){
    let id = $("#buscar_folio").val();
    $("#curso-nombre").val("").text("").attr("name", "");
// Guardar en sessionStorage
    let folio_update = $("#buscar_folio").val();
    sessionStorage.setItem('folio_update', folio_update);


    $.ajax({ 
        method: "GET", 
        url: "../class/cuestionarios/muestra_lista_folios_arranques_cuestionarios_diplomados.php",     
        async: false,
        data: { id: id },
        dataType: "json",
        success: function(datos){
            if(datos.estatus){
                $("#curso-nombre").val(datos.nombre).text(datos.nombre).attr("name", datos.id_arranque_curso);
                consultar_docentes(); // Llamamos a los docentes
                $("#btn_actualizar").show();
            } else {
                $("#tabla_calificaciones").html("");
                $("#btn_actualizar").hide();
                Swal.fire({ 
                    title: datos.mensaje,
                    confirmButtonText: 'Aceptar', 
                    icon: 'error',
                    confirmButtonColor: '#dc3741'
                });
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            Swal.fire({ 
                title: 'Error al consultar el folio.',
                text: textStatus + ": " + errorThrown,
                confirmButtonText: 'Aceptar', 
                icon: 'error',
                confirmButtonColor: '#dc3741'
            });
        }
    });
});









}); 