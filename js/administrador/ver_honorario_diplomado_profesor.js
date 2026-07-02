$(document).ready(function() {
    /*
    function muestraTipoCursos(){
        let areas_cursos = "";
        let lista_areas = "";

        $.ajax({ 
            method: "GET",
            url: "../class/administrador/muestra_lista_cursos.php",
            async: false,
            success: function(data){
                //alert(data);
                areas_cursos = JSON.parse(data);
            }
        });

        lista_areas = "<option selected='' disabled='' value=''> Elige una opción</option>" + areas_cursos;
        $("#area_tematica").html(lista_areas);
    }    //Fin tipo de cursos
    */ 

    //Muestra los datos de grado academico del usuario en formulario
    function muestraInfoHonorarioProf(){
        const id_cuota = localStorage.getItem("id_cuota");
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST", 
            url: "../class/administrador/muestra_informacion_honorario_diplomado.php",        
            async: false, 
            data:{
                id_cuota: id_cuota 
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                //console.log(data);
                
                if(datos.estatus){
                   
                    //Sección Formulario "Informacion de contacto"
                    $("#nombre").val(datos.nombre);
                    $("#modalidad").val(datos.modalidad);
                    $("#tipo_experto").val(datos.tipo_experto);
                    $("#categoria").val(datos.categoria);
                    $("#hon_hora_curso").val(datos.hon_hora_curso);
                    $("#codigo_tarifa").val(datos.codigo_tarifa);
                    $("#comentarios").val(datos.comentarios);

                    valido = true;
                }else{      //Hubo un error al intentar mostrar la información
                    Swal.fire({
                        title: dato.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/ver_honorario_diplomado_profesor.php');
                        }
                    });
                    valido = false
                }
            }
        });
        return valido;
    }   //FIN muestraGradosAcademicos()


    muestraInfoHonorarioProf();
    
});