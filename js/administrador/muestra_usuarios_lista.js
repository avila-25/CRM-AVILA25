$(document).ready(function(){
    
    //Funcion que consulta con BD y busca todos los medicos
	function buscaUsuarios(){
		var datos_tabla = "";  
		$.ajax({   
			method:"GET",  
            url: "../class/administrador/busca_todos_usuarios_lista.php",        
			success: function(data){             //RESPUESTA DE SERVIDOR JSON 
                console.log(data);

				datos_tabla = JSON.parse(data);   //Decodificando JSON
				genera_tabla(datos_tabla);         //Enviando 

			}  
		});  
	}  

    function genera_tabla(datos){
		$('#tabla').DataTable( {	
			data: datos,  
			columns: [               //Título de columnas
				{ title: "Nombre" },
				{ title: "CURP" },
				{ title: "Usuario" },
				{ title: "Ver" },
				{ title: "Editar" }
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

    $(document).on('click', '#btn_crear_usuario', function(){ 
        $(location).attr('href','registrar_usuario.php');  
    })

    //Boton "Ver" Usuario 
    $(document).on('click', '#btn_ver', function(){   
        const id = $(this).attr('value');                         //Obteniendo id del usuario
        localStorage.setItem("id_usuario" ,id);                   //Almacenando id en localstorage para compratirla al redirigir a otra pagina  
		$(location).attr('href','ver_informacion_usuario.php');      
    });  //FIN boton "Ver" usuario


	//Boton "Editar"
	$(document).on('click', '#btn_editar', function(){
        const id = $(this).attr('value');          //Obteniendo id del experto del registro de tabla
        localStorage.setItem("id_usuario" ,id);       //Almacenando id en localstorage para compratirla al redirigir a otra pagina   

		$(location).attr('href','editar_usuario.php');  
		 
	})        //FIN boton actualizar

    buscaUsuarios();
});