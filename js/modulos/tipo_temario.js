$(document).ready(function() {
    $("#tipo_temario").on("change", function() {
        let tipo_temario = $("#tipo_temario option:selected").val();

        if (tipo_temario === "Curso") {
            $("#seccion_curso").removeClass("d-none");
            $("#seccion_diplomado").addClass("d-none");

            muestraAreaCurso();
            muestraClasificacionCurso();
            // Cargar validar_cursos.js
            $.getScript("../js/modulos/validar_curso.js")
                .done(function() {
                    console.log("Validación de cursos cargada correctamente.");
                })
                .fail(function() {
                    console.log("Error al cargar validar_cursos.js.");
                });
        } else if (tipo_temario === "Diplomado") {
            $("#seccion_diplomado").removeClass("d-none");
            $("#seccion_curso").addClass("d-none");

            muestraAreaDiplomado();
            muestraClasificacionDiplomado();
            // Cargar validar_diplomados.js
            $.getScript("../js/modulos/validar_diplomados.js") 
                .done(function() {
                    console.log("Validación de diplomados cargada correctamente.");
                })
                .fail(function() {
                    console.log("Error al cargar validar_diplomados.js.");
                });
            
            $.getScript("../js/modulos/modulos.js") 
                .done(function() {
                    console.log("Los módulos fueron cargados correctamente.");
                })
                .fail(function() {
                    console.log("Error al cargar modulos.js.");
                });
        }
    });
});

//Botón registrar
$("#btn_registrar").on("click", function(){
    let tipo_temario = $("#tipo_temario option:selected").val();

    if(!tipo_temario){
        Swal.fire({
            title: 'Error al registrar',
            text: "Seleccione el tipo de temario a crear",
            icon: 'warning',
            confirmButtonColor: '#dc3741'
        });
    }
})

//Año de emisión
function populateYearOptions(selectId) {
    const yearSelect = document.getElementById(selectId);
    const currentYear = new Date().getFullYear();
    const startYear = currentYear - 3;
    const endYear = currentYear + 10;

    for (let year = startYear; year <= endYear; year++) {
        const option = document.createElement('option');
        option.value = year;
        option.textContent = year;
        yearSelect.appendChild(option);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    populateYearOptions('year');
    populateYearOptions('year_curso');
});

//Obtiene la lista de todas las areas tematicas del curso
function muestraAreaCurso(){
    return $.ajax({
        method: "GET",
        url: "../class/busca_areas_curso.php" 
    }).done(function(data){
        let lista_areas = JSON.parse(data);
        $("#area_curso").html(lista_areas);
    }).fail(function(){
        console.log("Error al cargar áreas de curso.");
    });
}

//Obtiene la lista de todas las clasificaciones del curso
function muestraClasificacionCurso(){
    return $.ajax({
        method: "GET",
        url: "../class/busca_clasificacion_curso.php"
    }).done(function(data){
        let lista_clasificacion = JSON.parse(data);
        $("#clasificacion_curso").html(lista_clasificacion);
    }).fail(function(){
        console.log("Error al cargar la clasificación del curso.");
    });
}

//Obtiene la lista de todas las areas tematicas del diplomado
function muestraAreaDiplomado(){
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
//Obtiene la lista de Clasificacion del diplomado
function muestraClasificacionDiplomado(){
    return $.ajax({
        method: "GET",
        url: "../class/busca_clasificacion_diplomado.php"
    }).done(function(data){
        let clasificacion = JSON.parse(data);
        $("#clasificacion").html(clasificacion);
    }).fail(function(){
        console.log("Error al cargar áreas de curso.");
    });

   // function fetchRevisores(rolId) {

}