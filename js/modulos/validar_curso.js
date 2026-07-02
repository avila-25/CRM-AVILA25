// Script para validar y crear cursos desde Temarios/Agregar/Curso. Se ingresan los datos y se envían a la BD

$(document).ready(function(){
    fetchRevisores();

    $("#nombre_curso, #duracion_curso, #presentacion_curso, #objetivo_curso, #perfil_ingreso_curso, #habilidades_especialista_curso, #perfil_egreso_curso, #recursos_tecnicos_esp, #recursos_tecnicos_al, #contenido_curso, #bibliografia_curso").on("keydown", function(e) {
        if (e.key === "Enter" && !e.shiftKey) {
            e.preventDefault(); // Prevent form submission
            const start = this.selectionStart;
            const end = this.selectionEnd;
            const value = this.value;
            this.value = value.substring(0, start) + "\n" + value.substring(end);
            this.selectionStart = this.selectionEnd = start + 1;
        }
    });



    function validarCurso(nombre_curso, area_curso, clasificacion_curso, mes_curso, year_curso, duracion_curso, presentacion_curso, objetivo_curso, perfil_ingreso_curso, habilidades_especialista_curso, perfil_egreso_curso, recursos_tecnicos_esp, recursos_tecnicos_al, contenido_curso, bibliografia_curso, revisor_curso) {
        const campos = [
            { id: "nombre_curso", valor: nombre_curso, mensaje: "Nombre del curso" },
            { id: "area_curso", valor: area_curso, mensaje: "Área temática del curso" },
            { id: "clasificacion_curso", valor: clasificacion_curso, mensaje: "Nivel de especialización" },
            { id: "mes_curso", valor: mes_curso, mensaje: "Mes de creación" },
            { id: "year_curso", valor: year_curso, mensaje: "Año de creación" },
            { id: "duracion_curso", valor: duracion_curso, mensaje: "Duración del curso" },
            { id: "presentacion_curso", valor: presentacion_curso, mensaje: "Presentación del curso" },
            { id: "objetivo_curso", valor: objetivo_curso, mensaje: "Objetivo del curso" },
            { id: "perfil_ingreso_curso", valor: perfil_ingreso_curso, mensaje: "Perfil de ingreso del curso" },
            { id: "habilidades_especialista_curso", valor: habilidades_especialista_curso, mensaje: " Competencias del experto" },
            { id: "perfil_egreso_curso", valor: perfil_egreso_curso, mensaje: "Perfil de egreso del curso" },
            { id: "recursos_tecnicos_esp", valor: recursos_tecnicos_esp, mensaje: "Recursos informáticos del experto especialista" },
            { id: "recursos_tecnicos_al", valor: recursos_tecnicos_al, mensaje: "Recursos informáticos del alumno" },
            { id: "contenido_curso", valor: contenido_curso, mensaje: "Contenido del curso" },
            { id: "bibliografia_curso", valor: bibliografia_curso, mensaje: "Bibliografía del curso" },
            { id: "revisor_curso", valor: revisor_curso, mensaje: "Revisor del curso" }
        ];
    
        for (let campo of campos) {
            if (campo.id === "contenido_curso") {
                let temario = $('#contenido_curso').summernote('code');
    
                if (temario === "" || temario === "<p><br></p>") {
                    $('#contenido_curso').summernote('focus');
                    Swal.fire({
                        title: `El campo "${campo.mensaje}" está vacío`,
                        text: `Favor de ingresar los datos`,
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                    return false;
                }

                let tempDiv = $('<div>').html(temario);
                let lines = tempDiv.html().split(/<br\s*\/?>|<\/p>|<\/li>/).map(line => line.trim()).filter(line => line);
                let numerationPattern = /^\d+(\.\d+)*\.?\s*[A-Z]/;

                for(let lineNum = 0; lineNum<lines.length; lineNum++) {
                    let line = $('<div>').html(lines[lineNum]).text().trim();

                    if (!numerationPattern.test(line)) {
                        $("#contenido_curso").summernote('focus');
                        Swal.fire({
                        title: `Formato incorrecto en el Contenido del curso`,
                        text: `La línea ${lineNum + 1} no cumple con el formato de numeración (ej: 1. Título, 1.1. Subtítulo, etc.).`,
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741' 
                        });

                        return false;
                    }
                }
            } else if (campo.id === "habilidades_especialista_curso") {
                // Validación para campo vacío
                if (!campo.valor || (typeof campo.valor === 'string' && campo.valor.trim() === '')) {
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
                // Validación de longitud máxima de 150 caracteres
                if (campo.valor.length > 150) {
                    $(`#${campo.id}`).focus();
                    Swal.fire({
                        title: `El campo "${campo.mensaje}" excede el límite`,
                        text: `El texto debe tener máximo 150 caracteres. Actualmente tiene ${campo.valor.length} caracteres.`,
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                    return false;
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

   // function fetchRevisores(rolId) {
    function fetchRevisores() {
    $.ajax({
        url: '../class/busca_revisor_curso.php', 
        method: 'GET',
        dataType: 'json',
        success: function(response) {
           $('#revisor_curso').empty(); // Limpiar opciones existentes
           $('#revisor_curso').append('<option value="" selected disabled hidden>Elige un revisor</option>');

           $('#revisor_curso').append(
            $('<option>', {
                value: 'validado',
                text: 'Validado',
            })
           );

           if( response.estado === 'success' && response.revisores.length > 0) {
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
        error: function(xhr, status, error) {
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

    //Botón "Registrar Curso"
    $("#btn_registrar").on("click", function() {
        let nombre_curso = $("#nombre_curso").val();
        let area_curso = $("#area_curso").val();
        let clasificacion_curso = $("#clasificacion_curso").val();
        let mes_curso = $("#mes_curso").val();
        let year_curso = $("#year_curso").val();
        let duracion_curso = $("#duracion_curso").val();
        let presentacion_curso = $("#presentacion_curso").val();
        let objetivo_curso = $("#objetivo_curso").val();
        let perfil_ingreso_curso = $("#perfil_ingreso_curso").val();
        let habilidades_curso = $("#habilidades_curso").val();
        let habilidades_especialista_curso = $("#habilidades_especialista_curso").val();
        let perfil_egreso_curso = $("#perfil_egreso_curso").val();
        let recursos_tecnicos_esp = $("#recursos_tecnicos_esp").val();
        let recursos_tecnicos_al = $("#recursos_tecnicos_al").val();
        let contenido_curso = $('#contenido_curso').summernote('code');
        let bibliografia_curso = $("#bibliografia_curso").val();
        let revisor_curso = $("#revisor_curso").val();

        if (validarCurso(nombre_curso, area_curso, clasificacion_curso, mes_curso, year_curso, duracion_curso, presentacion_curso, objetivo_curso, perfil_ingreso_curso,habilidades_especialista_curso, perfil_egreso_curso, recursos_tecnicos_esp, recursos_tecnicos_al, contenido_curso, bibliografia_curso, revisor_curso)) {
            //Envío de datos
            $.ajax({
                method: "POST",
                url: "../class/crear_curso.php", 
                data: {
                    nombreC: nombre_curso,
                    areaC: area_curso,
                    clasificacionC: clasificacion_curso,
                    mesC: mes_curso,
                    yearC: year_curso,
                    duracionC: duracion_curso,
                    presentacionC: presentacion_curso,
                    objetivoC: objetivo_curso,
                    ingresoC: perfil_ingreso_curso,
                    habilidadesC: habilidades_curso,
                    habilidadesEspecialistaC: habilidades_especialista_curso,
                    egresoC: perfil_egreso_curso,
                    expertosC: recursos_tecnicos_esp,
                    alumnosC: recursos_tecnicos_al,
                    contenidoC: contenido_curso,
                    bibliografiaC: bibliografia_curso,
                    revisorC: revisor_curso
                },
                success: function(response) {
                    let data = JSON.parse(response);
                    if (data.mensaje === 'curso_agregado') {
                        Swal.fire({
                            title: `El curso "${nombre_curso}" ha sido agregado correctamente.`,
                            confirmButtonText: 'Aceptar',
                            icon: 'success',
                            confirmButtonColor: '#28a745'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "inicio.php"
                            }
                        });
                    } else if (data.mensaje === 'curso_validado') {
                        Swal.fire({
                            title: `Curso agregado correctamente.`,
                            text: `El curso "${nombre_curso}" fue validado.`,
                            confirmButtonText: 'Aceptar',
                            icon: 'success',
                            confirmButtonColor: '#28a745'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "inicio.php"
                            }
                        });
                    } else {
                        Swal.fire({
                            title: 'Error al guardar',
                            text: data.message || 'Ocurrió un error al guardar el curso',
                            icon: 'error',
                            confirmButtonColor: '#dc3741'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "inicio.php"
                            }
                        });
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    Swal.fire({
                        title: 'Error en la llamada AJAX',
                        text: textStatus + ", " + errorThrown,
                        icon: 'error',
                        confirmButtonColor: '#dc3741'
                    });
                }
            });
        }
    });

    $('#contenido_curso').summernote({
        height: 200,
        toolbar: [
            ['para', ['paragraph']]
        ]
    });
});