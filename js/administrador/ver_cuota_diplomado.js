$(document).ready(function() {
    /*
    function muestraTipoDiplomados(){
        let areas_diplomados = "";
        let lista_areas = ""; 
        $.ajax({ 
            method: "GET",
            url: "../class/administrador/muestra_lista_diplomados.php",  
            async: false,
            success: function(data){
                //alert(data);
                areas_diplomados = JSON.parse(data);
            }
        });

        lista_areas = "<option selected='' disabled='' value=''> Elige una opción</option>" + areas_diplomados;
        $("#area_tematica").html(lista_areas);
    }    //Fin tipo de cursos
    */

    function muestraNivelDiplomados(){
        let diplomados = "";
        let lista_niveles = "";

        $.ajax({
            method: "GET",
            url: "../class/experto_especialista/busca_nivel_diplomados_lista.php", 
            async: false,
            success: function(data){
                //alert(data);
                diplomados = JSON.parse(data);
            }
        });
     

        lista_niveles = "<option selected='' disabled='' value=''> Elige una opción</option>" + diplomados;
        $("#nivel").html(lista_niveles);

    }

    //Muestra los datos de grado academico del usuario en formulario
    function muestraInfoCuotaDiplomado(){
        const id_cuota = localStorage.getItem("id_cuota");
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST", 
            url: "../class/administrador/muestra_informacion_cuota_diplomado.php",             
            async: false, 
            data:{
                id_cuota: id_cuota  
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                //console.log(data);
 
                if(datos.estatus){
                   
                    $("#nom_cuota").val(datos.nombre);
                    $("#modalidad").val(datos.modalidad);
                    $("#nivel_diplomado").val(datos.nivel_diplomado);

                    $("#horas").val(datos.horas);

                    $("#cuota_particular").val(datos.cuota_particular);

                    $("#honorario_exp_especialista").val(datos.honorario_mas_iva_exp_especialista);
                    $("#gasto_admin").val(datos.gasto_admin);
                    $("#gasto_computo").val(datos.gasto_computo);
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
    }   //FIN muestraInfoCuotaDiplomado()




    //muestraTipoDiplomados();
    muestraNivelDiplomados();
    muestraInfoCuotaDiplomado();
    
});