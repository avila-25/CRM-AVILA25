$(document).ready(function(){
    

    function muestraListaHonorarios(){
        let honorarios = "";
        let lista_honorarios = "";

        $.ajax({
            method: "GET", 
            url: "../class/administrador/busca_honorarios_diplomados_lista.php",      
            async: false,
            success: function(data){

                honorarios = JSON.parse(data);
            }
        });

        lista_honorarios = "<option selected='' disabled='' value=''> Elige una opción</option>" + honorarios;
        $("#nivel_diplomado").html(lista_honorarios);
    }

    function validarDatos(nom_cuota, modalidad, nivel_diplomado, horas, cuota_particular, honorario_exp_especialista, gasto_admin, gasto_computo, rec_min_grupo, rec_total_grupo, cuota_hora, cuota_grupo, comentarios){
        if(nom_cuota != ""){    
            if(modalidad != ""){
                if(nivel_diplomado != ""){

                            if(horas != ""){
                                
                                    if(cuota_particular != ""){ 
                                       
                                                        if(honorario_exp_especialista != ""){
                                                            if(gasto_admin != ""){ 
                                                                if(gasto_computo != ""){ 
                                                                    if(rec_min_grupo != ""){ 
                                                                        if(rec_total_grupo != ""){ 
                                                                            if(cuota_hora != ""){
                                                                                if(cuota_grupo != ""){ 
                                                                                    
                                                                                                    return true;
                                                                                                
                                                                                }else{     
                                                                                    $("#cuota_grupo").focus();
                                                                                    Swal.fire({
                                                                                        title: '"Cuota por grupo" vacío',
                                                                                        text: "Favor de registrar la cuota por grupo",
                                                                                        confirmButtonText: 'Aceptar',
                                                                                        icon: 'warning',
                                                                                        confirmButtonColor: '#dc3741'
                                                                                    });
                                                                                }
                                                                            
                                                                            }else{     
                                                                                $("#cuota_hora").focus();
                                                                                Swal.fire({
                                                                                    title: '"Cuota por hora" vacío',
                                                                                    text: "Favor de registrar la cuota por hora",
                                                                                    confirmButtonText: 'Aceptar',
                                                                                    icon: 'warning',
                                                                                    confirmButtonColor: '#dc3741'
                                                                                });
                                                                            }
                                                                        }else{ 
                                                                            $("#rec_total_grupo").focus();
                                                                            Swal.fire({
                                                                                title: '"Recuperación total grupo" vacío',
                                                                                text: "Favor de registrar la recuperación total del grupo",
                                                                                confirmButtonText: 'Aceptar',
                                                                                icon: 'warning',
                                                                                confirmButtonColor: '#dc3741'
                                                                            });
                                                                        }    
                                                                    }else{ 
                                                                        $("#rec_min_grupo").focus();
                                                                        Swal.fire({
                                                                            title: '"Recuperación mínima grupo" vacío',
                                                                            text: "Favor de registrar la recuperación mínima del grupo",
                                                                            confirmButtonText: 'Aceptar',
                                                                            icon: 'warning',
                                                                            confirmButtonColor: '#dc3741'
                                                                        });
                                                                    }
                                                                }else{      //Gastos computo vacio
                                                                    $("#gasto_computo").focus();
                                                                    Swal.fire({
                                                                        title: '"Recursos informáticos" vacío',
                                                                        text: "Favor de registrar el recurso informático",
                                                                        confirmButtonText: 'Aceptar',
                                                                        icon: 'warning',
                                                                        confirmButtonColor: '#dc3741'
                                                                    });
                                                                }
                                                            }else{      //Gastos administrativos no seleccionados
                                                                $("#gasto_admin").focus();
                                                                Swal.fire({
                                                                    title: '"Gastos Administrativos" vacío',
                                                                    text: "Favor de registrar los gastos administrativos",
                                                                    confirmButtonText: 'Aceptar',
                                                                    icon: 'warning',
                                                                    confirmButtonColor: '#dc3741'
                                                                });
                                                            }
                                                        }else{    
                                                            $("#honorario_exp_especialista").focus();
                                                            Swal.fire({
                                                                title: '"Honorario experto" vacío',
                                                                text: "Favor de registrar información correspondiente",
                                                                confirmButtonText: 'Aceptar',
                                                                icon: 'warning',
                                                                confirmButtonColor: '#dc3741'
                                                            });
                                                        }
                                                    
                                    }else{    
                                        $("#cuota_particular").focus();
                                        Swal.fire({
                                            title: '"Cuota Particular" vacía',
                                            text: "Favor de registrar el % de cuota particular",
                                            confirmButtonText: 'Aceptar',
                                            icon: 'warning',
                                            confirmButtonColor: '#dc3741'
                                        });
                                    }
                                
                            }else{     
                                $("#horas").focus();
                                Swal.fire({
                                    title: '"Horas" vacio',
                                    text: "Favor de registrar las horas",
                                    confirmButtonText: 'Aceptar',
                                    icon: 'warning',
                                    confirmButtonColor: '#dc3741'
                                });
                            }
                        
                        
                }else{   
                    $("#nivel_diplomado").focus();
                    Swal.fire({
                        title: '"Nivel de Diplomado" no seleccionado',
                        text: "Favor de elegir un nivel del diplomado",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }
            }else{   
                $("#modalidad").focus();
                Swal.fire({
                    title: '"Modalidad" no seleccionada',
                    text: "Favor de seleccionar la modalidad",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            }
        }else{     
            $("#nom_cuota").focus();
            Swal.fire({
                title: '"Nombre cuota" vacío',
                text: "Favor de registrar el nombre de la cuota",
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
        }
        return false;
    }
    
    //Boton "Registrar Cuota" 
    $("#btn_registrar_cuota").on("click", function(){
        let nom_cuota = $("#nom_cuota").val();
        let modalidad = $("#modalidad option:selected").val();
        let nivel_diplomado = $("#nivel_diplomado option:selected").val();

        let horas = $("#horas").val();

        let cuota_particular = $("#cuota_particular").val();

        let honorario_exp_especialista = $("#honorario_exp_especialista").val();
        let gasto_admin = $("#gasto_admin").val();
        let gasto_computo = $("#gasto_computo").val();
        let rec_min_grupo = $("#rec_min_grupo").val();
        let rec_total_grupo = $("#rec_total_grupo").val();
        let cuota_hora = $("#cuota_hora").val();
        let cuota_grupo = $("#cuota_grupo").val();

        let comentarios = $("#comentarios").val();
        
        if(validarDatos(nom_cuota, modalidad, nivel_diplomado, horas, cuota_particular, honorario_exp_especialista, gasto_admin, gasto_computo, rec_min_grupo, rec_total_grupo, cuota_hora, cuota_grupo, comentarios)){
            crearCuota(nom_cuota, modalidad, nivel_diplomado, horas, cuota_particular, honorario_exp_especialista, gasto_admin, gasto_computo, rec_min_grupo, rec_total_grupo, cuota_hora, cuota_grupo, comentarios);
        }
    });

    //Presionar tecla enter dentro de inputs de formulario, se validan datos
    $("#nom_cuota, #modalidad, #nivel_diplomado, #horas, #cuota_particular, #honorario_exp_especialista, #gasto_admin, #gasto_computo, #rec_min_grupo, #rec_total_grupo, #cuota_hora, #cuota_grupo").keypress(function(e) {
        var code = (e.keyCode ? e.keyCode : e.which);
        if(code == 13){
        let nom_cuota = $("#nom_cuota").val();
        let modalidad = $("#modalidad option:selected").val();
        let nivel_diplomado = $("#nivel_diplomado option:selected").val();

        let horas = $("#horas").val();

        let cuota_particular = $("#cuota_particular").val();

        let honorario_exp_especialista = $("#honorario_exp_especialista").val();
        let gasto_admin = $("#gasto_admin").val();
        let gasto_computo = $("#gasto_computo").val();
        let rec_min_grupo = $("#rec_min_grupo").val();
        let rec_total_grupo = $("#rec_total_grupo").val();
        let cuota_hora = $("#cuota_hora").val();
        let cuota_grupo = $("#cuota_grupo").val();

        let comentarios = $("#comentarios").val();
            
            if(validarDatos(nom_cuota, modalidad, nivel_diplomado, horas, cuota_particular, honorario_exp_especialista, gasto_admin, gasto_computo, rec_min_grupo, rec_total_grupo, cuota_hora, cuota_grupo, comentarios)){
                crearCuota(nom_cuota, modalidad, nivel_diplomado, horas, cuota_particular, honorario_exp_especialista, gasto_admin, gasto_computo, rec_min_grupo, rec_total_grupo, cuota_hora, cuota_grupo, comentarios);
            }
            return false;
        } 
    });
    


    function crearCuota(nom_cuota, modalidad, nivel_diplomado, horas, cuota_particular, honorario_exp_especialista, gasto_admin, gasto_computo, rec_min_grupo, rec_total_grupo, cuota_hora, cuota_grupo, comentarios) {
        // AJAX
        $.ajax({
            method: "POST",
            url: "../class/administrador/crear_cuota_diplomado.php",       
            async: false,
            data: {
                nom_cuota: nom_cuota,
                modalidad: modalidad,
                nivel_diplomado: nivel_diplomado,
               
                horas: horas,
               
                cuota_particular: cuota_particular,

                honorario_exp_especialista: honorario_exp_especialista,
                gasto_admin: gasto_admin,
                gasto_computo: gasto_computo,
                rec_min_grupo: rec_min_grupo,
                rec_total_grupo: rec_total_grupo,
                cuota_hora: cuota_hora,
                cuota_grupo: cuota_grupo,
                comentarios: comentarios 
            },
            success: function(data) {  // Respuesta del servidor
                let datos = JSON.parse(data);  // Convertimos la respuesta en un objeto
                //console.log(data); 
    
                
                if (datos.estatus) {
                    Swal.fire({
                        title: datos.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'success',
                         confirmButtonColor: '#28a745' 
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../views/cuota_diplomados.php');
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

    $(document).on("change", "#nivel_diplomado", function(){
        const id_honorario =  $("#nivel_diplomado option:selected").attr("name");
        $("#honorario_exp_especialista").val(id_honorario);
    });

    //muestraTipoDiplomados();
    muestraListaHonorarios()

});