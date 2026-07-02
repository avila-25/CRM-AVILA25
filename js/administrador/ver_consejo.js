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
    }   //FIN 

    muestraInfoConsejo();
})