$(document).ready(function(){
    var correo_valido = false;

    //Presionar tecla enter dentro de inputs de formulario, se validan datos
    $("#nombre, #apellido_pat, #apellido_mat, #curp, #correo, #clasificación, #usuario, #contrasena, #rep_contrasena").keypress(function(e) {
        var code = (e.keyCode ? e.keyCode : e.which); 
        if(code == 13){ 
            let nombre = $("#nombre").val();
            let apellido_pat = $("#apellido_pat").val();
            let apellido_mat = $("#apellido_mat").val();
            let curp = $("#curp").val();
            let correo = $("#correo").val();    
            let clasificacion = $("#clasificacion option:selected").val();  
            let usuario = $("#usuario").val();
            let contrasena = $("#contrasena").val();
            let rep_contrasena = $("#rep_contrasena").val();

            if(validarDatos(nombre, apellido_pat, apellido_mat, curp, correo, correo_valido, clasificacion, usuario, contrasena, rep_contrasena)){
                crearExperto(nombre, apellido_pat, apellido_mat, curp, correo, clasificacion, usuario, contrasena);
            }
            return false; 
        }  

    });

    $("#nombre, #apellido_pat, #apellido_mat, #curp, #correo, #clasificación, #usuario, #contrasena, #rep_contrasena").keypress(function(e) {
        var code = (e.keyCode ? e.keyCode : e.which); 
        if(code == 13){ 
            submitForm();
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
    function validarDatos(nombre, apellido_pat, apellido_mat, curp, correo, correo_valido, clasificacion, usuario, contrasena, rep_contrasena){

        let respuesta = false;
        //alert("Nombre -> " + nombre + " 1er Apellido -> " + apellido_pat + " 2do Apellido -> " + apellido_mat + " Correo -> " + correo + " Usuario -> " + usuario + " Contraseña -> " + contrasena + " REP_Contraseña -> " + rep_contrasena);
        if(nombre != ""){                                     //Validando campo nombre no sea vacio
            if(apellido_pat != ""){                               //Validando campo apellido paterno no sea vacio
                if(apellido_mat != ""){                              //Validando campo apellido materno
                    if(curp != ""){                                      //Validando CURP no sea vacio
                        if(correo != ""){                                   //Validando campo correo no sea vacio
                            if(correo_valido){                                  //Validando que el email sea valido
                                if(clasificacion){                                  //Validando que el email sea valido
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
                                }else{          //Clasifiacion vacio
                                    $("#clasificacion").focus();
                                    Swal.fire({
                                        title: '"Clasificación" no seleccionada',
                                        text: "Favor de seleccionar una clasificación.",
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

    function crearExperto(nombre, apellido_pat, apellido_mat, curp, correo, clasificacion, usuario, contrasena, confirmarRol = false){

        // AJAX
        $.ajax({
            method:"POST",
            url: "../class/crear_experto.php",    
            async: false,   
            data:{ 
                nombre: nombre,
                ape_paterno: apellido_pat,
                ape_materno: apellido_mat,
                curp: curp,
                email: correo, 
                clasificacion: clasificacion,
                user: usuario, 
                password: contrasena,
                confirmar_rol: confirmarRol
            },  
            success: function(data){  //Respuesta servidor 
                let datos = JSON.parse(data);       //Objeto compuesto de la siguiente manera {"estatus":false,"mensaje":"curp_existe"}
                //alert(data);
                if(datos.mensaje == "usuario_existe"){    //Usuario ya existe en sistema
                    $("#usuario").focus(); 
                    Swal.fire({
                        title: 'El usuario "'+ usuario +'" ya existe en sistema',
                        text: "Por favor captura un usuario diferente para un registro exitoso.",
                        confirmButtonText: 'Aceptar',
                        icon: 'info',
                        confirmButtonColor: '#dc3741'
                    })
                    //Si usuario se agrego en BD exitosamente
                } else if(datos.mensaje == "correo_existe"){    //Usuario ya existe en sistema 
                    //$("#correo").focus(); 
                    Swal.fire({
                        title: 'El correo existe en el sistema.',
                        text: "El usuario con correo " + correo + " ya existe en el sistema'. Favor de registrar otro correo",
                        confirmButtonText: 'Aceptar',
                        icon: 'info',
                        confirmButtonColor: '#dc3741'
                    })
                } else if(datos.mensaje == "curp_existe_como_revisor"){    //Usuario ya existe en sistema
                    Swal.fire({
                        title: 'El CURP existe en el sistema.',
                        text: "El usuario con CURP " + curp + " ya existe como 'Experto especialista'. Favor de verificarlo",
                        confirmButtonText: 'Aceptar',
                        icon: 'info',
                        confirmButtonColor: '#dc3741'
                    })
                } else if(datos.mensaje == "experto_agregado"){ //Usuario agregado como revisor correctamente
                    Swal.fire({
                        title: 'Se ha creado la cuenta de "'+ usuario +'" de forma exitosa',
                        confirmButtonText: 'Aceptar',
                        icon: 'success', 
                        confirmButtonColor: '#28a745'
                    }).then((result) => { 
                        if (result.isConfirmed) {
                            $(location).attr('href','inicio.php');
                        }
                    });
                }else if(datos.mensaje == "error"){ //error al intentar registro en BD
                    Swal.fire({
                        title: 'ERROR, se ha producido un error en el sistema, favor de intentarlo más tarde.',
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    })
                }
                else if(datos.mensaje == "curp_existe_otro_rol"){ //El rol existe con otro rol
                    let title = 'EL usuario ya existe con otro rol.';
                    let text = '';

                    if(datos.rol_existente['nombre_rol'] === null){
                        text = "El CURP: " + datos.rol_existente['curp'] + " está registrado pero no tiene un rol asignado. ¿Desea asignarle el rol de 'Revisor'?";
                    } else {
                        text = "El CURP: " + datos.rol_existente['curp']+ " está registrado con el rol:  " + datos.rol_existente['nombre_rol'] + " ¿Desea agregar al usuario como 'Experto especialista'?";
                    }
                    Swal.fire({
                        title: 'El usuario ya existe.',
                        text: text,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Sí, actualizar rol',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Enviar confirmación al servidor via AJAX
                            $.ajax({
                                url: '../class/actualizar_rol_experto.php',  
                                type: 'POST',
                                data: {
                                    curp: datos.rol_existente['curp'],
                                    confirmado: 1,
                                    clasificacion: clasificacion
                                },
                                success: function(actualizacion) {
                                    let info = JSON.parse(actualizacion);
                                    //El usuario fue agregado como revisor
                                    if (info.mensaje == "usuario_actualizado") {
                                        Swal.fire({
                                            title: 'Usuario actualizado',
                                            text: "El rol 'Revisor' ha sido agregado correctamente.",
                                            icon: 'success',
                                            confirmButtonColor: '#3085d6',
                                            confirmButtonText: 'Ok'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                $(location).attr('href','inicio.php');
                                            }
                                        });
                                    }
                                    else {
                                        Swal.fire({
                                            title: 'No se pudo agregar el rol',
                                            text: 'El rol experto especialista no fue agregado.',
                                            icon: 'error',
                                            confirmButtonColor: '#CB383B'
                                        });
                                    }
                                },
                                error: function(xhr, status, error) {
                                    console.error('Error AJAX:', status, error);
                                    Swal.fire('Error', 'Se produjo un error al procesar la solicitud.', 'error');
                                }
                            });
                        }
                    })
                }
            } //Fin respuesta servidor
        });  //Fin ajax
    }

    function submitForm() {
        let nombre = $("#nombre").val();
        let apellido_pat = $("#apellido_pat").val();
        let apellido_mat = $("#apellido_mat").val();
        let curp = $("#curp").val();
        let correo = $("#correo").val();    
        let clasificacion = $("#clasificacion option:selected").val();  
        let usuario = $("#usuario").val();
        let contrasena = $("#contrasena").val();
        let rep_contrasena = $("#rep_contrasena").val();

        if(validarDatos(nombre, apellido_pat, apellido_mat, curp, correo, correo_valido, clasificacion, usuario, contrasena, rep_contrasena)){
            crearExperto(nombre, apellido_pat, apellido_mat, curp, correo, clasificacion, usuario, contrasena);
        }
    }
    //Boton "Registrar Usuario"
    $("#btn_regis_user").on("click", function(){
        submitForm();
    });

    //Boton "Regresar"
    $("#btn_regresar").on("click", function(){
        $(location).attr("href","inicio.php");
    })

});