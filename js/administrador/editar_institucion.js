$(document).ready(function(){

    //Muestra los datos de grado academico del usuario en formulario
    function muestraInfoInstitucion(){
        const id_institucion = localStorage.getItem("id_institucion");
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST", 
            url: "../class/administrador/muestra_informacion_institucion.php",       
            async: false, 
            data:{
                id_institucion: id_institucion  
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                //console.log(data);

                if(datos.estatus){
                
                    //Sección Formulario "Informacion de contacto"
                    $("#nombre").val(datos.nombre);
                    $("#correo").val(datos.correo);
                    valido = true;
                }else{      //Hubo un error al intentar mostrar la información
                    Swal.fire({
                        title: dato.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/ver_institucion.php');
                        }
                    });
                    valido = false
                }
            }
        });
        return valido;
    }   //FIN muestraGradosAcademicos()

    function validarDatos(nombre){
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

    //Boton "Registrar institucion" 
    $("#btn_registrar").on("click", function(){
        let nombre = $("#nombre").val();
        let correo = $("#correo").val();

        if(validarDatos(nombre)){
            actualizarInstitucion(nombre, correo);
        } 
    });

    //Presionar tecla enter dentro de inputs de formulario, se validan datos
    $("#nombre, #fecha_inicio, #fecha_termino, #vigente, #observaciones").keypress(function(e) {
        var code = (e.keyCode ? e.keyCode : e.which);
        if(code == 13){
            let nombre = $("#nombre").val();
            let correo = $("#correo").val();

            if(validarDatos(nombre)){
                actualizarInstitucion(nombre, correo);
            } 
            return false;
        } 
    });


    function actualizarInstitucion(nombre, correo) {
        const id_institucion = localStorage.getItem("id_institucion");

        // AJAX
        $.ajax({
            method: "POST",
            url: "../class/administrador/actualizar_institucion.php",        
            async: false,
            data: {
                id_institucion: id_institucion,
                nombre: nombre,
                correo: correo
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
    muestraInfoInstitucion();
});
