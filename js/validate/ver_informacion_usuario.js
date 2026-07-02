$(document).ready(function(){
    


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

    muestraInfoUsuario();


})