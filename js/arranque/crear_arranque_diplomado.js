$(document).ready(function(){
    
    
    function muestraDiplomadosBase(){
        let diplomados = "";
        let lista_opciones = ""; 
        $.ajax({  
            method: "GET", 
            url: "../class/arranque/muestra_lista_diplomados_aniciales.php",    
            async: false,
            success: function(data){
                diplomados = JSON.parse(data);
            } 
        });

        lista_opciones = "<option selected='' disabled='' value=''> Elige una opción</option>" + diplomados; 
        $("#diplomados_base").html(lista_opciones);
    }    //Fin de diplomados Base

    function muestraDiplomados(){
        let areas_diplomados = "";
        let lista_areas = ""; 
        $.ajax({ 
            method: "GET",
            url: "../class/administrador/muestra_lista_temarios_diplomados.php",  
            async: false,
            success: function(data){
                areas_diplomados = JSON.parse(data);
            }
        });
 
        lista_areas = "<option selected='' disabled='' value=''> Elige una opción</option>" + areas_diplomados;
        $("#temario").html(lista_areas);
    }    //Fin de cursos

    function muestraCuotas(){ 
        let cuotas = "";
        let lista_cuotas = ""; 
        $.ajax({ 
            method: "GET",
            url: "../class/administrador/muestra_lista_cuotas_diplomados.php", 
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
        
        $("#nombre_coord_1").html(lista_expertos);
        $("#nombre_coord_2").html(lista_expertos);
        $("#nombre_coord_3").html(lista_expertos);
        $("#nombre_coord_4").html(lista_expertos);
        $("#nombre_coord_5").html(lista_expertos);

    }    //Fin de muestras expertos especialistas

    $(document).on('change', '#diplomados_base', function(){   
        $("#datos_form").removeClass("d-none");                        //Mostrando campos del diplomado base
        $("#modulos").removeClass("d-none");                           //Mostrando campos de los modulos del diplomado
        const id_diplomado = $("#diplomados_base option:selected").val();
        if(!muestraInfoDiplomadoInicial(id_diplomado)){
            Swal.fire({
                title: "Error Información",
                text: "No fue posible mostrar la información del diplomado inicial, presiona aceptar para volver a intentar",
                confirmButtonText: 'Aceptar',
                icon: 'error',
                confirmButtonColor: '#CB383B'
            }).then((result) => {
                if (result.isConfirmed) {          //Si usuario confirma actualizar página
                    $(location).attr('href','../views/crear_arranque_diplomado.php');
                }
            });
        }else if(!muestraModulosDiplomado(id_diplomado)){
            Swal.fire({
                title: "Error Información",
                text: "No fue posible mostrar la información de los modulos del diplomado, presiona aceptar para volver a intentar",
                confirmButtonText: 'Aceptar',
                icon: 'error',
                confirmButtonColor: '#CB383B'
            }).then((result) => {
                if (result.isConfirmed) {          //Si usuario confirma actualizar página
                    $(location).attr('href','../views/crear_arranque_diplomado.php');
                }
            });
        }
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
    muestraInstituciones();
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
    muestraSedes();


    //Muestra los datos de grado academico del usuario en formulario
    function muestraInfoDiplomadoInicial(id_diplomado){
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST", 
            url: "../class/administrador/muestra_informacion_diplomado_inicial_admin.php",               
            async: false, 
            data:{
                id_diplomado: id_diplomado 
            }, 
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                //console.log(data);
                if(datos.estatus){

                    $("#nombre").val(datos.nombre);
                    $("#clave").val(datos.clave);
                    
                    $("#temario").val(datos.fk_id_diplomado);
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
    }   //FIN 

    function muestraModulosDiplomado(id_diplomado){
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST", 
            url: "../class/administrador/muestra_modulos_diplomado_inicial_admin.php",                
            async: false, 
            data:{
                id_diplomado: id_diplomado 
            }, 
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                
                if (datos.estatus) {
                    $("#modulos").empty(); // Limpiando modulos si fueron cargados previamente

                    let contenedorModulos = $("#modulos");
                    contenedorModulos.append(`<div class="accordion" id="accordionModulos"></div>`);
                    let acordeon = $("#accordionModulos");

                    for (let i = 0; i < datos.modulos.length; i++) {
                        let moduloNum = i + 1; // Para que empiece en 1 en lugar de 0
                        let modulo = datos.modulos[i];

                        // HTML del módulo con contenedores necesarios para el acordeón de Bootstrap
                        let moduloHTML = `
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading${moduloNum}">
                            <button class="accordion-button ${i === 0 ? '' : 'collapsed'}" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse${moduloNum}"
                                    aria-expanded="${i === 0 ? 'true' : 'false'}"
                                    aria-controls="collapse${moduloNum}">
                                <strong style="color:#004179;">Módulo #${moduloNum} - ${modulo.nombre}</strong>
                            </button>
                            </h2>

                            <!-- CONTENEDOR REQUERIDO POR BOOTSTRAP PARA EL ACORDEÓN -->
                            <div id="collapse${moduloNum}"
                                class="accordion-collapse collapse ${i === 0 ? 'show' : ''}"
                                aria-labelledby="heading${moduloNum}"
                                data-bs-parent="#accordionModulos">
                            <div class="accordion-body">

                                <div class="row" id="secc_tema_${moduloNum}">
                                <div class="col-md-12 col-sm-12">
                                    <div class="form-group bottom20 d-flex justify-content-center align-items-center">
                                    <h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #${moduloNum}</h4>
                                    </div>
                                </div>

                                <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                    <div class="form-group bottom20">
                                    <label>Nombre:</label>
                                    <input class="form-control" type="text" id="nom_modulo_${moduloNum}" value="${datos.modulos[i].nombre}" name="${datos.modulos[i].id}"disabled></input>
                                    </div>
                                </div>

                                <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                    <div class="form-group bottom20">
                                    <label>Duración:</label>
                                    <input class="form-control" type="text" id="duracion_modulo_${moduloNum}" value="${datos.modulos[i].horas}" disabled>
                                    </div>
                                </div>

                                <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                    <div class="form-group bottom20">
                                    <label>Folio:</label>
                                    <input class="form-control" type="text" id="folio_mod_${moduloNum}" disabled>
                                    </div>
                                </div>

                                <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                    <div class="form-group bottom20">
                                    <label>Cupo máximo:</label>
                                    <input class="form-control" type="number" id="cupo_mod_${moduloNum}">
                                    </div>
                                </div>

                                <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                    <div class="form-group bottom20">
                                    <label>Fecha inicio:</label>
                                    <input class="form-control" type="date" id="fecha_inicio_mod_${moduloNum}">
                                    </div>
                                </div>

                                <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                    <div class="form-group bottom20">
                                    <label>Fecha fin:</label>
                                    <input class="form-control" type="date" id="fecha_fin_mod_${moduloNum}">
                                    </div>
                                </div>

                                <div class="form-group bottom20 mb-5">
                                    <label>Observaciones módulo ${moduloNum}:</label>
                                    <textarea class="form-control" type="text" id="observaciones_mod_${moduloNum}"></textarea>
                                </div>

                                <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                    <div class="form-group bottom20">
                                    <label>Número de expertos especialistas:</label>
                                    <select class="text_lista" id="num_expertos_${moduloNum}">
                                        <option selected disabled value="">Elige una opción</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                    </select>
                                    </div>
                                </div>

                                <div class="row" id="secc_exp_especialista_${moduloNum}">
                                    <!-- ... (todo el contenido de expertos) ... -->
                                </div>
                                </div> <!-- /row secc_tema_ -->
                            </div> <!-- /accordion-body -->
                            </div> <!-- /accordion-collapse -->
                        </div> <!-- /accordion-item -->
                        `;

                        // Insertamos cada item DENTRO del acordeón
                        acordeon.append(moduloHTML);

                        // (Opcional) Separador fuera del acordeón si aún lo deseas:
                        // if (i < datos.modulos.length - 1) {
                        //   contenedorModulos.append('<hr style="border-top: 2px solid #004179; margin: 30px 0;">');
                        // }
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
    }

    function validarDatos(nombre, clave, nombre_cuota, id_temario, modalidad, horas, programa, 
                          cuota_particular, honorario_experto, cuota_hora, cuota_grupo, 
                          cupo, fecha_inicio, fecha_fin, hora_inicio, hora_fin, dias_impartir, observaciones, num_expertos){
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
                                                                    if (num_expertos != "") {
                                                                        return true;
                                                                    } else {
                                                                        $("#num_expertos").focus();
                                                                        Swal.fire({
                                                                            title: '"Numero de Coordinadores Académicos no seleccionado',
                                                                            text: "Favor de seleccionar el número de coordinadores",
                                                                            confirmButtonText: 'Aceptar',
                                                                            icon: 'warning',
                                                                            confirmButtonColor: '#dc3741'
                                                                        });
                                                                    }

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
    }   //FIN validar Datos
 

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

        /*
        alert(
            "Nombre: " + nombre + "\n" +
            "Clave: " + clave + "\n" +
            "Nombre cuota: " + nombre_cuota + "\n" +
            "ID Temario: " + id_temario + "\n" +
            "Modalidad: " + modalidad + "\n" +
            "Horas: " + horas + "\n" +
            "Programa: " + programa + "\n" +
            "Cuota particular: " + cuota_particular + "\n" +
            "Honorario experto: " + honorario_experto + "\n" +
            "Cuota por hora: " + cuota_hora + "\n" +
            "Cuota grupo: " + cuota_grupo + "\n" +
            "Cupo: " + cupo + "\n" +
            "Fecha inicio: " + fecha_inicio + "\n" +
            "Fecha fin: " + fecha_fin + "\n" +
            "Hora inicio: " + hora_inicio + "\n" +
            "Hora fin: " + hora_fin + "\n" +
            "Días a impartir: " + dias_impartir + "\n" +
            "Observaciones: " + observaciones
        );
        */

        let nombre_coord_1 =$("#nombre_coord_1 option:selected").val();
        let horas_coord_1 = $("#horas_coord_1").val();
        let tipo_coord_1 = $("#tipo_coord_1 option:selected").val();
        let pago_coord_1 =  $("#pago_coord_1 option:selected").val();
        let fecha_ini_coord_1 = $("#fecha_ini_coord_1").val();
        let fecha_fin_coord_1 = $("#fecha_fin_coord_1").val();
        let hora_ini_coord_1 = $("#hora_ini_coord_1").val();
        let hora_fin_coord_1 = $("#hora_fin_coord_1").val();
        let dias_coord_1 = $("#dias_coord_1").val();
        let observaciones_coord_1 = $("#observaciones_coord_1").val();

        let nombre_coord_2 = $("#nombre_coord_2 option:selected").val();
        let horas_coord_2 = $("#horas_coord_2").val();
        let tipo_coord_2 = $("#tipo_coord_2 option:selected").val();
        let pago_coord_2 = $("#pago_coord_2 option:selected").val();
        let fecha_ini_coord_2 = $("#fecha_ini_coord_2").val();
        let fecha_fin_coord_2 = $("#fecha_fin_coord_2").val();
        let hora_ini_coord_2 = $("#hora_ini_coord_2").val();
        let hora_fin_coord_2 = $("#hora_fin_coord_2").val();
        let dias_coord_2 = $("#dias_coord_2").val();
        let observaciones_coord_2 = $("#observaciones_coord_2").val();

        // Variables con terminación _3
        let nombre_coord_3 = $("#nombre_coord_3 option:selected").val();
        let horas_coord_3 = $("#horas_coord_3").val();
        let tipo_coord_3 = $("#tipo_coord_3 option:selected").val();
        let pago_coord_3 = $("#pago_coord_3 option:selected").val();
        let fecha_ini_coord_3 = $("#fecha_ini_coord_3").val();
        let fecha_fin_coord_3 = $("#fecha_fin_coord_3").val();
        let hora_ini_coord_3 = $("#hora_ini_coord_3").val();
        let hora_fin_coord_3 = $("#hora_fin_coord_3").val();
        let dias_coord_3 = $("#dias_coord_3").val();
        let observaciones_coord_3 = $("#observaciones_coord_3").val();

        // Variables con terminación _4
        let nombre_coord_4 = $("#nombre_coord_4 option:selected").val();
        let horas_coord_4 = $("#horas_coord_4").val();
        let tipo_coord_4 = $("#tipo_coord_4 option:selected").val();
        let pago_coord_4 = $("#pago_coord_4 option:selected").val();
        let fecha_ini_coord_4 = $("#fecha_ini_coord_4").val();
        let fecha_fin_coord_4 = $("#fecha_fin_coord_4").val();
        let hora_ini_coord_4 = $("#hora_ini_coord_4").val();
        let hora_fin_coord_4 = $("#hora_fin_coord_4").val();
        let dias_coord_4 = $("#dias_coord_4").val();
        let observaciones_coord_4 = $("#observaciones_coord_4").val();

        // Variables con terminación _5
        let nombre_coord_5 = $("#nombre_coord_5 option:selected").val();
        let horas_coord_5 = $("#horas_coord_5").val();
        let tipo_coord_5 = $("#tipo_coord_5 option:selected").val();
        let pago_coord_5 = $("#pago_coord_5 option:selected").val();
        let fecha_ini_coord_5 = $("#fecha_ini_coord_5").val();
        let fecha_fin_coord_5 = $("#fecha_fin_coord_5").val();
        let hora_ini_coord_5 = $("#hora_ini_coord_5").val();
        let hora_fin_coord_5 = $("#hora_fin_coord_5").val();
        let dias_coord_5 = $("#dias_coord_5").val();
        let observaciones_coord_5 = $("#observaciones_coord_5").val();
        let institucion = $("#institucionSelect option:selected").val();
        let sede = $("#sedeSelect option:selected").val();

        //alert(nombre_coord_1 + " - " + horas_coord_1 + " - " + tipo_coord_1 + " - " + pago_coord_1 + " - " + fecha_ini_coord_1 + " - " + fecha_fin_coord_1 + " - " + hora_ini_coord_1 + " - " + hora_fin_coord_1 + " - " + dias_coord_1 + " - " + observaciones_coord_1);

        let datosModulos = recopilarDatosModulos();

        //alert(datosCompletos[0].numMod + " - " + datosCompletos[0].nombre + " - " + datosCompletos[0].horas + " - " + datosCompletos[0].cupo + " - " + datosCompletos[0].fecha_inicio + " - " + datosCompletos[0].fecha_fin + " - " + datosCompletos[0].observaciones); 
        //alert(datosCompletos[0].expertos[0].numero + " - " + datosCompletos[0].expertos[0].id_experto + " - " + datosCompletos[0].expertos[0].horas + " - " + datosCompletos[0].expertos[0].tipo + " - " + datosCompletos[0].expertos[0].pago + " - " + datosCompletos[0].expertos[0].fecha_inicio + " - " + datosCompletos[0].expertos[0].fecha_fin + " - " + datosCompletos[0].expertos[0].hora_inicio + " - " + datosCompletos[0].expertos[0].hora_fin + " - " + datosCompletos[0].expertos[0].dias + " - " + datosCompletos[0].expertos[0].observaciones);

        //Sirve para imprimir los modulos y expertos
        /*
        datosCompletos.forEach(modulo => {
            alert("MODULO -> " + modulo.numMod + " HORAS -> " + modulo.horas + " CUPO -> " + modulo.cupo + " FECHAS -> " + modulo.fecha_inicio + " A " + modulo.fecha_fin + " OBSERVACIONES -> " + modulo.observaciones);
            
            if (modulo.expertos.length > 0) {
                modulo.expertos.forEach(experto => {
                   alert("MODULO -> " + modulo.numMod + " NUM EXPERTO -> " +  experto.numero + " TIPO -> " + experto.tipo + " HORAS -> " + experto.horas + " FECHAS -> " + experto.fecha_inicio + " A " + experto.fecha_fin + " HORARIO -> " + experto.hora_inicio + " A " + experto.hora_fin + " DIAS -> " + experto.dias + " OBSERVACIONES -> " + experto.observaciones);
                });
            } else {
                alert("MODULO -> " + modulo.numMod + " NO TIENE EXPERTOS");
            }
        });
        */
        
        
        if(validarDatos(nombre, clave, nombre_cuota, id_temario, modalidad, horas, programa, cuota_particular, honorario_experto, cuota_hora, cuota_grupo, cupo, fecha_inicio, fecha_fin, hora_inicio, hora_fin, dias_impartir, observaciones, num_expertos)){   
        
            crearArranqueDiplomadoInicial(nombre, clave, nombre_cuota, id_temario, modalidad, horas, programa, cuota_particular, honorario_experto, cuota_hora, cuota_grupo, cupo, fecha_inicio, fecha_fin, hora_inicio, hora_fin, dias_impartir, observaciones,
                                          nombre_coord_1, horas_coord_1, tipo_coord_1, pago_coord_1, fecha_ini_coord_1, fecha_fin_coord_1, hora_ini_coord_1, hora_fin_coord_1, dias_coord_1, observaciones_coord_1,
                                          nombre_coord_2, horas_coord_2, tipo_coord_2, pago_coord_2, fecha_ini_coord_2, fecha_fin_coord_2, hora_ini_coord_2, hora_fin_coord_2, dias_coord_2, observaciones_coord_2,
                                          nombre_coord_3, horas_coord_3, tipo_coord_3, pago_coord_3, fecha_ini_coord_3, fecha_fin_coord_3, hora_ini_coord_3, hora_fin_coord_3, dias_coord_3, observaciones_coord_3,
                                          nombre_coord_4, horas_coord_4, tipo_coord_4, pago_coord_4, fecha_ini_coord_4, fecha_fin_coord_4, hora_ini_coord_4, hora_fin_coord_4, dias_coord_4, observaciones_coord_4,
                                          nombre_coord_5, horas_coord_5, tipo_coord_5, pago_coord_5, fecha_ini_coord_5, fecha_fin_coord_5, hora_ini_coord_5, hora_fin_coord_5, dias_coord_5, observaciones_coord_5,
                                          datosModulos, institucion, sede);
        
            
        }
        
        
    });   //FIN Boton Crear

    function recopilarDatosModulos() { 
        let datosModulos = [];
        // Recorrer cada módulo
        $('[id^="secc_tema_"]').each(function() {
            let moduloId = $(this).attr('id').split('_')[2]; // Ej: "1" de "secc_tema_1"
            let moduloNum = parseInt(moduloId);

            // Datos básicos del módulo
            let modulo = {
                numMod: moduloNum,
                nombre: $(`#nom_modulo_${moduloNum}`).val(),
                horas: $(`#duracion_modulo_${moduloNum}`).val(),
                cupo: $(`#cupo_mod_${moduloNum}`).val(),
                fecha_inicio: $(`#fecha_inicio_mod_${moduloNum}`).val(),
                fecha_fin: $(`#fecha_fin_mod_${moduloNum}`).val(),
                observaciones: $(`#observaciones_mod_${moduloNum}`).val(),
                expertos: []
            };
 
            // Recopilar expertos del módulo (si existen)
            let numExpertos = $(`#num_expertos_${moduloNum} option:selected`).val() || 0;

            for (let i = 1; i <= numExpertos; i++) {
                let experto = {
                    numero: i,
                    id_experto: $(`#nombre_especialista_${moduloNum}_${i} option:selected`).val(),
                    horas: $(`#horas_experto_${moduloNum}_${i}`).val(),
                    tipo: $(`#tipo_experto_${moduloNum}_${i} option:selected`).val(),
                    pago: $(`#pago_experto_${moduloNum}_${i}`).val(),
                    fecha_inicio: $(`#fecha_ini_exp_${moduloNum}_${i}`).val(),
                    fecha_fin: $(`#fecha_fin_exp_${moduloNum}_${i}`).val(),
                    hora_inicio: $(`#hora_ini_exp_${moduloNum}_${i}`).val(),
                    hora_fin: $(`#hora_fin_exp_${moduloNum}_${i}`).val(),
                    dias: $(`#dias_exp_${moduloNum}_${i}`).val(),
                    observaciones: $(`#observaciones_exp_${moduloNum}_${i}`).val() 
                };
                modulo.expertos.push(experto);
            }
            datosModulos.push(modulo);
        });
        return datosModulos;
    }   //FIN recopilarDatosModulos


    function crearArranqueDiplomadoInicial(nombre, clave, nombre_cuota, id_temario, modalidad, horas, programa, cuota_particular, honorario_experto, cuota_hora, cuota_grupo, cupo, fecha_inicio, fecha_fin, hora_inicio, hora_fin, dias_impartir, observaciones,
                                          nombre_coord_1, horas_coord_1, tipo_coord_1, pago_coord_1, fecha_ini_coord_1, fecha_fin_coord_1, hora_ini_coord_1, hora_fin_coord_1, dias_coord_1, observaciones_coord_1,
                                          nombre_coord_2, horas_coord_2, tipo_coord_2, pago_coord_2, fecha_ini_coord_2, fecha_fin_coord_2, hora_ini_coord_2, hora_fin_coord_2, dias_coord_2, observaciones_coord_2,
                                          nombre_coord_3, horas_coord_3, tipo_coord_3, pago_coord_3, fecha_ini_coord_3, fecha_fin_coord_3, hora_ini_coord_3, hora_fin_coord_3, dias_coord_3, observaciones_coord_3,
                                          nombre_coord_4, horas_coord_4, tipo_coord_4, pago_coord_4, fecha_ini_coord_4, fecha_fin_coord_4, hora_ini_coord_4, hora_fin_coord_4, dias_coord_4, observaciones_coord_4,
                                          nombre_coord_5, horas_coord_5, tipo_coord_5, pago_coord_5, fecha_ini_coord_5, fecha_fin_coord_5, hora_ini_coord_5, hora_fin_coord_5, dias_coord_5, observaciones_coord_5,
                                          datosModulos, institucion, sede) {
      

        // AJAX
        $.ajax({
            method: "POST",
            url: "../class/arranque/crear_arranque_diplomado.php",         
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

                nombre_coord_1: nombre_coord_1,
                horas_coord_1: horas_coord_1,
                tipo_coord_1: tipo_coord_1,
                pago_coord_1: pago_coord_1,
                fecha_ini_coord_1: fecha_ini_coord_1,
                fecha_fin_coord_1: fecha_fin_coord_1,
                hora_ini_coord_1: hora_ini_coord_1,
                hora_fin_coord_1: hora_fin_coord_1,
                dias_coord_1: dias_coord_1,
                observaciones_coord_1: observaciones_coord_1,

                nombre_coord_2: nombre_coord_2,
                horas_coord_2: horas_coord_2,
                tipo_coord_2: tipo_coord_2,
                pago_coord_2: pago_coord_2,
                fecha_ini_coord_2: fecha_ini_coord_2,
                fecha_fin_coord_2: fecha_fin_coord_2,
                hora_ini_coord_2: hora_ini_coord_2,
                hora_fin_coord_2: hora_fin_coord_2,
                dias_coord_2: dias_coord_2,
                observaciones_coord_2: observaciones_coord_2,

                nombre_coord_3: nombre_coord_3,
                horas_coord_3: horas_coord_3,
                tipo_coord_3: tipo_coord_3,
                pago_coord_3: pago_coord_3,
                fecha_ini_coord_3: fecha_ini_coord_3,
                fecha_fin_coord_3: fecha_fin_coord_3,
                hora_ini_coord_3: hora_ini_coord_3,
                hora_fin_coord_3: hora_fin_coord_3,
                dias_coord_3: dias_coord_3,
                observaciones_coord_3: observaciones_coord_3,

                nombre_coord_4: nombre_coord_4,
                horas_coord_4: horas_coord_4,
                tipo_coord_4: tipo_coord_4,
                pago_coord_4: pago_coord_4,
                fecha_ini_coord_4: fecha_ini_coord_4,
                fecha_fin_coord_4: fecha_fin_coord_4,
                hora_ini_coord_4: hora_ini_coord_4,
                hora_fin_coord_4: hora_fin_coord_4,
                dias_coord_4: dias_coord_4,
                observaciones_coord_4: observaciones_coord_4,

                nombre_coord_5: nombre_coord_5,
                horas_coord_5: horas_coord_5,
                tipo_coord_5: tipo_coord_5,
                pago_coord_5: pago_coord_5,
                fecha_ini_coord_5: fecha_ini_coord_5,
                fecha_fin_coord_5: fecha_fin_coord_5,
                hora_ini_coord_5: hora_ini_coord_5,
                hora_fin_coord_5: hora_fin_coord_5,
                dias_coord_5: dias_coord_5,
                observaciones_coord_5: observaciones_coord_5,
                institucion: institucion,
                sede: sede,

                datosModulos: JSON.stringify(datosModulos) // Convertimos el array a JSON
            },
            success: function(data) {  // Respuesta del servidor

                console.log(data); 
                
                let datos = JSON.parse(data);  // Convertimos la respuesta en un objeto


                if (datos.estatus) {
                    Swal.fire({ 
                        title: datos.mensaje,
                        //text: "Por favor captura un usuario diferente para un registro exitoso.",
                        confirmButtonText: 'Aceptar',
                        icon: 'success',
                        confirmButtonColor: '#28a745'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirmas
                            $(location).attr('href','../views/menu_arranque_diplomado.php');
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


    // Función para generar el HTML de un experto
    function generarHTMLExperto(moduloNum, expertoNum) {
        return `
        <div class="row" id="exp_mod_${moduloNum}_${expertoNum}"> 
            <div class="col-md-12 col-sm-12">
                <h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista ${expertoNum}</h5>
            </div>
            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                <div class="form-group">
                    <label>Experto Especialista:</label>
                    <select class="text_lista" id="nombre_especialista_${moduloNum}_${expertoNum}"></select>  
                </div>
            </div>
            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                <div class="form-group">
                    <label>Horas:</label>
                    <input class="form-control" type="number" id="horas_experto_${moduloNum}_${expertoNum}" maxlength="4">
                </div>
            </div>
            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                <div class="form-group">
                    <label>Tipo experto especialista:</label>
                    <select class="text_lista" id="tipo_experto_${moduloNum}_${expertoNum}">
                        <option selected disabled value="">Elige una opción</option>
                        <option value="">Ninguno</option>
                        <option value="Titular">Titular</option>
                        <option value="Ayudante">Ayudante</option>
                    </select> 
                </div>
            </div>
            
            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                <div class="form-group">
                    <label>Se le asigna pago:</label>
                    <select class="text_lista" id="pago_experto_${moduloNum}_${expertoNum}">
                        <option selected disabled value="">Elige una opción</option>
                        <option value="">Ninguno</option>
                        <option value="Sí">Sí</option>
                        <option value="No">No</option>
                    </select> 
                </div>
            </div>
            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                <div class="form-group bottom20">
                    <label>Fecha inicio experto ${expertoNum}:</label>
                    <input class="form-control" type="date" id="fecha_ini_exp_${moduloNum}_${expertoNum}">
                </div>
            </div> 
            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                <div class="form-group bottom20">
                    <label>Fecha fin experto ${expertoNum}:</label>
                    <input class="form-control" type="date" id="fecha_fin_exp_${moduloNum}_${expertoNum}">
                </div>
            </div> 

            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                <div class="form-group bottom20">
                    <label>Hora inicio experto ${expertoNum}:</label>
                    <input class="form-control" type="time" id="hora_ini_exp_${moduloNum}_${expertoNum}">
                </div>
            </div>
            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                <div class="form-group bottom20">
                    <label>Hora fin experto ${expertoNum}:</label>
                    <input class="form-control" type="time" id="hora_fin_exp_${moduloNum}_${expertoNum}">
                </div>
            </div>  
            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                <div class="form-group bottom20">
                    <label>Días a impartir:</label>
                    <input class="form-control" type="text" placeholder="Lunes, Martes, Miércoles,...." id="dias_exp_${moduloNum}_${expertoNum}">
                </div>
            </div>
            
            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                <div class="form-group bottom20 mb-5">
                    <label>Observaciones experto ${expertoNum}:</label>
                    <textarea class="form-control" id="observaciones_exp_${moduloNum}_${expertoNum}"></textarea>
                </div>
            </div>
        </div>`;


    }


    function cargarExpertos(moduloNum, expertoNum) {
        $.ajax({
            url: '../class/arranque/muestra_lista_expertos_especialistas.php', 
            method: 'GET', 
            async: false,
            success: function(data) {
                expertos = JSON.parse(data);
                //alert(expertos);
                let select = $(`#nombre_especialista_${moduloNum}_${expertoNum}`);  
                select.empty();
                select.append(expertos);
                //$.each(data, function(index, experto) {
                    //select.append(`<option value="${experto.id}">${experto.nombre}</option>`);
                //});
            }
        });
    }

    // Evento delegado para manejar cambios en num_expertos
    $(document).on('change', '[id^="num_expertos_"]', function() {
        let id = $(this).attr('id');
        let moduloNum = id.split('_')[2]; // Extrae el número de módulo
        let numExpertos = $(this).val();

        // Contenedor de expertos para este módulo
        let contenedor = $(`#secc_exp_especialista_${moduloNum}`); 
        contenedor.empty(); // Limpiamos expertos anteriores
        
        // Generamos los expertos seleccionados
        for(let i = 1; i <= numExpertos; i++) {
            contenedor.append(generarHTMLExperto(moduloNum, i));
            cargarExpertos(moduloNum, i);
        }
        
        // Mostramos el contenedor si hay expertos
        if(numExpertos > 0) {
            contenedor.removeClass('d-none');
        } else {
            contenedor.addClass('d-none');
        }

    });

    muestraDiplomadosBase();
    muestraDiplomados(); 
    muestraCuotas();
    muestraExpertos()

});