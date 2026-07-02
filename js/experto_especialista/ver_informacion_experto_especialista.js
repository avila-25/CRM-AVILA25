$(document).ready(function() {

    id_usuario = localStorage.getItem("id_usuario");

    let secc_formulario = $("#formulario");
    let secc_info_personal = $("#informacion_personal");
    let secc_info_contacto = $("#informacion_contacto");
    let secc_pago = $("#informacion_pago"); 
    let secc_datos_academicos = $("#datos_academicos");
    let secc_botones = $("#botones_form");
    let idContenedorRow = "";
    let cambio_datos = false;       //Bandera por si usuario realizó cambios en formulario
    let correo_valido = false;
    let correo_cursos_valido = false;
    let actualizar_fotografia = false;
    let actualizar_rfc = false;
    let actualizar_curp = false;
    let actualizar_ine = false;
    let actualizar_proveedor = false;
    let actualizar_contratacion = false;
    let actualizar_titulo = false;
    let actualizar_cedula = false; 

    //Al inciciar la pagina se buscan los campos con clase input_area_tematica para agregar lista de area tematica (Cursos-Diplomados)
    $(".input_area_tematica").each(function () {
        let idElemento = $(this).attr("id");                          //Obteniendo nombre de ID del campo seleccionado
        let arr_nom_id = idElemento.split("_");                       //Separando nombre de ID para almacenar en arreglo
        let num_elemento_id = String(arr_nom_id[arr_nom_id.length-1]);      //Obteniendo el ultimo elemento del arreglo para obgtener el numero de hijo del elemento
        let nom_id_campo = "#area_tematica_"+num_elemento_id;
        muestraAreaCursoDiplomado(nom_id_campo);
    });
   

    //Al inciciar la pagina se buscan los campos con clase input_anio_cursos para agregar lista de ultimos 2 años a elegir (Cursos-Diplomados)
    /*
    $(".input_anio_cursos").each(function () {
        let idElemento = $(this).attr("id");         //Obteniendo nombre de ID del campo seleccionado
        let arr_nom_id = idElemento.split("_");      //Separando nombre de ID para almacenar en arreglo
        let num_elemento_id = String(arr_nom_id[arr_nom_id.length-1]);      //Obteniendo el ultimo elemento del arreglo para obgtener el numero de hijo del elemento
        let nom_id_campo = "anio_curso_"+num_elemento_id;

        // JavaScript para establecer el año actual y el año anterior en un <select>
        const selectAnio = document.getElementById(nom_id_campo);
        const currentYear = new Date().getFullYear(); // Obtiene el año actual

        // Agregar opciones de año al <select>
        for (let year = currentYear - 1; year <= currentYear; year++) {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = year;
            selectAnio.appendChild(option);
        }
    });
    */ 
    
    //Validacion correo principal en tiempo real, (Lo realiza caracter por caracter al ser ingresados por usuario)
    /*
    $("#correo_personal").on("keyup", function() {
        $("#correo_personal_valid").addClass("d-none");
        var re = /([A-Z0-9a-z_-][^@])+?@[^$#<>?]+?\.[\w]{2,4}/.test(this.value);
        if(!re) {   //Correo no valido
            $("#correo_personal_valid").removeClass("d-none");
            $("#correo_personal_valid").removeClass("color_verde");
            $("#correo_personal_valid").addClass("color_rojo");
            $("#correo_personal_valid").text("Correo no válido");
            correo_valido = false;
        } else {   //Correo es valido
            $("#correo_personal_valid").removeClass("d-none");
            $("#correo_personal_valid").addClass("color_verde");
            $("#correo_personal_valid").removeClass("color_rojo");
            $("#correo_personal_valid").text("Correo válido");
            correo_valido = true;
        }
    });  //Fin validacion correo en tiempo real
    */
    /*
    //Validacion correo para cursos en tiempo real, (Lo realiza caracter por caracter al ser ingresados por usuario)
    $("#correo_cursos").on("keyup", function() {
        $("#correo_cursos_valid").addClass("d-none");
        var re = /([A-Z0-9a-z_-][^@])+?@[^$#<>?]+?\.[\w]{2,4}/.test(this.value);
        if(!re) {   //Correo no valido
            $("#correo_cursos_valid").removeClass("d-none");
            $("#correo_cursos_valid").removeClass("color_verde");
            $("#correo_cursos_valid").addClass("color_rojo");
            $("#correo_cursos_valid").text("Correo no válido");
            correo_cursos_valido = false;
        } else {   //Correo es valido
            $("#correo_cursos_valid").removeClass("d-none");
            $("#correo_cursos_valid").addClass("color_verde");
            $("#correo_cursos_valid").removeClass("color_rojo");
            $("#correo_cursos_valid").text("Correo válido");
            correo_cursos_valido = true;
        }
    });  //Fin validacion correo en tiempo real
    */


    function validarCorreo() {
        var correo = $("#correo_personal").val();
        var re = /^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,4}$/i.test(correo);

        if (!re) {   // Correo no válido
            $("#correo_personal_valid").removeClass("d-none color_verde").addClass("color_rojo").text("Correo no válido");
            correo_valido = false;
        } else {   // Correo válido
            $("#correo_personal_valid").removeClass("d-none color_rojo").addClass("color_verde").text("Correo válido");
            correo_valido = true;
        }
    }

    function validarCorreoCursos() {
        var correo = $("#correo_cursos").val();
        var re = /^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,4}$/i.test(correo);

        if (!re) {   // Correo no válido
            $("#correo_cursos_valid").removeClass("d-none color_verde").addClass("color_rojo").text("Correo no válido");
            correo_cursos_valido = false;
        } else {   // Correo válido
            $("#correo_cursos_valid").removeClass("d-none color_rojo").addClass("color_verde").text("Correo válido");
            correo_cursos_valido = true;
        }
    }

    // Validar en tiempo real cuando el usuario escriba
    $("#correo_personal").on("keyup", validarCorreo);

    // Validar en tiempo real cuando el usuario escriba
    $("#correo_cursos").on("keyup", validarCorreoCursos);

    
    //Clic Card Informacion Personal
    $("#card_info_personal").on("click", function(e){
        
        ocultaFormularios();                                                           //Ocultando y mostrando formularios correspondientes
        secc_formulario.removeClass("d-none");                                    
        secc_info_personal.removeClass("d-none");
        secc_botones.removeClass("d-none");
        $('#card_info_personal div:first').addClass("background-blue-clic");            //Agregando color fondo a Card
        $('#card_info_contacto div:first').removeClass("background-blue-clic");         //Quitando color fondo a Card
        $('#card_info_pago div:first').removeClass("background-blue-clic");             //Agregando color fondo a Card
        $('#card_datos_academicos div:first').removeClass("background-blue-clic");      //Quitando color fondo a Card
    });   //FIN clic Card Informacion Personal

    //Clic Card Informacion Contacto
    $("#card_info_contacto").on("click", function(e){
        
        ocultaFormularios();                                                           //Ocultando y mostrando formularios correspondientes
        secc_formulario.removeClass("d-none");                                       
        secc_info_contacto.removeClass("d-none");
        secc_botones.removeClass("d-none");
        $('#card_info_personal div:first').removeClass("background-blue-clic");         //Quitando color fondo a Card
        $('#card_info_contacto div:first').addClass("background-blue-clic");            //Agregando color fondo a Card}
        $('#card_info_pago div:first').removeClass("background-blue-clic");             //Agregando color fondo a Card
        $('#card_datos_academicos div:first').removeClass("background-blue-clic");      //Quitando color fondo a Card
    });

    //Clic Card Informacion Pago
    $("#card_info_pago").on("click", function(e){
        
        ocultaFormularios();                                                           //Ocultando y mostrando formularios correspondientes
        secc_formulario.removeClass("d-none");                                      
        secc_pago.removeClass("d-none");
        secc_botones.removeClass("d-none");
        $('#card_info_personal div:first').removeClass("background-blue-clic");         //Quitando color fondo a Card
        $('#card_info_contacto div:first').removeClass("background-blue-clic");         //Quitando color fondo a Card}
        $('#card_info_pago div:first').addClass("background-blue-clic");                //Agregando color fondo a Card
        $('#card_datos_academicos div:first').removeClass("background-blue-clic");      //Quitando color fondo a Card
    });

    //Clic Card Datos Académicos
    $("#card_datos_academicos").on("click", function(e){

        ocultaFormularios();                                                           //Ocultando y mostrando formularios correspondientes
        secc_formulario.removeClass("d-none");                                    
        secc_datos_academicos.removeClass("d-none");
        secc_botones.removeClass("d-none");
        $('#card_info_personal div:first').removeClass("background-blue-clic");        //Quitando color fondo a Card
        $('#card_info_contacto div:first').removeClass("background-blue-clic");        //Quitando color fondo a Card}
        $('#card_info_pago div:first').removeClass("background-blue-clic");            //Agregando color fondo a Card
        $('#card_datos_academicos div:first').addClass("background-blue-clic");        //Quitando color fondo a Card
    });

    //SI usuario elige una opcion del campo area tematica Cursos Diplomados
    $(document).on("change", ".input_area_tematica", function() {
        let idElemento = $(this).attr("id");         //Obteniendo nombre de ID del campo seleccionado
        let arr_nom_id = idElemento.split("_");      //Separando nombre de ID para almacenar en arreglo
        let num_elemento_id = String(arr_nom_id[arr_nom_id.length-1]);      //Obteniendo el ultimo elemento del arreglo para obgtener el numero de hijo del elemento
        let nom_id_campo = "#area_tematica_"+num_elemento_id;               //Concatenando el nombre del ID del input correspondiente
        let nom_area = $(nom_id_campo+" option:selected").attr("name");
        let arreglo_area = nom_area.split("-");    //En el arreglo en posicion 0 se alamcena nombre de area tematica, en posicion 2 se guarda tipo (curso o diplomado)
        if(arreglo_area[1] === "curso"){
            muestraCursos(num_elemento_id);
        }else{
            muestraDiplomados(num_elemento_id);
        }
    });

    //Usuario elige opcion de curso o diplomado
    $(document).on("change", ".input_curso_diplomado", function() {
        let idElemento = $(this).attr("id");         //Obteniendo nombre de ID del campo seleccionado
        let arr_nom_id = idElemento.split("_");      //Separando nombre de ID para almacenar en arreglo
        let num_elemento_id = String(arr_nom_id[arr_nom_id.length-1]);      //Obteniendo el ultimo elemento del arreglo para obgtener el numero de hijo del elemento
        let nom_id_campo = "#area_tematica_"+num_elemento_id;               //Concatenando el nombre del ID del input correspondiente
        //alert(nom_id_campo);
        let nom_curso_diplomado = $(nom_id_campo+" option:selected").attr("name");   
        let arreglo_curso_diplomado = nom_curso_diplomado.split("-");    //En el arreglo en posicion 0 se alamcena nombre de area tematica, en posicion 2 se guarda tipo (curso o diplomado)
        if(arreglo_curso_diplomado[1] === "curso"){
            muestraNivelCursos(num_elemento_id);
        }else{
            muestraNivelDiplomados(num_elemento_id);
        }
    })
    

    function muestraAreaCursoDiplomado(nom_id_campo){
        let areas_cursos = "";
        let areas_diplomados = "";
        let lista_areas = "";

        $.ajax({ 
            method: "GET",
            url: "../class/experto_especialista/busca_areas_curso_lista.php",
            async: false,
            success: function(data){
                //alert(data);
                areas_cursos = JSON.parse(data);
            }
        });

        $.ajax({
            method: "GET",
            url: "../class/experto_especialista/busca_areas_diplomado_lista.php",
            async: false,
            success: function(data){
                areas_diplomados = JSON.parse(data);
                //alert("nom_id_campo -> " + nom_id_campo + "RESULT -> " + areas_cursos + " DOS -> " + areas_diplomados);
            }
        });

        lista_areas = "<option selected='' disabled='' value=''>---- Cursos ----</option>" + areas_cursos + "<option selected='' disabled='' value=''>---- Diplomados ----</option>" + areas_diplomados;
        $(nom_id_campo).html(lista_areas);
    }    //Fin areas tematicas del curso y dilpomados


    //Obtiene la lista de todos los cursos y diplomados de la BD
    function muestraCursosDiplomados(nom_id_campo){
        let cursos = "";
        let diplomados = "";
        let lista_areas = "";

        $.ajax({
            method: "GET",
            url: "../class/experto_especialista/busca_cursos_lista.php", 
            async: false,
            success: function(data){
                //alert(data);
                cursos = JSON.parse(data);
            }
        });

        $.ajax({
            method: "GET",
            url: "../class/experto_especialista/busca_diplomados_lista.php", 
            async: false,
            success: function(data){
                //alert(data);
                diplomados = JSON.parse(data);
            }
        });

        lista_areas = "<option selected='' disabled='' value=''>---- Cursos ----</option>" + cursos + "<option selected='' disabled='' value=''>---- Diplomados ----</option>" + diplomados;
        $(nom_id_campo).html(lista_areas);
    }    //Fin muestra cursos y dilpomados
    

    function muestraCursos(num_elemento_id){
        let lista_cursos = "";
        $.ajax({
            method: "GET",
            url: "../class/experto_especialista/busca_cursos_lista.php", 
            async: false,
            success: function(data){
                //alert(data);
                lista_cursos = JSON.parse(data);
                $("#curso_diplomado_"+num_elemento_id).html(lista_cursos);
            }
        });
    }

    function muestraDiplomados(num_elemento_id){
        let lista_diplommados = "";
        $.ajax({
            method: "GET",
            url: "../class/experto_especialista/busca_diplomados_lista.php",
            async: false, 
            success: function(data){
                //alert(data);
                lista_diplommados = JSON.parse(data);
                $("#curso_diplomado_"+num_elemento_id).html(lista_diplommados);
            }
        });
    }

    function muestraNivelCursos(num_elemento_id){
        let nivel_cursos = "";
        $.ajax({ 
            method: "GET",
            url: "../class/experto_especialista/busca_nivel_cursos_lista.php", 
            async: false,
            success: function(data){
                //alert(data);
                nivel_cursos = JSON.parse(data);
                $("#nivel_"+num_elemento_id).html(nivel_cursos);
            }
        });
    }

    function muestraNivelDiplomados(num_elemento_id){
        let nivel_diplomados = "";
        $.ajax({
            method: "GET",
            url: "../class/experto_especialista/busca_nivel_diplomados_lista.php", 
            async: false,
            success: function(data){
                //alert(data);
                nivel_diplomados = JSON.parse(data);
                $("#nivel_"+num_elemento_id).html(nivel_diplomados);
            }
        });
    }

    function muestraNivelCursosDiplomados(nom_id_campo){
        let cursos = "";
        let diplomados = "";
        let lista_niveles = "";

        $.ajax({
            method: "GET",
            url: "../class/experto_especialista/busca_nivel_cursos_lista.php", 
            async: false,
            success: function(data){
                //alert(data);
                cursos = JSON.parse(data);
            }
        });

        $.ajax({
            method: "GET",
            url: "../class/experto_especialista/busca_nivel_diplomados_lista.php", 
            async: false,
            success: function(data){
                //alert(data);
                diplomados = JSON.parse(data);
            }
        });

        lista_niveles = "<option selected='' disabled='' value=''>---- Cursos ----</option>" + cursos + "<option selected='' disabled='' value=''>---- Diplomados ----</option>" + diplomados;
        $(nom_id_campo).html(lista_niveles);

    }

    function ocultaFormularios(){
        secc_info_personal.addClass("d-none");
        secc_info_contacto.addClass("d-none");
        secc_pago.addClass("d-none");
        secc_datos_academicos.addClass("d-none");
        secc_botones.addClass("d-none");
    }

    //Muestra los datos de grado academico del usuario en formulario
    function muestraInfoPersonal(){
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST", 
            url: "../class/experto_especialista/muestra_informacion_personal.php",     
            async: false, 
            data:{
                id_usuario: id_usuario 
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                console.log("DATOS INFORMACION PERSONAL -> " + data);

                if(datos.estatus){

                    //Seccion Fomrulario "Informacion Personal"
                    $("#nombre").val(datos.nombre);
                    $("#primer_apellido").val(datos.primer_apellido);
                    $("#segundo_apellido").val(datos.segundo_apellido);
                    $("#fecha_nacimiento").val(datos.fecha_nac);
                    $("#nacionalidad").val(datos.nacionalidad);  
                    
                    if(datos.fotografia != null){         //Si no tiene fotografia precargada entonces no se muestra link para ver fotogrfia
                        const fileLink = `<a href="${datos.fotografia}" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="foto_cargada" value="${datos.fotografia}">Ver fotografía cargada previamente</a>`;
                        $('#file_foto').before(fileLink);
                    }

                    if(datos.horario != null){
                        $(`input[name="turno"][value="${datos.horario}"]`).prop('checked', true);
                    }

                    if(datos.dias_disponibles != null){
                        const diasArray = datos.dias_disponibles.split(',').map(dia => dia.trim()); // Elimina espacios extra
                        diasArray.forEach(dia => {
                            $(`input[name="dias[]"][value="${dia}"]`).prop('checked', true);
                        });
                    }

                    if(datos.modalidad_cursos != null){
                        const modalida_arr = datos.modalidad_cursos.split(',').map(modalida => modalida.trim()); // Elimina espacios extra
                        modalida_arr.forEach(modalida => {
                            $(`input[name="modalidad[]"][value="${modalida}"]`).prop('checked', true);
                        });
                    }
                    
                    //Sección Formulario "Informacion de contacto"
                    $("#calle").val(datos.calle);
                    $("#num_exterior").val(datos.num_exterior);
                    $("#num_interior").val(datos.num_interior);
                    $("#colonia").val(datos.colonia);
                    $("#delegación_municipio").val(datos.delegacion);
                    $("#cod_postal").val(datos.codigo_postal);
                    $("#estado").val(datos.estado);
                    $("#tel_principal").val(datos.telefono_principal);
                    $("#tel_recados").val(datos.telefono_recados);
                    $("#correo_personal").val(datos.correo_principal);
                    $("#correo_cursos").val(datos.correo_cursos);

                    //Seccion Formulario "Datos Academicos"
                    $("#ocupacion_actual").val(datos.ocupacion);

                    valido = true;
                }else{      //Hubo un error al intentar mostrar la información
                    Swal.fire({
                        title: dato.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/actualizar_perfil_experto_especialista.php');
                        }
                    });
                    valido = false
                }
            }
        });
        return valido;
    }   //FIN muestraGradosAcademicos()

     //Muestra los datos de grado academico del usuario en formulario
    function muestraInfoPagos(){
        let valido = false;
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST",
            url: "../class/experto_especialista/muestra_informacion_pagos.php",   
            async: false,
            data:{
                id_usuario: id_usuario 
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                //alert(data);
                let datos = JSON.parse(data);
                console.log("DATOS INFORMACION PAGOS -> " + data);

                if(datos.estatus){

                    $("#rfc").val(datos.rfc);
                    $("#curp").val(datos.curp);

                    if(datos.archivo_rfc != null){           //Si no tiene RFC precargada entonces no se muestra link para ver RFC
                        const fileLink_1 = `<a href="${datos.archivo_rfc}" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="archivo_rfc_cargado" value="${datos.archivo_rfc}">Ver RFC previamente cargado</a>`;
                        $('#file_rfc').before(fileLink_1);
                    }

                    if(datos.archivo_curp != null){           //Si no tiene CURP precargada entonces no se muestra link para ver CURP
                        const fileLink_2 = `<a href="${datos.archivo_curp}" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="archivo_curp_cargado" value="${datos.archivo_curp}">Ver CURP previamente cargado</a>`;
                        $('#file_curp').before(fileLink_2);
                    }

                    $("#ine").val(datos.ine);
                    $("#prov_unam").val(datos.proveedor_unam);

                    if(datos.archivo_ine != null){           //Si no tiene INE precargada entonces no se muestra link para ver INE
                        const fileLink_3 = `<a href="${datos.archivo_ine}" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="archivo_ine_cargado" value="${datos.archivo_ine}">Ver INE previamente cargado</a>`;
                        $('#file_ine').before(fileLink_3);
                    }

                    if(datos.archivo_proveedor_unam != null){           //Si no tiene PROVEEDOR precargada entonces no se muestra link para ver PROVEEDOR
                        const fileLink_4 = `<a href="${datos.archivo_proveedor_unam}" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="archivo_proveedor_cargado" value="${datos.archivo_proveedor_unam}">Ver Archivo previamente cargado</a>`;
                        $('#file_prov_unam').before(fileLink_4);
                    }

                    if(datos.tipo_contratacion != null){
                        $(`input[name="contratacion"][value="${datos.tipo_contratacion}"]`).prop('checked', true);
                    }

                    if(datos.archivo_tipo_contratacion != null){           //Si no tiene contratación precargada entonces no se muestra link para ver PROVEEDOR
                        const fileLink_5 = `<a href="${datos.archivo_tipo_contratacion}" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="archivo_contratacion_cargado" value="${datos.archivo_tipo_contratacion}">Ver Contratación previamente cargado</a>`;
                        $('#file_contratacion').before(fileLink_5);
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
                            $(location).attr('href','../vistas/actualizar_perfil_experto_especialista.php');
                        }
                    });
                    valido = false
                }

            }
        })
        return valido;
    }     //FIN muestraInfoPagos()

    function muestraGradoAcademicoCarrera(){
        let valido = false;
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST",
            url: "../class/experto_especialista/muestra_grado_academico_carrera.php",  
            async: false,
            data:{
                id_usuario: id_usuario 
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                console.log("DATOS INFORMACION GRADO ACADEMICO CARRERA -> " + data);

                if(datos.estatus){

                    $("#grado_estudios").val(datos.grado_estudios);
                    $("#status_estudios").val(datos.estatus_estudios);
                    $("#escuela").val(datos.escuela);
                    $("#carrera").val(datos.carrera);
                    $("#num_cedula").val(datos.numero_cedula);

                    if(datos.archivo_titulo != null){           //Si no tiene contratación precargada entonces no se muestra link para ver PROVEEDOR
                        const Link_1 = `<a href="${datos.archivo_titulo}" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="archivo_titulo_cargado" value="${datos.archivo_titulo}">Ver Título previamente cargado</a>`;
                        $('#titulo_profesional').before(Link_1);
                    }

                    if(datos.archivo_cedula != null){           //Si no tiene contratación precargada entonces no se muestra link para ver PROVEEDOR
                        const Link_2 = `<a href="${datos.archivo_cedula}" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="archivo_cedula_cargado" value="${datos.archivo_cedula}">Ver Cédula previamente cargada</a>`;
                        $('#cedula_profesional').before(Link_2);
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
                            $(location).attr('href','../vistas/actualizar_perfil_experto_especialista.php');
                        }
                    });
                    valido = false
                }

            }
        })
        return valido;
    }    //FIN muestraGradoAcademicoCarrera()

    function muestraCursosExtracurriculares(){
        let valido = false;
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST",
            url: "../class/experto_especialista/muestra_cursos_extracurriculares.php", 
            async: false,
            data:{
                id_usuario: id_usuario 
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                console.log("DATOS INFORMACION CURSOS EXTRACURRICULARES -> " + data);
                //console.log(datos.estatus + " ---> " + datos.mensaje);
                
                if(datos.estatus){
                    let cont_curso = 0;

                    // Contar las claves que corresponden a cursos
                    for (let a in datos) {
                        if (a.startsWith('curso_')) { // Si la clave empieza con 'curso_'
                            cont_curso++; // Incrementar el contador
                        }
                    }
                    //console.log(`Número total de cursos: ${cont_curso}`);

                    if(cont_curso >= 1){ 
                        let i = 1;    //COntador para referenciar id de etiquetas
                        let nueva_seccion_curso = "";

                        $("#seccion_cursos_extracurricular").empty();    //Eliminando los hijos (seccion de curso que viene por default)
                        for (let key in datos) {
                            if (key.startsWith('curso_')) { // Filtrar las claves que empiezan con 'curso_'
                                //console.log(`Clave: ${key}`);
                                //console.log(`id_curso: ${datos[key].id_curso}`); 
                                //console.log(`nombre_curso: ${datos[key].nombre_curso}`); 
                                //console.log(`anio: ${datos[key].anio}`); 
                                //console.log(`tipo_curso: ${datos[key].tipo_curso}`);
                                //console.log(`archivo_curso: ${datos[key].archivo_curso}`); 

                                nueva_seccion_curso = '<div class="row" id="seccion_cursos_extra_'+i+'" value="'+`${datos[key].id_curso}`+'"><div class="col-md-12 col-sm-12" style="border-top: 1px dotted #004179; border-width: 3px;"><div class="form-group bottom20 d-flex justify-content-between align-items-center"><h5 style="padding-top: 2rem;">Curso #'+i+':</h5><button type="button" class="btn-borrar" id="btn_eliminar_curso_extra"><i class="fas fa-trash"></i></button></div></div><div class="col-md-3 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Curso extracurricular:</label><input class="form-control" type="text" id="nom_curso_extra_'+i+'" value="" placeholder="Nombre del curso" '+`${datos[key].bloquear}`+'></div></div><div class="col-md-1 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Año:</label><input class="form-control" type="number" min="2023" max="2035" '+`${datos[key].bloquear}`+' id="anio_curso_'+i+'"></div></div><div class="col-md-3 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Tipo de curso:</label><select class="text_lista" '+`${datos[key].bloquear}`+' id="tipo_curso_'+i+'"><option value="" selected disabled> Elige una opción...</option><option value="Técnico">Técnico</option><option value="Formación docente">Formación docente</option><option value="Derechos humanos y equidad de género">Derechos humanos y equidad de género</option></select> </div></div><div class="col-md-5 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Documento obtenido (formato PDF máximo 5 MB):</label><input type="file" name="doc_curso_'+i+'" id="file_curso_extra_'+i+'" accept=".pdf" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;" '+`${datos[key].bloquear}`+'></div></div></div>';
                                $("#seccion_cursos_extracurricular").append(nueva_seccion_curso);  
                                let nom_id_campo = "anio_curso_"+i;

                                /*
                                // JavaScript para establecer el año actual y el año anterior en un <select>
                                const selectAnio = document.getElementById(nom_id_campo);
                                const currentYear = new Date().getFullYear(); // Obtiene el año actual

                                // Agregar opciones de año al <select>
                                for (let year = currentYear - 1; year <= currentYear; year++) {
                                    const option = document.createElement('option');
                                    option.value = year;
                                    option.textContent = year;
                                    selectAnio.appendChild(option);
                                }   
                                */

                                if(`${datos[key].archivo_curso}` != null){           //Si no tiene contratación precargada entonces no se muestra link para ver PROVEEDOR
                                    const Link_1 = `<a href="${datos[key].archivo_curso}" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="archivo_curso_extra_cargado_${i}" value="${datos[key].archivo_curso}">Ver Curso previamente cargado</a>`;
                                    $('#file_curso_extra_'+i).before(Link_1);
                                }

                                $("#nom_curso_extra_"+i).val(`${datos[key].nombre_curso}`);
                                $("#anio_curso_"+i).val(`${datos[key].anio}`);
                                $("#tipo_curso_"+i).val(`${datos[key].tipo_curso}`);
                            
                                i++;
                                valido = true;
                            }
                        }
                    }
                }else{      //Hubo un error al intentar mostrar la información
                    Swal.fire({
                        title: dato.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/actualizar_perfil_experto_especialista.php');
                        }
                    });
                    valido = false
                }

            }
        })
        return valido;
    }      //FIN muestraCursosExtracurriculares()

    function muestraCertificaciones(){
        let valido = false;
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST",
            url: "../class/experto_especialista/muestra_certificaciones.php",  
            async: false,
            data:{
                id_usuario: id_usuario 
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                console.log("DATOS INFORMACION CERTIFICACIONES -> " + data);
                //console.log(datos.estatus + " ---> " + datos.mensaje);
                
                if(datos.estatus){
                    let cont_certificacion = 0;

                    // Contar las claves que corresponden a certificaciones
                    for (let a in datos) {
                        if (a.startsWith('seccion_certificacion_')) { // Si la clave empieza con 'curso_'
                            cont_certificacion++; // Incrementar el contador
                        }
                    }
                    //console.log(`Número total de cursos: ${cont_certificacion}`);

                    if(cont_certificacion >= 1){
                        let i = 1;    //COntador para referenciar id de etiquetas
                        let nueva_seccion_certificacion = "";

                        $("#seccion_certificaciones_obtenidas").empty();    //Eliminando los hijos (seccion de curso que viene por default)
                        for (let key in datos) {
                            if (key.startsWith('seccion_certificacion_')) { // Filtrar las claves que empiezan con 'curso_'

                                nueva_seccion_certificacion = '<div class="row" id="seccion_certificacion_'+i+'" value="'+`${datos[key].id_certificacion}`+'"><div class="col-md-12 col-sm-12" style="border-top: 1px dotted #004179; border-width: 3px;"><div class="form-group bottom20 d-flex justify-content-between align-items-center"><h5 style="padding-top: 2rem;">Certificación #'+i+':</h5><button type="button" class="btn-borrar" id="btn_eliminar_certificacion"><i class="fas fa-trash"></i></button></div></div><div class="col-md-3 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Nombre de la certificación:</label><input class="form-control" type="text" id="nom_certificado_'+i+'" placeholder="Nombre del curso" '+`${datos[key].bloquear}`+'></div></div><div class="col-md-3 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Año del certificado:</label><input class="form-control" type="number" min="1950" max="2080" '+`${datos[key].bloquear}`+' id="anio_certificado_'+i+'"></div></div><div class="col-md-6 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Documento obtenido (formato PDF máximo 5 MB):</label><input type="file" name="doc_certificado_'+i+'" id="file_certificacion_'+i+'" accept=".pdf" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;" '+`${datos[key].bloquear}`+'></div></div></div>';
                                $("#seccion_certificaciones_obtenidas").append(nueva_seccion_certificacion);  

                                if(`${datos[key].archivo_certificado}` != null){           //Si no tiene contratación precargada entonces no se muestra link para ver PROVEEDOR
                                    const url_1 = `<a href="${datos[key].archivo_certificado}" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="archivo_certificacion_cargado_${i}" value="${datos[key].archivo_certificado}">Ver Certificación previamente cargado</a>`;
                                    $('#file_certificacion_'+i).before(url_1);
                                }

                                $("#nom_certificado_"+i).val(`${datos[key].nombre_certificado}`);
                                $("#anio_certificado_"+i).val(`${datos[key].anio}`);
                            
                                i++;
                                valido = true;
                            }
                        }
                    }
                }else{      //Hubo un error al intentar mostrar la información
                    Swal.fire({
                        title: dato.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/actualizar_perfil_experto_especialista.php');
                        }
                    });
                    valido = false
                }
                
            }
        })
        return valido;
    }      //FIN muestraCertificaciones()

    function muestraTemas(){
        let valido = false;
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST",
            url: "../class/experto_especialista/muestra_lista_temas.php", 
            async: false,
            data:{
                id_usuario: id_usuario 
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                console.log("DATOS INFORMACION LISTA TEMAS -> " + data);
                //console.log(datos.estatus + " ---> " + datos.mensaje);
                
                if(datos.estatus){
                    let cont_temas = 0;

                    // Contar las claves que corresponden a certificaciones
                    for (let a in datos) {
                        if (a.startsWith('secc_tema_')) { // Si la clave empieza con 'secc_tema_'
                            cont_temas++; // Incrementar el contador
                        }
                    }
                    //console.log(`Número total de temas: ${cont_temas}`);

                    if(cont_temas >= 1){
                        let i = 1;    //COntador para referenciar id de etiquetas
                        let nueva_seccion_tema = "";

                        $("#seccion_cursos_diplomados").empty();        //Eliminando los hijos (seccion de tema que viene por default)
                        for (let key in datos) {
                            if (key.startsWith('secc_tema_')) {        //Filtrar las claves que empiezan con 'secc_tema_'

                                nueva_seccion_tema = '<div class="row" id="secc_tema_'+i+'" value="'+`${datos[key].id_tema}`+'" style="margin-top: 1rem;"><div class="col-md-12 col-sm-12" style="border-top: 1px dotted #004179; border-width: 3px;"><div class="form-group bottom20 d-flex justify-content-between align-items-center"><h5 style="padding-top: 2rem;">Tema #'+i+':</h5><button type="button" class="btn-borrar" id="btn_eliminar" value=""><i class="fas fa-trash"></i></button></div></div><div class="col-md-6 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Área Temática:</label><select class="text_lista input_area_tematica" '+`${datos[key].bloquear}`+' id="area_tematica_'+i+'"><option selected="" disabled="" value="" >Elija una opción</option></select> </div></div><div class="col-md-6 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Área Temática:</label><select class="text_lista input_curso_diplomado" '+`${datos[key].bloquear}`+' id="curso_diplomado_'+i+'"><option selected="" disabled="" value="">Elija una opción</option></select></div></div><div class="col-md-4 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Versión</label><input class="form-control" type="text" '+`${datos[key].bloquear}`+' id="version_'+i+'" ></div></div><div class="col-md-4 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Nivel</label><select class="text_lista" '+`${datos[key].bloquear}`+' id="nivel_'+i+'"><option selected="" disabled="" value="">Elija una opción</option></select> </div></div><div class="col-md-4 col-sm-12" style="margin-top: -5px;"><div class="form-group" style="margin-bottom: 5px;"><label>Sistema Operativo:</label></div><div class="form-group bottom20 form-check form-check-inline"><input type="checkbox" '+`${datos[key].bloquear}`+' name="so'+i+'[]" id="check_windows_'+i+'" value="Windows"><label class="form-check-label">Windows &nbsp;&nbsp;&nbsp;</label><input type="checkbox" '+`${datos[key].bloquear}`+' name="so'+i+'[]" id="check_linux_'+i+'" value="Linux"><label class="form-check-label">Linux &nbsp;&nbsp;&nbsp;</label><input  type="checkbox" '+`${datos[key].bloquear}`+' name="so'+i+'[]" id="check_mac_'+i+'" value="Mac"><label class="form-check-label">Mac &nbsp;&nbsp;&nbsp;</label></div></div></div>';
                                $("#seccion_cursos_diplomados").append(nueva_seccion_tema);  

                                    ((index) => {
                                        //mostrando todas las opciones de los select
                                        muestraAreaCursoDiplomado("#area_tematica_" + index); 
                                        muestraCursosDiplomados("#curso_diplomado_" + index);
                                        muestraNivelCursosDiplomados("#nivel_" + index);
                                    
                                        // Esperamos hasta que los select tengan opciones antes de asignar los valores
                                        let checkDataLoaded = setInterval(() => {
                                            if ($("#area_tematica_" + index + " option").length > 1 && 
                                                $("#curso_diplomado_" + index + " option").length > 1 && 
                                                $("#nivel_" + index + " option").length > 1) {  // Agregamos la verificación del select de nivel
                                    
                                                clearInterval(checkDataLoaded); // Detenemos la espera                                    
                                                // Asignamos los valores
                                                //alert(datos[key].area_tematica + " - " + datos[key].curso_diplomado + " - " + datos[key].nivel);
                                                $("#area_tematica_" + index).val(datos[key].area_tematica);
                                                $("#curso_diplomado_" + index).val(datos[key].curso_diplomado);
                                                $("#version_" + index).val(datos[key].version_tema);
                                                $("#nivel_" + index).val(datos[key].nivel);
                                            }
                                        }, 500); // Verifica cada 500ms si los select ya tienen opciones
                                    })(i);

                                if(`${datos[key].sistema_operativo}` != null){
                                    const SOArray = `${datos[key].sistema_operativo}`.split(',').map(sistema => sistema.trim());    //Elimina espacios extra
                                    SOArray.forEach(sistema => {
                                        $(`input[name="so`+i+`[]"][value="${sistema}"]`).prop('checked', true);
                                    });
                                }
                                i++;
                                valido = true;
                            }
                        }
                    }
                }else{      //Hubo un error al intentar mostrar la información
                    Swal.fire({
                        title: dato.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/actualizar_perfil_experto_especialista.php');
                        }
                    });
                    valido = false
                } 
            }
        })
        return valido;
    }      //FIN muestraTemas()

    function muestraExperienciaProfesional(){
        let valido = false;
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST",
            url: "../class/experto_especialista/muestra_experiencia_profesional.php", 
            async: false,
            data:{
                id_usuario: id_usuario 
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                console.log("DATOS INFORMACION EXPERIENCIA_PROFESIONAL -> " + data);
                //console.log(datos.estatus + " ---> " + datos.mensaje);

                
                if(datos.estatus){
                    let cont = 0;

                    // Contar las claves que corresponden a Experiencia profesional
                    for (let a in datos) {
                        if (a.startsWith('seccion_exp_prof_')) { // Si la clave empieza con 'seccion_exp_prof_'
                            cont++; // Incrementar el contador
                        }
                    }
                    //console.log(`Número total de cursos: ${cont}`);

                    if(cont >= 1){
                        let i = 1;    //COntador para referenciar id de etiquetas 
                        let nueva_seccion = "";

                        $("#seccion_experiencia_profesional").empty();    //Eliminando los hijos (seccion que viene por default)
                        for (let key in datos) {
                            if (key.startsWith('seccion_exp_prof_')) { // Filtrar las claves que empiezan con 'curso_'

                                nueva_seccion = '<div class="row" id="seccion_exp_prof_'+i+'" value="'+`${datos[key].id_experiencia}`+'"><div class="col-md-12 col-sm-12" style="border-top: 1px dotted #004179; border-width: 3px;"><div class="form-group bottom20 d-flex justify-content-between align-items-center"><h5 style="padding-top: 2rem;">Experiencia Profesional #'+i+':</h5><button type="button" class="btn-borrar" id="btn_eliminar_exp_prof"><i class="fas fa-trash"></i> </button></div></div><div class="col-md-12 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Nombre de la Institución</label><input class="form-control" type="text" '+`${datos[key].bloquear}`+' id="institucion_'+i+'" ></div></div><div class="col-md-6 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Periodo</label><input class="form-control" type="text" '+`${datos[key].bloquear}`+' id="periodo_'+i+'" ></div></div><div class="col-md-6 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Cargo</label><input class="form-control" type="text" '+`${datos[key].bloquear}`+' id="cargo_'+i+'" ></div></div><div class="col-md-12 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Actividades principales:</label><textarea class="form-control" type="text" '+`${datos[key].bloquear}`+' id="recursos_tecnicos_'+i+'"></textarea></div></div></div>';
                                $("#seccion_experiencia_profesional").append(nueva_seccion);

                                $("#institucion_"+i).val(`${datos[key].institucion}`);
                                $("#periodo_"+i).val(`${datos[key].periodo}`); 
                                $("#cargo_"+i).val(`${datos[key].cargo}`);
                                $("#recursos_tecnicos_"+i).val(`${datos[key].actividad_principal}`);
                                
                                i++;
                                valido = true;
                            }
                        }
                    }
                }else{      //Hubo un error al intentar mostrar la información
                    Swal.fire({
                        title: dato.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/actualizar_perfil_experto_especialista.php');
                        }
                    });
                    valido = false
                }
                
            }
        })
        return valido;
    }      //FIN muestraExperienciaProfesional()

    //Muestra datos precargados de la BD del usuario en el formulario
    if(muestraInfoPersonal()){
        if(muestraInfoPagos()){
            if(muestraGradoAcademicoCarrera()){
                if(muestraCursosExtracurriculares()){
                    if(muestraCertificaciones()){
                        if(muestraTemas()){
                            if(muestraExperienciaProfesional()){
                            }
                        }
                    }
                }
            }
        }
    }

    // Ejecutar validación al cargar la página
    validarCorreo(); 
    validarCorreoCursos();

});