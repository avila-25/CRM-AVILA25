$(document).ready(function(){
    $("#nombre_diplomado, #area, #clasificacion, #mes, #year, #duracion, #presentacion, #descripcion, #objetivo, #perfil_ingreso, #oferta, #habilidades, #perfil_egreso, #recursos_tecnicos, #numero_modulos").on("keydown", function(e){
        if (e.key === "Enter" && !e.shiftKey) {
            e.preventDefault();
            const start = this.selectionStart;
            const end = this.selectionEnd;
            const value = this.value;
            this.value = value.substring(0, start) + "\n" + value.substring(end);
            this.selectionStart = this.selectionEnd = start + 1;
        }
    })

    $("[id^='modulo_'], [id^='nivel_modulo_'], [id^='duracion_'], [id^='presentacion_'], [id^='objetivos_'], [id^='perfil_ingreso_'], [id^='perfil_egreso_'],[id^='recursos_ee_'], [id^='recursos_a_'], [id^='bibliografia_'], [id^='revisor_'], [id^='estatus_']").keypress(function(e){
        if (e.which == 13){
            let numero_modulos = $("#numero_modulos").val();
            if(validarModulos(numero_modulos)){
            }
            return false;
        }
    });

    //Validación datos diplomado
    function validarDiplomado(nombre_diplomado, area, clasificacion, mes, year, duracion, presentacion, objetivo, perfil_ingreso, perfil_egreso, recursos_tecnicos, numero_modulos) {
        const campos = [
            { valor: nombre_diplomado, id: "nombre_diplomado", mensaje: 'El campo "Nombre del diplomado" está vacío' },
            { valor: area, id: "area", mensaje: 'El campo "Nombre" está vacío' },
            { valor: clasificacion, id: "clasificacion", mensaje: 'El campo "Nivel de especialización" está vacío' },
            { valor: mes, id: "mes", mensaje: 'El campo "Mes de creación" está vacío' },
            { valor: year, id: "year", mensaje: 'El campo "Año de creación" está vacío' },
            { valor: duracion, id: "duracion", mensaje: 'El campo "Duración del diplomado" está vacío' },
            { valor: presentacion?.trim(), id: "presentacion", mensaje: 'El campo "Presentación del diplomado" está vacío' },
            { valor: objetivo?.trim(), id: "objetivo", mensaje: 'El campo "Objetivo del diplomado" está vacío' },
            { valor: perfil_ingreso?.trim(), id: "perfil_ingreso", mensaje: 'El campo "Perfil de ingreso del diplomado" está vacío' },
            { valor: perfil_egreso?.trim(), id: "perfil_egreso", mensaje: 'El campo "Perfil de egreso del diplomado" está vacío' },
            { valor: recursos_tecnicos?.trim(), id: "recursos_tecnicos", mensaje: 'El campo "Recursos informáticos generales del diplomado" está vacío' },
            { valor: numero_modulos, id: "numero_modulos", mensaje: 'El campo "Número de módulos del diplomado" está vacío' }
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

    //Validación de módulos
    function validarModulos(numero_modulos){
        for(var i=1; i<=numero_modulos; i++){
            let modulo = $("#modulo_" + i).val();
            let nivel_modulo = $("#nivel_modulo_" + i).val();
            let duracion_modulo = $("#duracion_" + i).val();
            let presentacion_modulo = $("#presentacion_" + i).val();
            let objetivos_modulo = $("#objetivos_" + i).val();
            let habilidades_especialista_modulo = $("#habilidades_especialista_" + i).val();
            let recursos_ee = $("#recursos_ee_" + i).val();
            let recursos_a = $("#recursos_a_" + i).val();
            let temario = getSummernoteContent("temario_" + i);
            let bibliografia = $("#bibliografia_" + i).val();
            let revisor = $("#revisor_" + i).val()

            if (modulo === "" || modulo.trim() === '') {
                $("#modulo_" + i).focus();
                Swal.fire({
                    title: `El campo "Nombre del módulo" está vacío`,
                    text: `Favor de ingresar el nombre del módulo ${i}.`,
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                return false;
            }
    
            /*
            if (!nivel_modulo) {
                $("#nivel_modulo_" + i).focus();
                Swal.fire({
                    title: `El campo "Nivel del módulo" está vacío`,
                    text: `Favor de ingresar el nivel del módulo ${i}.`,
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                return false;
            }*/
    
            if (duracion_modulo === "") {
                $("#duracion_" + i).focus();
                Swal.fire({
                    title: `El campo "Duración del módulo" está vacío`,
                    text: `Favor de ingresar la duración del módulo ${i}.`,
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                return false;
            }
    
            if (presentacion_modulo === "" || presentacion_modulo.trim() === '') {
                $("#presentacion_" + i).focus();
                Swal.fire({
                    title: `El campo "Presentación del módulo" está vacío`,
                    text: `Favor de ingresar la presentación del módulo ${i}.`,
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                return false;
            }
    
            if (objetivos_modulo === "" || objetivos_modulo.trim() === '') {
                $("#objetivos_" + i).focus();
                Swal.fire({
                    title: `El campo "Objetivos del módulo" está vacío`,
                    text: `Favor de ingresar los objetivos del módulo ${i}.`,
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                return false;
            }

            if (habilidades_especialista_modulo  === "" || habilidades_especialista_modulo.trim() === '') {
                $("#habilidades_especialista_" + i).focus();
                Swal.fire({
                    title: `El campo "Competencias del experto" está vacío`,
                    text: `Favor de ingresar las Competencias del experto del módulo ${i}.`,
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                return false;
            }

            if (habilidades_especialista_modulo.length > 150) {
                    $("habilidades_especialista_" + i).focus();
                    Swal.fire({
                        title: `El campo "Competencias del experto" excede el límite`,
                        text: `El texto debe tener máximo 150 caracteres. Actualmente tiene ${habilidades_especialista_modulo.length} caracteres.`,
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                    return false;
            }
    
            if (recursos_ee === "" || recursos_ee.trim() === '') {
                $("#recursos_ee_" + i).focus();
                Swal.fire({
                    title: `El campo "Recursos informáticos para el experto especialista" está vacío`,
                    text: `Favor de ingresar los Recursos informáticos para el experto del módulo ${i}.`,
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                return false;
            }
    
            if (recursos_a === "" || recursos_a.trim() === '') {
                $("#recursos_a_" + i).focus();
                Swal.fire({
                    title: `El campo "Recursos informáticos alumno" está vacío`,
                    text: `Favor de ingresar los Recursos informáticos para el alumno en el módulo ${i}.`,
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                return false;
            }

            if (temario === "" || temario === "<p><br></p>") {
                $("#temario_" + i).summernote('focus');
                Swal.fire({
                    title: `El campo "Contenido" está vacío`,
                    text: `Favor de ingresar el contenido del módulo ${i}.`,
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                return false;
            }
            
            // Crear un div temporal para analizar el HTML
            let tempDiv = $('<div>').html(temario);
            
            // Separar las líneas considerando <br>, </p>, </li> como delimitadores
            let lines = tempDiv.html().split(/<br\s*\/?>|<\/p>|<\/li>/)
                .map(line => $('<div>').html(line).text().trim())
                .filter(line => line);

            let numerationPattern = /^\d+(\.\d+)*\.?\s*[A-Z]/;

            for (let lineNum = 0; lineNum < lines.length; lineNum++) {
                if (!numerationPattern.test(lines[lineNum])) {
                    Swal.fire({
                        title: `Formato incorrecto en el Módulo ${i}`,
                        text: `La línea ${lineNum + 1} no cumple con el formato de numeración (ej: 1. Título, 1.1. Subtítulo, etc.).`,
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                    return false;
                }
            }

            if (bibliografia === "" || bibliografia.trim() === '') {
                $("#bibliografia_" + i).focus();
                Swal.fire({
                    title: `El campo "Bibliografía" está vacío`,
                    text: `Favor de ingresar la bibliografía del módulo ${i}.`,
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                return false;
            }

            if (!revisor?.trim()) {
                $("#revisor_" + i).focus();
                Swal.fire({
                    title: `El campo "Revisor del módulo" está vacío`,
                    text: `Favor de ingresar el nombre del revisor del módulo ${i}.`,
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                return false;
            }
        }
        return true;
    } 

    // Botón "Registrar diplomado"
    $("#btn_registrar").on("click", function(){
        let nombre_diplomado = $("#area option:selected").text();
        let area = $("#area").val();
        let clasificacion = $("#clasificacion").val();
        let mes = $("#mes").val();
        let year = $("#year").val();
        let duracion = $("#duracion").val();
        let presentacion = $("#presentacion").val();
        let descripcion = $("#descripcion").val();
        let objetivo = $("#objetivo").val();
        let perfil_ingreso = $("#perfil_ingreso").val();
        let oferta = $("#oferta").val();
        let habilidades = $("#habilidades").val();
        let perfil_egreso = $("#perfil_egreso").val();
        let recursos_tecnicos = $("#recursos_tecnicos").val();
        let numero_modulos = $("#numero_modulos").val();

        if (validarDiplomado(nombre_diplomado, area, clasificacion, mes, year, duracion, presentacion, objetivo, perfil_ingreso, perfil_egreso, recursos_tecnicos, numero_modulos) && validarModulos(numero_modulos)) {
            // Preparar los módulos
            let modulos = prepararModulos(numero_modulos);

            // Enviar los datos a través de una sola solicitud AJAX
            $.ajax({
                method: "POST",
                url: "../class/crear_diplomado.php", 
                data: {
                    nombre: nombre_diplomado,
                    area: area,
                    clasificacion: clasificacion,
                    mes: mes,
                    year: year,
                    duracion: duracion,
                    oferta: oferta,
                    habilidades: habilidades,
                    presentacion: presentacion,
                    descripcion: descripcion,
                    objetivo: objetivo,
                    ingreso: perfil_ingreso,
                    egreso: perfil_egreso,
                    expertos: recursos_tecnicos,
                    modulos: numero_modulos,
                    modulos_data: JSON.stringify(modulos) // Enviar los módulos como JSON
                },
                success: function (response) {
                    let data = JSON.parse(response);
                    if (data.estatus) {
                        Swal.fire({
                            title: `El diplomado "${nombre_diplomado}"y sus módulos han sido agregados exitosamente`,
                            confirmButtonText: 'Aceptar',
                            icon: 'success',
                            confirmButtonColor: '#28a745'
                        }).then((result) => {
                            if(result.isConfirmed){
                                window.location.href = "inicio.php"
                            }
                        })
                    } else {
                        Swal.fire({
                            title: 'Error al guardar',
                            text: data.mensaje,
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
    });

    function prepararModulos(numero_modulos) {
        let modulos = [];
        for (var i = 1; i <= numero_modulos; i++) {
            modulos.push({
                modulo: $("#modulo_" + i).val(),
                nivel_modulo: $("#nivel_modulo_" + i).val(),
                duracion_modulo: $("#duracion_" + i).val(),
                presentacion_modulo: $("#presentacion_" + i).val(),
                objetivos_modulo: $("#objetivos_" + i).val(),
                ingreso_modulo: $("#perfil_ingreso_" + i).val(),
                habilidades_especialista_modulo: $("#habilidades_especialista_" + i).val(),
                egreso_modulo: $("#perfil_egreso_" + i).val(),
                recursos_ee: $("#recursos_ee_" + i).val(),
                recursos_a: $("#recursos_a_" + i).val(),
                temario: getSummernoteContent("temario_" + i), // Para contenido de Summernote
                bibliografia: $("#bibliografia_" + i).val(),
                revisor: $("#revisor_" + i).val(),
                estatus: $("#estatus_" + i).val()
            });
        }
        return modulos;
    }

});