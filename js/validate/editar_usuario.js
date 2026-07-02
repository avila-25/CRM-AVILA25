$(document).ready(function(){
    var correo_valido = false;

    //Muestra los datos de grado academico del usuario en formulario
    function muestraInfoUsuario(){
        const id = localStorage.getItem("id_usuario");
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST", 
            url: "../class/administrador/muestra_informacion_usuario.php",       
            async: false, 
            data:{
                id_usuario: id  
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                //console.log(data);

                if(datos.estatus){
                
                    //Sección Formulario "Informacion de contacto"
                    $("#nombre").val(datos.nombre);
                    $("#apellido_pat").val(datos.apellido_pat);
                    $("#apellido_mat").val(datos.apellido_mat);
                    $("#curp").val(datos.curp);
                    $("#correo").val(datos.correo);
                    $("#usuario").val(datos.usuario);
                    $("#activo").val(datos.activo);

                    valido = true;
                }else{      //Hubo un error al intentar mostrar la información
                    Swal.fire({
                        title: dato.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/editar_usuario.php');
                        }
                    });
                    valido = false
                }
            }
        });
        return valido;
    }   //FIN 

    function validarCorreo() {
        var correo = $("#correo").val();
        var re = /^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,4}$/i.test(correo);

        if (!re) {   // Correo no válido
            $("#correo_valid").removeClass("d-none color_verde").addClass("color_rojo").text("Correo no válido");
            correo_valido = false;
        } else {   // Correo válido
            $("#correo_valid").removeClass("d-none color_rojo").addClass("color_verde").text("Correo válido");
            correo_valido = true;
        }
    }


    //Presionar tecla enter dentro de inputs de formulario, se validan datos
    $("#nombre, #apellido_pat, #apellido_mat, #curp, #correo, #tipo_usuario, #usuario, #activo, #contrasena, #rep_contrasena").keypress(function(e) {
        var code = (e.keyCode ? e.keyCode : e.which);
        if(code == 13){
            let nombre = $("#nombre").val();
            let apellido_pat = $("#apellido_pat").val();
            let apellido_mat = $("#apellido_mat").val();
            let curp = $("#curp").val();
    
            let correo = $("#correo").val();
            let activo = $("#activo").val();
    
            let usuario = $("#usuario").val();

            if(validarDatos(nombre, apellido_pat, apellido_mat, curp, correo, correo_valido, activo, usuario)){
                actualizarUsuario(nombre, apellido_pat, apellido_mat, curp, correo, activo, usuario);
            }
            return false;
        }
    });

    //Validacion correo en tiempo real, (Lo realiza caracter por caracter al ser ingresados por usuario)
    $("#correo").on("keyup", function() {

        $("#correo_valid").addClass("d-none");
        var re = /([A-Z0-9a-z_-][^@])+?@[^$#<>?]+?\.[\w]{2,4}/.test(this.value); 

        if(!re) {   //Correo no valido
            $("#correo_valid").removeClass("d-none");
            $("#correo_valid").removeClass("color_verde");
            $("#correo_valid").addClass("color_rojo");
            $("#correo_valid").text("Correo no válido");
            correo_valido = false;

        } else {   //Correo es valido
            $("#correo_valid").removeClass("d-none");
            $("#correo_valid").addClass("color_verde");
            $("#correo_valid").removeClass("color_rojo");
            $("#correo_valid").text("Correo válido");
            correo_valido = true;
        }
    });  //Fin validacion correo en tiempo real


    //Obtiene datos de inputs, valida y envia datos a backend para su verificacion de registro de usuario (crear cuenta)
    function validarDatos(nombre, apellido_pat, apellido_mat, curp, correo, correo_valido, activo, usuario){
        let respuesta = false;
        //alert("Nombre -> " + nombre + " 1er Apellido -> " + apellido_pat + " 2do Apellido -> " + apellido_mat + " Correo -> " + correo + " tipo_usuario -> " + tipo_usuario + " Usuario -> " + usuario + " Contraseña -> " + contrasena + " REP_Contraseña -> " + rep_contrasena);
        if(nombre != ""){                                     //Validando campo nombre no sea vacio
            if(apellido_pat != ""){                               //Validando campo apellido paterno no sea vacio
                if(apellido_mat != ""){                              //Validando campo apellido materno
                    if(curp != ""){                                      //Validando CURP no sea vacio
                        if(correo != ""){                                   //Validando campo correo no sea vacio
                            if(correo_valido){                                  //Validando que el email sea valido
                                //if(tipo_usuario != ""){                              //Validando que la tipo_usuario no sea vacia
                                    if(usuario != ""){                                   //Validando Usuario no sea vacio
                                        if(usuario.length >= 8 && usuario.length <= 16){             //Validando tamaño usuario
                                            
                                            respuesta = true;
                                                            
                                        }else{
                                            $("#usuario").focus();
                                            Swal.fire({
                                                title: '"Usuario" incompleto',
                                                text: "El usuario debe contener entre 8 y 16 caracteres, favor de verificarlo.",
                                                confirmButtonText: 'Aceptar',
                                                icon: 'error',
                                                confirmButtonColor: '#dc3741'
                                            });
                                        }
                                    }else{          //Usuario vacio
                                        $("#usuario").focus();
                                        Swal.fire({
                                            title: '"Usuario" vacío',
                                            text: "Favor de registrar el nombre de usuario.",
                                            confirmButtonText: 'Aceptar',
                                            icon: 'error',
                                            confirmButtonColor: '#dc3741'
                                        });
                                    }
                                /*
                                }else{    //tipo_usuario vacio
                                    $("#tipo_usuario").focus();
                                    Swal.fire({
                                        title: '"Tipo de usuario" no seleccionado',
                                        text: "Favor de elegir el tipo de usuario.",
                                        confirmButtonText: 'Aceptar',
                                        icon: 'error',
                                        confirmButtonColor: '#dc3741'
                                    });
                                } 
                                */
                            }else{    //Correo no es valido
                                $("#correo").focus();
                                Swal.fire({
                                    title: 'Correo no es válido ',
                                    text: "Favor de registrar un correo válido.",
                                    confirmButtonText: 'Aceptar',
                                    icon: 'error',
                                    confirmButtonColor: '#dc3741'
                                });
                            }
                        }else{    //Correo vacio
                            $("#correo").focus();
                            Swal.fire({
                                title: '"Correo" vacío',
                                text: "Favor de registrar el correo.",
                                confirmButtonText: 'Aceptar',
                                icon: 'error',
                                confirmButtonColor: '#dc3741'
                            });
                        }
                    }else{    //CURP vacio
                        $("#curp").focus();
                        Swal.fire({
                            title: '"CURP" vacío',
                            text: "Favor de registrar el CURP.",
                            confirmButtonText: 'Aceptar',
                            icon: 'error',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                }else{    //Apellido Materno vacio
                    $("#apellido_mat").focus();
                    Swal.fire({
                        title: '"Segundo Apellido" vacío',
                        text: "Favor de registrar el apellido.",
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#dc3741'
                    });
                }
            }else{    //Apellido Paterno vacio
                $("#apellido_pat").focus();
                Swal.fire({
                    title: '"Primer Apellido" vacío',
                    text: "Favor de registrar el apellido.",
                    confirmButtonText: 'Aceptar',
                    icon: 'error',
                    confirmButtonColor: '#dc3741'
                }); 
            }
        }else{    //Nombre vacio
            $("#nombre").focus();
            Swal.fire({
                title: '"Nombre" vacío',
                text: "Favor de registrar el nombre.",
                confirmButtonText: 'Aceptar',
                icon: 'error',
                confirmButtonColor: '#dc3741'
            });
        }
        return respuesta;
    }

    function actualizarUsuario(nombre, apellido_pat, apellido_mat, curp, correo, activo, usuario) {
        const id = localStorage.getItem("id_usuario");
        // AJAX
        $.ajax({
            method: "POST",
            url: "../class/administrador/actualizar_usuario.php",    
            async: false,
            data: {
                id_usuario: id,
                nombre: nombre,
                ape_paterno: apellido_pat,
                ape_materno: apellido_mat,
                curp: curp,
                email: correo,
                activo: activo,
                user: usuario
            },
            success: function(data) {  // Respuesta del servidor
                
                let datos = JSON.parse(data);  // Convertimos la respuesta en un objeto
                //console.log(data); 

                // Si usuario ya existe en la BD
                if (datos.mensaje == "usuario_existe") { 
                    $("#registerUser").focus();
                    Swal.fire({
                        title: 'El usuario "' + usuario + '" ya existe en el sistema',
                        text: "Por favor captura un usuario diferente para un registro exitoso.",
                        confirmButtonText: 'Aceptar',
                        icon: 'info',
                        confirmButtonColor: '#dc3741'
                    });
                }
                // Si el usuario se agregó correctamente en la BD
                else if (datos.estatus) {
                    Swal.fire({
                        title: 'Usuario actualizado exitosamente',
                        confirmButtonText: 'Aceptar',
                        icon: 'success',
                        confirmButtonColor: '#28a745'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $(location).attr('href', 'editar_usuario.php');
                        }
                    });
                }
                // Si el correo ya existe en la BD
                else if (datos.mensaje == "correo_existe") {
                    Swal.fire({
                        title: 'El correo ya existe en el sistema',
                        text: "El usuario con correo " + correo + " ya existe en el sistema.",
                        confirmButtonText: 'Aceptar',
                        icon: 'info',
                        confirmButtonColor: '#dc3741'
                    });
                }
                // Si hay un error general en el sistema
                else if (datos.mensaje == "error") {
                    Swal.fire({
                        title: 'ERROR, se ha producido un error en el sistema',
                        text: 'Favor de intentarlo más tarde.',
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    });
                }
                // Si el CURP ya existe en el sistema
                else if (datos.mensaje == "curp_existe") {
                    Swal.fire({
                        title: 'Ya existe una cuenta creada con este CURP',
                        text: "Favor de verificarlo.",
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    });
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
    /*
    function RolUsuario(){
        $.ajax({
            method: "GET",
            url: "../class/busca_rol_registrar_usuario.php",
            async: false,
            success: function(data){
                //alert(data);
                let lista_rol = JSON.parse(data);
                $("#tipo_usuario").html(lista_rol);
            }
        });
    }
    */

    //Boton "Registrar Usuario"
    $("#btn_regis_user").on("click", function(){
        let nombre = $("#nombre").val();
        let apellido_pat = $("#apellido_pat").val();
        let apellido_mat = $("#apellido_mat").val();
        let curp = $("#curp").val();
        let correo = $("#correo").val();
        let activo = $("#activo").val();

	    let usuario = $("#usuario").val();

        if(validarDatos(nombre, apellido_pat, apellido_mat, curp, correo, correo_valido, activo, usuario)){
            actualizarUsuario(nombre, apellido_pat, apellido_mat, curp, correo, activo, usuario);
        }
    });

    //Boton "Regresar"
    $("#btn_regresar").on("click", function(){
        $(location).attr("href","menu_usuarios.php");
    })
    if (window.location.pathname.includes('registrar_usuario.php')) {
        RolUsuario();
    }

     muestraInfoUsuario();
     validarCorreo();

});