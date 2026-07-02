$(document).ready(function(){
        
    function validarDatos(nombre){
        // console.log("validarDatos");
        if(nombre != ""){
            return true;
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
        // console.log("click");
        let nombre = $("#nombre").val();
        let correo = $("#correo").val();
        // console.log(nombre);
        if(validarDatos(nombre)){
            // console.log("Datos válidos");
            crearInstitucion(nombre, correo);
        } else {
            // console.log("Datos no válidos");
        }
        /* let fecha_inicio = $("#fecha_inicio").val();
        let fecha_termino = $("#fecha_termino").val();
        let vigente = $("#vigente option:selected").val();
        let observaciones = $("#observaciones").val();  */
        
        /* if(validarDatos(nombre, fecha_inicio, fecha_termino, vigente, observaciones)){
            crearInstitucion(nombre, fecha_inicio, fecha_termino, vigente, observaciones);
        }  */
        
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

            if(validarDatos(nombre)){
                crearInstitucion(nombre);
            } 
            return false;
        } 
    });


    function crearInstitucion(nombre, correo){
        // console.log("crearInstitucion");
        // AJAX
        $.ajax({
            method: "POST",
            url: "../class/administrador/crear_institucion.php",       
            async: false,
            data: {
                nombre: nombre,
                correo: correo
            },
            success: function(data) {  // Respuesta del servidor
                // console.log("Respuesta del servidor: ", data);
                let datos = JSON.parse(data);  // Convertimos la respuesta en un objeto
                //// console.log(data); 
                if (datos.estatus) {
                    Swal.fire({ 
                        title: datos.mensaje,
                        //text: "Por favor captura un usuario diferente para un registro exitoso.",
                        confirmButtonText: 'Aceptar',
                        icon: 'success',
                         confirmButtonColor: '#28a745'
                    }).then((result) => {
                        if (result.isConfirmed) {          
                            $(location).attr('href','../views/menu_institucion.php');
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
                // console.log("Fin respuesta del servidor");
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


});