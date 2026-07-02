// ==============================================================================
// CÓDIGO ORIGINAL (ACTIVO) - FUNCIONA CON LA CARPETA LIBS (SWEETALERT)
// ==============================================================================

$(document).ready(function(){

    //Presionar tecla enter dentro de inputs de formulario, se validan datos
    $("#loginUser, #loginPass, #login").keypress(function(e) {
        var code = (e.keyCode ? e.keyCode : e.which); 
        let user = $("#loginUser").val();
        let pass = $("#loginPass").val(); 

        if(code == 13){ 
            if(datosCorrectos(user, pass)){
                accesoUsuario(user, pass);
            }
            return false;  
        } 
    });

    //Boton "Iniciar sesión"
    $("#btn_login").on("click", function(){
        let user = $("#loginUser").val();
        let pass = $("#loginPass").val();
            if(datosCorrectos(user, pass)){
                accesoUsuario(user, pass);
            }
    });
 
    //Obtiene datos de inputs, valida y envia datos a backend para su verificacion de inicion de sesion de usuario
    function datosCorrectos(user, pass){
        let respuesta = false;

        if(user != ""){                                          //Validando campo usuario no sea vacio
            if(user.length >= 8 && user.length <= 16){             //Validando tamaño de usuario
                if(pass != ""){                                      //Validando campo contraseña no sea vacio
                    if(pass.length >= 8 && pass.length <= 16){       // CORREGIDO: pass.length en lugar de user.length
                        respuesta = true;
                    }else{    //Campo contraseña no tiene el minimo de caracteres
                        $("#loginPass").focus();
                        Swal.fire({
                            title: '"Contraseña" incompleta',
                            text: "Favor de registrar la contraseña con un mínimo 8 caracteres.",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }   //Fin Validacion contraseña no tiene el minimo de caracteres
                }else{    //Campo contraseña es vacio
                    $("#loginPass").focus();
                    Swal.fire({
                        title: '"Contraseña" vacía',
                        text: "Favor de registrar la contraseña",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                }       //Fin Validacion campo contraseña vacio
            }else{
                $("#loginUser").focus();
                Swal.fire({
                    title: 'Verificar campo "Usuario"',
                    text: "El usuario se conforma de 8 a 16 caracteres, favor de verificarlo",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            }
 
        }else{    //Campo usuario es vacio
            $("#loginUser").focus();
            Swal.fire({
                title: '"Usuario" vacío',
                text: "Favor de registrar el usuario",
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
        }  //Fin Validacion campo usuario vacio

        return respuesta;
    }   //Fin funcion datosCorrectos()

    function accesoUsuario(user, pass){
        //Ajax
        $.ajax({
            method:"POST",
            url: "class/login.php", 
            async: false,
            data:{
                usuario: user,
                contrasena: pass
            },   
            success: function(data){  //RESPUESTA DE SERVIDOR   

                let datos = JSON.parse(data);    
                if(datos.estatus){
                    Swal.fire({
                        icon: 'success',
                        title: datos.mensaje,  
                        showConfirmButton: false,
                        timer: 1500
                    })
                    setTimeout(function(){      
                        $(location).attr('href','views/inicio.php');
                    },1000)
                           
                    
                }else{ 
                    $("#loginUser").focus();
                    Swal.fire({ // CORREGIDO: Se descomentó para evitar error de sintaxis
                        title: datos.mensaje,
                        text: datos.indicacion,
                        //footer: '<p style="text-align: center;">¿Olvidaste la contraseña? enviar correo a <br><a href="mailto:soporte_aulas_virtuales@cuaieed.unam.mx" style="color: blue;">soporte_aulas_virtuales@cuaieed.unam.mx</a></p>',
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    });
                }
            }//RESPUESTA DE SERVIDOR
        });//Fin Ajax
    }//Fin function accesoUsuario

});


/* ==============================================================================
   CÓDIGO DE RESPALDO (CON ALERTAS NATIVAS) - COMENTADO
   ==============================================================================
$(document).ready(function(){

    //Presionar tecla enter dentro de inputs de formulario, se validan datos
    $("#loginUser, #loginPass, #login").keypress(function(e) {
        var code = (e.keyCode ? e.keyCode : e.which); 
        let user = $("#loginUser").val();
        let pass = $("#loginPass").val(); 

        if(code == 13){ 
            if(datosCorrectos(user, pass)){
                accesoUsuario(user, pass);
            }
            return false;  
        } 
    });

    //Boton "Iniciar sesión"
    $("#btn_login").on("click", function(){
        let user = $("#loginUser").val();
        let pass = $("#loginPass").val();
            if(datosCorrectos(user, pass)){
                accesoUsuario(user, pass);
            }
    });
 
    //Obtiene datos de inputs, valida y envia datos a backend para su verificacion de inicion de sesion de usuario
    function datosCorrectos(user, pass){
        let respuesta = false;

        if(user != ""){                                          //Validando campo usuario no sea vacio
            if(user.length >= 8 && user.length <= 16){             //Validando tamaño de usuario
                if(pass != ""){                                      //Validando campo contraseña no sea vacio
                    if(pass.length >= 8 && pass.length <= 16){       // CORREGIDO: Aqui decia user.length en vez de pass.length
                        respuesta = true;
                    }else{    //Campo contraseña no tiene el minimo de caracteres
                        $("#loginPass").focus();
                        alert('Contraseña incompleta.\nFavor de registrar la contraseña con un mínimo 8 caracteres.');
                    }   //Fin Validacion contraseña no tiene el minimo de caracteres
                }else{    //Campo contraseña es vacio
                    $("#loginPass").focus();
                    alert('Contraseña vacía.\nFavor de registrar la contraseña.');
                }       //Fin Validacion campo contraseña vacio
            }else{
                $("#loginUser").focus();
                alert('Verificar campo Usuario.\nEl usuario se conforma de 8 a 16 caracteres, favor de verificarlo.');
            }
 
        }else{    //Campo usuario es vacio
            $("#loginUser").focus();
            alert('Usuario vacío.\nFavor de registrar el usuario.');
        }  //Fin Validacion campo usuario vacio

        return respuesta;
    }   //Fin funcion datosCorrectos()

    function accesoUsuario(user, pass){
        //Ajax
        $.ajax({
            method:"POST",
            url: "class/login.php", 
            async: false,
            data:{
                usuario: user,
                contrasena: pass
            },   
            success: function(data){  //RESPUESTA DE SERVIDOR   

                let datos = JSON.parse(data);    
                if(datos.estatus){
                    // Redirección directa al panel de inicio
                    $(location).attr('href','views/inicio.php'); 
                }else{ 
                    $("#loginUser").focus();
                    // Alerta nativa mostrando el mensaje del backend
                    alert(datos.mensaje + "\n" + datos.indicacion);
                }
            }//RESPUESTA DE SERVIDOR
        });//Fin Ajax
    }//Fin function accesoUsuario

});
*/