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

        lista_expertos = "<option selected='' disabled='' value=''> Elige una opción</option>" + expertos;
        $("#exp_especialista_1").html(lista_expertos);
        $("#exp_especialista_2").html(lista_expertos);
        $("#exp_especialista_3").html(lista_expertos);
        $("#exp_especialista_4").html(lista_expertos);
        $("#exp_especialista_5").html(lista_expertos);

    }    //Fin de muestras expertos especialistas

    //Muestra los datos de grado academico del usuario en formulario
    function muestraInfoArranqueCurso(){
        const id_arranque = localStorage.getItem("id_arranque");
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({  
            method:"POST", 
            url: "../class/arranque/muestra_informacion_arranque_curso.php",         
            async: false, 
            data:{
                id_arranque: id_arranque 
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                console.log(data);
                let datos = JSON.parse(data);
                //console.log(data);
                if(datos.estatus){
                
                    $("#cursos_base").val(datos.nombre);
                    $("#nombre").val(datos.nombre);
                    $("#clave").val(datos.clave_curso);
                    $("#cuota").val(datos.nombre_cuota);
                    $("#temario").val(datos.temario);

                    $("#clave_arranque").val(datos.clave_arranque);               //Se geberan cuando se crea el arranque en BD
                    $("#folio").val(datos.folio);

                    $("#modalidad").val(datos.modalidad);
                    $("#horas").val(datos.duracion_horas);
                    $("#programa").val(datos.programa);

                    $("#cuota_particular").val(datos.porcentaje_cuota_particular);          //Invisibles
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

                    //let num_expertos = $("#num_expertos option:selected").val();

                    //Experto especialista 1
                    $("#exp_especialista_1").val(datos.fk_usuario_experto_1);
                    $("#horas_1").val(datos.horas_experto_1);
                    $("#tipo_experto_1").val(datos.tipo_experto_1);
                    $("#pago_exp_1").val(datos.pago_experto_1);
                    $("#fecha_inicio_exp_1").val(datos.fecha_inicio_experto_1);
                    $("#fecha_fin_exp_1").val(datos.fecha_fin_experto_1);
                    $("#hora_inicio_exp_1").val(datos.hora_inicio_experto_1);
                    $("#hora_fin_exp_1").val(datos.hora_fin_experto_1);   
                    $("#dias_impartir_exp_1").val(datos.dias_impartir_experto_1);
                    $("#observaciones_exp_1").val(datos.observaciones_experto_1);

                    //Experto especialista 2
                    $("#exp_especialista_2").val(datos.fk_usuario_experto_2);
                    $("#horas_2").val(datos.horas_experto_2);
                    $("#tipo_experto_2").val(datos.tipo_experto_2);
                    $("#pago_exp_2").val(datos.pago_experto_2);
                    $("#fecha_inicio_exp_2").val(datos.fecha_inicio_experto_2);
                    $("#fecha_fin_exp_2").val(datos.fecha_fin_experto_2);
                    $("#hora_inicio_exp_2").val(datos.hora_inicio_experto_2);
                    $("#hora_fin_exp_2").val(datos.hora_fin_experto_2);   
                    $("#dias_impartir_exp_2").val(datos.dias_impartir_experto_2);
                    $("#observaciones_exp_2").val(datos.observaciones_experto_2);

                    //Experto especialista 3
                    $("#exp_especialista_3").val(datos.fk_usuario_experto_3);
                    $("#horas_3").val(datos.horas_experto_3);
                    $("#tipo_experto_3").val(datos.tipo_experto_3);
                    $("#pago_exp_3").val(datos.pago_experto_3);
                    $("#fecha_inicio_exp_3").val(datos.fecha_inicio_experto_3);
                    $("#fecha_fin_exp_3").val(datos.fecha_fin_experto_3);
                    $("#hora_inicio_exp_3").val(datos.hora_inicio_experto_3);
                    $("#hora_fin_exp_3").val(datos.hora_fin_experto_3);   
                    $("#dias_impartir_exp_3").val(datos.dias_impartir_experto_3);
                    $("#observaciones_exp_3").val(datos.observaciones_experto_3);

                    //Experto especialista 4
                    $("#exp_especialista_4").val(datos.fk_usuario_experto_4);
                    $("#horas_4").val(datos.horas_experto_4);
                    $("#tipo_experto_4").val(datos.tipo_experto_4);
                    $("#pago_exp_4").val(datos.pago_experto_4);
                    $("#fecha_inicio_exp_4").val(datos.fecha_inicio_experto_4);
                    $("#fecha_fin_exp_4").val(datos.fecha_fin_experto_4);
                    $("#hora_inicio_exp_4").val(datos.hora_inicio_experto_4);
                    $("#hora_fin_exp_4").val(datos.hora_fin_experto_4);   
                    $("#dias_impartir_exp_4").val(datos.dias_impartir_experto_4);
                    $("#observaciones_exp_4").val(datos.observaciones_experto_4);

                    //Experto especialista 4
                    $("#exp_especialista_5").val(datos.fk_usuario_experto_5);
                    $("#horas_5").val(datos.horas_experto_5);
                    $("#tipo_experto_5").val(datos.tipo_experto_5);
                    $("#pago_exp_5").val(datos.pago_experto_5);
                    $("#fecha_inicio_exp_5").val(datos.fecha_inicio_experto_5);
                    $("#fecha_fin_exp_5").val(datos.fecha_fin_experto_5);
                    $("#hora_inicio_exp_5").val(datos.hora_inicio_experto_5);
                    $("#hora_fin_exp_5").val(datos.hora_fin_experto_5);   
                    $("#dias_impartir_exp_5").val(datos.dias_impartir_experto_5);
                    $("#observaciones_exp_5").val(datos.observaciones_experto_5);
                    
                    valido = true;
                }else{      //Hubo un error al intentar mostrar la información
                    Swal.fire({
                        title: dato.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/ver_arranque_curso.php');
                        }
                    });
                    valido = false
                }
            }
        });
        return valido;
    }   //
    muestraExpertos();
    muestraInfoArranqueCurso();

});