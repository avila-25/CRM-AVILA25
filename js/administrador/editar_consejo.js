$(document).ready(function(){

    //Muestra los datos de grado academico del usuario en formulario
    function muestraInfoConsejo(){
        const id_consejo = localStorage.getItem("id_consejo");
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST", 
            url: "../class/administrador/muestra_informacion_consejo.php",       
            async: false, 
            data:{
                id_consejo: id_consejo  
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                //console.log(data);

                if(datos.estatus){
                
                    //Sección Formulario "Informacion de contacto"
                    $("#nombre").val(datos.nombre);
                    $("#fecha_inicio").val(datos.fecha_inicio);
                    $("#fecha_termino").val(datos.fecha_termino);
                    $("#vigente").val(datos.vigente);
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
                            $(location).attr('href','../vistas/ver_consejo.php');
                        }
                    });
                    valido = false
                }
            }
        });
        return valido;
    }   //FIN muestraGradosAcademicos()

    function validarDatos(nombre, fecha_inicio, fecha_termino, vigente, observaciones){
        if(nombre != ""){
            if(fecha_inicio != ""){
                if(fecha_termino != ""){
                    if(vigente != ""){
                        return true;
                    }else{      
                        $("#vigente").focus();
                        Swal.fire({
                            title: '"Vigencia" no seleccionada',
                            text: "Favor de seleccionar la vigencia",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                }else{     
                    $("#fecha_termino").focus();
                    Swal.fire({
                        title: '"Fecha de termino" no seleccionada',
                        text: "Favor de seleccionar la fecha de termino",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }
            }else{   
                $("#fecha_inicio").focus();
                Swal.fire({
                    title: '"Fecha de inicio" no seleccionada',
                    text: "Favor de seleccionar la fecha de inicio",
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

    //Boton "Registrar consejo" 
    $("#btn_registrar").on("click", function(){
        let nombre = $("#nombre").val();
        let fecha_inicio = $("#fecha_inicio").val();
        let fecha_termino = $("#fecha_termino").val();
        let vigente = $("#vigente option:selected").val();
        let observaciones = $("#observaciones").val(); 
        
        if(validarDatos(nombre, fecha_inicio, fecha_termino, vigente, observaciones)){
            actualizarConsejo(nombre, fecha_inicio, fecha_termino, vigente, observaciones);
        } 
    });

    //Presionar tecla enter dentro de inputs de formulario, se validan datos
    $("#nombre, #fecha_inicio, #fecha_termino, #vigente, #observaciones").keypress(function(e) {
        var code = (e.keyCode ? e.keyCode : e.which);
        if(code == 13){
            let nombre = $("#nombre").val();
            let fecha_inicio = $("#fecha_inicio").val();
            let fecha_termino = $("#fecha_termino").val();
            let vigente = $("#vigente option:selected").val();
            let observaciones = $("#observaciones").val(); 
            
            if(validarDatos(nombre, fecha_inicio, fecha_termino, vigente, observaciones)){
                actualizarConsejo(nombre, fecha_inicio, fecha_termino, vigente, observaciones);
            } 
            return false;
        } 
    });


    function actualizarConsejo(nombre, fecha_inicio, fecha_termino, vigente, observaciones) {
        const id_consejo = localStorage.getItem("id_consejo");

        // AJAX
        $.ajax({
            method: "POST",
            url: "../class/administrador/actualizar_consejo.php",        
            async: false,
            data: {
                id_consejo: id_consejo,
                nombre: nombre,
                fecha_inicio: fecha_inicio,
                fecha_termino: fecha_termino,
                vigente: vigente,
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
                        if (result.isConfirmed) {          
                            $(location).attr('href','../views/menu_consejo.php');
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
    muestraInfoConsejo();
});
