$(document).ready(function(){
    var correo_valido = false;

    //Presionar tecla enter dentro de inputs de formulario, se validan datos
    $("#nombre, #apellido_pat, #apellido_mat, #curp, #correo, #tipo_usuario, #usuario, #contrasena, #rep_contrasena").keypress(function(e) {
        var code = (e.keyCode ? e.keyCode : e.which);
        if(code == 13){
            let nombre = $("#nombre").val();
            let apellido_pat = $("#apellido_pat").val();
            let apellido_mat = $("#apellido_mat").val();
            let curp = $("#curp").val();
    
            let correo = $("#correo").val();
            let tipo_usuario = $("#tipo_usuario").val();
    
            let usuario = $("#usuario").val();
            let contrasena = $("#contrasena").val();
            let rep_contrasena = $("#rep_contrasena").val();

            if(validarDatos(nombre, apellido_pat, apellido_mat, curp, correo, correo_valido, tipo_usuario, usuario, contrasena, rep_contrasena)){
                crearUsuario(nombre, apellido_pat, apellido_mat, curp, correo, tipo_usuario, usuario, contrasena,  tipo_pago);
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
    function validarDatos(nombre, apellido_pat, apellido_mat, curp, correo, correo_valido, tipo_usuario, usuario, contrasena, rep_contrasena){
        let respuesta = false;
        //alert("Nombre -> " + nombre + " 1er Apellido -> " + apellido_pat + " 2do Apellido -> " + apellido_mat + " Correo -> " + correo + " tipo_usuario -> " + tipo_usuario + " Usuario -> " + usuario + " Contraseña -> " + contrasena + " REP_Contraseña -> " + rep_contrasena);
        if(nombre != ""){                                     //Validando campo nombre no sea vacio
            if(apellido_pat != ""){                               //Validando campo apellido paterno no sea vacio
                if(apellido_mat != ""){                              //Validando campo apellido materno
                    if(curp != ""){                                      //Validando CURP no sea vacio
                        if(correo != ""){                                   //Validando campo correo no sea vacio
                            if(correo_valido){                                  //Validando que el email sea valido
                                if(tipo_usuario != ""){                              //Validando que la tipo_usuario no sea vacia
                                    if(usuario != ""){                                   //Validando Usuario no sea vacio
                                        if(usuario.length >= 8 && usuario.length <= 16){             //Validando tamaño usuario
                                            if(contrasena != ""){                                //Contraseña no sea vacia
                                                if(contrasena.length >= 8 && contrasena.length <= 16){                           //Validando campo contraseña contenga minimo 8 caracteres y maximo 16  
                                                    if(rep_contrasena != ""){                                  //Contraseña repetida no sea vacia
                                                        if(rep_contrasena.length >= 8){                             //Validando campo contraseña repetida contenga minimo 8 caracteres
                                                            if(contrasena === rep_contrasena){                          //Validando campo contraseña coincidan con repeticion de contraseña
                                                                respuesta = true;
                                                            }else{
                                                                $("#rep_contrasena").focus();
                                                                Swal.fire({
                                                                    title: 'La "Contraseña" y "Confirmación de contraseña" no coinciden',
                                                                    text: "Favor de registrar nuevamente las contraseñas y verificar que sean iguales.",
                                                                    confirmButtonText: 'Aceptar',
                                                                    icon: 'warning',
                                                                    confirmButtonColor: '#dc3741'
                                                                });
                                                            }   //Fin Validacion contraseñas coincidan (sean iguales
                                                        }else{      //REpetir contraseña no contiene el minimo de caracteres
                                                            $("#rep_contrasena").focus();
                                                            Swal.fire({
                                                                title: '"Repetir contraseña" sin mínimo de caracteres',
                                                                text: "Favor de registrar la contraseña con un mínimo 8 caracteres.",
                                                                confirmButtonText: 'Aceptar',
                                                                icon: 'error',
                                                                confirmButtonColor: '#dc3741'
                                                            });
                                                        }
                                                    }else{        //repetir contraseña vacia
                                                        $("#rep_contrasena").focus();
                                                        Swal.fire({
                                                            title: '"Repetir contraseña" vacía',
                                                            text: "Favor de registrar la contraseña con mínimo 8 caracteres.",
                                                            confirmButtonText: 'Aceptar',
                                                            icon: 'error',
                                                            confirmButtonColor: '#dc3741'
                                                        });
                                                    }
                                                }else{
                                                    $("#contrasena").focus();
                                                    Swal.fire({
                                                        title: '"Contraseña" incompleta',
                                                        text: "La contraseña debe contener entro 8 y 16 carateres, favor de verificarlo.",
                                                        confirmButtonText: 'Aceptar',
                                                        icon: 'error',
                                                        confirmButtonColor: '#dc3741'
                                                    });
                                                }
                                            }else{        //Contraseña vacia
                                                $("#contrasena").focus();
                                                Swal.fire({
                                                    title: '"Contraseña" vacía',
                                                    text: "Favor de registrar la contraseña con mínimo 8 caracteres.",
                                                    confirmButtonText: 'Aceptar',
                                                    icon: 'error',
                                                    confirmButtonColor: '#dc3741'
                                                });
                                            }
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

    function crearUsuario(nombre, apellido_pat, apellido_mat, curp, correo, tipo_usuario, usuario, contrasena, tipo_pago) {
        // AJAX
        $.ajax({
            method: "POST",
            url: "../class/crear_usuario_bd.php",  
            async: false,
            data: {
                nombre: nombre,
                ape_paterno: apellido_pat,
                ape_materno: apellido_mat,
                curp: curp,
                email: correo,
                tipo_usuario: tipo_usuario,
                user: usuario,
                password: contrasena,
                tipo: tipo_pago
            },
            success: function(data) {  // Respuesta del servidor
                let datos = JSON.parse(data);  // Convertimos la respuesta en un objeto
                console.log(data); 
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
                else if (datos.mensaje == "usuario_agregado") {
                    Swal.fire({
                        title: 'Se ha creado la cuenta de "' + usuario + '" de forma exitosa',
                        confirmButtonText: 'Aceptar',
                        icon: 'success',
                        confirmButtonColor: '#28a745'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $(location).attr('href', 'inicio.php');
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

    //Boton "Registrar Usuario"
    $("#btn_regis_user").on("click", function(){
        let nombre = $("#nombre").val();
        let apellido_pat = $("#apellido_pat").val();
        let apellido_mat = $("#apellido_mat").val();
        let curp = $("#curp").val();
        let correo = $("#correo").val();
        let tipo_usuario = $("#tipo_usuario option:selected").val();
	    let usuario = $("#usuario").val();
        let contrasena = $("#contrasena").val();
        let rep_contrasena = $("#rep_contrasena").val();
        let tipo_pago = $("#clasificacion option:selected").val();

        if(validarDatos(nombre, apellido_pat, apellido_mat, curp, correo, correo_valido, tipo_usuario, usuario, contrasena, rep_contrasena)){
            crearUsuario(nombre, apellido_pat, apellido_mat, curp, correo, tipo_usuario, usuario, contrasena, tipo_pago);
        }
    });

    //Boton "Regresar"
    $("#btn_regresar").on("click", function(){
        $(location).attr("href","inicio.php");
    })
    if (window.location.pathname.includes('registrar_usuario.php')) {
        RolUsuario();
    }

});