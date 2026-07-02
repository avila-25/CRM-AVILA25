$(document).ready(function(){
    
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


    //Muestra los datos de grado academico del usuario en formulario
    function muestraInfoCursoInicial(){
        const id_curso = localStorage.getItem("id_curso");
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
                    $("#modalidad").val(datos.modalidad);
                    $("#programa").val(datos.programa);
                    $("#temario").val(datos.fk_id_curso);
                    $("#monto").val(datos.monto);
                    $("#siglas").val(datos.siglas);
                    $("#cuota").val(datos.fk_id_cuota);
                    $("#observaciones").val(datos.observaciones);
                    
                    valido = true;
                }else{      //Hubo un error al intentar mostrar la información
                    Swal.fire({
                        title: dato.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/editar_curso_inicial_admin.php');
                        }
                    });
                    valido = false
                }
            }
        });
        return valido;
    }   //FIN muestraGradosAcademicos()

    function validarDatos(nombre, clave, modalidad, programa, id_temario, id_cuota, observaciones){
  
        if(nombre != ""){
            if(clave != ""){
                if(modalidad != ""){
                    if(id_temario != ""){
                        if(programa != ""){
                            if(id_cuota != ""){
                                return true;
                            }else{      
                                $("#cuota").focus();
                                Swal.fire({
                                    title: '"Cuota" no seleccionada',
                                    text: "Favor de seleccionar la cuota",
                                    confirmButtonText: 'Aceptar',
                                    icon: 'warning',
                                    confirmButtonColor: '#dc3741'
                                });
                            }
                        }else{     
                            $("#programa").focus();
                            Swal.fire({
                                title: '"Programa" no seleccionado',
                                text: "Favor de seleccionar el programa",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }
                    }else{   
                        $("#temario").focus();
                        Swal.fire({
                            title: '"temario" no seleccionado',
                            text: "Favor de seleccionar el temario",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                }else{     
                    $("#modalidad").focus();
                    Swal.fire({
                        title: '"Modalidad" no seleccionada',
                        text: "Favor de elegir la modalidad",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }
            }else{    
                $("#clave").focus();
                Swal.fire({
                    title: '"Clave" vacía',
                    text: "Favor de registrar la clave",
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
        return false;
    }


    //Boton "Actualizar" 
    $("#btn_registrar").on("click", function(){
        let nombre = $("#nombre").val();
        let clave = $("#clave").val();
        let modalidad = $("#modalidad option:selected").val();
        let id_temario = $("#temario option:selected").val();
        let programa = $("#programa option:selected").val();
        let siglas = $("#siglas").val();
        let id_cuota = $("#cuota option:selected").val();
        let observaciones = $("#observaciones").val(); 
        
        if(validarDatos(nombre, clave, modalidad, programa, id_temario, id_cuota, observaciones)){
            actualizarCursoInicial(nombre, clave, modalidad, programa, id_temario, siglas, id_cuota, observaciones);
        }
        
    });

    //Presionar tecla enter dentro de inputs de formulario, se validan datos
    $("#nombre, #clave, #temario, #modalidad, #programa, #siglas, #cuota, #observaciones").keypress(function(e) {
        var code = (e.keyCode ? e.keyCode : e.which);
        if(code == 13){
            let nombre = $("#nombre").val();
            let clave = $("#clave").val();
            let modalidad = $("#modalidad option:selected").val();
            let programa = $("#programa option:selected").val();
            let id_temario = $("#temario option:selected").val();
            let siglas = $("#siglas").val();
            let id_cuota = $("#cuota option:selected").val();
            let observaciones = $("#observaciones").val(); 

            //alert(nom_cuota + " - " + modalidad + " - " + monto + " - " + area_tematica + " - " + nivel + " - " + horas + " - " + honorarios + " - " + gasto_admin + " - " + gasto_computo + " - " + recuperacion + " - " + cuota_hora + " - " + vigencia_cuota + " - " + total);

            if(validarDatos(nombre, clave, modalidad, programa, id_temario, id_cuota, observaciones)){
                actualizarCursoInicial(nombre, clave, modalidad, programa, id_temario, siglas, id_cuota, observaciones);
            }
            return false;
        } 
    });


    function actualizarCursoInicial(nombre, clave, modalidad, programa, id_temario, siglas, id_cuota, observaciones) {
        const id_curso = localStorage.getItem("id_curso");
        // AJAX
        $.ajax({
            method: "POST",
            url: "../class/administrador/actualizar_curso_inicial_admin.php",        
            async: false,
            data: {
                id_curso: id_curso,
                nombre: nombre,
                clave: clave,
                modalidad: modalidad,
                programa: programa,
                id_temario: id_temario,
                siglas: siglas,
                id_cuota: id_cuota,
                observaciones: observaciones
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
                        if (result.isConfirmed) {          //Si usuario confirmas
                            $(location).attr('href','../views/menu_curso_inicial_admin.php');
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

    muestraCursos(); 
    muestraCuotas();
    muestraInfoCursoInicial();

});