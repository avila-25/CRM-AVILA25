$(document).ready(function(){

    //Muestra los datos de grado academico del usuario en formulario
    function muestraInfoInstitucion(){
        const id_contacto = localStorage.getItem("id_contacto");
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST", 
            url: "../class/administrador/muestra_informacion_contacto.php",       
            async: false, 
            data:{
                id_contacto: id_contacto  
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                //console.log(data);

                if(datos.estatus){
                
                    //Sección Formulario "Informacion de contacto"
                    $("#nombre").val(datos.nombre);
                    $("#correo").val(datos.correo);
                    $("#telefono").val(datos.telefono);
                    $("#apellido_paterno").val(datos.apellido_paterno);
                    $("#apellido_materno").val(datos.apellido_materno);
                    $("#institucion").val(datos.institucion);
                    $("#codigo_postal").val(datos.codigo_postal);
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

    //Boton "Registrar institucion" 
    $("#btn_registrar").on("click", function(){
        let nombre = $("#nombre").val();
        let correo = $("#correo").val();
        let telefono = $("#telefono").val();
        let apellido_paterno = $("#apellido_paterno").val();
        let apellido_materno = $("#apellido_materno").val();
        let institucion = $("#institucion").val();
        let codigo_postal = $("#codigo_postal").val();


        if(validarDatos(nombre, apellido_paterno, correo)){
            actualizarInstitucion(nombre, correo, telefono, apellido_paterno, apellido_materno, institucion, codigo_postal);
        } 
    });

    //Presionar tecla enter dentro de inputs de formulario, se validan datos
    $("#nombre, #fecha_inicio, #fecha_termino, #vigente, #observaciones").keypress(function(e) {
        var code = (e.keyCode ? e.keyCode : e.which);
        if(code == 13){
            let nombre = $("#nombre").val();
            let correo = $("#correo").val();

            if(validarDatos(nombre, apellido_paterno, correo)){
                actualizarInstitucion(nombre, correo, telefono, apellido_paterno, apellido_materno, institucion, codigo_postal);
            } 
            return false;
        } 
    });


    function actualizarInstitucion(nombre, correo, telefono, apellido_paterno, apellido_materno, institucion, codigo_postal) {
        const id_contacto = localStorage.getItem("id_contacto");

        // AJAX
        $.ajax({
            method: "POST",
            url: "../class/administrador/actualizar_contacto.php",        
            async: false,
            data: {
                id_contacto: id_contacto,
                nombre: nombre,
                correo: correo,
                telefono: telefono,
                apellido_paterno: apellido_paterno,
                apellido_materno: apellido_materno,
                institucion: institucion,
                codigo_postal: codigo_postal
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
