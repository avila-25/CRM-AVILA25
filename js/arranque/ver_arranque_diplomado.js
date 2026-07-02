$(document).ready(function(){

    function muestraExpertos(){
        let expertos = "";
        let lista_expertos = ""; 
        $.ajax({ 
            method: "GET",  
            url: "../class/arranque/muestra_lista_expertos_especialistas.php",   
            async: false,
            success: function(data){
                expertos = JSON.parse(data);
            }
        });

        lista_expertos = expertos;
        
        $("#nombre_coord_1").html(lista_expertos);
        $("#nombre_coord_2").html(lista_expertos);
        $("#nombre_coord_3").html(lista_expertos);
        $("#nombre_coord_4").html(lista_expertos);
        $("#nombre_coord_5").html(lista_expertos);
        
        $("#nombre_especialista_1_1").html(lista_expertos);
        $("#nombre_especialista_1_2").html(lista_expertos);
        $("#nombre_especialista_2_1").html(lista_expertos);
        $("#nombre_especialista_2_2").html(lista_expertos);
        $("#nombre_especialista_3_1").html(lista_expertos);
        $("#nombre_especialista_3_2").html(lista_expertos);
        $("#nombre_especialista_4_1").html(lista_expertos);
        $("#nombre_especialista_4_2").html(lista_expertos);
        $("#nombre_especialista_5_1").html(lista_expertos);
        $("#nombre_especialista_5_2").html(lista_expertos);
        $("#nombre_especialista_6_1").html(lista_expertos);
        $("#nombre_especialista_6_2").html(lista_expertos);
        $("#nombre_especialista_7_1").html(lista_expertos);
        $("#nombre_especialista_7_2").html(lista_expertos);
        $("#nombre_especialista_8_1").html(lista_expertos);
        $("#nombre_especialista_8_2").html(lista_expertos);
        $("#nombre_especialista_9_1").html(lista_expertos);
        $("#nombre_especialista_9_2").html(lista_expertos);
        $("#nombre_especialista_10_1").html(lista_expertos);
        $("#nombre_especialista_10_2").html(lista_expertos);
        $("#nombre_especialista_11_1").html(lista_expertos);
        $("#nombre_especialista_11_2").html(lista_expertos);
        $("#nombre_especialista_12_1").html(lista_expertos);
        $("#nombre_especialista_12_2").html(lista_expertos);
        $("#nombre_especialista_13_1").html(lista_expertos);
        $("#nombre_especialista_13_2").html(lista_expertos);
        $("#nombre_especialista_14_1").html(lista_expertos);
        $("#nombre_especialista_14_2").html(lista_expertos);
        $("#nombre_especialista_15_1").html(lista_expertos);
        $("#nombre_especialista_15_2").html(lista_expertos);
        $("#nombre_especialista_16_1").html(lista_expertos);
        $("#nombre_especialista_16_2").html(lista_expertos);
        $("#nombre_especialista_17_1").html(lista_expertos);
        $("#nombre_especialista_17_2").html(lista_expertos);
        $("#nombre_especialista_18_1").html(lista_expertos);
        $("#nombre_especialista_18_2").html(lista_expertos);
        $("#nombre_especialista_19_1").html(lista_expertos);
        $("#nombre_especialista_19_2").html(lista_expertos);
        $("#nombre_especialista_20_1").html(lista_expertos);
        $("#nombre_especialista_20_2").html(lista_expertos);
  

    }    //Fin de muestras expertos especialistas

    //Muestra los datos de grado academico del usuario en formulario
    function muestraInfoArranqueDiplomado(id_arranque){
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST", 
            url: "../class/arranque/muestra_informacion_arranque_diplomado.php",                  
            async: false, 
            data:{
                id_arranque: id_arranque 
            }, 
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                console.log(data);
                
                if(datos.estatus){
                    $("#nombre").val(datos.nombre);
                    $("#clave").val(datos.clave_diplomado);
                    $("#cuota").val(datos.nombre_cuota);
                    $("#temario").val(datos.nombre_diplomado);
                    $("#clave_arranque").val(datos.clave_arranque);               
                    $("#folio").val(datos.folio);
                    $("#modalidad").val(datos.modalidad); 
                    $("#horas").val(datos.duracion_horas);
                    $("#programa").val(datos.programa);

                    $("#cuota_particular").val(datos.porcentaje_cuota_particular);          
                    $("#honorario_experto").val(datos.honorario_experto);
                    $("#cuota_hora").val(datos.cuota_hora);
                    $("#cuota_grupo").val(datos.cuota_grupo);

                    $("#cupo").val(datos.cupo);
                    $("#fecha_inicio").val(datos.fecha_inicio);
                    $("#fecha_fin").val(datos.fecha_fin);
                    $("#hora_inicio").val(datos.hora_inicio);
                    $("#hora_fin").val(datos.hora_fin);
                    $("#dias_impartir").val(datos.dias_impartir);
                    $("#observaciones").val(datos.observaciones); 

                    //Coordinadores académicos
                    $("#nombre_coord_1").val(datos.fk_usuario_coordinador_1);
                    $("#horas_coord_1").val(datos.horas_coordinador_1);
                    $("#tipo_coord_1").val(datos.tipo_coordinador_1);
                    $("#pago_coord_1").val(datos.pago_coordinador_1);
                    $("#fecha_ini_coord_1").val(datos.fecha_inicio_coordinador_1);
                    $("#fecha_fin_coord_1").val(datos.fecha_fin_coordinador_1);
                    $("#hora_ini_coord_1").val(datos.hora_inicio_coordinador_1);
                    $("#hora_fin_coord_1").val(datos.hora_fin_coordinador_1);
                    $("#dias_coord_1").val(datos.dias_impartir_coordinador_1);
                    $("#observaciones_coord_1").val(datos.observaciones_coordinador_1);

                    $("#nombre_coord_2").val(datos.fk_usuario_coordinador_2);
                    $("#horas_coord_2").val(datos.horas_coordinador_2);
                    $("#tipo_coord_2").val(datos.tipo_coordinador_2);
                    $("#pago_coord_2").val(datos.pago_coordinador_2);
                    $("#fecha_ini_coord_2").val(datos.fecha_inicio_coordinador_2);
                    $("#fecha_fin_coord_2").val(datos.fecha_fin_coordinador_2);
                    $("#hora_ini_coord_2").val(datos.hora_inicio_coordinador_2);
                    $("#hora_fin_coord_2").val(datos.hora_fin_coordinador_2);
                    $("#dias_coord_2").val(datos.dias_impartir_coordinador_2);
                    $("#observaciones_coord_2").val(datos.observaciones_coordinador_2);

                    $("#nombre_coord_3").val(datos.fk_usuario_coordinador_3);
                    $("#horas_coord_3").val(datos.horas_coordinador_3);
                    $("#tipo_coord_3").val(datos.tipo_coordinador_3);
                    $("#pago_coord_3").val(datos.pago_coordinador_3);
                    $("#fecha_ini_coord_3").val(datos.fecha_inicio_coordinador_3);
                    $("#fecha_fin_coord_3").val(datos.fecha_fin_coordinador_3);
                    $("#hora_ini_coord_3").val(datos.hora_inicio_coordinador_3);
                    $("#hora_fin_coord_3").val(datos.hora_fin_coordinador_3);
                    $("#dias_coord_3").val(datos.dias_impartir_coordinador_3);
                    $("#observaciones_coord_3").val(datos.observaciones_coordinador_3);

                    $("#nombre_coord_4").val(datos.fk_usuario_coordinador_4);
                    $("#horas_coord_4").val(datos.horas_coordinador_4);
                    $("#tipo_coord_4").val(datos.tipo_coordinador_4);
                    $("#pago_coord_4").val(datos.pago_coordinador_4);
                    $("#fecha_ini_coord_4").val(datos.fecha_inicio_coordinador_4);
                    $("#fecha_fin_coord_4").val(datos.fecha_fin_coordinador_4);
                    $("#hora_ini_coord_4").val(datos.hora_inicio_coordinador_4);
                    $("#hora_fin_coord_4").val(datos.hora_fin_coordinador_4);
                    $("#dias_coord_4").val(datos.dias_impartir_coordinador_4);
                    $("#observaciones_coord_4").val(datos.observaciones_coordinador_4);

                    $("#nombre_coord_5").val(datos.fk_usuario_coordinador_5);
                    $("#horas_coord_5").val(datos.horas_coordinador_5);
                    $("#tipo_coord_5").val(datos.tipo_coordinador_5);
                    $("#pago_coord_5").val(datos.pago_coordinador_5);
                    $("#fecha_ini_coord_5").val(datos.fecha_inicio_coordinador_5);
                    $("#fecha_fin_coord_5").val(datos.fecha_fin_coordinador_5);
                    $("#hora_ini_coord_5").val(datos.hora_inicio_coordinador_5);
                    $("#hora_fin_coord_5").val(datos.hora_fin_coordinador_5);
                    $("#dias_coord_5").val(datos.dias_impartir_coordinador_5);
                    $("#observaciones_coord_5").val(datos.observaciones_coordinador_5);

                    for(i=1; i<=20; i++){
                        muestraInfoModulos(i, datos);
                    }
                    valido = true;
                    
                }else{      //Hubo un error al intentar mostrar la información
                    Swal.fire({
                        title: dato.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/ver_arranque_diplomado.php');
                        }
                    });
                    valido = false
                }
                
            }
        });
        return valido;
    }   //FIN 

    function muestraInfoModulos(i, datos) {
        $("#nom_modulo_" + i).val(datos["nombre_modulo_" + i]);
        $("#duracion_modulo_" + i).val(datos["horas_modulo_" + i]);
        $("#folio_mod_" + i).val(datos["folio_modulo_" + i]);
        $("#cupo_mod_" + i).val(datos["cupo_modulo_" + i]);
        $("#fecha_inicio_mod_" + i).val(datos["fecha_inicio_modulo_" + i]);
        $("#fecha_fin_mod_" + i).val(datos["fecha_fin_modulo_" + i]);
        $("#observaciones_mod_" + i).val(datos["observaciones_modulo_" + i]);

        for(j=1; j<=2; j++){
            $("#nombre_especialista_"+i+"_"+j).val(datos["fk_experto_"+j+"_modulo_"+i]);
            $("#horas_experto_"+i+"_"+j).val(datos["horas_experto_"+j+"_modulo_"+i]);
            $("#tipo_experto_"+i+"_"+j).val(datos["tipo_experto_"+j+"_modulo_"+i]);
            $("#pago_experto_"+i+"_"+j).val(datos["pago_experto_"+j+"_modulo_"+i]);
            $("#fecha_ini_exp_"+i+"_"+j).val(datos["fecha_inicio_experto_"+j+"_modulo_"+i]);
            $("#fecha_fin_exp_"+i+"_"+j).val(datos["fecha_fin_experto_"+j+"_modulo_"+i]);
            $("#hora_ini_exp_"+i+"_"+j).val(datos["hora_inicio_experto_"+j+"_modulo_"+i]);
            $("#hora_fin_exp_"+i+"_"+j).val(datos["hora_fin_experto_"+j+"_modulo_"+i]);
            $("#dias_exp_"+i+"_"+j).val(datos["dias_experto_"+j+"_modulo_"+i]);
            $("#observaciones_exp_"+i+"_"+j).val(datos["observaciones_experto_"+j+"_modulo_"+i]);
        }
    }

    muestraExpertos();

    const id_arranque = localStorage.getItem("id_arranque"); 
    
    if(!muestraInfoArranqueDiplomado(id_arranque)){
        Swal.fire({
            title: "Error Información",
            text: "No fue posible mostrar la información del Arranque diplomado, presiona aceptar para volver a intentar",
            confirmButtonText: 'Aceptar',
            icon: 'error',
            confirmButtonColor: '#CB383B'
        }).then((result) => {
            if (result.isConfirmed) {          //Si usuario confirma actualizar página
                $(location).attr('href','../views/ver_arranque_diplomado.php');
            }
        });
    }


});