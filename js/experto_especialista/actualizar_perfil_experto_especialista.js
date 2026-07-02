$(document).ready(function() {

    let id_usuario = "";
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


    //Guarda toda la informacion de las secciones del formulario "Datos Academicos"
    async function guardarTodo(e) {
        console.log("Guardando toda la informacion de las secciones del formulario Datos Academicos");
        let validado = true;
        if (validaDatosAcademicos(e)) {
            let resultadoDatosAcademicos = await guardaDatosAcademicos(e);
            let resultadoCursosExtracurriculares = await guardaCursosExtracurriculares(e);
            let resultadoCertificaciones = await guardaCertificaciones(e);
            let resultadoTemasImpartir = await guardaTemasImpartir(e);
            let resultadoExperienciaProfesional = await guardaExperienciaProfesional(e);
            let resultadoOcupacion = await guardaOcupacion(e);
            // si un resultado es falsa, agregar en una lista los errores de su resultado y poner al final todos los errores en un solo alert

           
            // Mostrar errores
            let mensajesError = [];
            if (!resultadoDatosAcademicos) {
                validado = false;
                mensajesError.push("Error al guardar Datos Académicos. ");
            }
            if (!resultadoCursosExtracurriculares) {
                validado = false;
                mensajesError.push("Error al guardar Cursos Extracurriculares. en los índices: " + indexesCursosExtrError.join(", ") + ".");
            }
            if (!resultadoCertificaciones) {
                validado = false;
                mensajesError.push("Error al guardar Certificaciones. en los índices: " + indexesCertificacionesError.join(", ") + ".");
            }
            if (!resultadoTemasImpartir) {
                validado = false;
                mensajesError.push("Error al guardar Temas a Impartir. en los índices: " + indexesTemasImpartirError.join(", ") + ".");
            }
            if (!resultadoExperienciaProfesional) {
                validado = false;
                mensajesError.push("Error al guardar Experiencia Profesional en los índices: " + indexesExpProfError.join(", ") + ".");
            }
            if (!resultadoOcupacion) {
                validado = false;
                mensajesError.push("Error al guardar Ocupación.");
            }
            if (validado === false){
                Swal.fire({
                title: "Se encontraron los siguientes errores:",
                html: mensajesError.join("<br>"),
                confirmButtonText: 'Aceptar',
                icon: 'error',
                confirmButtonColor: '#CB383B'
            });
            }            
        }
        return validado;
    }
    
    //Clic Card Informacion Personal
    $("#card_info_personal").on("click", function(e){
        if(cambio_datos){       //Si hizo cambios en otro formulario
            Swal.fire({
                title: "¿Deseas guardar los datos en el sistema antes de cambiar de formulario?",
                text: "Si eliges 'No', los datos actuales no se almacenarán y se perderán al cambiar de formulario.",
                confirmButtonText: 'Sí guardar',
                icon: 'warning',
                confirmButtonColor: '#28a745',
                showCancelButton: true,
                cancelButtonText: "No guardar",
                cancelButtonColor: '#dc3741e3'
            }).then((result) => {
                if (result.isConfirmed) {                            //SI desea guardar datos
                    cambio_datos = false;                            //Cambiando la bandera a falso para evitar que vuelva a preguntar si requiere guardar datos
                    //alert("ID ROW -> " + idContenedorRow);
                    if(idContenedorRow == "informacion_personal"){         //Si el formulario que tiene nuevos cambios es de Informacio Personal
                        if(validaFormInfoPersonal()){                      //Validando los datos de este formulario
                            guardaInfoPersonal(e);                         //Guardando los datos en BD de este formulario
                            cambio_datos = false;
                        }

                    }else if(idContenedorRow == "informacion_contacto"){ 
                        if(validaFormInfoContacto()){
                            guardaInfoContacto(e);
                            cambio_datos = false;
                        }    
                    }else if(idContenedorRow == "informacion_pago"){
                        if(validarInfoPago()){
                            guardaInfoPago(e);
                            cambio_datos = false;
                        }

                    }else if(idContenedorRow == "datos_academicos" || idContenedorRow.indexOf("seccion_cursos_extra") == 0 || idContenedorRow.indexOf("seccion_certificacion") == 0 || idContenedorRow.indexOf("secc_tema") == 0 || idContenedorRow.indexOf("seccion_exp_prof") == 0){

                        if(validaDatosAcademicos()){
                            if(guardarTodo(e)){    //Si toda la info de cada seccion de este formulario se aguardó correctamente se nuestra mensaje de exito
                                Swal.fire({
                                    title: "Se han actualizado los datos académicos exitosamente.",
                                    confirmButtonText: 'Aceptar',
                                    icon: 'success',
                                    confirmButtonColor: '#28a745',
                                })
                            }
                        }
                    }
                }else{     //NO desea guardar informacion
                    cambio_datos = false;
                }
            });
        }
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
        if(cambio_datos){       //Si hizo cambios en otro formulario
            Swal.fire({
                title: "¿Deseas guardar los datos en el sistema antes de cambiar de formulario?",
                text: "Si eliges 'No', los datos actuales no se almacenarán y se perderán al cambiar de formulario.",
                confirmButtonText: 'Sí guardar',
                icon: 'warning',
                confirmButtonColor: '#28a745',
                showCancelButton: true,
                cancelButtonText: "No guardar",
                cancelButtonColor: '#dc3741e3'
            }).then((result) => {
                if (result.isConfirmed) {                            //SI desea guardar datos
                    cambio_datos = false;                            //Cambiando la bandera a falso para evitar que vuelva a preguntar si requiere guardar datos
                    //alert("ID ROW -> " + idContenedorRow);
                    if(idContenedorRow == "informacion_personal"){         //Si el formulario que tiene nuevos cambios es de Informacio Personal
                        if(validaFormInfoPersonal()){                      //Validando los datos de este formulario
                            guardaInfoPersonal(e);                         //Guardando los datos en BD de este formulario
                            cambio_datos = false;
                        }

                    }else if(idContenedorRow == "informacion_contacto"){ 
                        if(validaFormInfoContacto()){
                            guardaInfoContacto(e);
                            cambio_datos = false;
                        }    
                    }else if(idContenedorRow == "informacion_pago"){
                        if(validarInfoPago()){
                            guardaInfoPago(e);
                            cambio_datos = false;
                        }

                    }else if(idContenedorRow == "datos_academicos" || idContenedorRow.indexOf("seccion_cursos_extra") == 0 || idContenedorRow.indexOf("seccion_certificacion") == 0 || idContenedorRow.indexOf("secc_tema") == 0 || idContenedorRow.indexOf("seccion_exp_prof") == 0){
  
                        if(validaDatosAcademicos()){
                            if(guardarTodo(e)){    //Si toda la info de cada seccion de este formulario se aguardó correctamente se nuestra mensaje de exito
                                Swal.fire({
                                    title: "Se han actualizado los datos académicos exitosamente.",
                                    confirmButtonText: 'Aceptar',
                                    icon: 'success',
                                    confirmButtonColor: '#28a745',
                                })
                            }
                        }
                    }
                }else{     //NO desea guardar informacion
                    cambio_datos = false;
                }
            });
        }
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
        if(cambio_datos){       //Si hizo cambios en otro formulario
            Swal.fire({
                title: "¿Deseas guardar los datos en el sistema antes de cambiar de formulario?",
                text: "Si eliges 'No', los datos actuales no se almacenarán y se perderán al cambiar de formulario.",
                confirmButtonText: 'Sí guardar',
                icon: 'warning',
                confirmButtonColor: '#28a745',
                showCancelButton: true,
                cancelButtonText: "No guardar",
                cancelButtonColor: '#dc3741e3'
            }).then((result) => {
                if (result.isConfirmed) {                            //SI desea guardar datos
                    cambio_datos = false;                            //Cambiando la bandera a falso para evitar que vuelva a preguntar si requiere guardar datos
                    //alert("ID ROW -> " + idContenedorRow);
                    if(idContenedorRow == "informacion_personal"){         //Si el formulario que tiene nuevos cambios es de Informacio Personal
                        if(validaFormInfoPersonal()){                      //Validando los datos de este formulario
                            guardaInfoPersonal(e);                         //Guardando los datos en BD de este formulario
                            cambio_datos = false;
                        }

                    }else if(idContenedorRow == "informacion_contacto"){ 
                        if(validaFormInfoContacto()){
                            guardaInfoContacto(e);
                            cambio_datos = false;
                        }    
                    }else if(idContenedorRow == "informacion_pago"){
                        if(validarInfoPago()){
                            guardaInfoPago(e);
                            cambio_datos = false;
                        }

                    }else if(idContenedorRow == "datos_academicos" || idContenedorRow.indexOf("seccion_cursos_extra") == 0 || idContenedorRow.indexOf("seccion_certificacion") == 0 || idContenedorRow.indexOf("secc_tema") == 0 || idContenedorRow.indexOf("seccion_exp_prof") == 0){
  
                        if(validaDatosAcademicos()){
                            if(guardarTodo(e)){    //Si toda la info de cada seccion de este formulario se aguardó correctamente se nuestra mensaje de exito
                                Swal.fire({
                                    title: "Se han actualizado los datos académicos exitosamente.",
                                    confirmButtonText: 'Aceptar',
                                    icon: 'success',
                                    confirmButtonColor: '#28a745',
                                })
                            }
                        }
                    }
                }else{     //NO desea guardar informacion
                    cambio_datos = false;
                }
            });
        }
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
        if(cambio_datos){       //Si hizo cambios en otro formulario
            Swal.fire({
                title: "¿Deseas guardar los datos en el sistema antes de cambiar de formulario?",
                text: "Si eliges 'No', los datos actuales no se almacenarán y se perderán al cambiar de formulario.",
                confirmButtonText: 'Sí guardar',
                icon: 'warning',
                confirmButtonColor: '#28a745',
                showCancelButton: true,
                cancelButtonText: "No guardar",
                cancelButtonColor: '#dc3741e3'
            }).then((result) => {
                if (result.isConfirmed) {                            //SI desea guardar datos
                    cambio_datos = false;                            //Cambiando la bandera a falso para evitar que vuelva a preguntar si requiere guardar datos
                    //alert("ID ROW -> " + idContenedorRow);
                    if(idContenedorRow == "informacion_personal"){         //Si el formulario que tiene nuevos cambios es de Informacio Personal
                        if(validaFormInfoPersonal()){                      //Validando los datos de este formulario
                            guardaInfoPersonal(e);                         //Guardando los datos en BD de este formulario
                            cambio_datos = false;
                        }

                    }else if(idContenedorRow == "informacion_contacto"){ 
                        if(validaFormInfoContacto()){
                            guardaInfoContacto(e);
                            cambio_datos = false;
                        }    
                    }else if(idContenedorRow == "informacion_pago"){
                        if(validarInfoPago()){
                            guardaInfoPago(e);
                            cambio_datos = false;
                        }

                    }else if(idContenedorRow == "datos_academicos" || idContenedorRow.indexOf("seccion_cursos_extra") == 0 || idContenedorRow.indexOf("seccion_certificacion") == 0 || idContenedorRow.indexOf("secc_tema") == 0 || idContenedorRow.indexOf("seccion_exp_prof") == 0){
  
                        if(validaDatosAcademicos()){
                            if(guardarTodo(e)){    //Si toda la info de cada seccion de este formulario se aguardó correctamente se nuestra mensaje de exito
                                Swal.fire({
                                    title: "Se han actualizado los datos académicos exitosamente.",
                                    confirmButtonText: 'Aceptar',
                                    icon: 'success',
                                    confirmButtonColor: '#28a745',
                                })
                            }
                        }
                    }
                }else{     //NO desea guardar informacion
                    cambio_datos = false;
                }
            });
        }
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
    
    //Boton agregar mas cursos-extracurricularea (Lista de temas que puede impartir)
    $("#btn_agregar_curso_extr").on("click", function(){
        let total_hijos = $("#seccion_cursos_extracurricular").children().length;
        let nueva_seccion = '';
        total_hijos = total_hijos + 1;
        nueva_seccion = '<div class="row" id="seccion_cursos_extra_'+total_hijos+'" value="0"><div class="col-md-12 col-sm-12" style="border-top: 1px dotted #004179; border-width: 3px;"><div class="form-group bottom20 d-flex justify-content-between align-items-center"><h5 style="padding-top: 2rem;">Curso #'+total_hijos+':</h5><button type="button" class="btn-borrar" id="btn_eliminar_curso_extra"><i class="fas fa-trash"></i></button></div></div><div class="col-md-3 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Curso extracurricular:</label><input class="form-control" type="text" id="nom_curso_extra_'+total_hijos+'" placeholder="Nombre del curso"></div></div><div class="col-md-1 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Año:</label><input class="form-control" type="number" min="2023" max="2035" id="anio_curso_'+total_hijos+'"></div></div><div class="col-md-3 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Tipo de curso:</label><select class="text_lista" id="tipo_curso_'+total_hijos+'"><option value="" selected disabled> Elige una opción...</option><option value="Técnico">Técnico</option><option value="Formación docente">Formación docente</option><option value="Derechos humanos y equidad de género">Derechos humanos y equidad de género</option></select> </div></div><div class="col-md-5 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Documento obtenido (formato PDF máximo 5 MB):</label><input type="file" name="doc_curso_'+total_hijos+'" id="file_curso_extra_'+total_hijos+'" accept=".pdf" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;"></div></div></div>';
        $("#seccion_cursos_extracurricular").append(nueva_seccion);  
        let nom_id_campo = "anio_curso_"+total_hijos;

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
        
    })

    //Boton agregar mas certificaciones obtenidas (vigentes obtenidas en los últimos 2 años)
    $("#btn_agregar_certificacion").on("click", function(){
        let total_hijos = $("#seccion_certificaciones_obtenidas").children().length;
        let nueva_seccion = '';
        total_hijos = total_hijos + 1;
        nueva_seccion = '<div class="row" id="seccion_certificacion_'+total_hijos+'" value="0"><div class="col-md-12 col-sm-12" style="border-top: 1px dotted #004179; border-width: 3px;"><div class="form-group bottom20 d-flex justify-content-between align-items-center"><h5 style="padding-top: 2rem;">Certificación #'+total_hijos+':</h5><button type="button" class="btn-borrar" id="btn_eliminar_certificacion"><i class="fas fa-trash"></i></button></div></div><div class="col-md-3 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Nombre de la certificación:</label><input class="form-control" type="text" id="nom_certificado_'+total_hijos+'" placeholder="Nombre del curso"></div></div><div class="col-md-3 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Año del certificado:</label><input class="form-control" type="number" min="1950" max="2080" id="anio_certificado_'+total_hijos+'"></div></div><div class="col-md-6 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Documento obtenido (formato PDF máximo 5 MB):</label><input type="file" name="doc_certificado_'+total_hijos+'" id="file_certificacion_'+total_hijos+'" accept=".pdf" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;"></div></div></div>';
        $("#seccion_certificaciones_obtenidas").append(nueva_seccion);
    })
 
    //Boton agregar mas cursos-diplomados (Lista de temas que puede impartir)
    $("#btn_agregar_curso").on("click", function(){
        let total_hijos = $("#seccion_cursos_diplomados").children().length;
        let nueva_seccion = '';
        total_hijos = total_hijos + 1;
        nueva_seccion = '<div class="row" id="secc_tema_'+total_hijos+'" value="0" style="margin-top: 1rem;"><div class="col-md-12 col-sm-12" style="border-top: 1px dotted #004179; border-width: 3px;"><div class="form-group bottom20 d-flex justify-content-between align-items-center"><h5 style="padding-top: 2rem;">Tema #'+total_hijos+':</h5><button type="button" class="btn-borrar" id="btn_eliminar" value=""><i class="fas fa-trash"></i></button></div></div><div class="col-md-6 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Área Temática:</label><select class="text_lista input_area_tematica" id="area_tematica_'+total_hijos+'"><option selected="" disabled="" value="">Elija una opción</option></select> </div></div><div class="col-md-6 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Cursos:</label><select class="text_lista input_curso_diplomado" id="curso_diplomado_'+total_hijos+'"><option selected="" disabled="" value="">Elija una opción</option></select></div></div><div class="col-md-4 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Versión</label><input class="form-control" type="text" id="version_'+total_hijos+'" ></div></div><div class="col-md-4 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Nivel</label><select class="text_lista" id="nivel_'+total_hijos+'"><option selected="" disabled="" value="">Elija una opción</option></select> </div></div><div class="col-md-4 col-sm-12" style="margin-top: -5px;"><div class="form-group" style="margin-bottom: 5px;"><label>Sistema Operativo:</label></div><div class="form-group bottom20 form-check form-check-inline"><input type="checkbox" name="so'+total_hijos+'[]" id="check_windows_'+total_hijos+'" value="Windows"><label class="form-check-label">Windows &nbsp;&nbsp;&nbsp;</label><input type="checkbox" name="so'+total_hijos+'[]" id="check_linux_'+total_hijos+'" value="Linux"><label class="form-check-label">Linux &nbsp;&nbsp;&nbsp;</label><input  type="checkbox" name="so'+total_hijos+'[]" id="check_mac_'+total_hijos+'" value="Mac"><label class="form-check-label">Mac &nbsp;&nbsp;&nbsp;</label></div></div></div>';
        $("#seccion_cursos_diplomados").append(nueva_seccion);
        muestraAreaCursoDiplomado("#area_tematica_"+total_hijos);
    })

    //Boton agregar mas Experiencia Profesional Previa
    $("#btn_agregar_exp_prof").on("click", function(){
        let total_hijos = $("#seccion_experiencia_profesional").children().length;
        let nueva_seccion = '';
        total_hijos = total_hijos + 1;
        nueva_seccion = '<div class="row" id="seccion_exp_prof_'+total_hijos+'" value="0"><div class="col-md-12 col-sm-12" style="border-top: 1px dotted #004179; border-width: 3px;"><div class="form-group bottom20 d-flex justify-content-between align-items-center"><h5 style="padding-top: 2rem;">Experiencia Profesional #'+total_hijos+':</h5><button type="button" class="btn-borrar" id="btn_eliminar_exp_prof"><i class="fas fa-trash"></i> </button></div></div><div class="col-md-12 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Nombre de la Institución</label><input class="form-control" type="text" id="institucion_'+total_hijos+'" ></div></div><div class="col-md-6 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Periodo</label><input class="form-control" type="text" id="periodo_'+total_hijos+'" ></div></div><div class="col-md-6 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Cargo</label><input class="form-control" type="text" id="cargo_'+total_hijos+'" ></div></div><div class="col-md-12 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Actividades principales:</label><textarea class="form-control" type="text" id="recursos_tecnicos_'+total_hijos+'"></textarea></div></div></div>';
        $("#seccion_experiencia_profesional").append(nueva_seccion);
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

    // Identifica si el usuario realizó cambios en los campos del formulario
    $("#formulario").on("input change", "input, select, textarea", function () {
        cambio_datos = true;
        var contenedorRow = $(this).closest('.row'); // Buscar el div contenedor más cercano con la clase 'row'
        idContenedorRow = contenedorRow.attr('id'); // Obtener el id del div contenedor
        //alert("ID del row -> " + idContenedorRow);
    });
    
    function validaFormInfoPersonal(){
        //alert(nombre + " - " + primer_apellido + " - " + segundo_apellido + " - " + fecha_nac + " - " + nacionalidad + " - " + foto + " - " + horario + " - " + dias + " - " + modalidad);

        if($("#nombre").val() != ""){
            if($("#primer_apellido").val() != ""){
                if($("#segundo_apellido").val() != ""){
                    if($("#fecha_nacimiento").val() != ""){
                        if($("#nacionalidad").val() != ""){
                            if($("input[name='turno']:checked").val()){
                                if($("input[name='dias[]']:checked").val()){ 
                                    if($("input[name='modalidad[]']:checked").val()){ 


                                        if($("#foto_cargada").length > 0){          //Validando si ya tiene archivo previamente cargado
                                            if($("#file_foto").val() == "" && $("#foto_cargada").length > 0){      //Validando si tiene archivo cargado pero no quiere actualizarlo entonces se actualiza en BD pero sin actualizar el archivo
                                                actualizar_fotografia = false;
                                                return true;
                                            }else{                                  //Validando que ya tiene archivo previamente cargado pero quiere actualizarlo, entonces se valida el archivo adjunto
                                                if($("#file_foto").val() != "" && $("#foto_cargada").length > 0){
                                                    if(validaFotografia()){
                                                        actualizar_fotografia = true;
                                                        return true;
                                                    } 
                                                }
                                            }
                                        }else{                                       //Si no tiene archivo cargado entonces se valida la carga del archivo
                                            if(validaFotografia()){
                                                actualizar_fotografia = true;
                                                return true;
                                            }
                                        }
                                        

                                    }else{      //Dias disponibles no seleccionado
                                        Swal.fire({
                                            title: '"Modalidad de los cursos" no seleccionado',
                                            text: "Favor de elegir una o varias opciones",
                                            confirmButtonText: 'Aceptar',
                                            icon: 'warning',
                                            confirmButtonColor: '#dc3741'
                                        });
                                    }
                                }else{      //Dias disponibles no seleccionado
                                    Swal.fire({
                                        title: '"Días disponibles" no seleccionado',
                                        text: "Favor de elegir una o varias opciones",
                                        confirmButtonText: 'Aceptar',
                                        icon: 'warning',
                                        confirmButtonColor: '#dc3741'
                                    });
                                }
                            }else{      //Disponibilidad de horario no seleccionado
                                Swal.fire({
                                    title: '"Disponibilidad de Horario" no seleccionado',
                                    text: "Favor de elegir una opción",
                                    confirmButtonText: 'Aceptar',
                                    icon: 'warning',
                                    confirmButtonColor: '#dc3741'
                                });
                            }
                        
                        }else{      //Nacionalida vacio
                            $("#nacionalidad").focus();
                            Swal.fire({
                                title: '"Nacionalidad" vacía',
                                text: "Favor de registrar su nacionalidad",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }
                    }else{      //Fecha de nacimiento vacio
                        $("#fecha_nacimiento").focus();
                        Swal.fire({
                            title: '"Fecha de nacimiento" vacío',
                            text: "Favor de registrar su fecha de nacimiento",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                }else{      //Segundo apellido vacio
                    $("#segundo_apellido").focus();
                    Swal.fire({
                        title: '"Segundo Apellido" vacío',
                        text: "Favor de registrar su segundo apellido",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }
            }else{      //Primer apellido vacio
                $("#primer_apellido").focus(); 
                Swal.fire({
                    title: '"Primer Apellido" vacío',
                    text: "Favor de registrar su primer apellido",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            }
        }else{      //Nombre vacio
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

    function validaFormInfoContacto(){
        //alert(nombre + " - " + primer_apellido + " - " + segundo_apellido + " - " + fecha_nac + " - " + nacionalidad + " - " + foto + " - " + horario + " - " + dias + " - " + modalidad);

        if($("#calle").val() != ""){
            if($("#num_exterior").val() != ""){
                if($("#colonia").val() != ""){
                    if($("#delegación_municipio").val() != ""){
                        if($("#cod_postal").val() != ""){
                            if($("#estado option:selected").val() != ""){
                                if($("#tel_principal").val() != ""){
                                    if($("#correo_personal").val() != ""){
                                        if(correo_valido){
                                            if($("#correo_cursos").val() != ""){     
                                                if(correo_cursos_valido){     
                                                    //alert($("#calle").val() + " - " + $("#num_exterior").val() + " - " + $("#num_interior").val() + " - " + $("#colonia").val() + " - " + $("#delegación_municipio").val() + " - " + $("#cod_postal").val() + " - " + $("#estado option:selected").val() + " - " + $("#tel_principal").val() + " - " + $("#tel_recados").val() + " - " + $("#correo_personal").val() + " - " + $("#correo_cursos").val());
                                                    return true;
                                                
                                                }else{
                                                    $("#correo_cursos").focus();
                                                    Swal.fire({
                                                        title: 'Correo cursos no es válido ',
                                                        text: "Favor de registrar un correo válido.",
                                                        confirmButtonText: 'Aceptar',
                                                        icon: 'error',
                                                        confirmButtonColor: '#dc3741'
                                                    });
                                                }
                                            }else{      //Correo de cursos
                                                $("#correo_cursos").focus();
                                                Swal.fire({
                                                    title: '"Correo cursos" vacío',
                                                    text: "Favor de registrar su correo de cursos",
                                                    confirmButtonText: 'Aceptar',
                                                    icon: 'warning',
                                                    confirmButtonColor: '#dc3741'
                                                });
                                            }
                                        
                                        }else{    //Correo personal no valido
                                            $("#correo_personal").focus();
                                            Swal.fire({
                                                title: 'Correo personal no es válido ',
                                                text: "Favor de registrar un correo válido.",
                                                confirmButtonText: 'Aceptar',
                                                icon: 'error',
                                                confirmButtonColor: '#dc3741'
                                            });
                                        }
                                    }else{      //Correo personal vacio
                                        $("#correo_personal").focus();
                                        Swal.fire({
                                            title: '"Correo personal" vacío',
                                            text: "Favor de registrar su correo personal",
                                            confirmButtonText: 'Aceptar',
                                            icon: 'warning',
                                            confirmButtonColor: '#dc3741'
                                        });
                                    }
                                }else{      //Telefono principal vacio
                                    $("#tel_principal").focus();
                                    Swal.fire({
                                        title: '"Teléfono principal" vacío',
                                        text: "Favor de registrar su teléfono principal",
                                        confirmButtonText: 'Aceptar',
                                        icon: 'warning',
                                        confirmButtonColor: '#dc3741'
                                    });
                                }
                            }else{      //Estado vacio
                                $("#Estado").focus();
                                Swal.fire({
                                    title: '"Estado" vacío',
                                    text: "Favor de seleccionar el estado",
                                    confirmButtonText: 'Aceptar',
                                    icon: 'warning',
                                    confirmButtonColor: '#dc3741'
                                });
                            }
                        }else{      //cod_postal vacio
                            $("#cod_postal").focus();
                            Swal.fire({
                                title: '"Código Postal" vacío',
                                text: "Favor de registrar su código postal",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }
                    }else{      //delegación_municipio vacio
                        $("#delegación_municipio").focus();
                        Swal.fire({
                            title: '"Delegacipon o Municipio" vacío',
                            text: "Favor de registrar la delegación o municipio",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                }else{      //colonia vacio
                    $("#colonia").focus();
                    Swal.fire({
                        title: '"colonia" vacía',
                        text: "Favor de registrar la colonia",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }
            }else{      //Numero exterior vacio
                $("#num_exterior").focus();
                Swal.fire({
                    title: '"Número exterior" vacío',
                    text: "Favor de registrar su el número exterior",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            }
        }else{      //Calle vacio
            $("#calle").focus();
            Swal.fire({
                title: '"Calle" sin información',
                text: "Favor de registrar el nombre de la calle",
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
        }
        return false;
    }   //FIN validaInfoContacto()

    function validarInfoPago(){
        //alert($("#file_rfc").val() + " - " + valida_extencion_pdf($("#file_rfc").val()));
        if($("#rfc").val() != ""){
            if($("#curp").val() != ""){
                if($("#ine").val() != ""){
                    //if($("#prov_unam").val() != ""){
                        if($("input[name='contratacion']:checked").val()){
                            if(validaRFC()){
                                if(validaCURP()){
                                    if(validaINE()){
                                        //if(validaProveedor()){
                                            if(validaContratacion()){
                                                return true;
                                            }else{
                                                return false;
                                            }
                                        /* }else{
                                            return false;
                                        } */
                                    }else{
                                        return false;
                                    }
                                }else{
                                    return false;
                                }
                            }else{
                                return false;
                            }

                            
                            /*
                            if($("#archivo_contratacion_cargado").length > 0){          //Validando si ya tiene archivo previamente cargado
                                if($("#archivo_contratacion").val() == "" && $("#archivo_contratacion_cargado").length > 0){      //Validando si tiene archivo cargado pero no quiere actualizarlo entonces se actualiza en BD pero sin actualizar el archivo
                                    alert("Tiene foto cargada pero no quiere actualizarla");
                                    return true;
                                }else{                  //Validando que ya tiene archivo previamente cargado pero quiere actualizarlo, entonces se valida el archivo adjunto
                                    if($("#archivo_contratacion").val() != "" && $("#archivo_contratacion_cargado").length > 0){
                                        alert("Tiene foto cargada pero tambien quiere cambiarla");
                                        if(validaRFC()){
                                            return true;
                                        }
                                    }
                                }
                            }else{                                 //Si no tiene archivo cargado entonces se valida la carga del archivo
                                alert("No tiene archivo precargado y tiene que cargarlo");
                                if(validaRFC()){
                                    return true;
                                }
                            }
                            */
                                   
            
                        }else{
                            Swal.fire({
                                title: '"Tipo de contratación" no seleccionado',
                                text: "Favor de elegir una opción",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }
                            
                    /* }else{      //Provedor unam vacio
                        $("#prov_uname").focus();
                        Swal.fire({
                            title: '"Proveedor UNAM" vacío',
                            text: "Favor de registrar los datos del proveedor UNAM",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    } */
                        
                }else{      //INE vacio
                    $("#ine").focus();
                    Swal.fire({
                        title: '"INE" vacío',
                        text: "Favor de registrar los datos de su INE",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }
            
            }else{      //CURP vacio
                $("#curp").focus();
                Swal.fire({
                    title: '"CURP" vacío',
                    text: "Favor de registrar su CURP",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            }
                
                
        }else{      //RFC vacio 
            $("#rfc").focus();
            Swal.fire({
                title: '"RFC" vacío',
                text: "Favor de registrar el RFC",
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
        }
        return false;
    }   //FIn validaInfoPago()

    function validaTitulo(){
        let validado = false;

        if($("#archivo_titulo_cargado").length > 0){          //Validando si ya tiene archivo previamente cargado
            if($("#titulo_profesional").val() == "" && $("#archivo_titulo_cargado").length > 0){      //Validando si tiene archivo cargado pero no quiere actualizarlo entonces se actualiza en BD pero sin actualizar el archivo
                //alert("Tiene foto cargada pero no quiere actualizarla");
                validado = true;
                
            }else{                  //Validando que ya tiene archivo previamente cargado pero quiere actualizarlo, entonces se valida el archivo adjunto
                if($("#titulo_profesional").val() != "" && $("#archivo_titulo_cargado").length > 0){
                    //alert("Tiene foto cargada pero tambien quiere cambiarla");
                    if($("#titulo_profesional").val() != ""){ 
                        if(valida_extencion_pdf($("#titulo_profesional").val())){
                            if(validaPesoArchivo($('#titulo_profesional')[0].files[0])){
                                actualizar_titulo = true;
                                validado = true;
            
                            }
                        }else{      //Archivo titulo profesional 
                            $("#titulo_profesional").focus();
                            Swal.fire({
                                title: '"Archivo Título Profesiona de formato no compatible"',
                                text: "Favor de adjuntar archivo en formato PDF",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }
                    }else{      //Titulo profesional vacio
                        $("#titulo_profesional").focus();
                        Swal.fire({
                            title: '"Adjuntar Título Profesional"',
                            text: "Favor de adjuntar el archivo título profesional en formato PDF",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                }
            }
        }else{                                 //Si no tiene archivo cargado entonces se valida la carga del archivo
            //alert("No tiene archivo precargado y tiene que cargarlo");
            if($("#titulo_profesional").val() != ""){ 
                if(valida_extencion_pdf($("#titulo_profesional").val())){
                    if(validaPesoArchivo($('#titulo_profesional')[0].files[0])){
                        validado = true;
    
                    }
                }else{      //Archivo titulo profesional 
                    $("#titulo_profesional").focus();
                    Swal.fire({
                        title: '"Archivo Título Profesiona de formato no compatible"',
                        text: "Favor de adjuntar archivo en formato PDF",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }
            }else{      //Titulo profesional vacio
                $("#titulo_profesional").focus();
                Swal.fire({
                    title: '"Adjuntar Título Profesional"',
                    text: "Favor de adjuntar el archivo título profesional en formato PDF",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            }
        }
        return validado;
    }     //FIN validaTitulo()

    function validaCedula(){
        let validado = false;

        if($("#archivo_cedula_cargado").length > 0){          //Validando si ya tiene archivo previamente cargado
            if($("#cedula_profesional").val() == "" && $("#archivo_cedula_cargado").length > 0){      //Validando si tiene archivo cargado pero no quiere actualizarlo entonces se actualiza en BD pero sin actualizar el archivo
                //alert("Tiene foto cargada pero no quiere actualizarla 22");
                validado = true;
            }else{                  //Validando que ya tiene archivo previamente cargado pero quiere actualizarlo, entonces se valida el archivo adjunto
                if($("#cedula_profesional").val() != "" && $("#archivo_cedula_cargado").length > 0){
                    //alert("Tiene foto cargada pero tambien quiere cambiarla 22");
                    if($("#cedula_profesional").val() != ""){
                        if(valida_extencion_pdf($("#cedula_profesional").val())){
                            if(validaPesoArchivo($('#cedula_profesional')[0].files[0])){
                                actualizar_cedula = true;
                                validado = true;
                            }
                        }else{      //Cedula profesional formato no compatible 
                            $("#cedula_profesional").focus();
                            Swal.fire({
                                title: '"Archivo Cédula Profesiona de formato no compatible"',
                                text: "Favor de adjuntar archivo en formato PDF",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }
                    }else{      //CEdula profesional vacio
                        $("#cedula_profesional").focus();
                        Swal.fire({
                            title: '"Adjuntar Cédula Profesional"',
                            text: "Favor de adjuntar el archivo cédula profesional en formato PDF",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                }
            }
        }else{                                 //Si no tiene archivo cargado entonces se valida la carga del archivo
            //alert("No tiene archivo precargado y tiene que cargarlo 22");
            if($("#cedula_profesional").val() != ""){
                if(valida_extencion_pdf($("#cedula_profesional").val())){
                    if(validaPesoArchivo($('#cedula_profesional')[0].files[0])){
                        validado = true;
                    }
                }else{      //Cedula profesional formato no compatible 
                    $("#cedula_profesional").focus();
                    Swal.fire({
                        title: '"Archivo Cédula Profesiona de formato no compatible"',
                        text: "Favor de adjuntar archivo en formato PDF",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }
            }else{      //CEdula profesional vacio
                $("#cedula_profesional").focus();
                Swal.fire({
                    title: '"Adjuntar Cédula Profesional"',
                    text: "Favor de adjuntar el archivo cédula profesional en formato PDF",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            }
        }
        return validado;
    }       //FIN validaCedula()

    function validaDatosAcademicos(){ 
        let total_cursos = $("#seccion_cursos_extracurricular").children().length;

        let total_certificaciones = $("#seccion_certificaciones_obtenidas").children().length;
        let total_temas = $("#seccion_cursos_diplomados").children().length; 
        let total_experiencia_prof = $("#seccion_experiencia_profesional").children().length;

        if($("#grado_estudios option:selected").val() != ""){
            if($("#status_estudios option:selected").val() != ""){
                if($("#escuela").val() != ""){
                    //if(valida_extencion_pdf($("#file_rfc").val())){
                    if($("#carrera").val() != ""){
                        console.log("Carrera: " + $("#carrera").val());
                        if(validaTitulo()){
                            console.log("Título válido");
                            if(validaCedula()){
                                console.log("Cédula válida");
                                    
                                if($("#num_cedula").val() != ""){
                                    console.log("Número de cédula: " + $("#num_cedula").val());
                                    if(validaCursosExtracurricular(total_cursos)){
                                        console.log("Cursos Extracurriculares válidos");
                                        if(validaCertificaciones(total_certificaciones)){
                                            console.log("Certificaciones válidas");
                                            if(validaTemas(total_temas)){
                                                console.log("Temas a impartir válidos");
                                                if(validaExperienciaProfesional(total_experiencia_prof)){
                                                    console.log("Experiencia profesional válida");
                                                    if($("#ocupacion_actual").val() != ""){
                                                        console.log("Ocupación actual: " + $("#ocupacion_actual").val());
                                                        console.log("Todos los datos académicos válidos");
                                                        return true;
                                                    }else{
                                                        $("#ocupacion_actual").focus();
                                                        Swal.fire({
                                                            title: '"Ocupación Actual" vacío',
                                                            text: "Favor de registrar su ocupación actual",
                                                            confirmButtonText: 'Aceptar',
                                                            icon: 'warning',
                                                            confirmButtonColor: '#dc3741'
                                                        });
                                                    }
                                                }
                                            }
                                        }       
                                    }
                                }else{
                                    $("#num_cedula").focus();
                                    Swal.fire({
                                        title: '"Número de cédula" vacío',
                                        text: "Favor de registrar el número de cédula profesional",
                                        confirmButtonText: 'Aceptar',
                                        icon: 'warning',
                                        confirmButtonColor: '#dc3741'
                                    });
                                }

                            }           
                        }       
                    }else{      //carrera vacio
                        $("#carrera").focus();
                        Swal.fire({
                            title: '"Carrera" vacío',
                            text: "Favor de registrar su carrera",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                }else{      //EEscuela vacio
                    $("#escuela").focus();
                    Swal.fire({
                        title: '"Escuela" vacío',
                        text: "Favor de registrar el dato escuela",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }
            }else{      //Estatus estudios vacio
                $("#status_estudios").focus();
                Swal.fire({
                    title: '"Estatus estudios" no seleccionado',
                    text: "Favor de elegir una opción",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            }
        }else{      //Grado estudios vacio
            $("#grado_estudios").focus();
            Swal.fire({
                title: '"Grado de estudios" no seleccionado',
                text: "Favor de elegir una opción",
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
        }
        return false;   
    }    //FIN validaDatosAcademicos()


    
    function validaCursosExtracurricular(total_cursos){
        let validado = false;        //Bandera
        let i;
        let hasCurso = false;
        for(i=1; i<=total_cursos; i++){
            if ($("#seccion_cursos_extra_"+i).hasClass("d-none")) {     //Si tienen la clase d-none, es porque fue eliminado ese curso y se omite para insertar-actualizar en la BD
                //console.log("El div con id=#seccion_cursos_extra_"+i+" tiene la clase 'd-none' por lo tanto fue borrado el curso -> " + i);
                continue;
            }else{
                hasCurso = true;
                if(i==1){
                    if($("#nom_curso_extra_1").val() == ""){
                        $("#nom_curso_extra_1").focus();
                        Swal.fire({
                            title: 'Curso #1: en el campo "Curso extracurricular" esta vacío',
                            text: "Favor de registra el curso extracurricular",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }else if($("#anio_curso_1").val() == ""){
                        $("#anio_curso_1").focus();
                        Swal.fire({
                            title: 'Curso #1: en el campo "Año" esta vacío',
                            text: "Favor de elegir una opción",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }else if($("#tipo_curso_1 option:selected").val() == ""){
                        $("#tipo_curso_1").focus();
                        Swal.fire({
                            title: 'Curso #1: en el campo "Tipo curso" esta vacío',
                            text: "Favor de registra el tipo de curso",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }else if($("#archivo_curso_extra_cargado_"+i).length > 0){                                                //Validando si ya tiene archivo previamente cargado
                            if($("#file_curso_extra_1").val() == "" && $("#archivo_curso_extra_cargado_"+i).length > 0){      //Validando si tiene archivo cargado pero no quiere actualizarlo entonces se actualiza en BD pero sin actualizar el archivo
                                //alert("Tiene foto cargada pero no quiere actualizarla");
                                validado = true;
                        }else{                  //Validando que ya tiene archivo previamente cargado pero quiere actualizarlo, entonces se valida el archivo adjunto
                            if($("#file_curso_extra_1").val() != "" && $("#archivo_curso_extra_cargado_"+i).length > 0){
                                //alert("Tiene foto cargada pero tambien quiere cambiarla");
                                if($("#file_curso_extra_1").val() == "" ){
                                    $("#file_curso_extra_1").focus();
                                    Swal.fire({
                                        title: 'Curso #1: en el campo "Documento obtenido" esta vacío',
                                        text: "Favor de adjuntar el documento",
                                        confirmButtonText: 'Aceptar',
                                        icon: 'warning',
                                        confirmButtonColor: '#dc3741'
                                    });
                                }else if(!valida_extencion_pdf($("#file_curso_extra_1").val())){
                                    Swal.fire({
                                        title: 'Archivo del Curso #1: "Documento obtenido" es de formato no compatible',
                                        text: "Favor de adjuntar archivo en formato PDF",
                                        confirmButtonText: 'Aceptar',
                                        icon: 'warning',
                                        confirmButtonColor: '#dc3741'
                                    });
                                    $("#file_curso_extra_1").focus();
                                }else if(validaPesoArchivo($('#file_curso_extra_1')[0].files[0])){
                                    validado = true;
                                }
                                validado = true;
                            }
                        }
                    }else{                                 //Si no tiene archivo cargado entonces se valida la carga del archivo
                        //alert("No tiene archivo precargado y tiene que cargarlo");
                        if($("#file_curso_extra_1").val() == "" ){
                            $("#file_curso_extra_1").focus();
                            Swal.fire({
                                title: 'Curso #1: en el campo "Documento obtenido" esta vacío',
                                text: "Favor de adjuntar el documento",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }else if(!valida_extencion_pdf($("#file_curso_extra_1").val())){
                            Swal.fire({
                                title: 'Archivo del Curso #1: "Documento obtenido" es de formato no compatible',
                                text: "Favor de adjuntar archivo en formato PDF",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                            $("#file_curso_extra_1").focus();
                        }else if(validaPesoArchivo($('#file_curso_extra_1')[0].files[0])){
                            validado = true;
                        }
                    }
                }

                //Cuando usuario elige más de 1 curso
                if(i>1){
                    validado = false;
                    if($('#nom_curso_extra_'+i).val() == ""){
                        $('#nom_curso_extra_'+i).focus();
                        Swal.fire({
                            title: 'Curso #'+i+': en el campo "Curso extracurricular" esta vacío',
                            text: "Favor de elegir una opción",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }else if($('#anio_curso_'+i).val() == ""){
                        $("#anio_curso_"+1).focus();
                        Swal.fire({
                            title: 'Curso #'+i+': en el campo "Año" esta vacío',
                            text: "Favor de elegir una opción",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });

                    }else if($('#tipo_curso_'+i+' option:selected').val() == ""){
                        $('#tipo_curso_'+i).focus();
                        Swal.fire({
                            title: 'Curso #'+i+': en el campo "Tipo curso" esta vacío',
                            text: "Favor de registra el tipo de curso",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });

                    }else if($("#archivo_curso_extra_cargado_"+i).length > 0){                                                //Validando si ya tiene archivo previamente cargado
                            if($("#file_curso_extra_"+i).val() == "" && $("#archivo_curso_extra_cargado_"+i).length > 0){      //Validando si tiene archivo cargado pero no quiere actualizarlo entonces se actualiza en BD pero sin actualizar el archivo
                                //alert("Tiene foto cargada pero no quiere actualizarla "+i);
                                validado = true;
                            }else{                  //Validando que ya tiene archivo previamente cargado pero quiere actualizarlo, entonces se valida el archivo adjunto
                                if($("#file_curso_extra_"+i).val() != "" && $("#archivo_curso_extra_cargado_"+i).length > 0){
                                    //alert("Tiene foto cargada pero tambien quiere cambiarla "+i);
                                    if($("#file_curso_extra_"+i).val() == "" ){
                                        $("#file_curso_extra_"+i).focus();
                                        Swal.fire({
                                            title: 'Curso #'+i+': en el campo "Documento obtenido" esta vacío',
                                            text: "Favor de adjuntar el documento",
                                            confirmButtonText: 'Aceptar',
                                            icon: 'warning',
                                            confirmButtonColor: '#dc3741'
                                        });
                                    }else if(!valida_extencion_pdf($("#file_curso_extra_"+i).val())){
                                        Swal.fire({
                                            title: 'Archivo del Curso #'+i+': "Documento obtenido" es de formato no compatible',
                                            text: "Favor de adjuntar archivo en formato PDF",
                                            confirmButtonText: 'Aceptar',
                                            icon: 'warning',
                                            confirmButtonColor: '#dc3741'
                                        });
                                        $("#file_curso_extra_"+i).focus();
                                    }else if(validaPesoArchivo($('#file_curso_extra_'+i)[0].files[0])){
                                        validado = true;
                                    }
                                    validado = true;
                                }
                            }
                        }else{                                 //Si no tiene archivo cargado entonces se valida la carga del archivo
                            //alert("No tiene archivo precargado y tiene que cargarlo " +i);
                            if($("#file_curso_extra_"+i).val() == "" ){
                                $("#file_curso_extra_"+i).focus();
                                Swal.fire({
                                    title: 'Curso #'+i+': en el campo "Documento obtenido" esta vacío',
                                    text: "Favor de adjuntar el documento",
                                    confirmButtonText: 'Aceptar',
                                    icon: 'warning',
                                    confirmButtonColor: '#dc3741'
                                });
                            }else if(!valida_extencion_pdf($("#file_curso_extra_"+i).val())){
                                Swal.fire({
                                    title: 'Archivo del Curso #'+i+': "Documento obtenido" es de formato no compatible',
                                    text: "Favor de adjuntar archivo en formato PDF",
                                    confirmButtonText: 'Aceptar',
                                    icon: 'warning',
                                    confirmButtonColor: '#dc3741'
                                });
                                $("#file_curso_extra_"+i).focus();
                            }else if(validaPesoArchivo($('#file_curso_extra_'+i)[0].files[0])){
                                validado = true;
                            }
                        }
                }     //FIN if cuando usuaerio elige más de un curso
            }    //FIN seccion curso tiene d-none
        }
        if(!hasCurso){
            $("#seccion_cursos_extracurricular").focus();
            Swal.fire({
                title: 'Sin cursos extracurriculares registrados',
                text: "Favor de registrar al menos un curso extracurricular",
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
            validado = false;
        }
        return validado;
    }     // FIN validaCursosExtracurricular(total_cursos)


    function validaCertificaciones(total_certificaciones){
        
        let validado = false;        //Bandera
        let i;
        let hasCertificacion = false;
        for(i=1; i<=total_certificaciones; i++){
            if ($("#seccion_certificacion_"+i).hasClass("d-none")) {     //Si tienen la clase d-none, es porque fue eliminado ese certificado y se omite para insertar-actualizar en la BD
                //console.log("El div con id=#seccion_cursos_extra_"+i+" tiene la clase 'd-none' por lo tanto fue borrado el curso -> " + i);
                continue;
            }else{
                hasCertificacion = true;

                if(i==1){
                    if($("#nom_certificado_1").val() == ""){
                        $("#nom_certificado_1").focus();
                        Swal.fire({
                            title: 'Certificación #1: en el campo "Nombre de la certificación" esta vacío',
                            text: "Favor de registra el nombre de la certificación",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }else if($("#anio_certificado_1").val() == ""){
                        $("#anio_certificado_1").focus();
                        Swal.fire({
                            title: 'Certificación #1: en el campo "Año" esta vacío',
                            text: "Favor de registar el año",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }else if($("#archivo_certificacion_cargado_"+i).length > 0){          //Validando si ya tiene archivo previamente cargado
                        if($("#file_certificacion_"+i).val() == "" && $("#archivo_certificacion_cargado_"+i).length > 0){      //Validando si tiene archivo cargado pero no quiere actualizarlo entonces se actualiza en BD pero sin actualizar el archivo
                            //alert("Tiene foto cargada pero no quiere actualizarla");
                            validado = true;
                        }else{                  //Validando que ya tiene archivo previamente cargado pero quiere actualizarlo, entonces se valida el archivo adjunto
                            if($("#file_certificacion_"+i).val() != "" && $("#archivo_certificacion_cargado_"+i).length > 0){
                                //alert("Tiene foto cargada pero tambien quiere cambiarla");
                                if($("#file_certificacion_"+i).val() == "" ){
                                    $("#file_certificacion_"+i).focus();
                                    Swal.fire({
                                        title: 'Certificación #'+i+': en el campo "Documento obtenido" esta vacío',
                                        text: "Favor de adjuntar el documento",
                                        confirmButtonText: 'Aceptar',
                                        icon: 'warning',
                                        confirmButtonColor: '#dc3741'
                                    });
                                }else if(!valida_extencion_pdf($("#file_certificacion_"+i).val())){
                                    Swal.fire({
                                        title: 'Archivo de Certificación #'+i+': "Documento obtenido" es de formato no compatible',
                                        text: "Favor de adjuntar archivo en formato PDF",
                                        confirmButtonText: 'Aceptar',
                                        icon: 'warning',
                                        confirmButtonColor: '#dc3741'
                                    });
                                    $("#file_certificacion_"+i).focus();
                                }else if(validaPesoArchivo($('#file_certificacion_'+i)[0].files[0])){
                                    validado = true;
                                }
                            }
                        }
                    }else{                                 //Si no tiene archivo cargado entonces se valida la carga del archivo
                        //alert("No tiene archivo precargado y tiene que cargarlo");
                        if($("#file_certificacion_"+i).val() == "" ){
                            $("#file_certificacion_"+i).focus();
                            Swal.fire({
                                title: 'Certificación #'+i+': en el campo "Documento obtenido" esta vacío',
                                text: "Favor de adjuntar el documento",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }else if(!valida_extencion_pdf($("#file_certificacion_"+i).val())){
                            Swal.fire({
                                title: 'Archivo de Certificación #'+i+': "Documento obtenido" es de formato no compatible',
                                text: "Favor de adjuntar archivo en formato PDF",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                            $("#file_certificacion_"+i).focus();
                        }else if(validaPesoArchivo($('#file_certificacion_'+i)[0].files[0])){
                            validado = true;
                        }
                    }
                }

                //Cuando usuario elige más de 1 certificado
                if(i>1){
                    validado = false;
                    if($('#nom_certificado_'+i).val() == ""){
                        $('#nom_certificado_'+i).focus();
                        Swal.fire({
                            title: 'Certificación #'+i+': en el campo "Nombre de la certificación" esta vacío',
                            text: "Favor de registra el nombre de la certificación",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }else if($('#anio_certificado_'+i).val() == ""){
                        $("#anio_certificado_"+i).focus();
                        Swal.fire({
                            title: 'Certificación #'+i+': en el campo "Año" esta vacío',
                            text: "Favor de registrar el año",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });

                    }else if($("#archivo_certificacion_cargado_"+i).length > 0){          //Validando si ya tiene archivo previamente cargado
                        if($("#file_certificacion_"+i).val() == "" && $("#archivo_certificacion_cargado_"+i).length > 0){      //Validando si tiene archivo cargado pero no quiere actualizarlo entonces se actualiza en BD pero sin actualizar el archivo
                            //alert("Tiene foto cargada pero no quiere actualizarla "+i);
                            validado = true;
                        }else{                  //Validando que ya tiene archivo previamente cargado pero quiere actualizarlo, entonces se valida el archivo adjunto
                            if($("#file_certificacion_"+i).val() != "" && $("#archivo_certificacion_cargado_"+i).length > 0){
                                //alert("Tiene foto cargada pero tambien quiere cambiarla "+i);
                                if($("#file_certificacion_"+i).val() == "" ){
                                    $("#file_certificacion_"+i).focus();
                                    Swal.fire({
                                        title: 'Certificación #'+i+': en el campo "Documento obtenido" esta vacío',
                                        text: "Favor de adjuntar el documento",
                                        confirmButtonText: 'Aceptar',
                                        icon: 'warning',
                                        confirmButtonColor: '#dc3741'
                                    });
                                }else if(!valida_extencion_pdf($("#file_certificacion_"+i).val())){
                                    Swal.fire({
                                        title: 'Archivo de Certificación #'+i+': "Documento obtenido" es de formato no compatible',
                                        text: "Favor de adjuntar archivo en formato PDF",
                                        confirmButtonText: 'Aceptar',
                                        icon: 'warning',
                                        confirmButtonColor: '#dc3741'
                                    });
                                    $("#file_certificacion_"+i).focus();
                                }else if(validaPesoArchivo($('#file_certificacion_'+i)[0].files[0])){
                                    validado = true;
                                }
                            }
                        }
                    }else{                                 //Si no tiene archivo cargado entonces se valida la carga del archivo
                        //alert("No tiene archivo precargado y tiene que cargarlo "+i);
                        if($("#file_certificacion_"+i).val() == "" ){
                            $("#file_certificacion_"+i).focus();
                            Swal.fire({
                                title: 'Certificación #'+i+': en el campo "Documento obtenido" esta vacío',
                                text: "Favor de adjuntar el documento",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }else if(!valida_extencion_pdf($("#file_certificacion_"+i).val())){
                            Swal.fire({
                                title: 'Archivo de Certificación #'+i+': "Documento obtenido" es de formato no compatible',
                                text: "Favor de adjuntar archivo en formato PDF",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                            $("#file_certificacion_"+i).focus();
                        }else if(validaPesoArchivo($('#file_certificacion_'+i)[0].files[0])){
                            validado = true;
                        }
                    }
                } 
            }    
        }
        if(!hasCertificacion){
            validado = true;
        }
        return validado;
    }   //FIN validaCertificaciones(total_certificaciones)

    function validaTemas(seccion_cursos_diplomados){
        
        let validado = false;        //Bandera
        let i;
        let hasTema = false;
        for(i=1; i<=seccion_cursos_diplomados; i++){
            if ($("#secc_tema_"+i).hasClass("d-none")) {     //Si tienen la clase d-none, es porque fue eliminado ese curso y se omite para insertar-actualizar en la BD
                //console.log("El div with id=#seccion_cursos_extra_"+i+" has the class 'd-none' so the course was deleted -> " + i);
                continue;
            }
            hasTema = true;
            if(i==1){
                if($("#area_tematica_1 option:selected").val() == ""){
                    $("#area_tematica_1").focus();
                    Swal.fire({
                        title: 'Tema  #1: en el campo "Área Temática" esta vacío',
                        text: "Favor de elegir una opción",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else if($("#curso_diplomado_1 option:selected").val() == ""){
                    $("#curso_diplomado_1").focus();
                    Swal.fire({
                        title: 'Tema #1: en el campo "Área Temática" esta vacío',
                        text: "Favor de elegir una opción",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else if($("#version_1").val() == ""){
                    $("#version_1").focus();
                    Swal.fire({
                        title: 'Tema #1: en el campo "Versión" esta vacío',
                        text: "Favor de registra el tipo de versión",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else if($("#nivel_1 option:selected").val() == ""){
                    $("#nivel_1").focus();
                    Swal.fire({
                        title: 'Tema #1: en el campo "Nivel" esta vacío',
                        text: "Favor de adjuntar el documento",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });

                }else if($("input[name='so1[]']:checked").val() == undefined){
                    $("#check_windows_1").focus();
                    Swal.fire({
                        title: 'Tema #1: en el campo "Sistema Operativo" no ha sido seleccionado',
                        text: "Favor de seleccionar una o más opciones",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else{
                    validado = true;
                }
            }    //FIN del primer registro


            //Cuando usuario elige más de 1 curso
            if(i>1){
                validado = false;
                if($("#area_tematica_"+i+" option:selected").val() == ""){
                    $("#area_tematica_"+i).focus();
                    Swal.fire({
                        title: 'Tema  #'+i+': en el campo "Área Temática" esta vacío',
                        text: "Favor de elegir una opción",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else if($("#curso_diplomado_"+i+" option:selected").val() == ""){
                    $("#curso_diplomado_"+i).focus();
                    Swal.fire({
                        title: 'Tema #'+i+': en el campo "Área Temática" esta vacío',
                        text: "Favor de elegir una opción",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else if($("#version_"+i).val() == ""){
                    $("#version_"+i).focus();
                    Swal.fire({
                        title: 'Tema #'+i+': en el campo "Versión" esta vacío',
                        text: "Favor de registra el tipo de versión",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else if($("#nivel_"+i+" option:selected").val() == ""){
                    $("#nivel_"+i).focus();
                    Swal.fire({
                        title: 'Tema #'+i+': en el campo "Nivel" esta vacío',
                        text: "Favor de adjuntar el documento",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });

                }else if($("input[name='so"+i+"[]']:checked").val() == undefined){
                    $("#check_windows_"+i).focus();
                    Swal.fire({
                        title: 'Tema #'+i+': en el campo "Sistema Operativo" no ha sido seleccionado',
                        text: "Favor de seleccionar una o más opciones",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else{
                    validado = true;
                }
            }     
        }
        if(!hasTema){
            $("#seccion_temas_impartir").focus();
            Swal.fire({
                title: 'Sin temas a impartir registrados',
                text: "Favor de registrar al menos un tema a impartir",
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
            validado = false;
        }
        return validado;
    }     // FIN validaTemas()

    function validaExperienciaProfesional(total_experiencia_prof){
        let validado = false;        //Bandera
        let i;
        let hasExperiencia = false;
        for(i=1; i<=total_experiencia_prof; i++){
            if ($("#seccion_exp_prof_"+i).hasClass("d-none")) {     //Si tienen la clase d-none, es porque fue eliminado ese curso y se omite para insertar-actualizar en la BD
                //console.log("El div with id=#seccion_experiencia_prof_"+i+" has the class 'd-none' so the course was deleted -> " + i);
                continue;
            }
            console.log("Tiene experiencia profesional en el registro #"+i);
            console.log($("#seccion_exp_prof_"+i));
            hasExperiencia = true;
            if(i==1){
                if($("#institucion_1").val() == ""){
                    $("#institucion_1").focus();
                    Swal.fire({
                        title: 'Experiencia Profesional #1: en el campo "Nombre de la Institución" esta vacío',
                        text: "Favor de registrar su institución",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else if($("#periodo_1").val() == ""){
                    $("#periodo_1").focus();
                    Swal.fire({
                        title: 'Experiencia Profesional #1: en el campo "Periodo" esta vacío',
                        text: "Favor de registrar el periodo",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else if($("#cargo_1").val() == ""){
                    $("#cargo_1").focus();
                    Swal.fire({
                        title: 'Experiencia Profesional #1: en el campo "Cargo" esta vacío',
                        text: "Favor de registra el cargo",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else if($("#recursos_tecnicos_1").val() == ""){
                    $("#recursos_tecnicos_1").focus();
                    Swal.fire({
                        title: 'Experiencia Profesional #1: en el campo "Actividades principales" esta vacío',
                        text: "Favor de registrar las actividades principales",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else{
                    validado = true;
                }
            }    //FIN del primer registro

            //Cuando usuario elige más de 1 curso
            if(i>1){
                validado = false;

                if($("#institucion_"+i).val() == ""){
                    $("#institucion_"+i).focus();
                    Swal.fire({
                        title: 'Experiencia Profesional #'+i+': en el campo "Nombre de la Institución" esta vacío',
                        text: "Favor de registrar la institución",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else if($("#periodo_"+i).val() == ""){
                    $("#periodo_"+i).focus();
                    Swal.fire({
                        title: 'Experiencia Profesional #'+i+': en el campo "Periodo" esta vacío',
                        text: "Favor de registrar el periodo",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else if($("#cargo_"+i).val() == ""){
                    $("#cargo_"+i).focus();
                    Swal.fire({
                        title: 'Experiencia Profesional #'+i+': en el campo "Cargo" esta vacío',
                        text: "Favor de registra el cargo",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else if($("#recursos_tecnicos_"+i).val() == ""){
                    $("#recursos_tecnicos_"+i).focus();
                    Swal.fire({
                        title: 'Experiencia Profesional #'+i+': en el campo "Actividades principales" esta vacío',
                        text: "Favor de registrar las actividades principales",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }else{
                    validado = true;
                }
            }     
        }
        if(!hasExperiencia){
            $("#seccion_experiencia_profesional").focus();
            Swal.fire({
                title: 'Sin experiencia profesional registrada',
                text: "Favor de registrar al menos una experiencia profesional",
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
            validado = false;
        }
        return validado;
    }

    function validaRFC(){
        let validado = false;
        if($("#archivo_rfc_cargado").length > 0){          //Validando si ya tiene archivo previamente cargado
            if($("#file_rfc").val() == "" && $("#archivo_rfc_cargado").length > 0){      //Validando si tiene archivo cargado pero no quiere actualizarlo entonces se actualiza en BD pero sin actualizar el archivo
                validado = true;
            }else{                  //Validando que ya tiene archivo previamente cargado pero quiere actualizarlo, entonces se valida el archivo adjunto
                if($("#file_rfc").val() != "" && $("#archivo_rfc_cargado").length > 0){
                    if($("#file_rfc").val() != ""){
                        if(valida_extencion_pdf($("#file_rfc").val())){
                            if(validaPesoArchivo($('#file_rfc')[0].files[0])){
                                actualizar_rfc = true;
                                validado = true;
                            }
                        }else{      //Extencion de archivo RFC no es de tipo PDF apellido vacio
                            Swal.fire({
                                title: '"Archivo RFC de formato no compatible"',
                                text: "Favor de adjuntar archivos RFC en formato PDF",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }
                    }else{      //Archivo RFC apellido vacio
                        $("#file_rfc").focus();
                        Swal.fire({
                            title: '"Adjuntar RFC"',
                            text: "Favor de adjuntar el archivo RFC en formato PDF",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741' 
                        });
                    }
                }
            }
        }else{                                 //Si no tiene archivo cargado entonces se valida la carga del archivo
            if($("#file_rfc").val() != ""){
                if(valida_extencion_pdf($("#file_rfc").val())){
                    if(validaPesoArchivo($('#file_rfc')[0].files[0])){
                        validado = true;
                    }
                }else{      //Extencion de archivo RFC no es de tipo PDF apellido vacio
                    Swal.fire({
                        title: '"Archivo RFC de formato no compatible"',
                        text: "Favor de adjuntar archivos RFC en formato PDF",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }
            }else{      //Archivo RFC apellido vacio
                $("#file_rfc").focus();
                Swal.fire({
                    title: '"Adjuntar RFC"',
                    text: "Favor de adjuntar el archivo RFC en formato PDF",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741' 
                });
            }
        }
        return validado;
    }    //FIN validaRFC()

    function validaCURP(){
        let validado = false;

        if($("#archivo_curp_cargado").length > 0){          //Validando si ya tiene archivo previamente cargado
            if($("#file_curp").val() == "" && $("#archivo_curp_cargado").length > 0){      //Validando si tiene archivo cargado pero no quiere actualizarlo entonces se actualiza en BD pero sin actualizar el archivo
                validado = true;
            }else{                  //Validando que ya tiene archivo previamente cargado pero quiere actualizarlo, entonces se valida el archivo adjunto
                if($("#file_curp").val() != "" && $("#archivo_curp_cargado").length > 0){
                    if($("#file_curp").val() != ""){ 
                        if(valida_extencion_pdf($("#file_curp").val())){
                            if(validaPesoArchivo($('#file_curp')[0].files[0])){
                                actualizar_curp = true;
                                validado = true;
                            }
            
                        }else{      //Archivo CURP 
                            Swal.fire({
                                title: '"Archivo CURP de formato no compatible"',
                                text: "Favor de adjuntar archivo CURP en formato PDF",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }
                    }else{      //CURP vacio
                        Swal.fire({
                            title: '"Adjuntar CURP"',
                            text: "Favor de adjuntar el archivo CURP en formato PDF",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                }
            }
        }else{                                 //Si no tiene archivo cargado entonces se valida la carga del archivo
            if($("#file_curp").val() != ""){ 
                if(valida_extencion_pdf($("#file_curp").val())){
                    if(validaPesoArchivo($('#file_curp')[0].files[0])){
                        validado = true;
                    }
    
                }else{      //Archivo CURP 
                    Swal.fire({
                        title: '"Archivo CURP de formato no compatible"',
                        text: "Favor de adjuntar archivo CURP en formato PDF",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }
            }else{      //CURP vacio
                Swal.fire({
                    title: '"Adjuntar CURP"',
                    text: "Favor de adjuntar el archivo CURP en formato PDF",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            }
        }
        return validado;
    }    //FIN validaCURP

    function validaINE(){
        let validado = false;


        if($("#archivo_ine_cargado").length > 0){          //Validando si ya tiene archivo previamente cargado
            if($("#file_ine").val() == "" && $("#archivo_ine_cargado").length > 0){      //Validando si tiene archivo cargado pero no quiere actualizarlo entonces se actualiza en BD pero sin actualizar el archivo
                validado = true;
            }else{                  //Validando que ya tiene archivo previamente cargado pero quiere actualizarlo, entonces se valida el archivo adjunto
                if($("#file_ine").val() != "" && $("#archivo_ine_cargado").length > 0){
                    if($("#file_ine").val() != ""){
                        if(valida_extencion_pdf($("#file_ine").val())){
                            if(validaPesoArchivo($('#file_ine')[0].files[0])){
                                actualizar_ine = true;
                                validado = true;
                            }
                        }else{      //Archivo INE 
                            Swal.fire({
                                title: '"Archivo INE de formato no compatible"',
                                text: "Favor de adjuntar archivo INE en formato PDF",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }
                    }else{      //INE vacio
                        Swal.fire({
                            title: '"Adjuntar INE"',
                            text: "Favor de adjuntar el archivo INE en formato PDF",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                }
            }
        }else{                                 //Si no tiene archivo cargado entonces se valida la carga del archivo
            if($("#file_ine").val() != ""){
                if(valida_extencion_pdf($("#file_ine").val())){
                    if(validaPesoArchivo($('#file_ine')[0].files[0])){
                        validado = true;
                    }
                }else{      //Archivo INE 
                    Swal.fire({
                        title: '"Archivo INE de formato no compatible"',
                        text: "Favor de adjuntar archivo INE en formato PDF",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }
            }else{      //INE vacio
                Swal.fire({
                    title: '"Adjuntar INE"',
                    text: "Favor de adjuntar el archivo INE en formato PDF",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            }
        }        
        return validado;
    }    //FIN validaINE()

    function validaProveedor(){
        let validado = false;

        if($("#archivo_proveedor_cargado").length > 0){          //Validando si ya tiene archivo previamente cargado
            if($("#file_prov_unam").val() == "" && $("#archivo_proveedor_cargado").length > 0){      //Validando si tiene archivo cargado pero no quiere actualizarlo entonces se actualiza en BD pero sin actualizar el archivo
                validado = true;
            }else{                  //Validando que ya tiene archivo previamente cargado pero quiere actualizarlo, entonces se valida el archivo adjunto
                if($("#file_prov_unam").val() != "" && $("#archivo_proveedor_cargado").length > 0){
                    if($("#file_prov_unam").val() != ""){
                        if(valida_extencion_pdf($("#file_prov_unam").val())){
                            if(validaPesoArchivo($('#file_prov_unam')[0].files[0])){
                                actualizar_proveedor = true;
                                validado = true;
                            }
                        }else{      //Proveedor UNAM 
                            Swal.fire({
                                title: '"Archivo de Proveedor UNAM es de formato no compatible"',
                                text: "Favor de adjuntar archivo del Proveedor UNAM en formato PDF",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }
                    }else{      //Prvedoor UNAM vacio
                        Swal.fire({
                            title: '"Adjuntar archivo de Proveedor UNAM"',
                            text: "Favor de adjuntar el archivo de proveedor UNAM en formato PDF",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                }
            }
        }else{                                 //Si no tiene archivo cargado entonces se valida la carga del archivo
            if($("#file_prov_unam").val() != ""){
                if(valida_extencion_pdf($("#file_prov_unam").val())){
                    if(validaPesoArchivo($('#file_prov_unam')[0].files[0])){
                        validado = true;
                    }
                }else{      //Proveedor UNAM 
                    Swal.fire({
                        title: '"Archivo de Proveedor UNAM es de formato no compatible"',
                        text: "Favor de adjuntar archivo del Proveedor UNAM en formato PDF",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }
            }else{      //Prvedoor UNAM vacio
                Swal.fire({
                    title: '"Adjuntar archivo de Proveedor UNAM"',
                    text: "Favor de adjuntar el archivo de proveedor UNAM en formato PDF",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            }
        }

        
        return validado;
    }    //FIN validaProveedor()

    function validaContratacion(){
        let validado = false;

        if($("#archivo_contratacion_cargado").length > 0){          //Validando si ya tiene archivo previamente cargado
            if($("#file_contratacion").val() == "" && $("#archivo_contratacion_cargado").length > 0){      //Validando si tiene archivo cargado pero no quiere actualizarlo entonces se actualiza en BD pero sin actualizar el archivo
                validado =  true;
            }else{                  //Validando que ya tiene archivo previamente cargado pero quiere actualizarlo, entonces se valida el archivo adjunto
                if($("#file_contratacion").val() != "" && $("#archivo_contratacion_cargado").length > 0){
                    if($("#file_contratacion").val() != ""){
                        if(valida_extencion_pdf($("#file_contratacion").val())){
                            if(validaPesoArchivo($('#file_contratacion')[0].files[0])){
                                actualizar_contratacion = true;
                                validado =  true;
                            }
            
                        }else{      //Contratacion en formato no compatible
                            Swal.fire({
                                title: '"Archivo de Tipo de Contratación es de formato no compatible"',
                                text: "Favor de adjuntar archivo de Tipo de Contratación en formato PDF",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }
                    }else{      //Contratacion vacio
                        Swal.fire({
                            title: '"Adjuntar archivo de Tipo de Contratación"',
                            text: "Favor de adjuntar el archivo en formato PDF",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                }
            }
        }else{                                 //Si no tiene archivo cargado entonces se valida la carga del archivo
            if($("#file_contratacion").val() != ""){
                if(valida_extencion_pdf($("#file_contratacion").val())){
                    if(validaPesoArchivo($('#file_contratacion')[0].files[0])){
                        validado =  true;
                    }
    
                }else{      //Contratacion en formato no compatible
                    Swal.fire({
                        title: '"Archivo de Tipo de Contratación es de formato no compatible"',
                        text: "Favor de adjuntar archivo de Tipo de Contratación en formato PDF",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }
            }else{      //Contratacion vacio
                Swal.fire({
                    title: '"Adjuntar archivo de Tipo de Contratación"',
                    text: "Favor de adjuntar el archivo en formato PDF",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            }
        }
        return validado;
    }    //FIN validaContratacion()

    function guardaInfoPersonal(e){
        e.preventDefault();

        const nombre = $("#nombre").val();
        const primer_apellido = $("#primer_apellido").val();
        const segundo_apellido = $("#segundo_apellido").val();
        const fecha_nac = $("#fecha_nacimiento").val(); 
        const nacionalidad = $("#nacionalidad").val();
        const foto = $("#file_foto").val(); 
        const horario = $("input[name='turno']:checked").val();
        let diasSeleccionados = [];
        let modalidadSeleccionados = [];

        $("input[name='dias[]']:checked").each(function () {   // Buscar los checkboxes marcados y agregar sus valores al array
            diasSeleccionados.push($(this).val());
        });

        $("input[name='modalidad[]']:checked").each(function () {   // Buscar los checkboxes marcados y agregar sus valores al array
            modalidadSeleccionados.push($(this).val());
        });

        let formData = new FormData(document.getElementById("secc_formulario"));    //Gerenado instancia de formulario para posteriormente almacenar sus datos

        //AJAX con javascript
        let peticion = new XMLHttpRequest();  
        peticion.open("post","../class/experto_especialista/crear_actualizar_informacion_personal.php");      //Definiendo ruta de AJAX y tipo  
        formData.append("nombre", nombre);            //Agregando datos que se psaran por parametros de objeto FormData para enviar por ajax
        formData.append("primer_apellido", primer_apellido);
        formData.append("segundo_apellido", segundo_apellido);  
        formData.append("fecha_nac", fecha_nac); 
        formData.append("nacionalidad", nacionalidad); 
        formData.append("file", document.querySelector('input[name="fotografia"]').files[0]);
        formData.append("horario", horario);
        formData.append("actualizar_fotografia", actualizar_fotografia);
        formData.append("diasSeleccionados", diasSeleccionados); 
        formData.append("modalidadSeleccionados", modalidadSeleccionados);  
 
        peticion.send(formData);                             //Enviando objeto con parametros por ajax (ya incluye el archivo)

        peticion.onreadystatechange = function (response) {     //REspuesta de servidor
            if (peticion.readyState === 4) {
                if (peticion.status === 200) { // Verificar si la respuesta fue exitosa

                    let data = peticion.responseText.trim();    //Limpiando la cadena de espacios en blanco 
                    try{
                        //alert("Respuesta -> " + peticion.responseText);
                        console.log(peticion.responseText);
                        let dato = JSON.parse(data);   //Decodificando JSON
                        if(dato.estatus){
                            Swal.fire({
                                title: dato.mensaje,
                                confirmButtonText: 'Aceptar',
                                icon: 'success',
                                confirmButtonColor: '#28a745',
                            })/*.then((result) => {
                                if (result.isConfirmed) {          //Si usuario confirma creacion exitosa
                                    $(location).attr('href','../vistas/crear_editar_Servicios.php');
                                }
                            });
                            */    
                        }else{      //Hubo un error al intentar crear o actualizar el registro
                            Swal.fire({
                                title: dato.mensaje,
                                confirmButtonText: 'Aceptar',
                                icon: 'error',
                                confirmButtonColor: '#CB383B'
                            })
                        }
                    }catch{
                        console.error("Error al analizar JSON: ");
                        Swal.fire({
                            title: "Error al analizar JSON: ",
                            confirmButtonText: 'Aceptar',
                            icon: 'error',
                            confirmButtonColor: '#CB383B'
                        })
                    }

                } else {
                    console.error("Error en la petición: " + peticion.status);
                    Swal.fire({
                        title: "Error en la petición: " + peticion.status, 
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    })
                }
                
            }
        };  //Fin respuesta AJAX
    }   //FIN guardaInfoPersonal()


    function guardaInfoContacto(e){
        e.preventDefault();

        const calle = $("#calle").val();
        const num_exterior = $("#num_exterior").val();
        const num_interior = $("#num_interior").val();
        const colonia = $("#colonia").val(); 
        const municipio = $("#delegación_municipio").val();
        const cod_postal = $("#cod_postal").val(); 
        const estado = $("#estado option:selected").val();
        const tel_principal = $("#tel_principal").val();
        const tel_recados = $("#tel_recados").val();
        const correo_personal = $("#correo_personal").val();
        const correo_cursos = $("#correo_cursos").val();

        //alert("Info contacto -> " + calle + " - " + num_exterior + " - " + num_interior + " - " + colonia + " - " + municipio + " - " + cod_postal + " - " + estado + " - " + tel_principal + " - " + tel_recados + " - " + correo_personal + " - " + correo_cursos);

        let formData = new FormData(document.getElementById("secc_formulario"));    //Gerenado instancia de formulario para posteriormente almacenar sus datos
        //AJAX con javascript
        let peticion = new XMLHttpRequest(); 

        peticion.open("post","../class/experto_especialista/crear_actualizar_informacion_contacto.php");     //Definiendo ruta de AJAX y tipo 
        formData.append("calle", calle);            //Agregando datos que se psaran por parametros de objeto FormData para enviar por ajax
        formData.append("num_exterior", num_exterior);
        formData.append("num_interior", num_interior); 
        formData.append("colonia", colonia); 
        formData.append("municipio", municipio); 
        formData.append("cod_postal", cod_postal);
        formData.append("estado", estado); 
        formData.append("tel_principal", tel_principal); 
        formData.append("tel_recados", tel_recados); 
        formData.append("correo_personal", correo_personal); 
        formData.append("correo_cursos", correo_cursos);

        peticion.send(formData);                             //Enviando objeto con parametros por ajax (ya incluye el archivo)

        peticion.onreadystatechange = function (response) {     //REspuesta de servidor
            if (peticion.readyState === 4) {
                if (peticion.status === 200) { // Verificar si la respuesta fue exitosa

                    let data = peticion.responseText.trim();    //Limpiando la cadena de espacios en blanco 
                    try{
                        //alert("Respuesta -> " + peticion.responseText);
                        console.log(peticion.responseText);
                        let dato = JSON.parse(data);   //Decodificando JSON
                        if(dato.estatus){
                            Swal.fire({
                                title: dato.mensaje,
                                confirmButtonText: 'Aceptar',
                                icon: 'success',
                                confirmButtonColor: '#28a745',
                            })/*.then((result) => {
                                if (result.isConfirmed) {          //Si usuario confirma creacion exitosa
                                    $(location).attr('href','../vistas/crear_editar_Servicios.php');
                                }
                            });
                            */    
                        }else{      //Hubo un error al intentar crear o actualizar el registro
                            Swal.fire({
                                title: dato.mensaje,
                                confirmButtonText: 'Aceptar',
                                icon: 'error',
                                confirmButtonColor: '#CB383B'
                            })
                        }
                    }catch{
                        console.error("Error al analizar JSON: ");
                        Swal.fire({
                            title: "Error al analizar JSON: ",
                            confirmButtonText: 'Aceptar',
                            icon: 'error',
                            confirmButtonColor: '#CB383B'
                        })
                    }

                } else {
                    console.error("Error en la petición: " + peticion.status);
                    Swal.fire({
                        title: "Error en la petición: " + peticion.status,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    })
                }
                
            }
        };  //Fin respuesta AJAX

    }    //FIN guardInfoContacto()

    function guardaInfoPago(e){
        e.preventDefault();

        const rfc = $("#rfc").val();
        const curp = $("#curp").val();
        const ine = $("#ine").val();
        const prov_unam = $("#prov_unam").val(); 
        const contratacion = $("input[name='contratacion']:checked").val();

        //alert("Info PAGO -> " + rfc + " - " + curp + " - " + ine + " - " + prov_unam+ " - " + contratacion);
        
        let formData = new FormData(document.getElementById("secc_formulario"));    //Gerenado instancia de formulario para posteriormente almacenar sus datos
        //AJAX con javascript
        let peticion = new XMLHttpRequest(); 

        peticion.open("post","../class/experto_especialista/crear_actualizar_informacion_pago.php");     //Definiendo ruta de AJAX y tipo 
        formData.append("rfc", rfc);            //Agregando datos que se psaran por parametros de objeto FormData para enviar por ajax
        formData.append("curp", curp); 
        formData.append("ine", ine); 
        formData.append("prov_unam", prov_unam); 
        formData.append("contratacion", contratacion);  
        /*
        formData.append("file", document.querySelector('input[name="rfc"]').files[0]);
        formData.append("file", document.querySelector('input[name="curp"]').files[0]);
        formData.append("file", document.querySelector('input[name="ine"]').files[0]);
        formData.append("file", document.querySelector('input[name="prov_unam"]').files[0]);
        formData.append("file", document.querySelector('input[name="contratacion"]').files[0]);
        */

        peticion.send(formData);                             //Enviando objeto con parametros por ajax (ya incluye el archivo)

        peticion.onreadystatechange = function (response) {     //REspuesta de servidor
            if (peticion.readyState === 4) {
                if (peticion.status === 200) { // Verificar si la respuesta fue exitosa

                    let data = peticion.responseText.trim();    //Limpiando la cadena de espacios en blanco 
                    try{
                        //alert("Respuesta -> " + peticion.responseText);
                        console.log(peticion.responseText);
                        
                        let dato = JSON.parse(data);   //Decodificando JSON
                        if(dato.estatus){
                            Swal.fire({
                                title: dato.mensaje,
                                confirmButtonText: 'Aceptar',
                                icon: 'success',
                                confirmButtonColor: '#28a745',
                            })//.then((result) => {
                                //if (result.isConfirmed) {          //Si usuario confirma creacion exitosa
                                    //$(location).attr('href','../vistas/crear_editar_Servicios.php');
                                //}
                            //});
                               
                        }else{      //Hubo un error al intentar crear o actualizar el registro
                            Swal.fire({
                                title: dato.mensaje,
                                confirmButtonText: 'Aceptar',
                                icon: 'error',
                                confirmButtonColor: '#CB383B'
                            })
                        }
                        
                    }catch{
                        console.error("Error al analizar JSON: ");
                        Swal.fire({
                            title: "Error al analizar JSON: ",
                            confirmButtonText: 'Aceptar',
                            icon: 'error',
                            confirmButtonColor: '#CB383B'
                        })
                    }

                } else {
                    console.error("Error en la petición: " + peticion.status);
                    Swal.fire({
                        title: "Error en la petición: " + peticion.status,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    })
                }
                
            }
        };  //Fin respuesta AJAX
    }   //FIN guardaInfoPago()

    async function guardaDatosAcademicos(e){
        e.preventDefault();

        const grado_estudios = $("#grado_estudios").val();
        const estatus_estudios = $("#status_estudios").val();
        const escuela = $("#escuela").val();
        const carrera = $("#carrera").val();
        const num_cedula = $("#num_cedula").val();

console.log("Datos Academicos -> " + grado_estudios + " - " + estatus_estudios + " - " + escuela + " - " + carrera + " - " + num_cedula);

        let formData = new FormData(document.getElementById("secc_formulario"));    //Gerenado instancia de formulario para posteriormente almacenar sus datos
        //AJAX con javascript
        let peticion = new XMLHttpRequest(); 

        peticion.open("post","../class/experto_especialista/crear_actualizar_grado_academico.php"), false;     //Definiendo ruta de AJAX y tipo   
        formData.append("grado_estudios", grado_estudios);            //Agregando datos que se psaran por parametros de objeto FormData para enviar por ajax
        formData.append("estatus_estudios", estatus_estudios); 
        formData.append("escuela", escuela); 
        formData.append("carrera", carrera); 
        formData.append("num_cedula", num_cedula); 

        try{
            const response = await fetch("../class/experto_especialista/crear_actualizar_grado_academico.php", {
                method: "POST",
                body: formData
            });

            if (!response.ok) {
                throw new Error("Error en la petición: " + response.status);
            }

            const data = await response.text();
            console.log("Respuesta datos academicos -> ", data);

            const dato = JSON.parse(data.trim());
            
            if(dato.estatus){
                console.log("Datos academicos guardados correctamente");
                return true;
            } else {
                console.error("Error al intentar crear o actualizar el registro: " + dato.mensaje);
                return false;
            }

        }catch(error){
            console.error("Error en la espera: ", error);
            return false;
        }

        peticion.send(formData);                             //Enviando objeto con parametros por ajax (ya incluye el archivo)

        peticion.onreadystatechange = function (response) {     //REspuesta de servidor
            if (peticion.readyState === 4) {
                if (peticion.status === 200) { // Verificar si la respuesta fue exitosa
                    let data = peticion.responseText.trim();    //Limpiando la cadena de espacios en blanco 
                    try{ 
                        ///alert("Respuesta -> " + peticion.responseText);
                        console.log("Respuesta datos academicos -> ");
                        console.log(peticion.responseText);
                        let dato = JSON.parse(data);   //Decodificando JSON
                        if(dato.estatus){
                            console.log("Datos academicos guardados correctamente");
                            return true;
                        }else{      //Hubo un error al intentar crear o actualizar el registro
                            console.error("Error al intentar crear o actualizar el registro: " + dato.mensaje);
                            return false;
                        }
                    }catch{
                        console.error("Error al analizar JSON: ");
                        console.error(["msn: ", peticion.responseText]);
                        return false;
                    }
                    
                } else {
                    console.error("Error en la petición: " + peticion.status);
                    console.error(["msn: ", peticion.responseText]);
                    return false;
                }
            }
            
        };  //Fin respuesta AJAX
    }    //FIN guardaDatosAcademicos()

    let indexesCursoError = [];
    async function guardaCursosExtracurriculares(e){
        e.preventDefault();
        indexesCursoError = [];

        let total_cursos = $("#seccion_cursos_extracurricular").children().length;
        let id_div_curso;
        let isAllok = true;
        let indexesError = [];

        for(let i=1; i<=total_cursos; i++){
            id_div_curso = $("#seccion_cursos_extra_"+i).attr("value");
         
            if ($("#seccion_cursos_extra_"+i).hasClass("d-none")) {     //Si tienen la clase d-none, es porque fue eliminado ese curso y se omite para insertar-actualizar en la BD
                //console.log("El div con id=#seccion_cursos_extra_"+i+" tiene la clase 'd-none' por lo tanto fue borrado el curso -> " + i);
                continue;
            } else {                   //Se procede con almancenar el curso en la BD
                //console.log("El div " +i+ " no tiene la clase 'd-none' y su ID es -> " + id_div_curso);
                const nom_curso_extra = $("#nom_curso_extra_"+i).val(); 
                const anio_curso = $("#anio_curso_"+i).val();
                const tipo_curso = $("#tipo_curso_"+i).val();
console.log("Curso Extracurricular " + i + " -> " + nom_curso_extra + " - " + anio_curso + " - " + tipo_curso);
                let formData = new FormData(document.getElementById("secc_formulario"));    //Gerenado instancia de formulario para posteriormente almacenar sus datos
                //AJAX con javascript
                let peticion = new XMLHttpRequest();  
                peticion.open("post","../class/experto_especialista/crear_actualizar_curso_extracurricular.php");     //Definiendo ruta de AJAX y tipo 
                formData.append("nom_curso_extra", nom_curso_extra);            //Agregando datos que se psaran por parametros de objeto FormData para enviar por ajax
                formData.append("anio_curso", anio_curso); 
                formData.append("tipo_curso", tipo_curso); 
                formData.append("contador", i); 
                formData.append("id_curso_extra", id_div_curso);
console.log("ID curso extracurricular: " + id_div_curso);
            
                peticion.send(formData);                                        //Enviando objeto con parametros por ajax (ya incluye el archivo)

                peticion.onreadystatechange = function (response) {     //REspuesta de servidor
                    if (peticion.readyState === 4) {
                        if (peticion.status === 200) { // Verificar si la respuesta fue exitosa
                            let data = peticion.responseText.trim();    //Limpiando la cadena de espacios en blanco 
                            try{
                                //alert("Respuesta -> " + peticion.responseText);
                                console.log(peticion.responseText);
                                let dato = JSON.parse(data);   //Decodificando JSON
                                if(dato.estatus){
                                    // buscar la forma de regresar el id del curso extracurricular creado/actualizado
                                    let idNuevoCurso = dato.id_curso_extra;
                                    console.log("ID curso extracurricular guardado: " + idNuevoCurso);
                                    $("#seccion_cursos_extra_"+i).attr("value", idNuevoCurso);   //Actualizar el valor del div con el id del curso extracurricular creado/actualizado
                                    
                                }else{      //Hubo un error al intentar crear o actualizar el registro
                                    console.error("Error al intentar crear o actualizar el registro: " + dato.mensaje);
                                    isAllok = false;
                                    indexesError.push(i);
                                }
                                
                            }catch{
                                console.error("Error al analizar JSON: ");
                                isAllok = false;
                                indexesError.push(i);
                            }
        
                        } else {
                            console.error("Error en la petición: " + peticion.status);
                            isAllok = false;
                            indexesError.push(i);
                        }
                        
                    }
                };  //Fin respuesta AJAX
            }
            //$("#seccion_cursos_extra_2").attr("value", "");     //Agregar valor al div
            //alert("Valor del div "+i+" -> " + $("#seccion_cursos_extra_"+i).val())
        }
        indexesCursoError = indexesError;
        return isAllok;
    }   //FIN guardaCursosExtracurriculares()

    let indexesCertError = [];
    async function guardaCertificaciones(e){
        e.preventDefault();
        indexesCertError = [];

        let total_certificaciones = $("#seccion_certificaciones_obtenidas").children().length;
        let id_div_certificacion;
        let isAllok = true;
        let indexesError = [];

        for(let i=1; i<=total_certificaciones; i++){
            id_div_certificacion = $("#seccion_certificacion_"+i).attr("value");         //Obteniendo el valor que corresponde al id del certificado en BD
         
            if ($("#seccion_certificacion_"+i).hasClass("d-none")) {     //Si tienen la clase d-none, es porque fue eliminado ese curso y se omite para insertar-actualizar en la BD
                //console.log("El div con id=#seccion_cursos_extra_"+i+" tiene la clase 'd-none' por lo tanto fue borrado el curso -> " + i);
                continue;
            } else {                   //Se procede con almancenar el curso en la BD
                //console.log("El div " +i+ " no tiene la clase 'd-none' y su ID es -> " + id_div_certificacion);
                const nom_certificado = $("#nom_certificado_"+i).val();
                const anio_certificado = $("#anio_certificado_"+i).val();

                let formData = new FormData(document.getElementById("secc_formulario"));    //Gerenado instancia de formulario para posteriormente almacenar sus datos
                //AJAX con javascript
                let peticion = new XMLHttpRequest(); 
                peticion.open("post","../class/experto_especialista/crear_actualizar_certificaciones.php");     //Definiendo ruta de AJAX y tipo 
                formData.append("nom_certificado", nom_certificado);            //Agregando datos que se psaran por parametros de objeto FormData para enviar por ajax
                formData.append("anio_certificado", anio_certificado); 
                formData.append("contador", i); 
                formData.append("id_certificacion", id_div_certificacion); 
            
                peticion.send(formData);                                        //Enviando objeto con parametros por ajax (ya incluye el archivo)

                peticion.onreadystatechange = function (response) {     //REspuesta de servidor
                    if (peticion.readyState === 4) {
                        if (peticion.status === 200) { // Verificar si la respuesta fue exitosa
                            let data = peticion.responseText.trim();    //Limpiando la cadena de espacios en blanco 
                            try{
                                //alert("Respuesta 2 -> " + peticion.responseText);
                                console.log(peticion.responseText);
                                let dato = JSON.parse(data);   //Decodificando JSON
                                if(dato.estatus){
                                    // buscar la forma de regresar el id de la certificacion creado/actualizado
                                    $("#seccion_certificacion_"+i).attr("value", dato.id_certificacion);   //Actualizar el valor del div con el id de la certificacion creado/actualizado
                                    
                                }else{      //Hubo un error al intentar crear o actualizar el registro
                                    console.error("Error al intentar crear o actualizar el registro: " + dato.mensaje);
                                    isAllok = false;
                                    indexesError.push(i);
                                }
                                
                            }catch{
                                console.error("Error al analizar JSON: ");
                                isAllok = false;
                                indexesError.push(i);
                            }
        
                        } else {
                            console.error("Error en la petición: " + peticion.status);
                            isAllok = false;
                            indexesError.push(i);
                        }
                        
                    }
                };  //Fin respuesta AJAX

            }
            //$("#seccion_cursos_extra_2").attr("value", "");     //Agregar valor al div
            //alert("Valor del div "+i+" -> " + $("#seccion_cursos_extra_"+i).val())
            indexesCertError = indexesError;
        }
        return isAllok;
    }   //FIN guardaCertificaciones()


    let indexesTemasError = [];
    function guardaTemasImpartir(e){
        e.preventDefault(e);
        indexesTemasError = [];

        let total_temas = $("#seccion_cursos_diplomados").children().length;
        let id_div_tema;
        let isAllok = true;
        let indexesError = [];

        for(let i=1; i<=total_temas; i++){
            id_div_tema = $("#secc_tema_"+i).attr("value");
         
            if ($("#secc_tema_"+i).hasClass("d-none")) {     //Si tienen la clase d-none, es porque fue eliminado ese curso y se omite para insertar-actualizar en la BD
                //console.log("El div con id=#seccion_cursos_extra_"+i+" tiene la clase 'd-none' por lo tanto fue borrado el curso -> " + i);
                continue;
            } else {                   //Se procede con almancenar el curso en la BD
                //console.log("El div " +i+ " no tiene la clase 'd-none' y su ID es -> " + id_div_curso);
                const area_tematica = $("#area_tematica_"+i+" option:selected").val();
                const curso_diplomado = $("#curso_diplomado_"+i+" option:selected").val();
                const version = $("#version_"+i).val();
                let nivel = $("#nivel_"+i+" option:selected").val();
                const arr_nivel = nivel.split("-");
                nivel = arr_nivel[0];
                const array_so = [];

                $("input[name='so"+i+"[]']:checked").each(function () {   // Buscar los checkboxes marcados y agregar sus valores al array
                    array_so.push($(this).val());
                });

                let formData = new FormData(document.getElementById("secc_formulario"));    //Gerenado instancia de formulario para posteriormente almacenar sus datos
                //AJAX con javascript
                let peticion = new XMLHttpRequest(); 
                peticion.open("post","../class/experto_especialista/crear_actualizar_temas_impartir.php");     //Definiendo ruta de AJAX y tipo  
                formData.append("area_tematica", area_tematica);            //Agregando datos que se psaran por parametros de objeto FormData para enviar por ajax
                formData.append("curso_diplomado", curso_diplomado); 
                formData.append("version", version); 
                formData.append("nivel", nivel);
                formData.append("array_so", array_so);
                
                formData.append("contador", i); 
                formData.append("id_tema", id_div_tema);
            
                peticion.send(formData);                                        //Enviando objeto con parametros por ajax (ya incluye el archivo)

                peticion.onreadystatechange = function (response) {     //REspuesta de servidor
                    if (peticion.readyState === 4) {
                        if (peticion.status === 200) { // Verificar si la respuesta fue exitosa

                            let data = peticion.responseText.trim();    //Limpiando la cadena de espacios en blanco 
                            try{
                                //alert("Respuesta -> " + peticion.responseText);
                                console.log(peticion.responseText);
                                let dato = JSON.parse(data);   //Decodificando JSON
                                if(dato.estatus){
                                    // buscar la forma de regresar el id del tema creado/actualizado
                                    let idNuevoTema = dato.id_tema;
                                    console.log("ID tema guardado: " + idNuevoTema);
                                    $("#secc_tema_"+i).attr("value", idNuevoTema);   //Actualizar el valor del div con el id del tema creado/actualizado
                                }else{      //Hubo un error al intentar crear o actualizar el registro
                                    console.error("Error al intentar crear o actualizar el registro: " + dato.mensaje);
                                    isAllok = false;
                                    indexesError.push(i);
                                }
                                
                            }catch{
                                console.error("Error al analizar JSON: ");
                                isAllok = false;
                                indexesError.push(i);
                            }
        
                        } else {
                            console.error("Error en la petición: " + peticion.status);
                            isAllok = false;
                            indexesError.push(i);
                        }
                        
                    }
                };  //Fin respuesta AJAX

            }
            //$("#seccion_cursos_extra_2").attr("value", "");     //Agregar valor al div
            //alert("Valor del div "+i+" -> " + $("#seccion_cursos_extra_"+i).val())
        }
        indexesTemasError = indexesError;
        return isAllok;
    }   //FIN guardaTemasImartir()

    let indexesExpProfError = [];
    function guardaExperienciaProfesional(e){
        e.preventDefault(e);
        indexesExpProfError = [];

        let total_exp_prof = $("#seccion_experiencia_profesional").children().length;
        let id_div_exp_prof;
        let isAllok = true;
        let indexesError = [];

        for(let i=1; i<=total_exp_prof; i++){
            id_div_exp_prof = $("#seccion_exp_prof_"+i).attr("value");
         
            if ($("#seccion_exp_prof_"+i).hasClass("d-none")) {     //Si tienen la clase d-none, es porque fue eliminado ese curso y se omite para insertar-actualizar en la BD
                //console.log("El div con id=#seccion_cursos_extra_"+i+" tiene la clase 'd-none' por lo tanto fue borrado el curso -> " + i);
                continue;
            } else {                   //Se procede con almancenar el curso en la BD
                //console.log("El div " +i+ " no tiene la clase 'd-none' y su ID es -> " + id_div_curso);
                const institucion = $("#institucion_"+i).val();
                const periodo = $("#periodo_"+i).val();
                const cargo = $("#cargo_"+i).val();
                const actividades_principales = $("#recursos_tecnicos_"+i).val();

                let formData = new FormData(document.getElementById("secc_formulario"));    //Gerenado instancia de formulario para posteriormente almacenar sus datos
                //AJAX con javascript
                let peticion = new XMLHttpRequest(); 
                peticion.open("post","../class/experto_especialista/crear_actualizar_experiencia_profesional.php");     //Definiendo ruta de AJAX y tipo 
                formData.append("institucion", institucion);            //Agregando datos que se psaran por parametros de objeto FormData para enviar por ajax
                formData.append("periodo", periodo); 
                formData.append("cargo", cargo); 
                formData.append("actividades_principales", actividades_principales);                
                formData.append("contador", i); 
                formData.append("id_div_exp_prof", id_div_exp_prof);
            
                peticion.send(formData);                                        //Enviando objeto con parametros por ajax (ya incluye el archivo)

                peticion.onreadystatechange = function (response) {     //REspuesta de servidor
                    if (peticion.readyState === 4) {
                        if (peticion.status === 200) { // Verificar si la respuesta fue exitosa

                            let data = peticion.responseText.trim();    //Limpiando la cadena de espacios en blanco 
                            try{
                                //alert("Respuesta -> " + peticion.responseText);
                                console.log(peticion.responseText);
                                let dato = JSON.parse(data);   //Decodificando JSON
                                if(dato.estatus){
                                    // buscar la forma de regresar el id del tema creado/actualizado
                                    let idNuevaExpProf = dato.id_experiencia_profesional;
                                    console.log("ID experiencia profesional guardado: " + idNuevaExpProf);
                                    $("#seccion_exp_prof_"+i).attr("value", idNuevaExpProf);   //Actualizar el valor del div con el id del tema creado/actualizado
                                }else{      //Hubo un error al intentar crear o actualizar el registro
                                    console.error("Error al intentar crear o actualizar el registro: " + dato.mensaje);
                                    isAllok = false;
                                    indexesError.push(i);
                                }
                                
                            }catch{
                                console.error("Error al analizar JSON: ");
                                isAllok = false;
                                indexesError.push(i);
                            }
        
                        } else {
                            console.error("Error en la petición: " + peticion.status);
                            isAllok = false;
                            indexesError.push(i);
                        }
                        
                    }
                };  //Fin respuesta AJAX

            }
            //$("#seccion_cursos_extra_2").attr("value", "");     //Agregar valor al div
            //alert("Valor del div "+i+" -> " + $("#seccion_cursos_extra_"+i).val())
        }
        indexesExpProfError = indexesError;
        return isAllok;
    }    //FIN guardaExperienciaProfesional();
 
    async function guardaOcupacion(e){
        e.preventDefault(e);

        const ocupacion_actual = $("#ocupacion_actual").val();

        let formData = new FormData(document.getElementById("secc_formulario"));    //Gerenado instancia de formulario para posteriormente almacenar sus datos
        //AJAX con javascript
        let peticion = new XMLHttpRequest(); 
        peticion.open("post","../class/experto_especialista/crear_actualizar_ocupacion_actual.php");      //Definiendo ruta de AJAX y tipo 
        formData.append("ocupacion_actual", ocupacion_actual);            //Agregando datos que se psaran por parametros de objeto FormData para enviar por ajax

        try{
            const response = await fetch("../class/experto_especialista/crear_actualizar_ocupacion_actual.php", {
                method: "POST",
                body: formData
            });

            if (!response.ok) {
                throw new Error("Error en la petición: " + response.status);
            }

            const data = await response.text();
            console.log("Respuesta datos ocupacion -> ", data);

            const dato = JSON.parse(data.trim());
            
            if(dato.estatus){
                console.log("Datos Ocupacion guardados correctamente");
                return true;
            } else {
                console.error("Error al intentar crear o actualizar el registro: " + dato.mensaje);
                return false;
            }

        }catch(error){
            console.error("Error en la espera: ", error);
            return false;
        }
    
        peticion.send(formData);                                        //Enviando objeto con parametros por ajax (ya incluye el archivo)

        peticion.onreadystatechange = function (response) {     //REspuesta de servidor
            if (peticion.readyState === 4) {
                if (peticion.status === 200) { // Verificar si la respuesta fue exitosa

                    let data = peticion.responseText.trim();    //Limpiando la cadena de espacios en blanco 
                    try{
                        //alert("Respuesta -> " + peticion.responseText);
                        console.log(peticion.responseText);
                        let dato = JSON.parse(data);   //Decodificando JSON
                        if(dato.estatus){
                            return true;
                        }else{      //Hubo un error al intentar crear o actualizar el registro
                            console.error("Error al intentar crear o actualizar el registro: " + dato.mensaje);
                            return false;
                        }
                        
                    }catch{
                        console.error("Error al analizar JSON: ");
                        return false;
                    }

                } else {
                    console.error("Error en la petición: " + peticion.status);
                    return false;
                }
            }
        };  //Fin respuesta AJAX
        //$("#seccion_cursos_extra_2").attr("value", "");     //Agregar valor al div
        //alert("Valor del div "+i+" -> " + $("#seccion_cursos_extra_"+i).val())
    }    //FIN guardaOcupacion()

    //Valida extenciones de archivos de tipo png jpg jpeg
    function valida_extencion(nom_archivo) {
        var filePath = nom_archivo;
        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i; // Extensiones permitidas
        if (!allowedExtensions.exec(filePath)) {
            return false; // Si no coincide, retorna falso
        } else {
            return true; // Si coincide, retorna verdadero
        }
    }

    //Valida extenciones de archivos de tipo png jpg jpeg
    function valida_extencion_pdf(nom_archivo) {
        var filePath = nom_archivo;
        var allowedExtensions = /(\.pdf)$/i; // Extensiones permitidas
        if (!allowedExtensions.exec(filePath)) {
            return false; // Si no coincide, retorna falso
        } else {
            return true; // Si coincide, retorna verdadero
        }
    }

    //Funcion que valida el peso de un archivo
    function validaPesoArchivo(archivo){
        const maxFileSizeMB = 5; // 5 MB
        const maxFileSizeBytes = maxFileSizeMB * 1024 * 1024;
        var valido = true;
        let tam_archivo = archivo.size;

        if (tam_archivo > maxFileSizeBytes) {
            valido = false; // Marcar como no válido
            //alert(`El archivo "${tam_archivo.name}" supera el límite de ${maxFileSizeMB} MB.`);
            Swal.fire({
                title: `El archivo "${archivo.name}" supera el tamaño máximo de 5 MB`,
                text: "Favor de subir un archivo menor a 5 MB",
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741' 
            });
        }
        return valido;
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

                                nueva_seccion_curso = '<div class="row" id="seccion_cursos_extra_'+i+'" value="'+`${datos[key].id_curso}`+'"><div class="col-md-12 col-sm-12" style="border-top: 1px dotted #004179; border-width: 3px;"><div class="form-group bottom20 d-flex justify-content-between align-items-center"><h5 style="padding-top: 2rem;">Curso #'+i+':</h5><button type="button" class="btn-borrar" id="btn_eliminar_curso_extra"><i class="fas fa-trash"></i></button></div></div><div class="col-md-3 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Curso extracurricular:</label><input class="form-control" type="text" id="nom_curso_extra_'+i+'" value="" placeholder="Nombre del curso"></div></div><div class="col-md-1 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Año:</label><input class="form-control" type="number" min="2023" max="2035" id="anio_curso_'+i+'"></div></div><div class="col-md-3 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Tipo de curso:</label><select class="text_lista" id="tipo_curso_'+i+'"><option value="" selected disabled> Elige una opción...</option><option value="Técnico">Técnico</option><option value="Formación docente">Formación docente</option><option value="Derechos humanos y equidad de género">Derechos humanos y equidad de género</option></select> </div></div><div class="col-md-5 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Documento obtenido (formato PDF máximo 5 MB):</label><input type="file" name="doc_curso_'+i+'" id="file_curso_extra_'+i+'" accept=".pdf" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;"></div></div></div>';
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
        console.log("------------------------------- ENTRO A MUESTRA CERTIFICACIONES ---------------------");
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

                                nueva_seccion_certificacion = '<div class="row" id="seccion_certificacion_'+i+'" value="'+`${datos[key].id_certificacion}`+'"><div class="col-md-12 col-sm-12" style="border-top: 1px dotted #004179; border-width: 3px;"><div class="form-group bottom20 d-flex justify-content-between align-items-center"><h5 style="padding-top: 2rem;">Certificación #'+i+':</h5><button type="button" class="btn-borrar" id="btn_eliminar_certificacion"><i class="fas fa-trash"></i></button></div></div><div class="col-md-3 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Nombre de la certificación:</label><input class="form-control" type="text" id="nom_certificado_'+i+'" placeholder="Nombre del curso"></div></div><div class="col-md-3 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Año del certificado:</label><input class="form-control" type="number" min="1950" max="2080" id="anio_certificado_'+i+'"></div></div><div class="col-md-6 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Documento obtenido (formato PDF máximo 5 MB):</label><input type="file" name="doc_certificado_'+i+'" id="file_certificacion_'+i+'" accept=".pdf" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;"></div></div></div>';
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

                                nueva_seccion_tema = '<div class="row" id="secc_tema_'+i+'" value="'+`${datos[key].id_tema}`+'" style="margin-top: 1rem;"><div class="col-md-12 col-sm-12" style="border-top: 1px dotted #004179; border-width: 3px;"><div class="form-group bottom20 d-flex justify-content-between align-items-center"><h5 style="padding-top: 2rem;">Tema #'+i+':</h5><button type="button" class="btn-borrar" id="btn_eliminar" value=""><i class="fas fa-trash"></i></button></div></div><div class="col-md-6 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Área Temática:</label><select class="text_lista input_area_tematica" id="area_tematica_'+i+'"><option selected="" disabled="" value="">Elija una opción</option></select> </div></div><div class="col-md-6 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Cursos:</label><select class="text_lista input_curso_diplomado" id="curso_diplomado_'+i+'"><option selected="" disabled="" value="">Elija una opción</option></select></div></div><div class="col-md-4 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Versión</label><input class="form-control" type="text" id="version_'+i+'" ></div></div><div class="col-md-4 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label>Nivel</label><select class="text_lista" id="nivel_'+i+'"><option selected="" disabled="" value="">Elija una opción</option></select> </div></div><div class="col-md-4 col-sm-12" style="margin-top: -5px;"><div class="form-group" style="margin-bottom: 5px;"><label>Sistema Operativo:</label></div><div class="form-group bottom20 form-check form-check-inline"><input type="checkbox" name="so'+i+'[]" id="check_windows_'+i+'" value="Windows"><label class="form-check-label">Windows &nbsp;&nbsp;&nbsp;</label><input type="checkbox" name="so'+i+'[]" id="check_linux_'+i+'" value="Linux"><label class="form-check-label">Linux &nbsp;&nbsp;&nbsp;</label><input  type="checkbox" name="so'+i+'[]" id="check_mac_'+i+'" value="Mac"><label class="form-check-label">Mac &nbsp;&nbsp;&nbsp;</label></div></div></div>';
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

                                nueva_seccion = '<div class="row" id="seccion_exp_prof_'+i+'" value="'+`${datos[key].id_experiencia}`+'"><div class="col-md-12 col-sm-12" style="border-top: 1px dotted #004179; border-width: 3px;"><div class="form-group bottom20 d-flex justify-content-between align-items-center"><h5 style="padding-top: 2rem;">Experiencia Profesional #'+i+':</h5><button type="button" class="btn-borrar" id="btn_eliminar_exp_prof"><i class="fas fa-trash"></i> </button></div></div><div class="col-md-12 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Nombre de la Institución</label><input class="form-control" type="text" id="institucion_'+i+'" ></div></div><div class="col-md-6 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Periodo</label><input class="form-control" type="text" id="periodo_'+i+'" ></div></div><div class="col-md-6 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Cargo</label><input class="form-control" type="text" id="cargo_'+i+'" ></div></div><div class="col-md-12 col-sm-12" style="margin-top: -5px;"><div class="form-group bottom20"><label> <b class="color_rojo">*</b> Actividades principales:</label><textarea class="form-control" type="text" id="recursos_tecnicos_'+i+'"></textarea></div></div></div>';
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

    //Boton Eliminar Curso Extracurricular 
    $(document).on('click', '#btn_eliminar_curso_extra', function() {
        
        let seccion = $(this).closest('[id^="seccion_cursos_extra_"]');         // Obtener el contenedor padre con id que comienza con 'seccion_cursos_extra_'
        let seccionId = seccion.attr('id');                             // Obtener el id del contenedor
        let id_curso = seccion.attr('value');                           // Obtener el value de la seccion que es el id del curso en la BD
        let inputCurso = seccion.find('[id^="nom_curso_extra_"]');      // Obtener el input con id que comienza con 'nom_curso_extra_' dentro del contenedor
        let nombre_curso = inputCurso.val();                            // Obtener el valor del input

        //console.log('ID de la sección:', seccionId);
        //console.log('Valor de la sección:', id_curso);
        //console.log('Valor del input nom_curso_extra:', nombre_curso);

        if(id_curso > 0){
            Swal.fire({  
                title: '¿Estás seguro que deseas eliminar el curso extracurricular "' + nombre_curso + '" ?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: "Aceptar",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#CB383B"
            }).then((result) => {
                if (result.isConfirmed) { //Si usuario confirma eliminar plantilla 
                    
                    $.ajax({   //AJAX eliminar plantilla en BD
                        method:"POST",
                        url: "../class/experto_especialista/eliminar_curso_extracurricular.php", 
                        data:{
                            nombre_curso: nombre_curso,
                            id_curso: id_curso
                        },  
                        success: function(data){  //Respuesta servidor
                            let datos = JSON.parse(data);
                            //console.log(datos);
                            if(datos.estatus){      //Validacion de publicacion
                                Swal.fire({
                                    title: datos.mensaje,
                                    confirmButtonText: 'Aceptar',
                                    icon: 'success',
                                    confirmButtonColor: '#28a745',
                                })
                                $("#"+seccionId).addClass("d-none");       //OCultando seccion
                            }else{ //Si hubo error con BD
                                Swal.fire({
                                    title: dato.mensaje,
                                    confirmButtonText: 'Aceptar',
                                    icon: 'error',
                                    confirmButtonColor: '#CB383B'
                                })
                            }
                        }//Fin respuesta servidor
                    });//Fin Ajax
                }   // FIN if 
            });  //FIN alerta mensaje

        }else{       //Cuando elimina la seccion de un curso pero no esta registrado en BD
            $("#"+seccionId).addClass("d-none");       //OCultando seccion
        }
    });    //FIN Boton Eliminar Curso Extracurricular 


    //Boton Eliminar Certificaciones 
    $(document).on('click', '#btn_eliminar_certificacion', function() {
        
        let seccion = $(this).closest('[id^="seccion_certificacion_"]');         // Obtener el contenedor padre con id que comienza con 'seccion_certificacion_'
        let seccionId = seccion.attr('id');                             // Obtener el id del contenedor
        let id_certificacion = seccion.attr('value');                           // Obtener el value de la seccion que es el id de la certificacion en la BD
        let inputCurso = seccion.find('[id^="nom_certificado_"]');      // Obtener el input con id que comienza con 'nom_certificado_' dentro del contenedor
        let nombre_certificacion = inputCurso.val();                            // Obtener el valor del input

        //console.log('ID de la sección:', seccionId);
        //console.log('Valor de la sección:', id_curso);
        //console.log('Valor del input nom_curso_extra:', nombre_curso);

        if(id_certificacion > 0){
            Swal.fire({  
                title: '¿Estás seguro que deseas eliminar el certificado "' + nombre_certificacion + '" ?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: "Aceptar",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#CB383B"
            }).then((result) => {
                if (result.isConfirmed) { //Si usuario confirma eliminar plantilla 
                    
                    $.ajax({   //AJAX eliminar plantilla en BD
                        method:"POST",
                        url: "../class/experto_especialista/eliminar_certificacion.php", 
                        data:{
                            nombre_certificacion: nombre_certificacion,
                            id_certificacion: id_certificacion
                        },  
                        success: function(data){  //Respuesta servidor
                            let datos = JSON.parse(data);
                            //console.log(datos);
                            if(datos.estatus){              //Validacion eliminacion en la BD
                                Swal.fire({
                                    title: datos.mensaje,
                                    confirmButtonText: 'Aceptar',
                                    icon: 'success',
                                    confirmButtonColor: '#28a745',
                                })
                                $("#"+seccionId).addClass("d-none");       //OCultando seccion
                            }else{ //Si hubo error con BD
                                Swal.fire({
                                    title: dato.mensaje,
                                    confirmButtonText: 'Aceptar',
                                    icon: 'error',
                                    confirmButtonColor: '#CB383B'
                                })
                            }
                        }//Fin respuesta servidor
                    });//Fin Ajax
                }   // FIN if 
            });  //FIN alerta mensaje

        }else{       //Cuando elimina la seccion de un certificado pero no esta registrado en BD
            $("#"+seccionId).addClass("d-none");       //OCultando seccion
        }
    });    //FIN Boton Eliminar Certificado 


    //Boton Eliminar Temas 
    $(document).on('click', '#btn_eliminar', function() {
        
        let seccion = $(this).closest('[id^="secc_tema_"]');         // Obtener el contenedor padre con id que comienza con 'seccion_certificacion_'
        let seccionId = seccion.attr('id');                                     // Obtener el id del contenedor
        let id_tema = seccion.attr('value');                           // Obtener el value de la seccion que es el id de la certificacion en la BD
        let inputTema = seccion.find('[id^="area_tematica_"]');       // Obtener el value input con id que comienza con 'area_tematica_' dentro del contenedor
        let nombre_tema = inputTema.val();                            // Obtener el valor del input

        //console.log('ID de la sección:', seccionId);
        //console.log('Valor de la sección:', id_curso);
        //console.log('Valor del input nom_curso_extra:', nombre_curso);

        if(id_tema > 0){
            Swal.fire({  
                title: '¿Estás seguro que deseas eliminar el tema "' + nombre_tema + '" ?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: "Aceptar",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#CB383B"
            }).then((result) => {
                if (result.isConfirmed) { //Si usuario confirma eliminar plantilla 
                    
                    $.ajax({   //AJAX eliminar plantilla en BD
                        method:"POST",
                        url: "../class/experto_especialista/eliminar_tema_impartir.php", 
                        data:{
                            nombre_tema: nombre_tema,
                            id_tema: id_tema
                        },  
                        success: function(data){  //Respuesta servidor
                            let datos = JSON.parse(data);
                            console.log(datos);
                            if(datos.estatus){              //Validacion eliminacion en la BD
                                Swal.fire({
                                    title: datos.mensaje,
                                    confirmButtonText: 'Aceptar',
                                    icon: 'success',
                                    confirmButtonColor: '#28a745',
                                })
                                $("#"+seccionId).addClass("d-none");       //OCultando seccion
                            }else{ //Si hubo error con BD
                                Swal.fire({
                                    title: dato.mensaje,
                                    confirmButtonText: 'Aceptar',
                                    icon: 'error',
                                    confirmButtonColor: '#CB383B'
                                })
                            }
                        }//Fin respuesta servidor
                    });//Fin Ajax
                }   // FIN if 
            });  //FIN alerta mensaje

        }else{       //Cuando elimina la seccion de un certificado pero no esta registrado en BD
            $("#"+seccionId).addClass("d-none");       //OCultando seccion
        }
    });    //FIN Boton Eliminar Certificado 


    //Boton Eliminar Experiencia Profesional 
    $(document).on('click', '#btn_eliminar_exp_prof', function() {
        
        let seccion = $(this).closest('[id^="seccion_exp_prof_"]');         // Obtener el contenedor padre con id que comienza con 'seccion_exp_prof_'
        let seccionId = seccion.attr('id');                                     // Obtener el id del contenedor
        let id_exp_prof = seccion.attr('value');                           // Obtener el value de la seccion que es el id de la certificacion en la BD
        let inputInstitucion = seccion.find('[id^="institucion_"]');       // Obtener el value input con id que comienza con 'institucion_' dentro del contenedor
        let nombre_institucion = inputInstitucion.val();                            // Obtener el valor del input

        //console.log('ID de la sección:', seccionId);
        //console.log('Valor de la sección:', id_curso);
        //console.log('Valor del input nom_curso_extra:', nombre_curso);
 
        if(id_exp_prof > 0){
            Swal.fire({  
                title: '¿Estás seguro que deseas eliminar la experiencia profesional de la institución "' + nombre_institucion + '" ?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: "Aceptar",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#CB383B"
            }).then((result) => {
                if (result.isConfirmed) { //Si usuario confirma eliminar plantilla 
                    
                    $.ajax({   //AJAX eliminar plantilla en BD
                        method:"POST",
                        url: "../class/experto_especialista/eliminar_experiencia_profesional.php", 
                        data:{
                            nombre_institucion: nombre_institucion,
                            id_exp_prof: id_exp_prof
                        },  
                        success: function(data){  //Respuesta servidor
                            let datos = JSON.parse(data);
                            //console.log(datos);
                            if(datos.estatus){              //Validacion eliminacion en la BD
                                Swal.fire({
                                    title: datos.mensaje,
                                    confirmButtonText: 'Aceptar',
                                    icon: 'success',
                                    confirmButtonColor: '#28a745',
                                })
                                $("#"+seccionId).addClass("d-none");       //OCultando seccion
                            }else{ //Si hubo error con BD
                                Swal.fire({
                                    title: dato.mensaje,
                                    confirmButtonText: 'Aceptar',
                                    icon: 'error',
                                    confirmButtonColor: '#CB383B'
                                })
                            }
                        }//Fin respuesta servidor
                    });//Fin Ajax
                }   // FIN if 
            });  //FIN alerta mensaje

        }else{       //Cuando elimina la seccion de un certificado pero no esta registrado en BD
            $("#"+seccionId).addClass("d-none");       //OCultando seccion
        }
    });    //FIN Boton Eliminar Experiencia Profesional  


    function validaFotografia(){
        let validado = false;
        if($("#file_foto").val() != ""){
            if(valida_extencion($("#file_foto").val())){
                if(validaPesoArchivo($('#file_foto')[0].files[0])){
                    validado = true;
                }
            }else{      //Disponibilidad de horario no seleccionado
                Swal.fire({
                    title: '"Archivo con extención no compatible"',
                    text: "Favor de adjuntar archivos con extencion .png, .jpeg o .jpg",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            }
        }else{      //Fotografia vacio
            $("#file_foto").focus();
            Swal.fire({
                title: '"Fotografía" no adjuntada',
                text: "Favor de adjuntar su fotografía",
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
        }
        return validado;
    }   //FIN validaFotografia()

    //Boton Registrar informacion
    $("#btn_registrar").on("click", async function(e){
console.log("BOTON REGISTRAR INFORMACION - ACTUALIZAR PERFIL EXPERTO ESPECIALISTA");
console.log("ID CONTENEDOR ROW CON CAMBIOS: " + idContenedorRow);
        if(idContenedorRow == "informacion_personal"){         //Si el formulario que tiene nuevos cambios es de Informacio Personal
            if(validaFormInfoPersonal()){                      //Validando los datos de este formulario
                guardaInfoPersonal(e);                         //Guardando los datos en BD de este formulario
                cambio_datos = false;
            }
        }else if(idContenedorRow == "informacion_contacto"){ 
            if(validaFormInfoContacto()){
                guardaInfoContacto(e);
                cambio_datos = false;
            }    
        }else if(idContenedorRow == "informacion_pago"){
            if(validarInfoPago()){
                guardaInfoPago(e);
            }
        }else if(idContenedorRow == "datos_academicos" || idContenedorRow.indexOf("seccion_cursos_extra") == 0 || idContenedorRow.indexOf("seccion_certificacion") == 0 || idContenedorRow.indexOf("secc_tema") == 0 || idContenedorRow.indexOf("seccion_exp_prof") == 0){
            //alert("Formularios de Datos Academicos ------ ");
            console.log("Formulario con cambios en Datos Académicos");
            if(validaDatosAcademicos()){
                // <- usar await para esperar la promesa
                const guardadoExitoso = await guardarTodo(e);
                console.log("Resultado de guardarTodo: " + guardadoExitoso);
                if(guardadoExitoso){    //Si toda la info de cada seccion de este formulario se aguardó correctamente se nuestra mensaje de exito
                    Swal.fire({
                        title: "Se han actualizado los datos académicos exitosamente.",
                        confirmButtonText: 'Aceptar',
                        icon: 'success',
                        confirmButtonColor: '#28a745',
                    })
                }
            }
        }else{
            Swal.fire({
                title: "No se ha detectado ningún cambio en la información.",
                confirmButtonText: 'Aceptar',
                icon: 'info',
                confirmButtonColor: '#004179',
            })
        }
    });    //Fin boton Registrar información



    //Muestra datos precargados de la BD del usuario en el formulario
    console.log("INICIANDO MUESTRA DE INFORMACION PRECARGADA EN EL FORMULARIO");
   /*  if(muestraInfoPersonal()){
        console.log("SE MOSTRO INFORMACION PERSONAL");
        if(muestraInfoPagos()){
            console.log("SE MOSTRO INFORMACION DE PAGOS");
            if(muestraGradoAcademicoCarrera()){
                console.log("SE MOSTRO GRADO ACADEMICO Y CARRERA");
                if(muestraCursosExtracurriculares()){
                    console.log("SE MOSTRARON LOS CURSOS EXTRACURRICULARES");
                    if(muestraCertificaciones()){
                        console.log("SE MOSTRARON LAS CERTIFICACIONES");
                        if(muestraTemas()){
                            if(muestraExperienciaProfesional()){
                            }
                        }
                    }
                }
            }
        }
    } */
    muestraInfoPersonal();
    muestraInfoPagos();
    muestraGradoAcademicoCarrera();
    muestraCursosExtracurriculares();
    muestraCertificaciones();
    muestraTemas();
    muestraExperienciaProfesional();

    // Ejecutar validación al cargar la página
    validarCorreo(); 
    validarCorreoCursos();

});