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
    function muestraInfoCuotaCurso(){
        const id_cuota = localStorage.getItem("id_cuota");
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST", 
            url: "../class/administrador/muestra_informacion_cuota_curso.php",       
            async: false, 
            data:{
                id_cuota: id_cuota 
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                //console.log(data);

                if(datos.estatus){                   
                    //Sección Formulario "Informacion de contacto"
                    $("#nom_cuota").val(datos.nombre);
                    $("#modalidad").val(datos.modalidad);
                    $("#nivel_curso").val(datos.nivel_curso);
                    
                    $("#horas").val(datos.horas); 
     
                    $("#cuota_particular").val(datos.cuota_particular);
          
                   
                    $("#honorario_exp_especialista").val(datos.honorario_mas_iva_exp_especialista);
                    $("#gasto_admin").val(datos.gasto_administrativo);
                    $("#gasto_computo").val(datos.recurso_informatico);
                    $("#rec_min_grupo").val(datos.rec_minima_grupo);
                    $("#rec_total_grupo").val(datos.rec_total_grupo);
                    $("#cuota_hora").val(datos.cuota_hora);
                    $("#cuota_grupo").val(datos.cuota_grupo);
     
            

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
                            $(location).attr('href','../vistas/muestra_informacion_cuota_curso.php');
                        }
                    });
                    valido = false
                }
            }
        });
        return valido;
    }   //FIN muestraGradosAcademicos()

    muestraInfoCuotaCurso();
});