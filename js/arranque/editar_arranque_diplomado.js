$(document).ready(function(){
    const id_arranque = localStorage.getItem("id_arranque"); 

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
        
        $("#nombre_especialista_1_1").html(lista_expertos);
        $("#nombre_especialista_1_2").html(lista_expertos);
        $("#nombre_especialista_2_1").html(lista_expertos);
        $("#nombre_especialista_2_2").html(lista_expertos);
        $("#nombre_especialista_3_1").html(lista_expertos);
        $("#nombre_especialista_3_2").html(lista_expertos);
        $("#nombre_especialista_4_1").html(lista_expertos);
        $("#nombre_especialista_4_2").html(lista_expertos);
        $("#nombre_especialista_5_1").html(lista_expertos);
        $("#nombre_especialista_5_2").html(lista_expertos);
        $("#nombre_especialista_6_1").html(lista_expertos);
        $("#nombre_especialista_6_2").html(lista_expertos);
        $("#nombre_especialista_7_1").html(lista_expertos);
        $("#nombre_especialista_7_2").html(lista_expertos);
        $("#nombre_especialista_8_1").html(lista_expertos);
        $("#nombre_especialista_8_2").html(lista_expertos);
        $("#nombre_especialista_9_1").html(lista_expertos);
        $("#nombre_especialista_9_2").html(lista_expertos);
        $("#nombre_especialista_10_1").html(lista_expertos);
        $("#nombre_especialista_10_2").html(lista_expertos);
        $("#nombre_especialista_11_1").html(lista_expertos);
        $("#nombre_especialista_11_2").html(lista_expertos);
        $("#nombre_especialista_12_1").html(lista_expertos);
        $("#nombre_especialista_12_2").html(lista_expertos);
        $("#nombre_especialista_13_1").html(lista_expertos);
        $("#nombre_especialista_13_2").html(lista_expertos);
        $("#nombre_especialista_14_1").html(lista_expertos);
        $("#nombre_especialista_14_2").html(lista_expertos);
        $("#nombre_especialista_15_1").html(lista_expertos);
        $("#nombre_especialista_15_2").html(lista_expertos);
        $("#nombre_especialista_16_1").html(lista_expertos);
        $("#nombre_especialista_16_2").html(lista_expertos);
        $("#nombre_especialista_17_1").html(lista_expertos);
        $("#nombre_especialista_17_2").html(lista_expertos);
        $("#nombre_especialista_18_1").html(lista_expertos);
        $("#nombre_especialista_18_2").html(lista_expertos);
        $("#nombre_especialista_19_1").html(lista_expertos);
        $("#nombre_especialista_19_2").html(lista_expertos);
        $("#nombre_especialista_20_1").html(lista_expertos);
        $("#nombre_especialista_20_2").html(lista_expertos);
  

    }    //Fin de muestras expertos especialistas

    function muestraSoloCoordinador(valor) {
        // ocultar todas las secciones
        for (let i = 1; i <= 5; i++) {
            $("#section_cordinador_" + i).hide();
        }
        // mostrar la sección seleccionada si es válida (1..5)
        if (valor) {
            const n = parseInt(valor, 10);
            if (!isNaN(n) && n >= 1 && n <= 5) {
                $("#section_cordinador_" + n).show();
            }
        }
    }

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

    // inicializar según el valor actual del select
    muestraSoloCoordinador($("#select_coordinador_academico").val());

    // actualizar cuando cambie el select
    $("#select_coordinador_academico").on("change", function () {
        muestraSoloCoordinador($(this).val());
    });

    //Muestra los datos de grado academico del usuario en formulario
    function muestraInfoArranqueDiplomado(id_arranque){
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST", 
            url: "../class/arranque/muestra_informacion_arranque_diplomado.php",                  
            async: false, 
            data:{
                id_arranque: id_arranque 
            }, 
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                console.log(data);

                
                if(datos.estatus){
                    $("#nombre").val(datos.nombre);
                    $("#clave").val(datos.clave_diplomado);
                    $("#cuota").val(datos.nombre_cuota);
                    $("#temario").val(datos.nombre_diplomado);
                    $("#clave_arranque").val(datos.clave_arranque);               
                    $("#folio").val(datos.folio);
                    $("#modalidad").val(datos.modalidad); 
                    $("#horas").val(datos.duracion_horas);
                    $("#programa").val(datos.programa);

                    $("#cuota_particular").val(datos.porcentaje_cuota_particular);          
                    $("#honorario_experto").val(datos.honorario_experto);
                    $("#cuota_hora").val(datos.cuota_hora);
                    $("#cuota_grupo").val(datos.cuota_grupo);

                    $("#cupo").val(datos.cupo);
                    $("#fecha_inicio").val(datos.fecha_inicio);
                    $("#fecha_fin").val(datos.fecha_fin);
                    $("#hora_inicio").val(datos.hora_inicio);
                    $("#hora_fin").val(datos.hora_fin); 
                    $("#dias_impartir").val(datos.dias_impartir);
                    $("#observaciones").val(datos.observaciones); 

                    //Coordinadores académicos
                    $("#nombre_coord_1").val(datos.fk_usuario_coordinador_1);
                    $("#horas_coord_1").val(datos.horas_coordinador_1);
                    $("#tipo_coord_1").val(datos.tipo_coordinador_1);
                    $("#pago_coord_1").val(datos.pago_coordinador_1);
                    $("#fecha_ini_coord_1").val(datos.fecha_inicio_coordinador_1);
                    $("#fecha_fin_coord_1").val(datos.fecha_fin_coordinador_1);
                    $("#hora_ini_coord_1").val(datos.hora_inicio_coordinador_1);
                    $("#hora_fin_coord_1").val(datos.hora_fin_coordinador_1);
                    $("#dias_coord_1").val(datos.dias_impartir_coordinador_1);
                    $("#observaciones_coord_1").val(datos.observaciones_coordinador_1);

                    $("#nombre_coord_2").val(datos.fk_usuario_coordinador_2);
                    $("#horas_coord_2").val(datos.horas_coordinador_2);
                    $("#tipo_coord_2").val(datos.tipo_coordinador_2);
                    $("#pago_coord_2").val(datos.pago_coordinador_2);
                    $("#fecha_ini_coord_2").val(datos.fecha_inicio_coordinador_2);
                    $("#fecha_fin_coord_2").val(datos.fecha_fin_coordinador_2);
                    $("#hora_ini_coord_2").val(datos.hora_inicio_coordinador_2);
                    $("#hora_fin_coord_2").val(datos.hora_fin_coordinador_2);
                    $("#dias_coord_2").val(datos.dias_impartir_coordinador_2);
                    $("#observaciones_coord_2").val(datos.observaciones_coordinador_2);

                    $("#nombre_coord_3").val(datos.fk_usuario_coordinador_3);
                    $("#horas_coord_3").val(datos.horas_coordinador_3);
                    $("#tipo_coord_3").val(datos.tipo_coordinador_3);
                    $("#pago_coord_3").val(datos.pago_coordinador_3);
                    $("#fecha_ini_coord_3").val(datos.fecha_inicio_coordinador_3);
                    $("#fecha_fin_coord_3").val(datos.fecha_fin_coordinador_3);
                    $("#hora_ini_coord_3").val(datos.hora_inicio_coordinador_3);
                    $("#hora_fin_coord_3").val(datos.hora_fin_coordinador_3);
                    $("#dias_coord_3").val(datos.dias_impartir_coordinador_3);
                    $("#observaciones_coord_3").val(datos.observaciones_coordinador_3);

                    $("#nombre_coord_4").val(datos.fk_usuario_coordinador_4);
                    $("#horas_coord_4").val(datos.horas_coordinador_4);
                    $("#tipo_coord_4").val(datos.tipo_coordinador_4);
                    $("#pago_coord_4").val(datos.pago_coordinador_4);
                    $("#fecha_ini_coord_4").val(datos.fecha_inicio_coordinador_4);
                    $("#fecha_fin_coord_4").val(datos.fecha_fin_coordinador_4);
                    $("#hora_ini_coord_4").val(datos.hora_inicio_coordinador_4);
                    $("#hora_fin_coord_4").val(datos.hora_fin_coordinador_4);
                    $("#dias_coord_4").val(datos.dias_impartir_coordinador_4);
                    $("#observaciones_coord_4").val(datos.observaciones_coordinador_4);

                    $("#nombre_coord_5").val(datos.fk_usuario_coordinador_5);
                    $("#horas_coord_5").val(datos.horas_coordinador_5);
                    $("#tipo_coord_5").val(datos.tipo_coordinador_5);
                    $("#pago_coord_5").val(datos.pago_coordinador_5);
                    $("#fecha_ini_coord_5").val(datos.fecha_inicio_coordinador_5);
                    $("#fecha_fin_coord_5").val(datos.fecha_fin_coordinador_5);
                    $("#hora_ini_coord_5").val(datos.hora_inicio_coordinador_5);
                    $("#hora_fin_coord_5").val(datos.hora_fin_coordinador_5);
                    $("#dias_coord_5").val(datos.dias_impartir_coordinador_5);
                    $("#observaciones_coord_5").val(datos.observaciones_coordinador_5);

                    setTimeout(() => {
                        $("#institucionSelect").val(datos.institucion_id == null ? 0 : datos.institucion_id);
                        $("#institucionSelect").val(datos.institucion_id == null ? "0" : String(datos.institucion_id));
                    }, 100);

                    if(datos.programa != "Institución"){
                        console.log("No es institución");
                        //hiden institucion select
                        $("#institucionDiv").addClass("d-none");
                    }else{
                        console.log("Es institución");
                        //show institucion select
                        $("#institucionDiv").removeClass("d-none");
                    }

                    muestraSoloCoordinador("1");
                    // Coordinadores académicos: asignar valores y actualizar los labels #select_coord_1..5
                    for (let k = 1; k <= 5; k++) {
                        const fk = datos["fk_usuario_coordinador_" + k];
                        // establecer el valor del select
                        $("#nombre_coord_" + k).val(fk);
                        // obtener el texto de la opción seleccionada (si existe)
                        let texto = $("#nombre_coord_" + k + " option:selected").text();
                        //let texto = $("#nombre_coord_" + k + " option:selected").text();
                        if (texto && texto.trim().toLowerCase() !== "seleccione un experto") {
                            $("#select_coord_" + k).text(k + " - " + texto.trim());
                        } else {
                            $("#select_coord_" + k).text(k + " - (no asignado)");
                        }
                    }

                    for(i=1; i<=20; i++){
                        muestraInfoModulos(i, datos);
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

    function muestraInfoModulos(i, datos) {
        const $section = $("#secc_tema_" + i);
        if (datos["nombre_modulo_" + i] == null || datos["nombre_modulo_" + i] == "") {
            $section.hide(); // Oculta la sección si el nombre del módulo es nulo o vacío
            $section.next("hr[style*='border-top: 2px solid #004179']").remove();

            // Ocultar el accordion-item padre (si existe)
            const $accordionItem = $section.closest(".accordion-item");
            if ($accordionItem.length) {
            $accordionItem.hide();
            } else {
            // fallback: ocultar contenedores comunes si la estructura es distinta
            $section.closest(".card, .panel, .accordion").hide();
            }

            return;
        }

        $("#nom_modulo_" + i).val(datos["nombre_modulo_" + i]);
        $("#duracion_modulo_" + i).val(datos["horas_modulo_" + i]);
        $("#folio_mod_" + i).val(datos["folio_modulo_" + i]);
        $("#cupo_mod_" + i).val(datos["cupo_modulo_" + i]);
        $("#fecha_inicio_mod_" + i).val(datos["fecha_inicio_modulo_" + i]);
        $("#fecha_fin_mod_" + i).val(datos["fecha_fin_modulo_" + i]);
        $("#observaciones_mod_" + i).val(datos["observaciones_modulo_" + i]);

        for(j=1; j<=2; j++){
            $("#nombre_especialista_"+i+"_"+j).val(datos["fk_experto_"+j+"_modulo_"+i]);
            $("#horas_experto_"+i+"_"+j).val(datos["horas_experto_"+j+"_modulo_"+i]);
            $("#tipo_experto_"+i+"_"+j).val(datos["tipo_experto_"+j+"_modulo_"+i]);
            $("#pago_experto_"+i+"_"+j).val(datos["pago_experto_"+j+"_modulo_"+i]); 
            $("#fecha_ini_exp_"+i+"_"+j).val(datos["fecha_inicio_experto_"+j+"_modulo_"+i]);
            $("#fecha_fin_exp_"+i+"_"+j).val(datos["fecha_fin_experto_"+j+"_modulo_"+i]);
            $("#hora_ini_exp_"+i+"_"+j).val(datos["hora_inicio_experto_"+j+"_modulo_"+i]);
            $("#hora_fin_exp_"+i+"_"+j).val(datos["hora_fin_experto_"+j+"_modulo_"+i]);
            $("#dias_exp_"+i+"_"+j).val(datos["dias_experto_"+j+"_modulo_"+i]);
            $("#observaciones_exp_"+i+"_"+j).val(datos["observaciones_experto_"+j+"_modulo_"+i]);

        }
    }

    function validarDatos(cupo, fecha_inicio, fecha_fin, hora_inicio, hora_fin, dias_impartir, observaciones){
        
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
                                
        return false;
    }   //FIN validar Datos
 

    //Boton "Actualizar" 
    $("#btn_actualizar").on("click", function(){
        /*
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
        */
        let cupo = $("#cupo").val();
        let fecha_inicio = $("#fecha_inicio").val();
        let fecha_fin = $("#fecha_fin").val();
        let hora_inicio = $("#hora_inicio").val();
        let hora_fin = $("#hora_fin").val();
        let dias_impartir = $("#dias_impartir").val();
        let observaciones = $("#observaciones").val(); 
        let institucion = $("#institucionSelect option:selected").val();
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

        //OJOJOJOJOJOJOJ Aquí van los datos recopilados de los modulos

        //Modulo 1
        let cupo_mod_1 = $("#cupo_mod_1").val();
        let fecha_inicio_mod_1 = $("#fecha_inicio_mod_1").val();
        let fecha_fin_mod_1 = $("#fecha_fin_mod_1").val();
        let observaciones_mod_1 = $("#observaciones_mod_1").val();

        let nombre_especialista_1_1 = $("#nombre_especialista_1_1 option:selected").val();
        let horas_experto_1_1 = $("#horas_experto_1_1").val();
        let tipo_experto_1_1 = $("#tipo_experto_1_1 option:selected").val();
        let pago_experto_1_1 = $("#pago_experto_1_1 option:selected").val();
        let fecha_ini_exp_1_1 = $("#fecha_ini_exp_1_1").val();
        let fecha_fin_exp_1_1 = $("#fecha_fin_exp_1_1").val();
        let hora_ini_exp_1_1 = $("#hora_ini_exp_1_1").val();
        let hora_fin_exp_1_1 = $("#hora_fin_exp_1_1").val();
        let dias_exp_1_1 = $("#dias_exp_1_1").val();
        let observaciones_exp_1_1 = $("#observaciones_exp_1_1").val(); 

        let nombre_especialista_1_2 = $("#nombre_especialista_1_2 option:selected").val();
        let horas_experto_1_2 = $("#horas_experto_1_2").val();
        let tipo_experto_1_2 = $("#tipo_experto_1_2 option:selected").val();
        let pago_experto_1_2 = $("#pago_experto_1_2 option:selected").val();
        let fecha_ini_exp_1_2 = $("#fecha_ini_exp_1_2").val();
        let fecha_fin_exp_1_2 = $("#fecha_fin_exp_1_2").val();
        let hora_ini_exp_1_2 = $("#hora_ini_exp_1_2").val();
        let hora_fin_exp_1_2 = $("#hora_fin_exp_1_2").val();
        let dias_exp_1_2 = $("#dias_exp_1_2").val();
        let observaciones_exp_1_2 = $("#observaciones_exp_1_2").val(); 

        //Modulo 2
        let cupo_mod_2 = $("#cupo_mod_2").val();
        let fecha_inicio_mod_2 = $("#fecha_inicio_mod_2").val();
        let fecha_fin_mod_2 = $("#fecha_fin_mod_2").val();
        let observaciones_mod_2 = $("#observaciones_mod_2").val();

        let nombre_especialista_2_1 = $("#nombre_especialista_2_1 option:selected").val();
        let horas_experto_2_1 = $("#horas_experto_2_1").val();
        let tipo_experto_2_1 = $("#tipo_experto_2_1 option:selected").val();
        let pago_experto_2_1 = $("#pago_experto_2_1 option:selected").val();
        let fecha_ini_exp_2_1 = $("#fecha_ini_exp_2_1").val();
        let fecha_fin_exp_2_1 = $("#fecha_fin_exp_2_1").val();
        let hora_ini_exp_2_1 = $("#hora_ini_exp_2_1").val();
        let hora_fin_exp_2_1 = $("#hora_fin_exp_2_1").val();
        let dias_exp_2_1 = $("#dias_exp_2_1").val();
        let observaciones_exp_2_1 = $("#observaciones_exp_2_1").val(); 

        let nombre_especialista_2_2 = $("#nombre_especialista_2_2 option:selected").val();
        let horas_experto_2_2 = $("#horas_experto_2_2").val();
        let tipo_experto_2_2 = $("#tipo_experto_2_2 option:selected").val();
        let pago_experto_2_2 = $("#pago_experto_2_2 option:selected").val();
        let fecha_ini_exp_2_2 = $("#fecha_ini_exp_2_2").val();
        let fecha_fin_exp_2_2 = $("#fecha_fin_exp_2_2").val();
        let hora_ini_exp_2_2 = $("#hora_ini_exp_2_2").val();
        let hora_fin_exp_2_2 = $("#hora_fin_exp_2_2").val();
        let dias_exp_2_2 = $("#dias_exp_2_2").val();
        let observaciones_exp_2_2 = $("#observaciones_exp_2_2").val();

        //Modulo 3
        let cupo_mod_3 = $("#cupo_mod_3").val();
        let fecha_inicio_mod_3 = $("#fecha_inicio_mod_3").val();
        let fecha_fin_mod_3 = $("#fecha_fin_mod_3").val();
        let observaciones_mod_3 = $("#observaciones_mod_3").val();

        let nombre_especialista_3_1 = $("#nombre_especialista_3_1 option:selected").val();
        let horas_experto_3_1 = $("#horas_experto_3_1").val();
        let tipo_experto_3_1 = $("#tipo_experto_3_1 option:selected").val();
        let pago_experto_3_1 = $("#pago_experto_3_1 option:selected").val();
        let fecha_ini_exp_3_1 = $("#fecha_ini_exp_3_1").val();
        let fecha_fin_exp_3_1 = $("#fecha_fin_exp_3_1").val();
        let hora_ini_exp_3_1 = $("#hora_ini_exp_3_1").val();
        let hora_fin_exp_3_1 = $("#hora_fin_exp_3_1").val();
        let dias_exp_3_1 = $("#dias_exp_3_1").val();
        let observaciones_exp_3_1 = $("#observaciones_exp_3_1").val(); 

        let nombre_especialista_3_2 = $("#nombre_especialista_3_2 option:selected").val();
        let horas_experto_3_2 = $("#horas_experto_3_2").val();
        let tipo_experto_3_2 = $("#tipo_experto_3_2 option:selected").val();
        let pago_experto_3_2 = $("#pago_experto_3_2 option:selected").val();
        let fecha_ini_exp_3_2 = $("#fecha_ini_exp_3_2").val();
        let fecha_fin_exp_3_2 = $("#fecha_fin_exp_3_2").val();
        let hora_ini_exp_3_2 = $("#hora_ini_exp_3_2").val();
        let hora_fin_exp_3_2 = $("#hora_fin_exp_3_2").val();
        let dias_exp_3_2 = $("#dias_exp_3_2").val();
        let observaciones_exp_3_2 = $("#observaciones_exp_3_2").val();

        //Modulo 4
        let cupo_mod_4 = $("#cupo_mod_4").val();
        let fecha_inicio_mod_4 = $("#fecha_inicio_mod_4").val();
        let fecha_fin_mod_4 = $("#fecha_fin_mod_4").val();
        let observaciones_mod_4 = $("#observaciones_mod_4").val();

        let nombre_especialista_4_1 = $("#nombre_especialista_4_1 option:selected").val();
        let horas_experto_4_1 = $("#horas_experto_4_1").val();
        let tipo_experto_4_1 = $("#tipo_experto_4_1 option:selected").val();
        let pago_experto_4_1 = $("#pago_experto_4_1 option:selected").val();
        let fecha_ini_exp_4_1 = $("#fecha_ini_exp_4_1").val();
        let fecha_fin_exp_4_1 = $("#fecha_fin_exp_4_1").val();
        let hora_ini_exp_4_1 = $("#hora_ini_exp_4_1").val();
        let hora_fin_exp_4_1 = $("#hora_fin_exp_4_1").val();
        let dias_exp_4_1 = $("#dias_exp_4_1").val();
        let observaciones_exp_4_1 = $("#observaciones_exp_4_1").val(); 

        let nombre_especialista_4_2 = $("#nombre_especialista_4_2 option:selected").val();
        let horas_experto_4_2 = $("#horas_experto_4_2").val();
        let tipo_experto_4_2 = $("#tipo_experto_4_2 option:selected").val();
        let pago_experto_4_2 = $("#pago_experto_4_2 option:selected").val();
        let fecha_ini_exp_4_2 = $("#fecha_ini_exp_4_2").val();
        let fecha_fin_exp_4_2 = $("#fecha_fin_exp_4_2").val();
        let hora_ini_exp_4_2 = $("#hora_ini_exp_4_2").val();
        let hora_fin_exp_4_2 = $("#hora_fin_exp_4_2").val();
        let dias_exp_4_2 = $("#dias_exp_4_2").val();
        let observaciones_exp_4_2 = $("#observaciones_exp_4_2").val();

        //Modulo 5
        let cupo_mod_5 = $("#cupo_mod_5").val();
        let fecha_inicio_mod_5 = $("#fecha_inicio_mod_5").val();
        let fecha_fin_mod_5 = $("#fecha_fin_mod_5").val();
        let observaciones_mod_5 = $("#observaciones_mod_5").val();

        let nombre_especialista_5_1 = $("#nombre_especialista_5_1 option:selected").val();
        let horas_experto_5_1 = $("#horas_experto_5_1").val();
        let tipo_experto_5_1 = $("#tipo_experto_5_1 option:selected").val();
        let pago_experto_5_1 = $("#pago_experto_5_1 option:selected").val();
        let fecha_ini_exp_5_1 = $("#fecha_ini_exp_5_1").val();
        let fecha_fin_exp_5_1 = $("#fecha_fin_exp_5_1").val();
        let hora_ini_exp_5_1 = $("#hora_ini_exp_5_1").val();
        let hora_fin_exp_5_1 = $("#hora_fin_exp_5_1").val();
        let dias_exp_5_1 = $("#dias_exp_5_1").val();
        let observaciones_exp_5_1 = $("#observaciones_exp_5_1").val(); 

        let nombre_especialista_5_2 = $("#nombre_especialista_5_2 option:selected").val();
        let horas_experto_5_2 = $("#horas_experto_5_2").val();
        let tipo_experto_5_2 = $("#tipo_experto_5_2 option:selected").val();
        let pago_experto_5_2 = $("#pago_experto_5_2 option:selected").val();
        let fecha_ini_exp_5_2 = $("#fecha_ini_exp_5_2").val();
        let fecha_fin_exp_5_2 = $("#fecha_fin_exp_5_2").val();
        let hora_ini_exp_5_2 = $("#hora_ini_exp_5_2").val();
        let hora_fin_exp_5_2 = $("#hora_fin_exp_5_2").val();
        let dias_exp_5_2 = $("#dias_exp_5_2").val();
        let observaciones_exp_5_2 = $("#observaciones_exp_5_2").val();

        //Modulo 6
        let cupo_mod_6 = $("#cupo_mod_6").val();
        let fecha_inicio_mod_6 = $("#fecha_inicio_mod_6").val();
        let fecha_fin_mod_6 = $("#fecha_fin_mod_6").val();
        let observaciones_mod_6 = $("#observaciones_mod_6").val();

        let nombre_especialista_6_1 = $("#nombre_especialista_6_1 option:selected").val();
        let horas_experto_6_1 = $("#horas_experto_6_1").val();
        let tipo_experto_6_1 = $("#tipo_experto_6_1 option:selected").val();
        let pago_experto_6_1 = $("#pago_experto_6_1 option:selected").val();
        let fecha_ini_exp_6_1 = $("#fecha_ini_exp_6_1").val();
        let fecha_fin_exp_6_1 = $("#fecha_fin_exp_6_1").val();
        let hora_ini_exp_6_1 = $("#hora_ini_exp_6_1").val();
        let hora_fin_exp_6_1 = $("#hora_fin_exp_6_1").val();
        let dias_exp_6_1 = $("#dias_exp_6_1").val();
        let observaciones_exp_6_1 = $("#observaciones_exp_6_1").val(); 

        let nombre_especialista_6_2 = $("#nombre_especialista_6_2 option:selected").val();
        let horas_experto_6_2 = $("#horas_experto_6_2").val();
        let tipo_experto_6_2 = $("#tipo_experto_6_2 option:selected").val();
        let pago_experto_6_2 = $("#pago_experto_6_2 option:selected").val();
        let fecha_ini_exp_6_2 = $("#fecha_ini_exp_6_2").val();
        let fecha_fin_exp_6_2 = $("#fecha_fin_exp_6_2").val();
        let hora_ini_exp_6_2 = $("#hora_ini_exp_6_2").val();
        let hora_fin_exp_6_2 = $("#hora_fin_exp_6_2").val();
        let dias_exp_6_2 = $("#dias_exp_6_2").val();
        let observaciones_exp_6_2 = $("#observaciones_exp_6_2").val();

        //Modulo 7
        let cupo_mod_7 = $("#cupo_mod_7").val();
        let fecha_inicio_mod_7 = $("#fecha_inicio_mod_7").val();
        let fecha_fin_mod_7 = $("#fecha_fin_mod_7").val();
        let observaciones_mod_7 = $("#observaciones_mod_7").val();

        let nombre_especialista_7_1 = $("#nombre_especialista_7_1 option:selected").val();
        let horas_experto_7_1 = $("#horas_experto_7_1").val();
        let tipo_experto_7_1 = $("#tipo_experto_7_1 option:selected").val();
        let pago_experto_7_1 = $("#pago_experto_7_1 option:selected").val();
        let fecha_ini_exp_7_1 = $("#fecha_ini_exp_7_1").val();
        let fecha_fin_exp_7_1 = $("#fecha_fin_exp_7_1").val();
        let hora_ini_exp_7_1 = $("#hora_ini_exp_7_1").val();
        let hora_fin_exp_7_1 = $("#hora_fin_exp_7_1").val();
        let dias_exp_7_1 = $("#dias_exp_7_1").val();
        let observaciones_exp_7_1 = $("#observaciones_exp_7_1").val(); 

        let nombre_especialista_7_2 = $("#nombre_especialista_7_2 option:selected").val();
        let horas_experto_7_2 = $("#horas_experto_7_2").val();
        let tipo_experto_7_2 = $("#tipo_experto_7_2 option:selected").val();
        let pago_experto_7_2 = $("#pago_experto_7_2 option:selected").val();
        let fecha_ini_exp_7_2 = $("#fecha_ini_exp_7_2").val();
        let fecha_fin_exp_7_2 = $("#fecha_fin_exp_7_2").val();
        let hora_ini_exp_7_2 = $("#hora_ini_exp_7_2").val();
        let hora_fin_exp_7_2 = $("#hora_fin_exp_7_2").val();
        let dias_exp_7_2 = $("#dias_exp_7_2").val();
        let observaciones_exp_7_2 = $("#observaciones_exp_7_2").val();

        //Modulo 8
        let cupo_mod_8 = $("#cupo_mod_8").val();
        let fecha_inicio_mod_8 = $("#fecha_inicio_mod_8").val();
        let fecha_fin_mod_8 = $("#fecha_fin_mod_8").val();
        let observaciones_mod_8 = $("#observaciones_mod_8").val();

        let nombre_especialista_8_1 = $("#nombre_especialista_8_1 option:selected").val();
        let horas_experto_8_1 = $("#horas_experto_8_1").val();
        let tipo_experto_8_1 = $("#tipo_experto_8_1 option:selected").val();
        let pago_experto_8_1 = $("#pago_experto_8_1 option:selected").val();
        let fecha_ini_exp_8_1 = $("#fecha_ini_exp_8_1").val();
        let fecha_fin_exp_8_1 = $("#fecha_fin_exp_8_1").val();
        let hora_ini_exp_8_1 = $("#hora_ini_exp_8_1").val();
        let hora_fin_exp_8_1 = $("#hora_fin_exp_8_1").val();
        let dias_exp_8_1 = $("#dias_exp_8_1").val();
        let observaciones_exp_8_1 = $("#observaciones_exp_8_1").val(); 

        let nombre_especialista_8_2 = $("#nombre_especialista_8_2 option:selected").val();
        let horas_experto_8_2 = $("#horas_experto_8_2").val();
        let tipo_experto_8_2 = $("#tipo_experto_8_2 option:selected").val();
        let pago_experto_8_2 = $("#pago_experto_8_2 option:selected").val();
        let fecha_ini_exp_8_2 = $("#fecha_ini_exp_8_2").val();
        let fecha_fin_exp_8_2 = $("#fecha_fin_exp_8_2").val();
        let hora_ini_exp_8_2 = $("#hora_ini_exp_8_2").val();
        let hora_fin_exp_8_2 = $("#hora_fin_exp_8_2").val();
        let dias_exp_8_2 = $("#dias_exp_8_2").val();
        let observaciones_exp_8_2 = $("#observaciones_exp_8_2").val();

        //Modulo 9
        let cupo_mod_9 = $("#cupo_mod_9").val();
        let fecha_inicio_mod_9 = $("#fecha_inicio_mod_9").val();
        let fecha_fin_mod_9 = $("#fecha_fin_mod_9").val();
        let observaciones_mod_9 = $("#observaciones_mod_9").val();
        
        let nombre_especialista_9_1 = $("#nombre_especialista_9_1 option:selected").val();
        let horas_experto_9_1 = $("#horas_experto_9_1").val();
        let tipo_experto_9_1 = $("#tipo_experto_9_1 option:selected").val();
        let pago_experto_9_1 = $("#pago_experto_9_1 option:selected").val();
        let fecha_ini_exp_9_1 = $("#fecha_ini_exp_9_1").val();
        let fecha_fin_exp_9_1 = $("#fecha_fin_exp_9_1").val();
        let hora_ini_exp_9_1 = $("#hora_ini_exp_9_1").val();
        let hora_fin_exp_9_1 = $("#hora_fin_exp_9_1").val();
        let dias_exp_9_1 = $("#dias_exp_9_1").val();
        let observaciones_exp_9_1 = $("#observaciones_exp_9_1").val(); 

        let nombre_especialista_9_2 = $("#nombre_especialista_9_2 option:selected").val();
        let horas_experto_9_2 = $("#horas_experto_9_2").val();
        let tipo_experto_9_2 = $("#tipo_experto_9_2 option:selected").val();
        let pago_experto_9_2 = $("#pago_experto_9_2 option:selected").val();
        let fecha_ini_exp_9_2 = $("#fecha_ini_exp_9_2").val();
        let fecha_fin_exp_9_2 = $("#fecha_fin_exp_9_2").val();
        let hora_ini_exp_9_2 = $("#hora_ini_exp_9_2").val();
        let hora_fin_exp_9_2 = $("#hora_fin_exp_9_2").val();
        let dias_exp_9_2 = $("#dias_exp_9_2").val();
        let observaciones_exp_9_2 = $("#observaciones_exp_9_2").val();

        //Modulo 10
        let cupo_mod_10 = $("#cupo_mod_10").val();
        let fecha_inicio_mod_10 = $("#fecha_inicio_mod_10").val();
        let fecha_fin_mod_10 = $("#fecha_fin_mod_10").val();
        let observaciones_mod_10 = $("#observaciones_mod_10").val();

        let nombre_especialista_10_1 = $("#nombre_especialista_10_1 option:selected").val();
        let horas_experto_10_1 = $("#horas_experto_10_1").val();
        let tipo_experto_10_1 = $("#tipo_experto_10_1 option:selected").val();
        let pago_experto_10_1 = $("#pago_experto_10_1 option:selected").val();
        let fecha_ini_exp_10_1 = $("#fecha_ini_exp_10_1").val();
        let fecha_fin_exp_10_1 = $("#fecha_fin_exp_10_1").val();
        let hora_ini_exp_10_1 = $("#hora_ini_exp_10_1").val();
        let hora_fin_exp_10_1 = $("#hora_fin_exp_10_1").val();
        let dias_exp_10_1 = $("#dias_exp_10_1").val();
        let observaciones_exp_10_1 = $("#observaciones_exp_10_1").val(); 

        let nombre_especialista_10_2 = $("#nombre_especialista_10_2 option:selected").val();
        let horas_experto_10_2 = $("#horas_experto_10_2").val();
        let tipo_experto_10_2 = $("#tipo_experto_10_2 option:selected").val();
        let pago_experto_10_2 = $("#pago_experto_10_2 option:selected").val();
        let fecha_ini_exp_10_2 = $("#fecha_ini_exp_10_2").val();
        let fecha_fin_exp_10_2 = $("#fecha_fin_exp_10_2").val();
        let hora_ini_exp_10_2 = $("#hora_ini_exp_10_2").val();
        let hora_fin_exp_10_2 = $("#hora_fin_exp_10_2").val();
        let dias_exp_10_2 = $("#dias_exp_10_2").val();
        let observaciones_exp_10_2 = $("#observaciones_exp_10_2").val();

        //Modulo 11
        let cupo_mod_11 = $("#cupo_mod_11").val();
        let fecha_inicio_mod_11 = $("#fecha_inicio_mod_11").val();
        let fecha_fin_mod_11 = $("#fecha_fin_mod_11").val();
        let observaciones_mod_11 = $("#observaciones_mod_11").val();

        let nombre_especialista_11_1 = $("#nombre_especialista_11_1 option:selected").val();
        let horas_experto_11_1 = $("#horas_experto_11_1").val();
        let tipo_experto_11_1 = $("#tipo_experto_11_1 option:selected").val();
        let pago_experto_11_1 = $("#pago_experto_11_1 option:selected").val();
        let fecha_ini_exp_11_1 = $("#fecha_ini_exp_11_1").val();
        let fecha_fin_exp_11_1 = $("#fecha_fin_exp_11_1").val();
        let hora_ini_exp_11_1 = $("#hora_ini_exp_11_1").val();
        let hora_fin_exp_11_1 = $("#hora_fin_exp_11_1").val();
        let dias_exp_11_1 = $("#dias_exp_11_1").val();
        let observaciones_exp_11_1 = $("#observaciones_exp_11_1").val(); 

        let nombre_especialista_11_2 = $("#nombre_especialista_11_2 option:selected").val();
        let horas_experto_11_2 = $("#horas_experto_11_2").val();
        let tipo_experto_11_2 = $("#tipo_experto_11_2 option:selected").val();
        let pago_experto_11_2 = $("#pago_experto_11_2 option:selected").val();
        let fecha_ini_exp_11_2 = $("#fecha_ini_exp_11_2").val();
        let fecha_fin_exp_11_2 = $("#fecha_fin_exp_11_2").val();
        let hora_ini_exp_11_2 = $("#hora_ini_exp_11_2").val();
        let hora_fin_exp_11_2 = $("#hora_fin_exp_11_2").val();
        let dias_exp_11_2 = $("#dias_exp_11_2").val();
        let observaciones_exp_11_2 = $("#observaciones_exp_11_2").val();

        //Modulo 12
        let cupo_mod_12 = $("#cupo_mod_12").val();
        let fecha_inicio_mod_12 = $("#fecha_inicio_mod_12").val();
        let fecha_fin_mod_12 = $("#fecha_fin_mod_12").val();
        let observaciones_mod_12 = $("#observaciones_mod_12").val();
        
        let nombre_especialista_12_1 = $("#nombre_especialista_12_1 option:selected").val();
        let horas_experto_12_1 = $("#horas_experto_12_1").val();
        let tipo_experto_12_1 = $("#tipo_experto_12_1 option:selected").val();
        let pago_experto_12_1 = $("#pago_experto_12_1 option:selected").val();
        let fecha_ini_exp_12_1 = $("#fecha_ini_exp_12_1").val();
        let fecha_fin_exp_12_1 = $("#fecha_fin_exp_12_1").val();
        let hora_ini_exp_12_1 = $("#hora_ini_exp_12_1").val();
        let hora_fin_exp_12_1 = $("#hora_fin_exp_12_1").val();
        let dias_exp_12_1 = $("#dias_exp_12_1").val();
        let observaciones_exp_12_1 = $("#observaciones_exp_12_1").val(); 

        let nombre_especialista_12_2 = $("#nombre_especialista_12_2 option:selected").val();
        let horas_experto_12_2 = $("#horas_experto_12_2").val();
        let tipo_experto_12_2 = $("#tipo_experto_12_2 option:selected").val();
        let pago_experto_12_2 = $("#pago_experto_12_2 option:selected").val();
        let fecha_ini_exp_12_2 = $("#fecha_ini_exp_12_2").val();
        let fecha_fin_exp_12_2 = $("#fecha_fin_exp_12_2").val();
        let hora_ini_exp_12_2 = $("#hora_ini_exp_12_2").val();
        let hora_fin_exp_12_2 = $("#hora_fin_exp_12_2").val();
        let dias_exp_12_2 = $("#dias_exp_12_2").val();
        let observaciones_exp_12_2 = $("#observaciones_exp_12_2").val();

        //Modulo 13
        let cupo_mod_13 = $("#cupo_mod_13").val();
        let fecha_inicio_mod_13 = $("#fecha_inicio_mod_13").val();
        let fecha_fin_mod_13 = $("#fecha_fin_mod_13").val();
        let observaciones_mod_13 = $("#observaciones_mod_13").val();
        
        let nombre_especialista_13_1 = $("#nombre_especialista_13_1 option:selected").val();
        let horas_experto_13_1 = $("#horas_experto_13_1").val();
        let tipo_experto_13_1 = $("#tipo_experto_13_1 option:selected").val();
        let pago_experto_13_1 = $("#pago_experto_13_1 option:selected").val();
        let fecha_ini_exp_13_1 = $("#fecha_ini_exp_13_1").val();
        let fecha_fin_exp_13_1 = $("#fecha_fin_exp_13_1").val();
        let hora_ini_exp_13_1 = $("#hora_ini_exp_13_1").val();
        let hora_fin_exp_13_1 = $("#hora_fin_exp_13_1").val();
        let dias_exp_13_1 = $("#dias_exp_13_1").val();
        let observaciones_exp_13_1 = $("#observaciones_exp_13_1").val(); 

        let nombre_especialista_13_2 = $("#nombre_especialista_13_2 option:selected").val();
        let horas_experto_13_2 = $("#horas_experto_13_2").val();
        let tipo_experto_13_2 = $("#tipo_experto_13_2 option:selected").val();
        let pago_experto_13_2 = $("#pago_experto_13_2 option:selected").val();
        let fecha_ini_exp_13_2 = $("#fecha_ini_exp_13_2").val();
        let fecha_fin_exp_13_2 = $("#fecha_fin_exp_13_2").val();
        let hora_ini_exp_13_2 = $("#hora_ini_exp_13_2").val();
        let hora_fin_exp_13_2 = $("#hora_fin_exp_13_2").val();
        let dias_exp_13_2 = $("#dias_exp_13_2").val();
        let observaciones_exp_13_2 = $("#observaciones_exp_13_2").val();

        //Modulo 14
        let cupo_mod_14 = $("#cupo_mod_14").val();
        let fecha_inicio_mod_14 = $("#fecha_inicio_mod_14").val();
        let fecha_fin_mod_14 = $("#fecha_fin_mod_14").val();
        let observaciones_mod_14 = $("#observaciones_mod_14").val();
        
        let nombre_especialista_14_1 = $("#nombre_especialista_14_1 option:selected").val();
        let horas_experto_14_1 = $("#horas_experto_14_1").val();
        let tipo_experto_14_1 = $("#tipo_experto_14_1 option:selected").val();
        let pago_experto_14_1 = $("#pago_experto_14_1 option:selected").val();
        let fecha_ini_exp_14_1 = $("#fecha_ini_exp_14_1").val();
        let fecha_fin_exp_14_1 = $("#fecha_fin_exp_14_1").val();
        let hora_ini_exp_14_1 = $("#hora_ini_exp_14_1").val();
        let hora_fin_exp_14_1 = $("#hora_fin_exp_14_1").val();
        let dias_exp_14_1 = $("#dias_exp_14_1").val();
        let observaciones_exp_14_1 = $("#observaciones_exp_14_1").val(); 

        let nombre_especialista_14_2 = $("#nombre_especialista_14_2 option:selected").val();
        let horas_experto_14_2 = $("#horas_experto_14_2").val();
        let tipo_experto_14_2 = $("#tipo_experto_14_2 option:selected").val();
        let pago_experto_14_2 = $("#pago_experto_14_2 option:selected").val();
        let fecha_ini_exp_14_2 = $("#fecha_ini_exp_14_2").val();
        let fecha_fin_exp_14_2 = $("#fecha_fin_exp_14_2").val();
        let hora_ini_exp_14_2 = $("#hora_ini_exp_14_2").val();
        let hora_fin_exp_14_2 = $("#hora_fin_exp_14_2").val();
        let dias_exp_14_2 = $("#dias_exp_14_2").val();
        let observaciones_exp_14_2 = $("#observaciones_exp_14_2").val();

        //Modulo 15
        let cupo_mod_15 = $("#cupo_mod_15").val();
        let fecha_inicio_mod_15 = $("#fecha_inicio_mod_15").val();
        let fecha_fin_mod_15 = $("#fecha_fin_mod_15").val();
        let observaciones_mod_15 = $("#observaciones_mod_15").val();
        
        let nombre_especialista_15_1 = $("#nombre_especialista_15_1 option:selected").val();
        let horas_experto_15_1 = $("#horas_experto_15_1").val();
        let tipo_experto_15_1 = $("#tipo_experto_15_1 option:selected").val();
        let pago_experto_15_1 = $("#pago_experto_15_1 option:selected").val();
        let fecha_ini_exp_15_1 = $("#fecha_ini_exp_15_1").val();
        let fecha_fin_exp_15_1 = $("#fecha_fin_exp_15_1").val();
        let hora_ini_exp_15_1 = $("#hora_ini_exp_15_1").val();
        let hora_fin_exp_15_1 = $("#hora_fin_exp_15_1").val();
        let dias_exp_15_1 = $("#dias_exp_15_1").val();
        let observaciones_exp_15_1 = $("#observaciones_exp_15_1").val(); 

        let nombre_especialista_15_2 = $("#nombre_especialista_15_2 option:selected").val();
        let horas_experto_15_2 = $("#horas_experto_15_2").val();
        let tipo_experto_15_2 = $("#tipo_experto_15_2 option:selected").val();
        let pago_experto_15_2 = $("#pago_experto_15_2 option:selected").val();
        let fecha_ini_exp_15_2 = $("#fecha_ini_exp_15_2").val();
        let fecha_fin_exp_15_2 = $("#fecha_fin_exp_15_2").val();
        let hora_ini_exp_15_2 = $("#hora_ini_exp_15_2").val();
        let hora_fin_exp_15_2 = $("#hora_fin_exp_15_2").val();
        let dias_exp_15_2 = $("#dias_exp_15_2").val();
        let observaciones_exp_15_2 = $("#observaciones_exp_15_2").val();

        //Modulo 16
        let cupo_mod_16 = $("#cupo_mod_16").val();
        let fecha_inicio_mod_16 = $("#fecha_inicio_mod_16").val();
        let fecha_fin_mod_16 = $("#fecha_fin_mod_16").val();
        let observaciones_mod_16 = $("#observaciones_mod_16").val();
        
        let nombre_especialista_16_1 = $("#nombre_especialista_16_1 option:selected").val();
        let horas_experto_16_1 = $("#horas_experto_16_1").val();
        let tipo_experto_16_1 = $("#tipo_experto_16_1 option:selected").val();
        let pago_experto_16_1 = $("#pago_experto_16_1 option:selected").val();
        let fecha_ini_exp_16_1 = $("#fecha_ini_exp_16_1").val();
        let fecha_fin_exp_16_1 = $("#fecha_fin_exp_16_1").val();
        let hora_ini_exp_16_1 = $("#hora_ini_exp_16_1").val();
        let hora_fin_exp_16_1 = $("#hora_fin_exp_16_1").val();
        let dias_exp_16_1 = $("#dias_exp_16_1").val();
        let observaciones_exp_16_1 = $("#observaciones_exp_16_1").val(); 

        let nombre_especialista_16_2 = $("#nombre_especialista_16_2 option:selected").val();
        let horas_experto_16_2 = $("#horas_experto_16_2").val();
        let tipo_experto_16_2 = $("#tipo_experto_16_2 option:selected").val();
        let pago_experto_16_2 = $("#pago_experto_16_2 option:selected").val();
        let fecha_ini_exp_16_2 = $("#fecha_ini_exp_16_2").val();
        let fecha_fin_exp_16_2 = $("#fecha_fin_exp_16_2").val();
        let hora_ini_exp_16_2 = $("#hora_ini_exp_16_2").val();
        let hora_fin_exp_16_2 = $("#hora_fin_exp_16_2").val();
        let dias_exp_16_2 = $("#dias_exp_16_2").val();
        let observaciones_exp_16_2 = $("#observaciones_exp_16_2").val();

        //Modulo 17
        let cupo_mod_17 = $("#cupo_mod_17").val();
        let fecha_inicio_mod_17 = $("#fecha_inicio_mod_17").val();
        let fecha_fin_mod_17 = $("#fecha_fin_mod_17").val();
        let observaciones_mod_17 = $("#observaciones_mod_17").val();
        
        let nombre_especialista_17_1 = $("#nombre_especialista_17_1 option:selected").val();
        let horas_experto_17_1 = $("#horas_experto_17_1").val();
        let tipo_experto_17_1 = $("#tipo_experto_17_1 option:selected").val();
        let pago_experto_17_1 = $("#pago_experto_17_1 option:selected").val();
        let fecha_ini_exp_17_1 = $("#fecha_ini_exp_17_1").val();
        let fecha_fin_exp_17_1 = $("#fecha_fin_exp_17_1").val();
        let hora_ini_exp_17_1 = $("#hora_ini_exp_17_1").val();
        let hora_fin_exp_17_1 = $("#hora_fin_exp_17_1").val();
        let dias_exp_17_1 = $("#dias_exp_17_1").val();
        let observaciones_exp_17_1 = $("#observaciones_exp_17_1").val(); 

        let nombre_especialista_17_2 = $("#nombre_especialista_17_2 option:selected").val();
        let horas_experto_17_2 = $("#horas_experto_17_2").val();
        let tipo_experto_17_2 = $("#tipo_experto_17_2 option:selected").val();
        let pago_experto_17_2 = $("#pago_experto_17_2 option:selected").val();
        let fecha_ini_exp_17_2 = $("#fecha_ini_exp_17_2").val();
        let fecha_fin_exp_17_2 = $("#fecha_fin_exp_17_2").val();
        let hora_ini_exp_17_2 = $("#hora_ini_exp_17_2").val();
        let hora_fin_exp_17_2 = $("#hora_fin_exp_17_2").val();
        let dias_exp_17_2 = $("#dias_exp_17_2").val();
        let observaciones_exp_17_2 = $("#observaciones_exp_17_2").val();

        //Modulo 18
        let cupo_mod_18 = $("#cupo_mod_18").val();
        let fecha_inicio_mod_18 = $("#fecha_inicio_mod_18").val();
        let fecha_fin_mod_18 = $("#fecha_fin_mod_18").val();
        let observaciones_mod_18 = $("#observaciones_mod_18").val();

        let nombre_especialista_18_1 = $("#nombre_especialista_18_1 option:selected").val();
        let horas_experto_18_1 = $("#horas_experto_18_1").val();
        let tipo_experto_18_1 = $("#tipo_experto_18_1 option:selected").val();
        let pago_experto_18_1 = $("#pago_experto_18_1 option:selected").val();
        let fecha_ini_exp_18_1 = $("#fecha_ini_exp_18_1").val();
        let fecha_fin_exp_18_1 = $("#fecha_fin_exp_18_1").val();
        let hora_ini_exp_18_1 = $("#hora_ini_exp_18_1").val();
        let hora_fin_exp_18_1 = $("#hora_fin_exp_18_1").val();
        let dias_exp_18_1 = $("#dias_exp_18_1").val();
        let observaciones_exp_18_1 = $("#observaciones_exp_18_1").val(); 

        let nombre_especialista_18_2 = $("#nombre_especialista_18_2 option:selected").val();
        let horas_experto_18_2 = $("#horas_experto_18_2").val();
        let tipo_experto_18_2 = $("#tipo_experto_18_2 option:selected").val();
        let pago_experto_18_2 = $("#pago_experto_18_2 option:selected").val();
        let fecha_ini_exp_18_2 = $("#fecha_ini_exp_18_2").val();
        let fecha_fin_exp_18_2 = $("#fecha_fin_exp_18_2").val();
        let hora_ini_exp_18_2 = $("#hora_ini_exp_18_2").val();
        let hora_fin_exp_18_2 = $("#hora_fin_exp_18_2").val();
        let dias_exp_18_2 = $("#dias_exp_18_2").val();
        let observaciones_exp_18_2 = $("#observaciones_exp_18_2").val();

        //Modulo 19
        let cupo_mod_19 = $("#cupo_mod_19").val();
        let fecha_inicio_mod_19 = $("#fecha_inicio_mod_19").val();
        let fecha_fin_mod_19 = $("#fecha_fin_mod_19").val();
        let observaciones_mod_19 = $("#observaciones_mod_19").val();

        let nombre_especialista_19_1 = $("#nombre_especialista_19_1 option:selected").val();
        let horas_experto_19_1 = $("#horas_experto_19_1").val();
        let tipo_experto_19_1 = $("#tipo_experto_19_1 option:selected").val();
        let pago_experto_19_1 = $("#pago_experto_19_1 option:selected").val();
        let fecha_ini_exp_19_1 = $("#fecha_ini_exp_19_1").val();
        let fecha_fin_exp_19_1 = $("#fecha_fin_exp_19_1").val();
        let hora_ini_exp_19_1 = $("#hora_ini_exp_19_1").val();
        let hora_fin_exp_19_1 = $("#hora_fin_exp_19_1").val();
        let dias_exp_19_1 = $("#dias_exp_19_1").val();
        let observaciones_exp_19_1 = $("#observaciones_exp_19_1").val(); 

        let nombre_especialista_19_2 = $("#nombre_especialista_19_2 option:selected").val();
        let horas_experto_19_2 = $("#horas_experto_19_2").val();
        let tipo_experto_19_2 = $("#tipo_experto_19_2 option:selected").val();
        let pago_experto_19_2 = $("#pago_experto_19_2 option:selected").val();
        let fecha_ini_exp_19_2 = $("#fecha_ini_exp_19_2").val();
        let fecha_fin_exp_19_2 = $("#fecha_fin_exp_19_2").val();
        let hora_ini_exp_19_2 = $("#hora_ini_exp_19_2").val();
        let hora_fin_exp_19_2 = $("#hora_fin_exp_19_2").val();
        let dias_exp_19_2 = $("#dias_exp_19_2").val();
        let observaciones_exp_19_2 = $("#observaciones_exp_19_2").val();

        //Modulo 20
        let cupo_mod_20 = $("#cupo_mod_20").val();
        let fecha_inicio_mod_20 = $("#fecha_inicio_mod_20").val();
        let fecha_fin_mod_20 = $("#fecha_fin_mod_20").val();
        let observaciones_mod_20 = $("#observaciones_mod_20").val();

        let nombre_especialista_20_1 = $("#nombre_especialista_20_1 option:selected").val();
        let horas_experto_20_1 = $("#horas_experto_20_1").val();
        let tipo_experto_20_1 = $("#tipo_experto_20_1 option:selected").val();
        let pago_experto_20_1 = $("#pago_experto_20_1 option:selected").val();
        let fecha_ini_exp_20_1 = $("#fecha_ini_exp_20_1").val();
        let fecha_fin_exp_20_1 = $("#fecha_fin_exp_20_1").val();
        let hora_ini_exp_20_1 = $("#hora_ini_exp_20_1").val();
        let hora_fin_exp_20_1 = $("#hora_fin_exp_20_1").val();
        let dias_exp_20_1 = $("#dias_exp_20_1").val();
        let observaciones_exp_20_1 = $("#observaciones_exp_20_1").val(); 

        let nombre_especialista_20_2 = $("#nombre_especialista_20_2 option:selected").val();
        let horas_experto_20_2 = $("#horas_experto_20_2").val();
        let tipo_experto_20_2 = $("#tipo_experto_20_2 option:selected").val();
        let pago_experto_20_2 = $("#pago_experto_20_2 option:selected").val();
        let fecha_ini_exp_20_2 = $("#fecha_ini_exp_20_2").val();
        let fecha_fin_exp_20_2 = $("#fecha_fin_exp_20_2").val();
        let hora_ini_exp_20_2 = $("#hora_ini_exp_20_2").val();
        let hora_fin_exp_20_2 = $("#hora_fin_exp_20_2").val();
        let dias_exp_20_2 = $("#dias_exp_20_2").val();
        let observaciones_exp_20_2 = $("#observaciones_exp_20_2").val();


        if(validarDatos(cupo, fecha_inicio, fecha_fin, hora_inicio, hora_fin, dias_impartir, observaciones)){   
        
            actualizarArranqueDiplomadoInicial(cupo, fecha_inicio, fecha_fin, hora_inicio, hora_fin, dias_impartir, observaciones,
                                          nombre_coord_1, horas_coord_1, tipo_coord_1, pago_coord_1, fecha_ini_coord_1, fecha_fin_coord_1, hora_ini_coord_1, hora_fin_coord_1, dias_coord_1, observaciones_coord_1,
                                          nombre_coord_2, horas_coord_2, tipo_coord_2, pago_coord_2, fecha_ini_coord_2, fecha_fin_coord_2, hora_ini_coord_2, hora_fin_coord_2, dias_coord_2, observaciones_coord_2,
                                          nombre_coord_3, horas_coord_3, tipo_coord_3, pago_coord_3, fecha_ini_coord_3, fecha_fin_coord_3, hora_ini_coord_3, hora_fin_coord_3, dias_coord_3, observaciones_coord_3,
                                          nombre_coord_4, horas_coord_4, tipo_coord_4, pago_coord_4, fecha_ini_coord_4, fecha_fin_coord_4, hora_ini_coord_4, hora_fin_coord_4, dias_coord_4, observaciones_coord_4,
                                          nombre_coord_5, horas_coord_5, tipo_coord_5, pago_coord_5, fecha_ini_coord_5, fecha_fin_coord_5, hora_ini_coord_5, hora_fin_coord_5, dias_coord_5, observaciones_coord_5,
                                            cupo_mod_1, fecha_inicio_mod_1, fecha_fin_mod_1, observaciones_mod_1, 
                                            nombre_especialista_1_1, horas_experto_1_1, tipo_experto_1_1, pago_experto_1_1, fecha_ini_exp_1_1, fecha_fin_exp_1_1, hora_ini_exp_1_1, hora_fin_exp_1_1, dias_exp_1_1, observaciones_exp_1_1, 
                                            nombre_especialista_1_2, horas_experto_1_2, tipo_experto_1_2, pago_experto_1_2, fecha_ini_exp_1_2, fecha_fin_exp_1_2, hora_ini_exp_1_2, hora_fin_exp_1_2, dias_exp_1_2, observaciones_exp_1_2,
                                            cupo_mod_2, fecha_inicio_mod_2, fecha_fin_mod_2, observaciones_mod_2,
                                            nombre_especialista_2_1, horas_experto_2_1, tipo_experto_2_1, pago_experto_2_1, fecha_ini_exp_2_1, fecha_fin_exp_2_1, hora_ini_exp_2_1, hora_fin_exp_2_1, dias_exp_2_1, observaciones_exp_2_1,
                                            nombre_especialista_2_2, horas_experto_2_2, tipo_experto_2_2, pago_experto_2_2, fecha_ini_exp_2_2, fecha_fin_exp_2_2, hora_ini_exp_2_2, hora_fin_exp_2_2, dias_exp_2_2, observaciones_exp_2_2,
                                            cupo_mod_3, fecha_inicio_mod_3, fecha_fin_mod_3, observaciones_mod_3,
                                            nombre_especialista_3_1, horas_experto_3_1, tipo_experto_3_1, pago_experto_3_1, fecha_ini_exp_3_1, fecha_fin_exp_3_1, hora_ini_exp_3_1, hora_fin_exp_3_1, dias_exp_3_1, observaciones_exp_3_1,
                                            nombre_especialista_3_2, horas_experto_3_2, tipo_experto_3_2, pago_experto_3_2, fecha_ini_exp_3_2, fecha_fin_exp_3_2, hora_ini_exp_3_2, hora_fin_exp_3_2, dias_exp_3_2, observaciones_exp_3_2,
                                            cupo_mod_4, fecha_inicio_mod_4, fecha_fin_mod_4, observaciones_mod_4,
                                            nombre_especialista_4_1, horas_experto_4_1, tipo_experto_4_1, pago_experto_4_1, fecha_ini_exp_4_1, fecha_fin_exp_4_1, hora_ini_exp_4_1, hora_fin_exp_4_1, dias_exp_4_1, observaciones_exp_4_1,
                                            nombre_especialista_4_2, horas_experto_4_2, tipo_experto_4_2, pago_experto_4_2, fecha_ini_exp_4_2, fecha_fin_exp_4_2, hora_ini_exp_4_2, hora_fin_exp_4_2, dias_exp_4_2, observaciones_exp_4_2,
                                            cupo_mod_5, fecha_inicio_mod_5, fecha_fin_mod_5, observaciones_mod_5,
                                            nombre_especialista_5_1, horas_experto_5_1, tipo_experto_5_1, pago_experto_5_1, fecha_ini_exp_5_1, fecha_fin_exp_5_1, hora_ini_exp_5_1, hora_fin_exp_5_1, dias_exp_5_1, observaciones_exp_5_1,
                                            nombre_especialista_5_2, horas_experto_5_2, tipo_experto_5_2, pago_experto_5_2, fecha_ini_exp_5_2, fecha_fin_exp_5_2, hora_ini_exp_5_2, hora_fin_exp_5_2, dias_exp_5_2, observaciones_exp_5_2,
                                            cupo_mod_6, fecha_inicio_mod_6, fecha_fin_mod_6, observaciones_mod_6,
                                            nombre_especialista_6_1, horas_experto_6_1, tipo_experto_6_1, pago_experto_6_1, fecha_ini_exp_6_1, fecha_fin_exp_6_1, hora_ini_exp_6_1, hora_fin_exp_6_1, dias_exp_6_1, observaciones_exp_6_1,
                                            nombre_especialista_6_2, horas_experto_6_2, tipo_experto_6_2, pago_experto_6_2, fecha_ini_exp_6_2, fecha_fin_exp_6_2, hora_ini_exp_6_2, hora_fin_exp_6_2, dias_exp_6_2, observaciones_exp_6_2,
                                            cupo_mod_7, fecha_inicio_mod_7, fecha_fin_mod_7, observaciones_mod_7,
                                            nombre_especialista_7_1, horas_experto_7_1, tipo_experto_7_1, pago_experto_7_1, fecha_ini_exp_7_1, fecha_fin_exp_7_1, hora_ini_exp_7_1, hora_fin_exp_7_1, dias_exp_7_1, observaciones_exp_7_1,
                                            nombre_especialista_7_2, horas_experto_7_2, tipo_experto_7_2, pago_experto_7_2, fecha_ini_exp_7_2, fecha_fin_exp_7_2, hora_ini_exp_7_2, hora_fin_exp_7_2, dias_exp_7_2, observaciones_exp_7_2,
                                            cupo_mod_8, fecha_inicio_mod_8, fecha_fin_mod_8, observaciones_mod_8,
                                            nombre_especialista_8_1, horas_experto_8_1, tipo_experto_8_1, pago_experto_8_1, fecha_ini_exp_8_1, fecha_fin_exp_8_1, hora_ini_exp_8_1, hora_fin_exp_8_1, dias_exp_8_1, observaciones_exp_8_1,
                                            nombre_especialista_8_2, horas_experto_8_2, tipo_experto_8_2, pago_experto_8_2, fecha_ini_exp_8_2, fecha_fin_exp_8_2, hora_ini_exp_8_2, hora_fin_exp_8_2, dias_exp_8_2, observaciones_exp_8_2,
                                            cupo_mod_9, fecha_inicio_mod_9, fecha_fin_mod_9, observaciones_mod_9,
                                            nombre_especialista_9_1, horas_experto_9_1, tipo_experto_9_1, pago_experto_9_1, fecha_ini_exp_9_1, fecha_fin_exp_9_1, hora_ini_exp_9_1, hora_fin_exp_9_1, dias_exp_9_1, observaciones_exp_9_1,
                                            nombre_especialista_9_2, horas_experto_9_2, tipo_experto_9_2, pago_experto_9_2, fecha_ini_exp_9_2, fecha_fin_exp_9_2, hora_ini_exp_9_2, hora_fin_exp_9_2, dias_exp_9_2, observaciones_exp_9_2,
                                            cupo_mod_10, fecha_inicio_mod_10, fecha_fin_mod_10, observaciones_mod_10,
                                            nombre_especialista_10_1, horas_experto_10_1, tipo_experto_10_1, pago_experto_10_1, fecha_ini_exp_10_1, fecha_fin_exp_10_1, hora_ini_exp_10_1, hora_fin_exp_10_1, dias_exp_10_1, observaciones_exp_10_1,
                                            nombre_especialista_10_2, horas_experto_10_2, tipo_experto_10_2, pago_experto_10_2, fecha_ini_exp_10_2, fecha_fin_exp_10_2, hora_ini_exp_10_2, hora_fin_exp_10_2, dias_exp_10_2, observaciones_exp_10_2,
                                            cupo_mod_11, fecha_inicio_mod_11, fecha_fin_mod_11, observaciones_mod_11,
                                            nombre_especialista_11_1, horas_experto_11_1, tipo_experto_11_1, pago_experto_11_1, fecha_ini_exp_11_1, fecha_fin_exp_11_1, hora_ini_exp_11_1, hora_fin_exp_11_1, dias_exp_11_1, observaciones_exp_11_1,
                                            nombre_especialista_11_2, horas_experto_11_2, tipo_experto_11_2, pago_experto_11_2, fecha_ini_exp_11_2, fecha_fin_exp_11_2, hora_ini_exp_11_2, hora_fin_exp_11_2, dias_exp_11_2, observaciones_exp_11_2,
                                            cupo_mod_12, fecha_inicio_mod_12, fecha_fin_mod_12, observaciones_mod_12,
                                            nombre_especialista_12_1, horas_experto_12_1, tipo_experto_12_1, pago_experto_12_1, fecha_ini_exp_12_1, fecha_fin_exp_12_1, hora_ini_exp_12_1, hora_fin_exp_12_1, dias_exp_12_1, observaciones_exp_12_1,
                                            nombre_especialista_12_2, horas_experto_12_2, tipo_experto_12_2, pago_experto_12_2, fecha_ini_exp_12_2, fecha_fin_exp_12_2, hora_ini_exp_12_2, hora_fin_exp_12_2, dias_exp_12_2, observaciones_exp_12_2,
                                            cupo_mod_13, fecha_inicio_mod_13, fecha_fin_mod_13, observaciones_mod_13,
                                            nombre_especialista_13_1, horas_experto_13_1, tipo_experto_13_1, pago_experto_13_1, fecha_ini_exp_13_1, fecha_fin_exp_13_1, hora_ini_exp_13_1, hora_fin_exp_13_1, dias_exp_13_1, observaciones_exp_13_1,
                                            nombre_especialista_13_2, horas_experto_13_2, tipo_experto_13_2, pago_experto_13_2, fecha_ini_exp_13_2, fecha_fin_exp_13_2, hora_ini_exp_13_2, hora_fin_exp_13_2, dias_exp_13_2, observaciones_exp_13_2,
                                            cupo_mod_14, fecha_inicio_mod_14, fecha_fin_mod_14, observaciones_mod_14,
                                            nombre_especialista_14_1, horas_experto_14_1, tipo_experto_14_1, pago_experto_14_1, fecha_ini_exp_14_1, fecha_fin_exp_14_1, hora_ini_exp_14_1, hora_fin_exp_14_1, dias_exp_14_1, observaciones_exp_14_1,
                                            nombre_especialista_14_2, horas_experto_14_2, tipo_experto_14_2, pago_experto_14_2, fecha_ini_exp_14_2, fecha_fin_exp_14_2, hora_ini_exp_14_2, hora_fin_exp_14_2, dias_exp_14_2, observaciones_exp_14_2,
                                            cupo_mod_15, fecha_inicio_mod_15, fecha_fin_mod_15, observaciones_mod_15,
                                            nombre_especialista_15_1, horas_experto_15_1, tipo_experto_15_1, pago_experto_15_1, fecha_ini_exp_15_1, fecha_fin_exp_15_1, hora_ini_exp_15_1, hora_fin_exp_15_1, dias_exp_15_1, observaciones_exp_15_1,
                                            nombre_especialista_15_2, horas_experto_15_2, tipo_experto_15_2, pago_experto_15_2, fecha_ini_exp_15_2, fecha_fin_exp_15_2, hora_ini_exp_15_2, hora_fin_exp_15_2, dias_exp_15_2, observaciones_exp_15_2,
                                            cupo_mod_16, fecha_inicio_mod_16, fecha_fin_mod_16, observaciones_mod_16,
                                            nombre_especialista_16_1, horas_experto_16_1, tipo_experto_16_1, pago_experto_16_1, fecha_ini_exp_16_1, fecha_fin_exp_16_1, hora_ini_exp_16_1, hora_fin_exp_16_1, dias_exp_16_1, observaciones_exp_16_1,
                                            nombre_especialista_16_2, horas_experto_16_2, tipo_experto_16_2, pago_experto_16_2, fecha_ini_exp_16_2, fecha_fin_exp_16_2, hora_ini_exp_16_2, hora_fin_exp_16_2, dias_exp_16_2, observaciones_exp_16_2,
                                            cupo_mod_17, fecha_inicio_mod_17, fecha_fin_mod_17, observaciones_mod_17,
                                            nombre_especialista_17_1, horas_experto_17_1, tipo_experto_17_1, pago_experto_17_1, fecha_ini_exp_17_1, fecha_fin_exp_17_1, hora_ini_exp_17_1, hora_fin_exp_17_1, dias_exp_17_1, observaciones_exp_17_1,
                                            nombre_especialista_17_2, horas_experto_17_2, tipo_experto_17_2, pago_experto_17_2, fecha_ini_exp_17_2, fecha_fin_exp_17_2, hora_ini_exp_17_2, hora_fin_exp_17_2, dias_exp_17_2, observaciones_exp_17_2,
                                            cupo_mod_18, fecha_inicio_mod_18, fecha_fin_mod_18, observaciones_mod_18,
                                            nombre_especialista_18_1, horas_experto_18_1, tipo_experto_18_1, pago_experto_18_1, fecha_ini_exp_18_1, fecha_fin_exp_18_1, hora_ini_exp_18_1, hora_fin_exp_18_1, dias_exp_18_1, observaciones_exp_18_1,
                                            nombre_especialista_18_2, horas_experto_18_2, tipo_experto_18_2, pago_experto_18_2, fecha_ini_exp_18_2, fecha_fin_exp_18_2, hora_ini_exp_18_2, hora_fin_exp_18_2, dias_exp_18_2, observaciones_exp_18_2,
                                            cupo_mod_19, fecha_inicio_mod_19, fecha_fin_mod_19, observaciones_mod_19,
                                            nombre_especialista_19_1, horas_experto_19_1, tipo_experto_19_1, pago_experto_19_1, fecha_ini_exp_19_1, fecha_fin_exp_19_1, hora_ini_exp_19_1, hora_fin_exp_19_1, dias_exp_19_1, observaciones_exp_19_1,
                                            nombre_especialista_19_2, horas_experto_19_2, tipo_experto_19_2, pago_experto_19_2, fecha_ini_exp_19_2, fecha_fin_exp_19_2, hora_ini_exp_19_2, hora_fin_exp_19_2, dias_exp_19_2, observaciones_exp_19_2,
                                            cupo_mod_20, fecha_inicio_mod_20, fecha_fin_mod_20, observaciones_mod_20,
                                            nombre_especialista_20_1, horas_experto_20_1, tipo_experto_20_1, pago_experto_20_1, fecha_ini_exp_20_1, fecha_fin_exp_20_1, hora_ini_exp_20_1, hora_fin_exp_20_1, dias_exp_20_1, observaciones_exp_20_1,
                                            nombre_especialista_20_2, horas_experto_20_2, tipo_experto_20_2, pago_experto_20_2, fecha_ini_exp_20_2, fecha_fin_exp_20_2, hora_ini_exp_20_2, hora_fin_exp_20_2, dias_exp_20_2, observaciones_exp_20_2,
                                            id_arranque, institucion);
    
        }
    });   //FIN Boton Actualizar

   function actualizarArranqueDiplomadoInicial(cupo, fecha_inicio, fecha_fin, hora_inicio, hora_fin, dias_impartir, observaciones,
                                          nombre_coord_1, horas_coord_1, tipo_coord_1, pago_coord_1, fecha_ini_coord_1, fecha_fin_coord_1, hora_ini_coord_1, hora_fin_coord_1, dias_coord_1, observaciones_coord_1,
                                          nombre_coord_2, horas_coord_2, tipo_coord_2, pago_coord_2, fecha_ini_coord_2, fecha_fin_coord_2, hora_ini_coord_2, hora_fin_coord_2, dias_coord_2, observaciones_coord_2,
                                          nombre_coord_3, horas_coord_3, tipo_coord_3, pago_coord_3, fecha_ini_coord_3, fecha_fin_coord_3, hora_ini_coord_3, hora_fin_coord_3, dias_coord_3, observaciones_coord_3,
                                          nombre_coord_4, horas_coord_4, tipo_coord_4, pago_coord_4, fecha_ini_coord_4, fecha_fin_coord_4, hora_ini_coord_4, hora_fin_coord_4, dias_coord_4, observaciones_coord_4,
                                          nombre_coord_5, horas_coord_5, tipo_coord_5, pago_coord_5, fecha_ini_coord_5, fecha_fin_coord_5, hora_ini_coord_5, hora_fin_coord_5, dias_coord_5, observaciones_coord_5,
                                            cupo_mod_1, fecha_inicio_mod_1, fecha_fin_mod_1, observaciones_mod_1, 
                                            nombre_especialista_1_1, horas_experto_1_1, tipo_experto_1_1, pago_experto_1_1, fecha_ini_exp_1_1, fecha_fin_exp_1_1, hora_ini_exp_1_1, hora_fin_exp_1_1, dias_exp_1_1, observaciones_exp_1_1, 
                                            nombre_especialista_1_2, horas_experto_1_2, tipo_experto_1_2, pago_experto_1_2, fecha_ini_exp_1_2, fecha_fin_exp_1_2, hora_ini_exp_1_2, hora_fin_exp_1_2, dias_exp_1_2, observaciones_exp_1_2,
                                            cupo_mod_2, fecha_inicio_mod_2, fecha_fin_mod_2, observaciones_mod_2,
                                            nombre_especialista_2_1, horas_experto_2_1, tipo_experto_2_1, pago_experto_2_1, fecha_ini_exp_2_1, fecha_fin_exp_2_1, hora_ini_exp_2_1, hora_fin_exp_2_1, dias_exp_2_1, observaciones_exp_2_1,
                                            nombre_especialista_2_2, horas_experto_2_2, tipo_experto_2_2, pago_experto_2_2, fecha_ini_exp_2_2, fecha_fin_exp_2_2, hora_ini_exp_2_2, hora_fin_exp_2_2, dias_exp_2_2, observaciones_exp_2_2,
                                            cupo_mod_3, fecha_inicio_mod_3, fecha_fin_mod_3, observaciones_mod_3,
                                            nombre_especialista_3_1, horas_experto_3_1, tipo_experto_3_1, pago_experto_3_1, fecha_ini_exp_3_1, fecha_fin_exp_3_1, hora_ini_exp_3_1, hora_fin_exp_3_1, dias_exp_3_1, observaciones_exp_3_1,
                                            nombre_especialista_3_2, horas_experto_3_2, tipo_experto_3_2, pago_experto_3_2, fecha_ini_exp_3_2, fecha_fin_exp_3_2, hora_ini_exp_3_2, hora_fin_exp_3_2, dias_exp_3_2, observaciones_exp_3_2,
                                            cupo_mod_4, fecha_inicio_mod_4, fecha_fin_mod_4, observaciones_mod_4,
                                            nombre_especialista_4_1, horas_experto_4_1, tipo_experto_4_1, pago_experto_4_1, fecha_ini_exp_4_1, fecha_fin_exp_4_1, hora_ini_exp_4_1, hora_fin_exp_4_1, dias_exp_4_1, observaciones_exp_4_1,
                                            nombre_especialista_4_2, horas_experto_4_2, tipo_experto_4_2, pago_experto_4_2, fecha_ini_exp_4_2, fecha_fin_exp_4_2, hora_ini_exp_4_2, hora_fin_exp_4_2, dias_exp_4_2, observaciones_exp_4_2,
                                            cupo_mod_5, fecha_inicio_mod_5, fecha_fin_mod_5, observaciones_mod_5,
                                            nombre_especialista_5_1, horas_experto_5_1, tipo_experto_5_1, pago_experto_5_1, fecha_ini_exp_5_1, fecha_fin_exp_5_1, hora_ini_exp_5_1, hora_fin_exp_5_1, dias_exp_5_1, observaciones_exp_5_1,
                                            nombre_especialista_5_2, horas_experto_5_2, tipo_experto_5_2, pago_experto_5_2, fecha_ini_exp_5_2, fecha_fin_exp_5_2, hora_ini_exp_5_2, hora_fin_exp_5_2, dias_exp_5_2, observaciones_exp_5_2,
                                            cupo_mod_6, fecha_inicio_mod_6, fecha_fin_mod_6, observaciones_mod_6,
                                            nombre_especialista_6_1, horas_experto_6_1, tipo_experto_6_1, pago_experto_6_1, fecha_ini_exp_6_1, fecha_fin_exp_6_1, hora_ini_exp_6_1, hora_fin_exp_6_1, dias_exp_6_1, observaciones_exp_6_1,
                                            nombre_especialista_6_2, horas_experto_6_2, tipo_experto_6_2, pago_experto_6_2, fecha_ini_exp_6_2, fecha_fin_exp_6_2, hora_ini_exp_6_2, hora_fin_exp_6_2, dias_exp_6_2, observaciones_exp_6_2,
                                            cupo_mod_7, fecha_inicio_mod_7, fecha_fin_mod_7, observaciones_mod_7,
                                            nombre_especialista_7_1, horas_experto_7_1, tipo_experto_7_1, pago_experto_7_1, fecha_ini_exp_7_1, fecha_fin_exp_7_1, hora_ini_exp_7_1, hora_fin_exp_7_1, dias_exp_7_1, observaciones_exp_7_1,
                                            nombre_especialista_7_2, horas_experto_7_2, tipo_experto_7_2, pago_experto_7_2, fecha_ini_exp_7_2, fecha_fin_exp_7_2, hora_ini_exp_7_2, hora_fin_exp_7_2, dias_exp_7_2, observaciones_exp_7_2,
                                            cupo_mod_8, fecha_inicio_mod_8, fecha_fin_mod_8, observaciones_mod_8,
                                            nombre_especialista_8_1, horas_experto_8_1, tipo_experto_8_1, pago_experto_8_1, fecha_ini_exp_8_1, fecha_fin_exp_8_1, hora_ini_exp_8_1, hora_fin_exp_8_1, dias_exp_8_1, observaciones_exp_8_1,
                                            nombre_especialista_8_2, horas_experto_8_2, tipo_experto_8_2, pago_experto_8_2, fecha_ini_exp_8_2, fecha_fin_exp_8_2, hora_ini_exp_8_2, hora_fin_exp_8_2, dias_exp_8_2, observaciones_exp_8_2,
                                            cupo_mod_9, fecha_inicio_mod_9, fecha_fin_mod_9, observaciones_mod_9,
                                            nombre_especialista_9_1, horas_experto_9_1, tipo_experto_9_1, pago_experto_9_1, fecha_ini_exp_9_1, fecha_fin_exp_9_1, hora_ini_exp_9_1, hora_fin_exp_9_1, dias_exp_9_1, observaciones_exp_9_1,
                                            nombre_especialista_9_2, horas_experto_9_2, tipo_experto_9_2, pago_experto_9_2, fecha_ini_exp_9_2, fecha_fin_exp_9_2, hora_ini_exp_9_2, hora_fin_exp_9_2, dias_exp_9_2, observaciones_exp_9_2,
                                            cupo_mod_10, fecha_inicio_mod_10, fecha_fin_mod_10, observaciones_mod_10,
                                            nombre_especialista_10_1, horas_experto_10_1, tipo_experto_10_1, pago_experto_10_1, fecha_ini_exp_10_1, fecha_fin_exp_10_1, hora_ini_exp_10_1, hora_fin_exp_10_1, dias_exp_10_1, observaciones_exp_10_1,
                                            nombre_especialista_10_2, horas_experto_10_2, tipo_experto_10_2, pago_experto_10_2, fecha_ini_exp_10_2, fecha_fin_exp_10_2, hora_ini_exp_10_2, hora_fin_exp_10_2, dias_exp_10_2, observaciones_exp_10_2,
                                            cupo_mod_11, fecha_inicio_mod_11, fecha_fin_mod_11, observaciones_mod_11,
                                            nombre_especialista_11_1, horas_experto_11_1, tipo_experto_11_1, pago_experto_11_1, fecha_ini_exp_11_1, fecha_fin_exp_11_1, hora_ini_exp_11_1, hora_fin_exp_11_1, dias_exp_11_1, observaciones_exp_11_1,
                                            nombre_especialista_11_2, horas_experto_11_2, tipo_experto_11_2, pago_experto_11_2, fecha_ini_exp_11_2, fecha_fin_exp_11_2, hora_ini_exp_11_2, hora_fin_exp_11_2, dias_exp_11_2, observaciones_exp_11_2,
                                            cupo_mod_12, fecha_inicio_mod_12, fecha_fin_mod_12, observaciones_mod_12,
                                            nombre_especialista_12_1, horas_experto_12_1, tipo_experto_12_1, pago_experto_12_1, fecha_ini_exp_12_1, fecha_fin_exp_12_1, hora_ini_exp_12_1, hora_fin_exp_12_1, dias_exp_12_1, observaciones_exp_12_1,
                                            nombre_especialista_12_2, horas_experto_12_2, tipo_experto_12_2, pago_experto_12_2, fecha_ini_exp_12_2, fecha_fin_exp_12_2, hora_ini_exp_12_2, hora_fin_exp_12_2, dias_exp_12_2, observaciones_exp_12_2,
                                            cupo_mod_13, fecha_inicio_mod_13, fecha_fin_mod_13, observaciones_mod_13,
                                            nombre_especialista_13_1, horas_experto_13_1, tipo_experto_13_1, pago_experto_13_1, fecha_ini_exp_13_1, fecha_fin_exp_13_1, hora_ini_exp_13_1, hora_fin_exp_13_1, dias_exp_13_1, observaciones_exp_13_1,
                                            nombre_especialista_13_2, horas_experto_13_2, tipo_experto_13_2, pago_experto_13_2, fecha_ini_exp_13_2, fecha_fin_exp_13_2, hora_ini_exp_13_2, hora_fin_exp_13_2, dias_exp_13_2, observaciones_exp_13_2,
                                            cupo_mod_14, fecha_inicio_mod_14, fecha_fin_mod_14, observaciones_mod_14,
                                            nombre_especialista_14_1, horas_experto_14_1, tipo_experto_14_1, pago_experto_14_1, fecha_ini_exp_14_1, fecha_fin_exp_14_1, hora_ini_exp_14_1, hora_fin_exp_14_1, dias_exp_14_1, observaciones_exp_14_1,
                                            nombre_especialista_14_2, horas_experto_14_2, tipo_experto_14_2, pago_experto_14_2, fecha_ini_exp_14_2, fecha_fin_exp_14_2, hora_ini_exp_14_2, hora_fin_exp_14_2, dias_exp_14_2, observaciones_exp_14_2,
                                            cupo_mod_15, fecha_inicio_mod_15, fecha_fin_mod_15, observaciones_mod_15,
                                            nombre_especialista_15_1, horas_experto_15_1, tipo_experto_15_1, pago_experto_15_1, fecha_ini_exp_15_1, fecha_fin_exp_15_1, hora_ini_exp_15_1, hora_fin_exp_15_1, dias_exp_15_1, observaciones_exp_15_1,
                                            nombre_especialista_15_2, horas_experto_15_2, tipo_experto_15_2, pago_experto_15_2, fecha_ini_exp_15_2, fecha_fin_exp_15_2, hora_ini_exp_15_2, hora_fin_exp_15_2, dias_exp_15_2, observaciones_exp_15_2,
                                            cupo_mod_16, fecha_inicio_mod_16, fecha_fin_mod_16, observaciones_mod_16,
                                            nombre_especialista_16_1, horas_experto_16_1, tipo_experto_16_1, pago_experto_16_1, fecha_ini_exp_16_1, fecha_fin_exp_16_1, hora_ini_exp_16_1, hora_fin_exp_16_1, dias_exp_16_1, observaciones_exp_16_1,
                                            nombre_especialista_16_2, horas_experto_16_2, tipo_experto_16_2, pago_experto_16_2, fecha_ini_exp_16_2, fecha_fin_exp_16_2, hora_ini_exp_16_2, hora_fin_exp_16_2, dias_exp_16_2, observaciones_exp_16_2,
                                            cupo_mod_17, fecha_inicio_mod_17, fecha_fin_mod_17, observaciones_mod_17,
                                            nombre_especialista_17_1, horas_experto_17_1, tipo_experto_17_1, pago_experto_17_1, fecha_ini_exp_17_1, fecha_fin_exp_17_1, hora_ini_exp_17_1, hora_fin_exp_17_1, dias_exp_17_1, observaciones_exp_17_1,
                                            nombre_especialista_17_2, horas_experto_17_2, tipo_experto_17_2, pago_experto_17_2, fecha_ini_exp_17_2, fecha_fin_exp_17_2, hora_ini_exp_17_2, hora_fin_exp_17_2, dias_exp_17_2, observaciones_exp_17_2,
                                            cupo_mod_18, fecha_inicio_mod_18, fecha_fin_mod_18, observaciones_mod_18,
                                            nombre_especialista_18_1, horas_experto_18_1, tipo_experto_18_1, pago_experto_18_1, fecha_ini_exp_18_1, fecha_fin_exp_18_1, hora_ini_exp_18_1, hora_fin_exp_18_1, dias_exp_18_1, observaciones_exp_18_1,
                                            nombre_especialista_18_2, horas_experto_18_2, tipo_experto_18_2, pago_experto_18_2, fecha_ini_exp_18_2, fecha_fin_exp_18_2, hora_ini_exp_18_2, hora_fin_exp_18_2, dias_exp_18_2, observaciones_exp_18_2,
                                            cupo_mod_19, fecha_inicio_mod_19, fecha_fin_mod_19, observaciones_mod_19,
                                            nombre_especialista_19_1, horas_experto_19_1, tipo_experto_19_1, pago_experto_19_1, fecha_ini_exp_19_1, fecha_fin_exp_19_1, hora_ini_exp_19_1, hora_fin_exp_19_1, dias_exp_19_1, observaciones_exp_19_1,
                                            nombre_especialista_19_2, horas_experto_19_2, tipo_experto_19_2, pago_experto_19_2, fecha_ini_exp_19_2, fecha_fin_exp_19_2, hora_ini_exp_19_2, hora_fin_exp_19_2, dias_exp_19_2, observaciones_exp_19_2,
                                            cupo_mod_20, fecha_inicio_mod_20, fecha_fin_mod_20, observaciones_mod_20,
                                            nombre_especialista_20_1, horas_experto_20_1, tipo_experto_20_1, pago_experto_20_1, fecha_ini_exp_20_1, fecha_fin_exp_20_1, hora_ini_exp_20_1, hora_fin_exp_20_1, dias_exp_20_1, observaciones_exp_20_1,
                                            nombre_especialista_20_2, horas_experto_20_2, tipo_experto_20_2, pago_experto_20_2, fecha_ini_exp_20_2, fecha_fin_exp_20_2, hora_ini_exp_20_2, hora_fin_exp_20_2, dias_exp_20_2, observaciones_exp_20_2,
                                            id_arranque, institucion){

            // AJAX
        $.ajax({
            method: "POST",
            url: "../class/arranque/actualizar_arranque_diplomado.php",        
            async: false,
            
            data: {
                id_arranque: id_arranque,
                cupo: cupo,
                fecha_inicio: fecha_inicio,
                fecha_fin: fecha_fin,
                hora_inicio: hora_inicio,
                hora_fin: hora_fin,
                dias_impartir: dias_impartir,
                observaciones: observaciones,
                institucion: institucion,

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

                cupo_mod_1: cupo_mod_1,
                fecha_inicio_mod_1: fecha_inicio_mod_1,
                fecha_fin_mod_1: fecha_fin_mod_1,
                observaciones_mod_1: observaciones_mod_1,

                nombre_especialista_1_1: nombre_especialista_1_1,
                horas_experto_1_1: horas_experto_1_1,
                tipo_experto_1_1: tipo_experto_1_1,
                pago_experto_1_1: pago_experto_1_1,
                fecha_ini_exp_1_1: fecha_ini_exp_1_1,
                fecha_fin_exp_1_1: fecha_fin_exp_1_1,
                hora_ini_exp_1_1: hora_ini_exp_1_1,
                hora_fin_exp_1_1: hora_fin_exp_1_1,
                dias_exp_1_1: dias_exp_1_1,
                observaciones_exp_1_1: observaciones_exp_1_1,

                nombre_especialista_1_2: nombre_especialista_1_2,
                horas_experto_1_2: horas_experto_1_2,
                tipo_experto_1_2: tipo_experto_1_2,
                pago_experto_1_2: pago_experto_1_2,
                fecha_ini_exp_1_2: fecha_ini_exp_1_2,
                fecha_fin_exp_1_2: fecha_fin_exp_1_2,
                hora_ini_exp_1_2: hora_ini_exp_1_2,
                hora_fin_exp_1_2: hora_fin_exp_1_2,
                dias_exp_1_2: dias_exp_1_2,
                observaciones_exp_1_2: observaciones_exp_1_2,

                cupo_mod_2: cupo_mod_2,
                fecha_inicio_mod_2: fecha_inicio_mod_2,
                fecha_fin_mod_2: fecha_fin_mod_2,
                observaciones_mod_2: observaciones_mod_2,

                nombre_especialista_2_1: nombre_especialista_2_1,
                horas_experto_2_1: horas_experto_2_1,
                tipo_experto_2_1: tipo_experto_2_1,
                pago_experto_2_1: pago_experto_2_1,
                fecha_ini_exp_2_1: fecha_ini_exp_2_1,
                fecha_fin_exp_2_1: fecha_fin_exp_2_1,
                hora_ini_exp_2_1: hora_ini_exp_2_1,
                hora_fin_exp_2_1: hora_fin_exp_2_1,
                dias_exp_2_1: dias_exp_2_1,
                observaciones_exp_2_1: observaciones_exp_2_1,

                nombre_especialista_2_2: nombre_especialista_2_2,
                horas_experto_2_2: horas_experto_2_2,
                tipo_experto_2_2: tipo_experto_2_2,
                pago_experto_2_2: pago_experto_2_2,
                fecha_ini_exp_2_2: fecha_ini_exp_2_2,
                fecha_fin_exp_2_2: fecha_fin_exp_2_2,
                hora_ini_exp_2_2: hora_ini_exp_2_2,
                hora_fin_exp_2_2: hora_fin_exp_2_2,
                dias_exp_2_2: dias_exp_2_2,
                observaciones_exp_2_2: observaciones_exp_2_2,

                cupo_mod_3: cupo_mod_3,
                fecha_inicio_mod_3: fecha_inicio_mod_3,
                fecha_fin_mod_3: fecha_fin_mod_3,
                observaciones_mod_3: observaciones_mod_3,

                nombre_especialista_3_1: nombre_especialista_3_1,
                horas_experto_3_1: horas_experto_3_1,
                tipo_experto_3_1: tipo_experto_3_1,
                pago_experto_3_1: pago_experto_3_1,
                fecha_ini_exp_3_1: fecha_ini_exp_3_1,
                fecha_fin_exp_3_1: fecha_fin_exp_3_1,
                hora_ini_exp_3_1: hora_ini_exp_3_1,
                hora_fin_exp_3_1: hora_fin_exp_3_1,
                dias_exp_3_1: dias_exp_3_1,
                observaciones_exp_3_1: observaciones_exp_3_1,

                nombre_especialista_3_2: nombre_especialista_3_2,
                horas_experto_3_2: horas_experto_3_2,
                tipo_experto_3_2: tipo_experto_3_2,
                pago_experto_3_2: pago_experto_3_2,
                fecha_ini_exp_3_2: fecha_ini_exp_3_2,
                fecha_fin_exp_3_2: fecha_fin_exp_3_2,
                hora_ini_exp_3_2: hora_ini_exp_3_2,
                hora_fin_exp_3_2: hora_fin_exp_3_2,
                dias_exp_3_2: dias_exp_3_2,
                observaciones_exp_3_2: observaciones_exp_3_2,

                cupo_mod_4: cupo_mod_4,
                fecha_inicio_mod_4: fecha_inicio_mod_4,
                fecha_fin_mod_4: fecha_fin_mod_4,
                observaciones_mod_4: observaciones_mod_4,

                nombre_especialista_4_1: nombre_especialista_4_1,
                horas_experto_4_1: horas_experto_4_1,
                tipo_experto_4_1: tipo_experto_4_1,
                pago_experto_4_1: pago_experto_4_1,
                fecha_ini_exp_4_1: fecha_ini_exp_4_1,
                fecha_fin_exp_4_1: fecha_fin_exp_4_1,
                hora_ini_exp_4_1: hora_ini_exp_4_1,
                hora_fin_exp_4_1: hora_fin_exp_4_1,
                dias_exp_4_1: dias_exp_4_1,
                observaciones_exp_4_1: observaciones_exp_4_1,

                nombre_especialista_4_2: nombre_especialista_4_2,
                horas_experto_4_2: horas_experto_4_2,
                tipo_experto_4_2: tipo_experto_4_2,
                pago_experto_4_2: pago_experto_4_2,
                fecha_ini_exp_4_2: fecha_ini_exp_4_2,
                fecha_fin_exp_4_2: fecha_fin_exp_4_2,
                hora_ini_exp_4_2: hora_ini_exp_4_2,
                hora_fin_exp_4_2: hora_fin_exp_4_2,
                dias_exp_4_2: dias_exp_4_2,
                observaciones_exp_4_2: observaciones_exp_4_2,

                cupo_mod_5: cupo_mod_5,
                fecha_inicio_mod_5: fecha_inicio_mod_5,
                fecha_fin_mod_5: fecha_fin_mod_5,
                observaciones_mod_5: observaciones_mod_5,

                nombre_especialista_5_1: nombre_especialista_5_1,
                horas_experto_5_1: horas_experto_5_1,
                tipo_experto_5_1: tipo_experto_5_1,
                pago_experto_5_1: pago_experto_5_1,
                fecha_ini_exp_5_1: fecha_ini_exp_5_1,
                fecha_fin_exp_5_1: fecha_fin_exp_5_1,
                hora_ini_exp_5_1: hora_ini_exp_5_1,
                hora_fin_exp_5_1: hora_fin_exp_5_1,
                dias_exp_5_1: dias_exp_5_1,
                observaciones_exp_5_1: observaciones_exp_5_1,

                nombre_especialista_5_2: nombre_especialista_5_2,
                horas_experto_5_2: horas_experto_5_2,
                tipo_experto_5_2: tipo_experto_5_2,
                pago_experto_5_2: pago_experto_5_2,
                fecha_ini_exp_5_2: fecha_ini_exp_5_2,
                fecha_fin_exp_5_2: fecha_fin_exp_5_2,
                hora_ini_exp_5_2: hora_ini_exp_5_2,
                hora_fin_exp_5_2: hora_fin_exp_5_2,
                dias_exp_5_2: dias_exp_5_2,
                observaciones_exp_5_2: observaciones_exp_5_2,

                cupo_mod_6: cupo_mod_6,
                fecha_inicio_mod_6: fecha_inicio_mod_6,
                fecha_fin_mod_6: fecha_fin_mod_6,
                observaciones_mod_6: observaciones_mod_6,

                nombre_especialista_6_1: nombre_especialista_6_1,
                horas_experto_6_1: horas_experto_6_1,
                tipo_experto_6_1: tipo_experto_6_1,
                pago_experto_6_1: pago_experto_6_1,
                fecha_ini_exp_6_1: fecha_ini_exp_6_1,
                fecha_fin_exp_6_1: fecha_fin_exp_6_1,
                hora_ini_exp_6_1: hora_ini_exp_6_1,
                hora_fin_exp_6_1: hora_fin_exp_6_1,
                dias_exp_6_1: dias_exp_6_1,
                observaciones_exp_6_1: observaciones_exp_6_1,

                nombre_especialista_6_2: nombre_especialista_6_2,
                horas_experto_6_2: horas_experto_6_2,
                tipo_experto_6_2: tipo_experto_6_2,
                pago_experto_6_2: pago_experto_6_2,
                fecha_ini_exp_6_2: fecha_ini_exp_6_2,
                fecha_fin_exp_6_2: fecha_fin_exp_6_2,
                hora_ini_exp_6_2: hora_ini_exp_6_2,
                hora_fin_exp_6_2: hora_fin_exp_6_2,
                dias_exp_6_2: dias_exp_6_2,
                observaciones_exp_6_2: observaciones_exp_6_2,

                cupo_mod_7: cupo_mod_7,
                fecha_inicio_mod_7: fecha_inicio_mod_7,
                fecha_fin_mod_7: fecha_fin_mod_7,
                observaciones_mod_7: observaciones_mod_7,

                nombre_especialista_7_1: nombre_especialista_7_1,
                horas_experto_7_1: horas_experto_7_1,
                tipo_experto_7_1: tipo_experto_7_1,
                pago_experto_7_1: pago_experto_7_1,
                fecha_ini_exp_7_1: fecha_ini_exp_7_1,
                fecha_fin_exp_7_1: fecha_fin_exp_7_1,
                hora_ini_exp_7_1: hora_ini_exp_7_1,
                hora_fin_exp_7_1: hora_fin_exp_7_1,
                dias_exp_7_1: dias_exp_7_1,
                observaciones_exp_7_1: observaciones_exp_7_1,

                nombre_especialista_7_2: nombre_especialista_7_2,
                horas_experto_7_2: horas_experto_7_2,
                tipo_experto_7_2: tipo_experto_7_2,
                pago_experto_7_2: pago_experto_7_2,
                fecha_ini_exp_7_2: fecha_ini_exp_7_2,
                fecha_fin_exp_7_2: fecha_fin_exp_7_2,
                hora_ini_exp_7_2: hora_ini_exp_7_2,
                hora_fin_exp_7_2: hora_fin_exp_7_2,
                dias_exp_7_2: dias_exp_7_2,
                observaciones_exp_7_2: observaciones_exp_7_2,

                cupo_mod_8: cupo_mod_8,
                fecha_inicio_mod_8: fecha_inicio_mod_8,
                fecha_fin_mod_8: fecha_fin_mod_8,
                observaciones_mod_8: observaciones_mod_8,

                nombre_especialista_8_1: nombre_especialista_8_1,
                horas_experto_8_1: horas_experto_8_1,
                tipo_experto_8_1: tipo_experto_8_1,
                pago_experto_8_1: pago_experto_8_1,
                fecha_ini_exp_8_1: fecha_ini_exp_8_1,
                fecha_fin_exp_8_1: fecha_fin_exp_8_1,
                hora_ini_exp_8_1: hora_ini_exp_8_1,
                hora_fin_exp_8_1: hora_fin_exp_8_1,
                dias_exp_8_1: dias_exp_8_1,
                observaciones_exp_8_1: observaciones_exp_8_1,

                nombre_especialista_8_2: nombre_especialista_8_2,
                horas_experto_8_2: horas_experto_8_2,
                tipo_experto_8_2: tipo_experto_8_2,
                pago_experto_8_2: pago_experto_8_2,
                fecha_ini_exp_8_2: fecha_ini_exp_8_2,
                fecha_fin_exp_8_2: fecha_fin_exp_8_2,
                hora_ini_exp_8_2: hora_ini_exp_8_2,
                hora_fin_exp_8_2: hora_fin_exp_8_2,
                dias_exp_8_2: dias_exp_8_2,
                observaciones_exp_8_2: observaciones_exp_8_2,

                cupo_mod_9: cupo_mod_9,
                fecha_inicio_mod_9: fecha_inicio_mod_9,
                fecha_fin_mod_9: fecha_fin_mod_9,
                observaciones_mod_9: observaciones_mod_9,

                nombre_especialista_9_1: nombre_especialista_9_1,
                horas_experto_9_1: horas_experto_9_1,
                tipo_experto_9_1: tipo_experto_9_1,
                pago_experto_9_1: pago_experto_9_1,
                fecha_ini_exp_9_1: fecha_ini_exp_9_1,
                fecha_fin_exp_9_1: fecha_fin_exp_9_1,
                hora_ini_exp_9_1: hora_ini_exp_9_1,
                hora_fin_exp_9_1: hora_fin_exp_9_1,
                dias_exp_9_1: dias_exp_9_1,
                observaciones_exp_9_1: observaciones_exp_9_1,

                nombre_especialista_9_2: nombre_especialista_9_2,
                horas_experto_9_2: horas_experto_9_2,
                tipo_experto_9_2: tipo_experto_9_2,
                pago_experto_9_2: pago_experto_9_2,
                fecha_ini_exp_9_2: fecha_ini_exp_9_2,
                fecha_fin_exp_9_2: fecha_fin_exp_9_2,
                hora_ini_exp_9_2: hora_ini_exp_9_2,
                hora_fin_exp_9_2: hora_fin_exp_9_2,
                dias_exp_9_2: dias_exp_9_2,
                observaciones_exp_9_2: observaciones_exp_9_2,

                cupo_mod_10: cupo_mod_10,
                fecha_inicio_mod_10: fecha_inicio_mod_10,
                fecha_fin_mod_10: fecha_fin_mod_10,
                observaciones_mod_10: observaciones_mod_10,

                nombre_especialista_10_1: nombre_especialista_10_1,
                horas_experto_10_1: horas_experto_10_1,
                tipo_experto_10_1: tipo_experto_10_1,
                pago_experto_10_1: pago_experto_10_1,
                fecha_ini_exp_10_1: fecha_ini_exp_10_1,
                fecha_fin_exp_10_1: fecha_fin_exp_10_1,
                hora_ini_exp_10_1: hora_ini_exp_10_1,
                hora_fin_exp_10_1: hora_fin_exp_10_1,
                dias_exp_10_1: dias_exp_10_1,
                observaciones_exp_10_1: observaciones_exp_10_1,

                nombre_especialista_10_2: nombre_especialista_10_2,
                horas_experto_10_2: horas_experto_10_2,
                tipo_experto_10_2: tipo_experto_10_2,
                pago_experto_10_2: pago_experto_10_2,
                fecha_ini_exp_10_2: fecha_ini_exp_10_2,
                fecha_fin_exp_10_2: fecha_fin_exp_10_2,
                hora_ini_exp_10_2: hora_ini_exp_10_2,
                hora_fin_exp_10_2: hora_fin_exp_10_2,
                dias_exp_10_2: dias_exp_10_2,
                observaciones_exp_10_2: observaciones_exp_10_2,

                cupo_mod_11: cupo_mod_11,
                fecha_inicio_mod_11: fecha_inicio_mod_11,
                fecha_fin_mod_11: fecha_fin_mod_11,
                observaciones_mod_11: observaciones_mod_11,

                nombre_especialista_11_1: nombre_especialista_11_1,
                horas_experto_11_1: horas_experto_11_1,
                tipo_experto_11_1: tipo_experto_11_1,
                pago_experto_11_1: pago_experto_11_1,
                fecha_ini_exp_11_1: fecha_ini_exp_11_1,
                fecha_fin_exp_11_1: fecha_fin_exp_11_1,
                hora_ini_exp_11_1: hora_ini_exp_11_1,
                hora_fin_exp_11_1: hora_fin_exp_11_1,
                dias_exp_11_1: dias_exp_11_1,
                observaciones_exp_11_1: observaciones_exp_11_1,

                nombre_especialista_11_2: nombre_especialista_11_2,
                horas_experto_11_2: horas_experto_11_2,
                tipo_experto_11_2: tipo_experto_11_2,
                pago_experto_11_2: pago_experto_11_2,
                fecha_ini_exp_11_2: fecha_ini_exp_11_2,
                fecha_fin_exp_11_2: fecha_fin_exp_11_2,
                hora_ini_exp_11_2: hora_ini_exp_11_2,
                hora_fin_exp_11_2: hora_fin_exp_11_2,
                dias_exp_11_2: dias_exp_11_2,
                observaciones_exp_11_2: observaciones_exp_11_2,
                
                cupo_mod_12: cupo_mod_12,
                fecha_inicio_mod_12: fecha_inicio_mod_12,
                fecha_fin_mod_12: fecha_fin_mod_12,
                observaciones_mod_12: observaciones_mod_12,

                nombre_especialista_12_1: nombre_especialista_12_1,
                horas_experto_12_1: horas_experto_12_1,
                tipo_experto_12_1: tipo_experto_12_1,
                pago_experto_12_1: pago_experto_12_1,
                fecha_ini_exp_12_1: fecha_ini_exp_12_1,
                fecha_fin_exp_12_1: fecha_fin_exp_12_1,
                hora_ini_exp_12_1: hora_ini_exp_12_1,
                hora_fin_exp_12_1: hora_fin_exp_12_1,
                dias_exp_12_1: dias_exp_12_1,
                observaciones_exp_12_1: observaciones_exp_12_1,

                nombre_especialista_12_2: nombre_especialista_12_2,
                horas_experto_12_2: horas_experto_12_2,
                tipo_experto_12_2: tipo_experto_12_2,
                pago_experto_12_2: pago_experto_12_2,
                fecha_ini_exp_12_2: fecha_ini_exp_12_2,
                fecha_fin_exp_12_2: fecha_fin_exp_12_2,
                hora_ini_exp_12_2: hora_ini_exp_12_2,
                hora_fin_exp_12_2: hora_fin_exp_12_2,
                dias_exp_12_2: dias_exp_12_2,
                observaciones_exp_12_2: observaciones_exp_12_2,

                cupo_mod_13: cupo_mod_13,
                fecha_inicio_mod_13: fecha_inicio_mod_13,
                fecha_fin_mod_13: fecha_fin_mod_13,
                observaciones_mod_13: observaciones_mod_13,

                nombre_especialista_13_1: nombre_especialista_13_1,
                horas_experto_13_1: horas_experto_13_1,
                tipo_experto_13_1: tipo_experto_13_1,
                pago_experto_13_1: pago_experto_13_1,
                fecha_ini_exp_13_1: fecha_ini_exp_13_1,
                fecha_fin_exp_13_1: fecha_fin_exp_13_1,
                hora_ini_exp_13_1: hora_ini_exp_13_1,
                hora_fin_exp_13_1: hora_fin_exp_13_1,
                dias_exp_13_1: dias_exp_13_1,
                observaciones_exp_13_1: observaciones_exp_13_1,

                nombre_especialista_13_2: nombre_especialista_13_2,
                horas_experto_13_2: horas_experto_13_2,
                tipo_experto_13_2: tipo_experto_13_2,
                pago_experto_13_2: pago_experto_13_2,
                fecha_ini_exp_13_2: fecha_ini_exp_13_2,
                fecha_fin_exp_13_2: fecha_fin_exp_13_2,
                hora_ini_exp_13_2: hora_ini_exp_13_2,
                hora_fin_exp_13_2: hora_fin_exp_13_2,
                dias_exp_13_2: dias_exp_13_2,
                observaciones_exp_13_2: observaciones_exp_13_2,

                cupo_mod_14: cupo_mod_14,
                fecha_inicio_mod_14: fecha_inicio_mod_14,
                fecha_fin_mod_14: fecha_fin_mod_14,
                observaciones_mod_14: observaciones_mod_14,

                nombre_especialista_14_1: nombre_especialista_14_1,
                horas_experto_14_1: horas_experto_14_1,
                tipo_experto_14_1: tipo_experto_14_1,
                pago_experto_14_1: pago_experto_14_1,
                fecha_ini_exp_14_1: fecha_ini_exp_14_1,
                fecha_fin_exp_14_1: fecha_fin_exp_14_1,
                hora_ini_exp_14_1: hora_ini_exp_14_1,
                hora_fin_exp_14_1: hora_fin_exp_14_1,
                dias_exp_14_1: dias_exp_14_1,
                observaciones_exp_14_1: observaciones_exp_14_1,

                nombre_especialista_14_2: nombre_especialista_14_2,
                horas_experto_14_2: horas_experto_14_2,
                tipo_experto_14_2: tipo_experto_14_2,
                pago_experto_14_2: pago_experto_14_2,
                fecha_ini_exp_14_2: fecha_ini_exp_14_2,
                fecha_fin_exp_14_2: fecha_fin_exp_14_2,
                hora_ini_exp_14_2: hora_ini_exp_14_2,
                hora_fin_exp_14_2: hora_fin_exp_14_2,
                dias_exp_14_2: dias_exp_14_2,
                observaciones_exp_14_2: observaciones_exp_14_2,

                cupo_mod_15: cupo_mod_15,
                fecha_inicio_mod_15: fecha_inicio_mod_15,
                fecha_fin_mod_15: fecha_fin_mod_15,
                observaciones_mod_15: observaciones_mod_15,

                nombre_especialista_15_1: nombre_especialista_15_1,
                horas_experto_15_1: horas_experto_15_1,
                tipo_experto_15_1: tipo_experto_15_1,
                pago_experto_15_1: pago_experto_15_1,
                fecha_ini_exp_15_1: fecha_ini_exp_15_1,
                fecha_fin_exp_15_1: fecha_fin_exp_15_1,
                hora_ini_exp_15_1: hora_ini_exp_15_1,
                hora_fin_exp_15_1: hora_fin_exp_15_1,
                dias_exp_15_1: dias_exp_15_1,
                observaciones_exp_15_1: observaciones_exp_15_1,

                nombre_especialista_15_2: nombre_especialista_15_2,
                horas_experto_15_2: horas_experto_15_2,
                tipo_experto_15_2: tipo_experto_15_2,
                pago_experto_15_2: pago_experto_15_2,
                fecha_ini_exp_15_2: fecha_ini_exp_15_2,
                fecha_fin_exp_15_2: fecha_fin_exp_15_2,
                hora_ini_exp_15_2: hora_ini_exp_15_2,
                hora_fin_exp_15_2: hora_fin_exp_15_2,
                dias_exp_15_2: dias_exp_15_2,
                observaciones_exp_15_2: observaciones_exp_15_2,

                cupo_mod_16: cupo_mod_16,
                fecha_inicio_mod_16: fecha_inicio_mod_16,
                fecha_fin_mod_16: fecha_fin_mod_16,
                observaciones_mod_16: observaciones_mod_16,

                nombre_especialista_16_1: nombre_especialista_16_1,
                horas_experto_16_1: horas_experto_16_1,
                tipo_experto_16_1: tipo_experto_16_1,
                pago_experto_16_1: pago_experto_16_1,
                fecha_ini_exp_16_1: fecha_ini_exp_16_1,
                fecha_fin_exp_16_1: fecha_fin_exp_16_1,
                hora_ini_exp_16_1: hora_ini_exp_16_1,
                hora_fin_exp_16_1: hora_fin_exp_16_1,
                dias_exp_16_1: dias_exp_16_1,
                observaciones_exp_16_1: observaciones_exp_16_1,

                nombre_especialista_16_2: nombre_especialista_16_2,
                horas_experto_16_2: horas_experto_16_2,
                tipo_experto_16_2: tipo_experto_16_2,
                pago_experto_16_2: pago_experto_16_2,
                fecha_ini_exp_16_2: fecha_ini_exp_16_2,
                fecha_fin_exp_16_2: fecha_fin_exp_16_2,
                hora_ini_exp_16_2: hora_ini_exp_16_2,
                hora_fin_exp_16_2: hora_fin_exp_16_2,
                dias_exp_16_2: dias_exp_16_2,
                observaciones_exp_16_2: observaciones_exp_16_2,

                cupo_mod_17: cupo_mod_17,
                fecha_inicio_mod_17: fecha_inicio_mod_17,
                fecha_fin_mod_17: fecha_fin_mod_17,
                observaciones_mod_17: observaciones_mod_17,

                nombre_especialista_17_1: nombre_especialista_17_1,
                horas_experto_17_1: horas_experto_17_1,
                tipo_experto_17_1: tipo_experto_17_1,
                pago_experto_17_1: pago_experto_17_1,
                fecha_ini_exp_17_1: fecha_ini_exp_17_1,
                fecha_fin_exp_17_1: fecha_fin_exp_17_1,
                hora_ini_exp_17_1: hora_ini_exp_17_1,
                hora_fin_exp_17_1: hora_fin_exp_17_1,
                dias_exp_17_1: dias_exp_17_1,
                observaciones_exp_17_1: observaciones_exp_17_1,

                nombre_especialista_17_2: nombre_especialista_17_2,
                horas_experto_17_2: horas_experto_17_2,
                tipo_experto_17_2: tipo_experto_17_2,
                pago_experto_17_2: pago_experto_17_2,
                fecha_ini_exp_17_2: fecha_ini_exp_17_2,
                fecha_fin_exp_17_2: fecha_fin_exp_17_2,
                hora_ini_exp_17_2: hora_ini_exp_17_2,
                hora_fin_exp_17_2: hora_fin_exp_17_2,
                dias_exp_17_2: dias_exp_17_2,
                observaciones_exp_17_2: observaciones_exp_17_2,
                
                cupo_mod_18: cupo_mod_18,
                fecha_inicio_mod_18: fecha_inicio_mod_18,
                fecha_fin_mod_18: fecha_fin_mod_18,
                observaciones_mod_18: observaciones_mod_18,

                nombre_especialista_18_1: nombre_especialista_18_1,
                horas_experto_18_1: horas_experto_18_1,
                tipo_experto_18_1: tipo_experto_18_1,
                pago_experto_18_1: pago_experto_18_1,
                fecha_ini_exp_18_1: fecha_ini_exp_18_1,
                fecha_fin_exp_18_1: fecha_fin_exp_18_1,
                hora_ini_exp_18_1: hora_ini_exp_18_1,
                hora_fin_exp_18_1: hora_fin_exp_18_1,
                dias_exp_18_1: dias_exp_18_1,
                observaciones_exp_18_1: observaciones_exp_18_1,

                nombre_especialista_18_2: nombre_especialista_18_2,
                horas_experto_18_2: horas_experto_18_2,
                tipo_experto_18_2: tipo_experto_18_2,
                pago_experto_18_2: pago_experto_18_2,
                fecha_ini_exp_18_2: fecha_ini_exp_18_2,
                fecha_fin_exp_18_2: fecha_fin_exp_18_2,
                hora_ini_exp_18_2: hora_ini_exp_18_2,
                hora_fin_exp_18_2: hora_fin_exp_18_2,
                dias_exp_18_2: dias_exp_18_2,
                observaciones_exp_18_2: observaciones_exp_18_2,

                cupo_mod_19: cupo_mod_19,
                fecha_inicio_mod_19: fecha_inicio_mod_19,
                fecha_fin_mod_19: fecha_fin_mod_19,
                observaciones_mod_19: observaciones_mod_19,

                nombre_especialista_19_1: nombre_especialista_19_1,
                horas_experto_19_1: horas_experto_19_1,
                tipo_experto_19_1: tipo_experto_19_1,
                pago_experto_19_1: pago_experto_19_1,
                fecha_ini_exp_19_1: fecha_ini_exp_19_1,
                fecha_fin_exp_19_1: fecha_fin_exp_19_1,
                hora_ini_exp_19_1: hora_ini_exp_19_1,
                hora_fin_exp_19_1: hora_fin_exp_19_1,
                dias_exp_19_1: dias_exp_19_1,
                observaciones_exp_19_1: observaciones_exp_19_1,

                nombre_especialista_19_2: nombre_especialista_19_2,
                horas_experto_19_2: horas_experto_19_2,
                tipo_experto_19_2: tipo_experto_19_2,
                pago_experto_19_2: pago_experto_19_2,
                fecha_ini_exp_19_2: fecha_ini_exp_19_2,
                fecha_fin_exp_19_2: fecha_fin_exp_19_2,
                hora_ini_exp_19_2: hora_ini_exp_19_2,
                hora_fin_exp_19_2: hora_fin_exp_19_2,
                dias_exp_19_2: dias_exp_19_2,
                observaciones_exp_19_2: observaciones_exp_19_2,

                cupo_mod_20: cupo_mod_20,
                fecha_inicio_mod_20: fecha_inicio_mod_20,
                fecha_fin_mod_20: fecha_fin_mod_20,
                observaciones_mod_20: observaciones_mod_20,

                nombre_especialista_20_1: nombre_especialista_20_1,
                horas_experto_20_1: horas_experto_20_1,
                tipo_experto_20_1: tipo_experto_20_1,
                pago_experto_20_1: pago_experto_20_1,
                fecha_ini_exp_20_1: fecha_ini_exp_20_1,
                fecha_fin_exp_20_1: fecha_fin_exp_20_1,
                hora_ini_exp_20_1: hora_ini_exp_20_1,
                hora_fin_exp_20_1: hora_fin_exp_20_1,
                dias_exp_20_1: dias_exp_20_1,
                observaciones_exp_20_1: observaciones_exp_20_1,

                nombre_especialista_20_2: nombre_especialista_20_2,
                horas_experto_20_2: horas_experto_20_2,
                tipo_experto_20_2: tipo_experto_20_2,
                pago_experto_20_2: pago_experto_20_2,
                fecha_ini_exp_20_2: fecha_ini_exp_20_2,
                fecha_fin_exp_20_2: fecha_fin_exp_20_2,
                hora_ini_exp_20_2: hora_ini_exp_20_2,
                hora_fin_exp_20_2: hora_fin_exp_20_2,
                dias_exp_20_2: dias_exp_20_2,
                observaciones_exp_20_2: observaciones_exp_20_2

            },
            success: function(data) {  // Respuesta del servidor
                //alert(data);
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
                        if (result.isConfirmed) {          //Si usuario confirma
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

        
    }  //FIN function actualizar arranque diplomado


    muestraExpertos();

    if(!muestraInfoArranqueDiplomado(id_arranque)){
        Swal.fire({
            title: "Error Información",
            text: "No fue posible mostrar la información del Arranque diplomado, presiona aceptar para volver a intentar",
            confirmButtonText: 'Aceptar',
            icon: 'error',
            confirmButtonColor: '#CB383B'
        }).then((result) => {
            if (result.isConfirmed) {          //Si usuario confirma actualizar página
                $(location).attr('href','../views/editar_arranque_diplomado.php');
            }
        });
    }


});