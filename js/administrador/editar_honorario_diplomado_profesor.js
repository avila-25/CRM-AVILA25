$(document).ready(function() {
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

    //Muestra los datos de grado academico del usuario en formulario
    function muestraInfoHonorarioProf(){
        const id_cuota = localStorage.getItem("id_cuota");
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST", 
            url: "../class/administrador/muestra_informacion_honorario_diplomado.php",        
            async: false, 
            data:{
                id_cuota: id_cuota 
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                //console.log(data);
                
                if(datos.estatus){
                   
                    //Sección Formulario "Informacion de contacto"
                    $("#nombre").val(datos.nombre);
                    $("#modalidad").val(datos.modalidad);
                    $("#tipo_experto").val(datos.tipo_experto);
                    $("#categoria").val(datos.categoria);
                    $("#hon_hora_curso").val(datos.hon_hora_curso);
                    $("#codigo_tarifa").val(datos.codigo_tarifa);
                    $("#comentarios").val(datos.comentarios);

                    valido = true;
                }else{      //Hubo un error al intentar mostrar la información
                    Swal.fire({
                        title: dato.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/editar_honorario_diplomado_experto.php');
                        }
                    });
                    valido = false
                }
            }
        });
        return valido;
    }   //FIN


    function validarDatos(nombre ,modalidad, tipo_experto, categoria, hon_hora_curso, codigo_tarifa, comentarios){
        if(nombre != ""){
            if(modalidad != ""){
                if(tipo_experto != ""){
                
                        if(categoria != ""){ 
                            if(hon_hora_curso != ""){
                                if(codigo_tarifa != "" && codigo_tarifa != null){ 
                                    return true;
                                }else{    
                                    $("#codigo_tarifa").focus();
                                    Swal.fire({
                                        title: '"Código tarifa" no seleccionado',
                                        text: "Favor de elegir el código tarifa",
                                        confirmButtonText: 'Aceptar',
                                        icon: 'warning',
                                        confirmButtonColor: '#dc3741'
                                    });
                                }
                            }else{      
                                $("#hon_hora_curso").focus();
                                Swal.fire({
                                    title: '"Honorario hora/curso" vacío',
                                    text: "Favor de registrar el honorario hora/curso",
                                    confirmButtonText: 'Aceptar',
                                    icon: 'warning',
                                    confirmButtonColor: '#dc3741'
                                });
                            }
                        
                        }else{      
                            $("#categoria").focus();
                            Swal.fire({
                                title: '"Categoría" no seleccionada',
                                text: "Favor de seleccionar la categoría",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }
                    
                }else{   
                    $("#tipo_experto").focus();
                    Swal.fire({
                        title: '"Tipo de experto" no seleccionada',
                        text: "Favor de seleccionar el tipo de experto",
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
            $("#nombre").focus();
            Swal.fire({
                title: '"Nombre" vacío',
                text: "Favor de registrar el nombre",
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
        }
        return false
    }

    
    //Boton "Registrar Honorario" 
    $("#btn_registrar_honrario").on("click", function(){
        let nombre = $("#nombre").val();
        let modalidad = $("#modalidad option:selected").val();
        let tipo_experto = $("#tipo_experto option:selected").val();

        let categoria = $("#categoria option:selected").val();
        let hon_hora_curso = $("#hon_hora_curso").val();
        let codigo_tarifa = $("#codigo_tarifa").val();
        let comentarios = $("#comentarios").val();
        
        if(validarDatos(nombre ,modalidad, tipo_experto, categoria, hon_hora_curso, codigo_tarifa, comentarios)){
            actualizarHonorario(nombre ,modalidad, tipo_experto, categoria, hon_hora_curso, codigo_tarifa, comentarios);
        }
        
    });

    //Presionar tecla enter dentro de inputs de formulario, se validan datos
    $("#nombre, #modalidad, #tipo_experto, #categoria, #hon_hora_curso, #codigo_tarifa, #comentarios").keypress(function(e) {
        var code = (e.keyCode ? e.keyCode : e.which);
        if(code == 13){
            let nombre = $("#nombre").val();
            let modalidad = $("#modalidad option:selected").val();
            let tipo_experto = $("#tipo_experto option:selected").val();

            let categoria = $("#categoria option:selected").val();
            let hon_hora_curso = $("#hon_hora_curso").val();
            let codigo_tarifa = $("#codigo_tarifa option:selected").val();
            let comentarios = $("#comentarios").val();
            
            if(validarDatos(nombre ,modalidad, tipo_experto, categoria, hon_hora_curso, codigo_tarifa, comentarios)){
                crearHonorario(nombre ,modalidad, tipo_experto, categoria, hon_hora_curso, codigo_tarifa, comentarios);
            }
            return false;
        } 
    });


    function actualizarHonorario(nombre ,modalidad, tipo_experto, categoria, hon_hora_curso, codigo_tarifa, comentarios) {
        const id_cuota = localStorage.getItem("id_cuota");
        // AJAX
        $.ajax({ 
            method: "POST",
            url: "../class/administrador/actualizar_honorario_diplomado_profesor.php",       
            async: false,
            data: {
                id_cuota: id_cuota,
                nombre: nombre,
                modalidad: modalidad,
                tipo_experto: tipo_experto,
        
                categoria: categoria,
                hon_hora_curso: hon_hora_curso,
                codigo_tarifa: codigo_tarifa,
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
                            $(location).attr('href','../views/editar_honorario_diplomado_experto.php');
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

    //Boton "Regresar"
    $("#btn_regresar").on("click", function(){
        $(location).attr("href","menu_honorarios_diplomados_instructores.php"); 
    })

    muestraInfoHonorarioProf();
    
});