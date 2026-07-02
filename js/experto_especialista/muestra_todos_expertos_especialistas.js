$(document).ready(function(){
    
    //Funcion que consulta con BD y busca todos los medicos
	function buscaExpertosEspecialistas(){
		var datos_tabla = "";
		$.ajax({ 
			method:"GET", 
			//url: "../class/busca_todos_medicos.php", 
            url: "../class/experto_especialista/busca_todos_expertos_especialistas.php", 
			success: function(data){             //RESPUESTA DE SERVIDOR JSON
                //console.log(data);
                
				datos_tabla = JSON.parse(data);   //Decodificando JSON
				genera_tabla(datos_tabla);         //Enviando 

			}  
		}); 
	}  

    function genera_tabla(datos){
		$('#tabla_expertos').DataTable( {	
			data: datos, 
			columns: [               //Título de columnas
				{ title: "Nombre" },
				{ title: "Grado Estudios" },
                { title: "Carrera" },
                { title: "Correo" },
                { title: "Perfil" },
				{ title: "Notas" }

			], 

            "scrollX": true,
			language: {              //Traduciendo variables de la tabla para interaccion con usuario
				"sProcessing":     "Procesando...",
				"sLengthMenu":     "Mostrar _MENU_ registros",
				"sZeroRecords":    "No se encontraron resultados",
				"sEmptyTable":     "Ningún dato disponible en esta tabla",
				"sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
				"sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
				"sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
				"sInfoPostFix":    "",
				"sSearch":         "Buscar:",
				"sUrl":            "",
				"sInfoThousands":  ",",
				"sLoadingRecords": "Cargando...",
				"oPaginate": {
					"sFirst":    "Primero",
					"sLast":     "Último",
					"sNext":     "Siguiente",
					"sPrevious": "Anterior"
				},
				"oAria": {
					"sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
					"sSortDescending": ": Activar para ordenar la columna de manera descendente"
				}
			}
		});
	}   //Fin funcion genera tabla

    //Boton "Ver" Experto
    $(document).on('click', '#btn_ver', function(){   
        let id = $(this).attr('value');          //Obteniendo id del experto del registro de tabla

        localStorage.setItem("id_usuario" ,id);       //Almacenando id del experto en localstorage para compratirla al redirigir a otra pagina  
        $(location).attr('href','ver_informacion_experto_especialista.php'); 
        

    });  //FIN boton "Ver" experto

	//Boton "Comentarios"
	$(document).on('click', '#btn_comentarios', function(){
		let id_info_personal = $(this).attr('value');          //Obteniendo id de la informacion personal
		$("#btn_actualizar").val(id_info_personal);            //Asignado el id de info personal al modal

		$.ajax({ 
			method:"GET", 
            url: "../class/experto_especialista/busca_comentarios.php",  
			data:{
				id_info: id_info_personal,
			},
			success: function(data){             //RESPUESTA DE SERVIDOR JSON
                //console.log(data);
				let dato = JSON.parse(data);   //Decodificando JSON
				
				if(!dato.estatus){
					Swal.fire({
						title: dato.mensaje,
						confirmButtonText: 'Aceptar',
						icon: 'error',
						confirmButtonColor: '#28a745',
					}).then((result) => {
						if (result.isConfirmed) {          //Si usuario confirma creacion exitosa
							$(location).attr('href','../views/tabla_experto_especialista.php');
						}
					});
				}else{          //Inserta comentario
					$("#txt_comentarios").val(dato.mensaje);             //Texto de comentarios
					$("#estatus").val(dato.estatus);
				}
			
			}  
		}); 

	})

	//Boton "Actualizar"
	$(document).on('click', '#btn_actualizar', function(){
		let id_info_personal = $(this).attr('value');          //Obteniendo id de la informacion personal del usuario
		let comentarios_user = $("#txt_comentarios").val();             //Texto de comentarios
		let estatus = $("#estatus option:selected").val();

		
		$.ajax({ 
			method:"GET", 
            url: "../class/experto_especialista/actualizar_comentarios.php",  
			data:{
				id_info: id_info_personal,
				comentarios: comentarios_user,
				estatus: estatus
			},
			success: function(data){             //RESPUESTA DE SERVIDOR JSON
                console.log(data);
				let dato = JSON.parse(data);   //Decodificando JSON
				if(dato.estatus){
					Swal.fire({
						title: dato.mensaje,
						confirmButtonText: 'Aceptar',
						icon: 'success',
						confirmButtonColor: '#28a745',
					}).then((result) => {
						if (result.isConfirmed) {          //Si usuario confirma creacion exitosa
							$(location).attr('href','../views/tabla_expertos_especialistas.php');
						}
					});
				}else{      //Hubo un error al intentar crear o actualizar el registro
					Swal.fire({
						title: dato.mensaje,
						confirmButtonText: 'Aceptar',
						icon: 'error',
						confirmButtonColor: '#CB383B'
					})
				} 
			}  
		});   //FIN ajax
		
	})        //FIN boton actualizar


    buscaExpertosEspecialistas();
});