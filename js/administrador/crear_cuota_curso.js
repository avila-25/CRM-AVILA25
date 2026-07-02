$(document).ready(function(){
    /*
    function muestraTipoCursos(){
        let areas_cursos = "";
        let lista_areas = ""; 
        $.ajax({ 
            method: "GET",
            url: "../class/administrador/muestra_lista_cursos.php", 
            async: false,
            success: function(data){
                //alert(data);
                areas_cursos = JSON.parse(data);
            }
        });

        lista_areas = "<option selected='' disabled='' value=''> Elige una opción</option>" + areas_cursos;
        $("#area_tematica").html(lista_areas);
    }    //Fin tipo de cursos 
    */

    function muestraListaHonorarios(){
        let cursos = "";
        let lista_niveles = "";

        $.ajax({
            method: "GET", 
            url: "../class/administrador/busca_honorarios_curso_lista.php",     
            async: false,
            success: function(data){
                cursos = JSON.parse(data);
            }
        });

        lista_niveles = "<option selected='' disabled='' value=''> Elige una opción</option>" + cursos;
        $("#nivel_curso").html(lista_niveles);
    }
                        
    function validarDatos(nom_cuota, modalidad, nivel_curso, horas, cuota_particular, horario_exp_especialista, gasto_admin, gasto_computo, rec_min_grupo, rec_total_grupo, cuota_hora, cuota_grupo, comentarios){
        if(nom_cuota != ""){
            if(modalidad != ""){
                if(nivel_curso != ""){
                   
                            if(horas != ""){
                                
                                    if(cuota_particular != ""){ 

                                                        if(horario_exp_especialista != ""){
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
                    $("#nivel_curso").focus();
                    Swal.fire({
                        title: '"Nivel de curso" no seleccionado',
                        text: "Favor de elegir un nivel del curso",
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
        let nivel_curso = $("#nivel_curso option:selected").val();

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

        //alert(nom_cuota + " - " + modalidad + " - " + monto + " - " + area_tematica + " - " + nivel + " - " + horas + " - " + honorarios + " - " + gasto_admin + " - " + gasto_computo + " - " + recuperacion + " - " + cuota_hora + " - " + vigencia_cuota + " - " + total);
        
        if(validarDatos(nom_cuota, modalidad, nivel_curso, horas, cuota_particular, honorario_exp_especialista, gasto_admin, gasto_computo, rec_min_grupo, rec_total_grupo, cuota_hora, cuota_grupo, comentarios)){
            crearCuota(nom_cuota, modalidad, nivel_curso, horas, cuota_particular, honorario_exp_especialista, gasto_admin, gasto_computo, rec_min_grupo, rec_total_grupo, cuota_hora, cuota_grupo, comentarios);
        }
            
        
    });

    //Presionar tecla enter dentro de inputs de formulario, se validan datos
    $("#nom_cuota, #modalidad, #nivel_curso, #horas, #cuota, #cuota_particular, #honorario_exp_especialista, #gasto_admin, #gasto_computo, #rec_min_grupo, #rec_total_grupo, #cuota_hora, #cuota_grupo, #comentarios").keypress(function(e) {
        var code = (e.keyCode ? e.keyCode : e.which);
        if(code == 13){
            let nom_cuota = $("#nom_cuota").val();
            let modalidad = $("#modalidad option:selected").val();
            let nivel_curso = $("#nivel_curso option:selected").val();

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

            //alert(nom_cuota + " - " + modalidad + " - " + monto + " - " + area_tematica + " - " + nivel + " - " + horas + " - " + honorarios + " - " + gasto_admin + " - " + gasto_computo + " - " + recuperacion + " - " + cuota_hora + " - " + vigencia_cuota + " - " + total);
        
            if(validarDatos(nom_cuota, modalidad, nivel_curso, horas, cuota_particular, honorario_exp_especialista, gasto_admin, gasto_computo, rec_min_grupo, rec_total_grupo, cuota_hora, cuota_grupo, comentarios)){
                crearCuota(nom_cuota, modalidad, nivel_curso, horas, cuota_particular, honorario_exp_especialista, gasto_admin, gasto_computo, rec_min_grupo, rec_total_grupo, cuota_hora, cuota_grupo, comentarios);
            }
            return false;
        } 
    });


    function crearCuota(nom_cuota, modalidad, nivel_curso, horas, cuota_particular, honorario_exp_especialista, gasto_admin, gasto_computo, rec_min_grupo, rec_total_grupo, cuota_hora, cuota_grupo, comentarios) {
        // AJAX
        $.ajax({
            method: "POST",
            url: "../class/administrador/crear_cuota_curso.php",     
            async: false,
            data: {
                nom_cuota: nom_cuota,
                modalidad: modalidad,
                nivel_curso: nivel_curso,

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
                        //text: "Por favor captura un usuario diferente para un registro exitoso.",
                        confirmButtonText: 'Aceptar',
                        icon: 'success',
                         confirmButtonColor: '#28a745'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../views/cuota_cursos.php');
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

    //Muestra el precio del honorario-curso elegido previamente
    
    $(document).on("change", "#nivel_curso", function(){
        const id_honorario =  $("#nivel_curso option:selected").attr("name");
        $("#honorario_exp_especialista").val(id_honorario);
    });

    //muestraTipoCursos();
    muestraListaHonorarios();


});