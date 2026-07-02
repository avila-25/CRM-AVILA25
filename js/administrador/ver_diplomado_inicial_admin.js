$(document).ready(function(){
    
    function muestraDiplomados(){
        let areas_cursos = "";
        let lista_areas = ""; 
        $.ajax({ 
            method: "GET",
            url: "../class/administrador/muestra_lista_temarios_diplomados.php",  
            async: false,
            success: function(data){ 
                areas_cursos = JSON.parse(data); 
            }
        });

        lista_areas = "<option selected='' disabled='' value=''> Elige una opción</option>" + areas_cursos;
        $("#temario").html(lista_areas);
    }    //Fin de cursos

    function muestraCuotasDiplomados(){
        let cuotas = "";
        let lista_cuotas = ""; 
        $.ajax({ 
            method: "GET",
            url: "../class/administrador/muestra_lista_cuotas_diplomados.php",  
            async: false,
            success: function(data){
                cuotas = JSON.parse(data);
            }
        });

        lista_cuotas = "<option selected='' disabled='' value=''> Elige una opción</option>" + cuotas;
        $("#cuota").html(lista_cuotas);
    }    //Fin de cursos
    

    //Muestra los datos de grado academico del usuario en formulario 
    function muestraInfoDiplomadoInicial(){
        const id_diplomado = localStorage.getItem("id_diplomado");
        let valido = false;
        
        //Ajax   por JQUERY
        $.ajax({  
            method:"POST", 
            url: "../class/administrador/muestra_informacion_diplomado_inicial_admin.php",         
            async: false, 
            data:{
                id_diplomado: id_diplomado 
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                //console.log(data);
                if(datos.estatus){
                   
                    //Sección Formulario "Informacion de contacto"
                    $("#nombre").val(datos.nombre);
                    $("#clave").val(datos.clave);
                    $("#modalidad").val(datos.modalidad);
                    $("#programa").val(datos.programa);
                    $("#temario").val(datos.fk_id_diplomado);
                    $("#monto").val(datos.monto);
                    $("#siglas").val(datos.siglas);
                    $("#cuota").val(datos.fk_id_cuota);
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
                            $(location).attr('href','../vistas/ver_diplomado_inicial_admin.php');
                        }
                    });
                    valido = false
                }
            }
        });
        return valido;
    }   //FIN muestraGradosAcademicos()

    muestraDiplomados();
    muestraCuotasDiplomados();
    muestraInfoDiplomadoInicial();

});