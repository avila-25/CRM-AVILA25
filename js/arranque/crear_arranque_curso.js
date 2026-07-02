$(document).ready(function(){
    
    
    function muestraCursosBase(){
        let areas_cursos = "";
        let lista_opciones = ""; 
        $.ajax({ 
            method: "GET",
            url: "../class/arranque/muestra_lista_cursos_iniciales.php",   
            async: false,
            success: function(data){
                areas_cursos = JSON.parse(data);
            } 
        });

        lista_opciones = "<option selected='' disabled='' value=''> Elige una opción</option>" + areas_cursos;
        $("#cursos_base").html(lista_opciones);
    }    //Fin de cursos Base

    function muestraCursos(){
        let areas_cursos = ""; 
        let lista_areas = ""; 
        $.ajax({ 
            method: "GET",
            url: "../class/administrador/muestra_lista_temarios.php", 
            async: false,
            success: function(data){ 
                areas_cursos = JSON.parse(data);
            }
        });

        lista_areas = "<option selected='' disabled='' value=''> Elige una opción</option>" + areas_cursos;
        $("#temario").html(lista_areas);
    }    //Fin de cursos

    //Función para mostrar las instituciones en el select
    function muestraInstituciones() {
        $.ajax({
            method: "GET",
            url: "../class/administrador/busca_instituciones.php",
            dataType: 'json',
            success: function(response) {
                $("#institucionSelect").html(response.select_html);
            },
            error: function(xhr, status, error) {
                console.error("Error fetching data: ", error);
            }
        });
    }
    function muestraSedes() {
        $.ajax({
            method: "GET",
            url: "../class/administrador/busca_sedes.php",
            dataType: 'json',
            success: function(response) {
                $("#sedeSelect").html(response.select_html);
            },
            error: function(xhr, status, error) {
                console.error("Error fetching data: ", error);
            }
        });
    }

    function muestraCuotas(){
        let cuotas = "";
        let lista_cuotas = ""; 
        $.ajax({ 
            method: "GET",
            url: "../class/administrador/muestra_lista_cuotas.php",  
            async: false,
            success: function(data){
                cuotas = JSON.parse(data);
            }
        });

        lista_cuotas = "<option selected='' disabled='' value=''> Elige una opción</option>" + cuotas;
        $("#cuota").html(lista_cuotas);
    }    //Fin de cuotas

    function muestraExpertos(){
        let expertos = "";
        let lista_expertos = ""; 
        $.ajax({ 
            method: "GET",  
            url: "../class/arranque/muestra_lista_expertos_especialistas.php",    
            async: false,
            success: function(data){
                expertos = JSON.parse(data); 
            }
        });

        lista_expertos = expertos;
        $("#exp_especialista_1").html(lista_expertos);
        $("#exp_especialista_2").html(lista_expertos);
        $("#exp_especialista_3").html(lista_expertos);
        $("#exp_especialista_4").html(lista_expertos);
        $("#exp_especialista_5").html(lista_expertos);

    }    //Fin de muestras expertos especialistas



    $(document).on('change', '#cursos_base', function(){   
        $("#datos_form").removeClass("d-none");                        //Mostrando campos del formulario
        const id_curso = $("#cursos_base option:selected").val();
        if(!muestraInfoCursoInicial(id_curso)){
            Swal.fire({
                        title: "Error Información",
                        text: "No fue posible mostrar la información del curso, presiona aceptar para volver a intentar",
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/crear_arranque_curso.php');
                        }
                    });
        }
        /*
        localStorage.setItem("id_curso" ,id);       
        $(location).attr('href','ver_curso_inicial_admin.php');   
        */
    });

    //Muestra la cantidad de expertos especialistas a elegir 
    $('#num_expertos').change(function () {
        const numExpertos = parseInt($(this).val());
        const secciones = $('#secc_exp_especialista > .row');

        secciones.each(function(index) {
            if (index < numExpertos) {
                $(this).removeClass('d-none');
            } else { 
                $(this).addClass('d-none');
            }
        });
    });
   

    //Muestra los datos de grado academico del usuario en formulario
    function muestraInfoCursoInicial(id_curso){
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({  
            method:"POST", 
            url: "../class/administrador/muestra_informacion_curso_inicial_admin.php",              
            async: false,  
            data:{
                id_curso: id_curso  
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                //console.log(data); 

                if(datos.estatus){

                    //Sección Formulario "Informacion de contacto"
                    $("#nombre").val(datos.nombre);
                    $("#clave").val(datos.clave);
                    
                    $("#temario").val(datos.fk_id_curso);
                    $("#cuota").val(datos.fk_id_cuota);
                    $("#modalidad").val(datos.modalidad);
                    $("#horas").val(datos.horas);
                    $("#programa").val(datos.programa);

                    $("#cuota_particular").val(datos.cuota_particular);
                    $("#honorario_experto").val(datos.honorario_experto);
                    $("#cuota_hora").val(datos.cuota_hora);
                    $("#cuota_grupo").val(datos.cuota_grupo);

                    $("#observaciones").val(datos.observaciones);

                    if(datos.programa != "Institución"){
                        console.log("No es institución");
                        //hiden institucion select
                        $("#institucionDiv").addClass("d-none");
                    }else{
                        console.log("Es institución");
                        //show institucion select
                        $("#institucionDiv").removeClass("d-none");
                    }
           
                    valido = true;
                }else{      //Hubo un error al intentar mostrar la información
                    Swal.fire({
                        title: dato.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/ver_curso_inicial_admin.php');
                        }
                    });
                    valido = false
                }
            }
        });
        return valido;
    }   //FIN muestraGradosAcademicos()

    function validarDatos(nombre, clave, nombre_cuota, id_temario, modalidad, horas, programa, 
                     cuota_particular, honorario_experto, cuota_hora, cuota_grupo, 
                     cupo, fecha_inicio, fecha_fin, hora_inicio, hora_fin, dias_impartir, 
                     observaciones) {
        if (nombre != "") {
            if (clave != "") {
                if (nombre_cuota != "") {
                    if (id_temario != "") {
                        if (modalidad != "") {
                            if (horas != "") {
                                if (programa != "") {
                                    if (cupo != "") {
                                        if (fecha_inicio != "") {
                                            if (fecha_fin != "") {
                                                if (new Date(fecha_fin) >= new Date(fecha_inicio)) {
                                                    if (hora_inicio != "") {
                                                        if (hora_fin != "") {
                                                                if (dias_impartir != "") {
                                                                    
                                                                    return true;

                                                                } else {
                                                                    $("#dias_impartir").focus();
                                                                    Swal.fire({
                                                                        title: '"Días a impartir" no descritos',
                                                                        text: "Favor de registrar los días de impartición",
                                                                        confirmButtonText: 'Aceptar',
                                                                        icon: 'warning',
                                                                        confirmButtonColor: '#dc3741'
                                                                    });
                                                                }
                                                        } else {
                                                            $("#hora_fin").focus();
                                                            Swal.fire({
                                                                title: '"Hora fin" vacía',
                                                                text: "Favor de registrar la hora de término",
                                                                confirmButtonText: 'Aceptar',
                                                                icon: 'warning',
                                                                confirmButtonColor: '#dc3741'
                                                            });
                                                        }
                                                    } else {
                                                        $("#hora_inicio").focus();
                                                        Swal.fire({
                                                            title: '"Hora inicio" vacía',
                                                            text: "Favor de registrar la hora de inicio",
                                                            confirmButtonText: 'Aceptar',
                                                            icon: 'warning',
                                                            confirmButtonColor: '#dc3741'
                                                        });
                                                    }
                                                } else {
                                                    $("#fecha_fin").focus();
                                                    Swal.fire({
                                                        title: '"Fecha fin" inválida',
                                                        text: "La fecha de término no puede ser anterior a la fecha de inicio",
                                                        confirmButtonText: 'Aceptar',
                                                        icon: 'warning',
                                                        confirmButtonColor: '#dc3741'
                                                    });
                                                }
                                            } else {
                                                $("#fecha_fin").focus();
                                                Swal.fire({
                                                    title: '"Fecha fin" vacía',
                                                    text: "Favor de registrar la fecha de término",
                                                    confirmButtonText: 'Aceptar',
                                                    icon: 'warning',
                                                    confirmButtonColor: '#dc3741'
                                                });
                                            }
                                        } else {
                                            $("#fecha_inicio").focus();
                                            Swal.fire({
                                                title: '"Fecha inicio" vacía',
                                                text: "Favor de registrar la fecha de inicio",
                                                confirmButtonText: 'Aceptar',
                                                icon: 'warning',
                                                confirmButtonColor: '#dc3741'
                                            });
                                        }
                                    } else {
                                        $("#cupo").focus();
                                        Swal.fire({
                                            title: '"Cupo" inválido',
                                            text: "Favor de registrar un cupo válido (mayor a 0)",
                                            confirmButtonText: 'Aceptar',
                                            icon: 'warning',
                                            confirmButtonColor: '#dc3741'
                                        });
                                    }
                                } else {
                                    $("#programa").focus();
                                    Swal.fire({
                                        title: '"Programa" no seleccionado',
                                        text: "Favor de seleccionar el programa",
                                        confirmButtonText: 'Aceptar',
                                        icon: 'warning',
                                        confirmButtonColor: '#dc3741'
                                    });
                                }
                            } else {
                                $("#horas").focus();
                                Swal.fire({
                                    title: '"Horas" no descritas',
                                    text: "Favor de registrar un número de horas",
                                    confirmButtonText: 'Aceptar',
                                    icon: 'warning',
                                    confirmButtonColor: '#dc3741'
                                });
                            }
                        } else {
                            $("#modalidad").focus();
                            Swal.fire({
                                title: '"Modalidad" no seleccionada',
                                text: "Favor de seleccionar la modalidad",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }
                    } else {
                        $("#temario").focus();
                        Swal.fire({
                            title: '"Temario" no seleccionado',
                            text: "Favor de seleccionar el temario",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                } else {
                    $("#cuota").focus();
                    Swal.fire({
                        title: '"Cuota" no seleccionada',
                        text: "Favor de seleccionar el tipo de cuota",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }
            } else {
                $("#clave").focus();
                Swal.fire({
                    title: '"Clave" vacía',
                    text: "Favor de registrar la clave",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            }
        } else {
            $("#nombre").focus();
            Swal.fire({
                title: '"Nombre" vacío',
                text: "Favor de registrar el nombre",
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
        }
        return false;
    }


    //Boton "Registrar" 
    $("#btn_registrar").on("click", function(){
        let nombre = $("#nombre").val();
        let clave = $("#clave").val();
        let nombre_cuota = $("#cuota option:selected").attr("name");
        let id_temario = $("#temario option:selected").val();

        let clave_arranque = $("#clave_arranque").val();               //Se geberan cuando se crea el arranque en BD
        let folio = $("#folio").val();

        let modalidad = $("#modalidad").val();
        let horas = $("#horas").val();
        let programa = $("#programa").val();

        let cuota_particular = $("#cuota_particular").val();          //Invisibles
        let honorario_experto = $("#honorario_experto").val();
        let cuota_hora = $("#cuota_hora").val();
        let cuota_grupo = $("#cuota_grupo").val();

        let cupo = $("#cupo").val();
        let fecha_inicio = $("#fecha_inicio").val();
        let fecha_fin = $("#fecha_fin").val();
        let hora_inicio = $("#hora_inicio").val();
        let hora_fin = $("#hora_fin").val();
        let dias_impartir = $("#dias_impartir").val();

        let observaciones = $("#observaciones").val(); 

        let num_expertos = $("#num_expertos option:selected").val();

        //Experto especialista 1
        let exp_especialista_1 = $("#exp_especialista_1 option:selected").val();
        let horas_1 = $("#horas_1").val();
        let tipo_experto_1 = $("#tipo_experto_1 option:selected").val();
        let pago_exp_1 = $("#pago_exp_1 option:selected").val();
        let fecha_inicio_exp_1 = $("#fecha_inicio_exp_1").val();
        let fecha_fin_exp_1 = $("#fecha_fin_exp_1").val();
        let hora_inicio_exp_1 = $("#hora_inicio_exp_1").val();
        let hora_fin_exp_1 = $("#hora_fin_exp_1").val();   
        let dias_impartir_exp_1 = $("#dias_impartir_exp_1").val();
        let observaciones_exp_1 = $("#observaciones_exp_1").val();

        //Experto especialista 2
        let exp_especialista_2 = $("#exp_especialista_2 option:selected").val();
        let horas_2 = $("#horas_2").val();
        let tipo_experto_2 = $("#tipo_experto_2 option:selected").val();
        let pago_exp_2 = $("#pago_exp_2 option:selected").val();
        let fecha_inicio_exp_2 = $("#fecha_inicio_exp_2").val();
        let fecha_fin_exp_2 = $("#fecha_fin_exp_2").val();
        let hora_inicio_exp_2 = $("#hora_inicio_exp_2").val();
        let hora_fin_exp_2 = $("#hora_fin_exp_2").val();   
        let dias_impartir_exp_2 = $("#dias_impartir_exp_2").val();
        let observaciones_exp_2 = $("#observaciones_exp_2").val();

        //Experto especialista 3
        let exp_especialista_3 = $("#exp_especialista_3 option:selected").val();
        let horas_3 = $("#horas_3").val();
        let tipo_experto_3 = $("#tipo_experto_3 option:selected").val();
        let pago_exp_3 = $("#pago_exp_3 option:selected").val();
        let fecha_inicio_exp_3 = $("#fecha_inicio_exp_3").val();
        let fecha_fin_exp_3 = $("#fecha_fin_exp_3").val();
        let hora_inicio_exp_3 = $("#hora_inicio_exp_3").val();
        let hora_fin_exp_3 = $("#hora_fin_exp_3").val();   
        let dias_impartir_exp_3 = $("#dias_impartir_exp_3").val();
        let observaciones_exp_3 = $("#observaciones_exp_3").val();

        //Experto especialista 4
        let exp_especialista_4 = $("#exp_especialista_4 option:selected").val();
        let horas_4 = $("#horas_4").val();
        let tipo_experto_4 = $("#tipo_experto_4 option:selected").val();
        let pago_exp_4 = $("#pago_exp_4 option:selected").val();
        let fecha_inicio_exp_4 = $("#fecha_inicio_exp_4").val();
        let fecha_fin_exp_4 = $("#fecha_fin_exp_4").val();
        let hora_inicio_exp_4 = $("#hora_inicio_exp_4").val();
        let hora_fin_exp_4 = $("#hora_fin_exp_4").val();   
        let dias_impartir_exp_4 = $("#dias_impartir_exp_4").val();
        let observaciones_exp_4 = $("#observaciones_exp_4").val();

        //Experto especialista 4
        let exp_especialista_5 = $("#exp_especialista_5 option:selected").val();
        let horas_5 = $("#horas_5").val();
        let tipo_experto_5 = $("#tipo_experto_5 option:selected").val();
        let pago_exp_5 = $("#pago_exp_5 option:selected").val();
        let fecha_inicio_exp_5 = $("#fecha_inicio_exp_5").val();
        let fecha_fin_exp_5 = $("#fecha_fin_exp_5").val();
        let hora_inicio_exp_5 = $("#hora_inicio_exp_5").val();
        let hora_fin_exp_5 = $("#hora_fin_exp_5").val();   
        let dias_impartir_exp_5 = $("#dias_impartir_exp_5").val();
        let observaciones_exp_5 = $("#observaciones_exp_5").val();
        let institucion = $("#institucionSelect option:selected").val();
        let sede = $("#sedeSelect option:selected").val();
        // console.log("Institución seleccionada: " + institucion);

        
        if(validarDatos(nombre, clave, nombre_cuota, id_temario, modalidad, horas, programa, cuota_particular, honorario_experto, cuota_hora, cuota_grupo, cupo, fecha_inicio, fecha_fin, hora_inicio, hora_fin, dias_impartir, observaciones)){
            registrarArranqueCurso(nombre, clave, nombre_cuota, id_temario, modalidad, horas, programa, cuota_particular, honorario_experto, cuota_hora, cuota_grupo, cupo, fecha_inicio, fecha_fin, hora_inicio, hora_fin, dias_impartir, observaciones, 
                                   exp_especialista_1, horas_1, tipo_experto_1, pago_exp_1, fecha_inicio_exp_1, fecha_fin_exp_1, hora_inicio_exp_1, hora_fin_exp_1, dias_impartir_exp_1, observaciones_exp_1,
                                   exp_especialista_2, horas_2, tipo_experto_2, pago_exp_2, fecha_inicio_exp_2, fecha_fin_exp_2, hora_inicio_exp_2, hora_fin_exp_2, dias_impartir_exp_2, observaciones_exp_2,
                                   exp_especialista_3, horas_3, tipo_experto_3, pago_exp_3, fecha_inicio_exp_3, fecha_fin_exp_3, hora_inicio_exp_3, hora_fin_exp_3, dias_impartir_exp_3, observaciones_exp_3,
                                   exp_especialista_4, horas_4, tipo_experto_4, pago_exp_4, fecha_inicio_exp_4, fecha_fin_exp_4, hora_inicio_exp_4, hora_fin_exp_4, dias_impartir_exp_4, observaciones_exp_4,
                                   exp_especialista_5, horas_5, tipo_experto_5, pago_exp_5, fecha_inicio_exp_5, fecha_fin_exp_5, hora_inicio_exp_5, hora_fin_exp_5, dias_impartir_exp_5, observaciones_exp_5, institucion, sede);
        }
        
    });


    function registrarArranqueCurso(nombre, clave, nombre_cuota, id_temario, modalidad, horas, programa, cuota_particular, honorario_experto, cuota_hora, cuota_grupo, cupo, fecha_inicio, fecha_fin, hora_inicio, hora_fin, dias_impartir, observaciones, 
                                   exp_especialista_1, horas_1, tipo_experto_1, pago_exp_1, fecha_inicio_exp_1, fecha_fin_exp_1, hora_inicio_exp_1, hora_fin_exp_1, dias_impartir_exp_1, observaciones_exp_1,
                                   exp_especialista_2, horas_2, tipo_experto_2, pago_exp_2, fecha_inicio_exp_2, fecha_fin_exp_2, hora_inicio_exp_2, hora_fin_exp_2, dias_impartir_exp_2, observaciones_exp_2,
                                   exp_especialista_3, horas_3, tipo_experto_3, pago_exp_3, fecha_inicio_exp_3, fecha_fin_exp_3, hora_inicio_exp_3, hora_fin_exp_3, dias_impartir_exp_3, observaciones_exp_3,
                                   exp_especialista_4, horas_4, tipo_experto_4, pago_exp_4, fecha_inicio_exp_4, fecha_fin_exp_4, hora_inicio_exp_4, hora_fin_exp_4, dias_impartir_exp_4, observaciones_exp_4,
                                   exp_especialista_5, horas_5, tipo_experto_5, pago_exp_5, fecha_inicio_exp_5, fecha_fin_exp_5, hora_inicio_exp_5, hora_fin_exp_5, dias_impartir_exp_5, observaciones_exp_5, institucion, sede) {
  
        // AJAX
        $.ajax({
            method: "POST",
            url: "../class/arranque/crear_arranque_curso.php",        
            async: false,
            data: {
                nombre: nombre,
                clave: clave,
                nombre_cuota: nombre_cuota,
                id_temario: id_temario,
                modalidad: modalidad,
                horas: horas,
                programa: programa,
                cuota_particular: cuota_particular,
                honorario_experto: honorario_experto,
                cuota_hora: cuota_hora,
                cuota_grupo: cuota_grupo,
                cupo: cupo,
                fecha_inicio: fecha_inicio,
                fecha_fin: fecha_fin,
                hora_inicio: hora_inicio,
                hora_fin: hora_fin,
                dias_impartir: dias_impartir,
                observaciones: observaciones,

                exp_especialista_1: exp_especialista_1,
                horas_1: horas_1,
                tipo_experto_1: tipo_experto_1,
                pago_exp_1: pago_exp_1,
                fecha_inicio_exp_1: fecha_inicio_exp_1,
                fecha_fin_exp_1: fecha_fin_exp_1,
                hora_inicio_exp_1: hora_inicio_exp_1,
                hora_fin_exp_1: hora_fin_exp_1,
                dias_impartir_exp_1: dias_impartir_exp_1,
                observaciones_exp_1: observaciones_exp_1,

                exp_especialista_2: exp_especialista_2,
                horas_2: horas_2,
                tipo_experto_2: tipo_experto_2,
                pago_exp_2: pago_exp_2,
                fecha_inicio_exp_2: fecha_inicio_exp_2,
                fecha_fin_exp_2: fecha_fin_exp_2,
                hora_inicio_exp_2: hora_inicio_exp_2,
                hora_fin_exp_2: hora_fin_exp_2,
                dias_impartir_exp_2: dias_impartir_exp_2,
                observaciones_exp_2: observaciones_exp_2,

                exp_especialista_3: exp_especialista_3,
                horas_3: horas_3,
                tipo_experto_3: tipo_experto_3,
                pago_exp_3: pago_exp_3,
                fecha_inicio_exp_3: fecha_inicio_exp_3,
                fecha_fin_exp_3: fecha_fin_exp_3,
                hora_inicio_exp_3: hora_inicio_exp_3,
                hora_fin_exp_3: hora_fin_exp_3,
                dias_impartir_exp_3: dias_impartir_exp_3,
                observaciones_exp_3: observaciones_exp_3,

                exp_especialista_4: exp_especialista_4,
                horas_4: horas_4,
                tipo_experto_4: tipo_experto_4,
                pago_exp_4: pago_exp_4,
                fecha_inicio_exp_4: fecha_inicio_exp_4,
                fecha_fin_exp_4: fecha_fin_exp_4,
                hora_inicio_exp_4: hora_inicio_exp_4,
                hora_fin_exp_4: hora_fin_exp_4,
                dias_impartir_exp_4: dias_impartir_exp_4,
                observaciones_exp_4: observaciones_exp_4,

                exp_especialista_5: exp_especialista_5,
                horas_5: horas_5,
                tipo_experto_5: tipo_experto_5,
                pago_exp_5: pago_exp_5,
                fecha_inicio_exp_5: fecha_inicio_exp_5,
                fecha_fin_exp_5: fecha_fin_exp_5,
                hora_inicio_exp_5: hora_inicio_exp_5,
                hora_fin_exp_5: hora_fin_exp_5,
                dias_impartir_exp_5: dias_impartir_exp_5,
                observaciones_exp_5: observaciones_exp_5,
                institucion: institucion,
                sede: sede
            },
            success: function(data) {  // Respuesta del servidor
                let datos = JSON.parse(data);  // Convertimos la respuesta en un objeto
                console.log(data); 
                if (datos.estatus) {
                    Swal.fire({ 
                        title: datos.mensaje,
                        //text: "Por favor captura un usuario diferente para un registro exitoso.",
                        confirmButtonText: 'Aceptar',
                        icon: 'success',
                        confirmButtonColor: '#28a745'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirmas
                            $(location).attr('href','../views/menu_arranque_curso.php');
                        }
                    });
                }else{
                    Swal.fire({ 
                        title: datos.mensaje,
                        confirmButtonText: 'Aceptar', 
                        icon: 'info',
                        confirmButtonColor: '#dc3741'
                    })
                }
                
            }, // Fin respuesta del servidor
            error: function(jqXHR, textStatus, errorThrown) {
                console.log("Error en la petición: ", textStatus, errorThrown);
                Swal.fire({
                    title: 'Error en la solicitud',
                    text: 'Hubo un error al procesar la solicitud. Inténtalo más tarde.',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            }
        }); // Fin ajax
    }


    muestraCursosBase();
    muestraCursos(); 
    muestraCuotas();
    muestraExpertos()
    muestraInstituciones();
    muestraSedes();
    //muestraInfoCursoInicial();

});