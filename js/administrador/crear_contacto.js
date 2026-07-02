$(document).ready(function(){
        
    function validarDatos(nombre, apellido_paterno, correo){
        // console.log("validarDatos");
        
        const fields = [
            { id: "nombre", value: (nombre||"").trim(), label: "Nombre" },
            { id: "apellido_paterno", value: (apellido_paterno||"").trim(), label: "Apellido paterno" },
            { id: "correo", value: (correo||"").trim(), label: "Correo electrónico" },
        ];

        for (let f of fields) {
            if (f.value === "") {
                $("#" + f.id).focus();
                Swal.fire({
                    title: `"${f.label}" vacío`,
                    text: `Favor de registrar ${f.label.toLowerCase()}`,
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                return false;
            }
        }

        // Validar formato de correo
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test((correo||"").trim())) {
            $("#correo").focus();
            Swal.fire({
                title: 'Formato de correo inválido',
                text: 'Favor de ingresar un correo electrónico válido',
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
            return false;
        }

        return true;
    }
    
    //Boton "Registrar consejo" 
    $("#btn_registrar").on("click", function(){
        // console.log("click");
        let nombre = $("#nombre").val();
        let correo = $("#correo").val();
        let apellido_paterno = $("#apellido_paterno").val();
        let apellido_materno = $("#apellido_materno").val();
        let telefono = $("#telefono").val();
        let institucion = $("#institucion").val();
        let codigo_postal = $("#codigo_postal").val();


        // console.log(nombre);
        if(validarDatos(nombre, apellido_paterno, correo)){
            // console.log("Datos válidos");
            crearContacto(nombre, correo, apellido_paterno, apellido_materno, telefono, institucion, codigo_postal);
        } else {
            // console.log("Datos no válidos");
        }
        /* let fecha_inicio = $("#fecha_inicio").val();
        let fecha_termino = $("#fecha_termino").val();
        let vigente = $("#vigente option:selected").val();
        let observaciones = $("#observaciones").val();  */
        
        /* if(validarDatos(nombre, fecha_inicio, fecha_termino, vigente, observaciones)){
            crearContacto(nombre, fecha_inicio, fecha_termino, vigente, observaciones);
        }  */
        
    });

    //Presionar tecla enter dentro de inputs de formulario, se validan datos
    $("#nombre, #fecha_inicio, #fecha_termino, #vigente, #observaciones").keypress(function(e) {
        var code = (e.keyCode ? e.keyCode : e.which);
        if(code == 13){
            let nombre = $("#nombre").val();
            let correo = $("#correo").val();
            let apellido_paterno = $("#apellido_paterno").val();
            let apellido_materno = $("#apellido_materno").val();
            let telefono = $("#telefono").val();
            let institucion = $("#institucion").val();
            let codigo_postal = $("#codigo_postal").val();
            if(validarDatos(nombre, apellido_paterno, correo)){
                crearContacto(nombre, correo, apellido_paterno, apellido_materno, telefono, institucion, codigo_postal);
            } 
            return false;
        } 
    });


    function crearContacto(nombre, correo, apellido_paterno, apellido_materno, telefono, institucion, codigo_postal){
        // console.log("crearContacto");
        // AJAX
        $.ajax({
            method: "POST",
            url: "../class/administrador/crear_contacto.php",       
            async: false,
            data: {
                nombre: nombre,
                correo: correo,
                apellido_paterno: apellido_paterno,
                apellido_materno: apellido_materno,
                telefono: telefono,
                institucion: institucion,
                codigo_postal: codigo_postal
                
            },
            success: function(data) {  // Respuesta del servidor
                // console.log("Respuesta del servidor: ", data);
                let datos = JSON.parse(data);  // Convertimos la respuesta en un objeto
                if (datos.estatus) {
                    Swal.fire({ 
                        title: datos.mensaje,
                        //text: "Por favor captura un usuario diferente para un registro exitoso.",
                        confirmButtonText: 'Aceptar',
                        icon: 'success',
                         confirmButtonColor: '#28a745'
                    }).then((result) => {
                        if (result.isConfirmed) {          
                            $(location).attr('href','../views/menu_contactos.php');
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