$(document).ready(function(){
    
    function muestraCursos(){
        let areas_cursos = "";
        let lista_areas = ""; 
        $.ajax({ 
            method: "GET",
            url: "../class/administrador/muestra_lista_temarios.php", 
            async: false,
            success: function(data){
                areas_cursos = JSON.parse(data);
            }
        });

        lista_areas = "<option selected='' disabled='' value=''> Elige una opción</option>" + areas_cursos;
        $("#temario").html(lista_areas);
    }    //Fin de cursos

    function muestraCuotas(){
        let cuotas = "";
        let lista_cuotas = ""; 
        $.ajax({ 
            method: "GET",
            url: "../class/administrador/muestra_lista_cuotas.php", 
            async: false,
            success: function(data){ 
                cuotas = JSON.parse(data);
            } 
        });

        lista_cuotas = "<option selected='' disabled='' value=''> Elige una opción</option>" + cuotas;
        $("#cuota").html(lista_cuotas);
    }    //Fin de cursos
    

    function validarDatos(nombre, clave, modalidad, programa, id_temario, id_cuota, observaciones){
            //alert(nombre + " - " + clave + " - " + modalidad + " - " + programa + " - " + id_temario + " - " + id_cuota);
            if(nombre != ""){
                if(clave != ""){
                    if(modalidad != ""){
                        if(programa != ""){

                            if(id_temario != ""){
                                
                                    if(id_cuota != ""){
                                        return true;
                                    }else{      
                                        $("#cuota").focus();
                                        Swal.fire({
                                            title: '"Cuota" no seleccionada',
                                            text: "Favor de seleccionar la cuota",
                                            confirmButtonText: 'Aceptar',
                                            icon: 'warning',
                                            confirmButtonColor: '#dc3741'
                                        });
                                    }
                               
                            }else{   
                                $("#temario").focus();
                                Swal.fire({
                                    title: '"temario" no seleccionado',
                                    text: "Favor de seleccionar el temario",
                                    confirmButtonText: 'Aceptar',
                                    icon: 'warning',
                                    confirmButtonColor: '#dc3741'
                                });
                            }
                        }else{     
                            $("#programa").focus();
                            Swal.fire({
                                title: '"Programa" no seleccionada',
                                text: "Favor de elegir el programa",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }

                    }else{     
                        $("#modalidad").focus();
                        Swal.fire({
                            title: '"Modalidad" no seleccionada',
                            text: "Favor de elegir la modalidad",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                }else{    
                    $("#clave").focus();
                    Swal.fire({
                        title: '"Clave" vacía',
                        text: "Favor de registrar la clave",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    }); 
                }
            }else{     
                $("#nombre").focus();
                Swal.fire({
                    title: '"Nombre" vacío',
                    text: "Favor de registrar el nombre",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            }
        return false;
    }
    
    async function checkClaveExists(clave) {
        return new Promise((resolve, reject) => {
            $.ajax({
                method: "POST",
                url: "../class/administrador/checkClaveExist.php",       
                data: {
                    clave: clave,
            },
                success: function(data) {
                    try {
                        let datos = JSON.parse(data);
                        if (datos.estatus) {
                            console.log("La clave ya existe.");
                            Swal.fire({
                                title: 'La clave ya existe',
                                text: 'Por favor utiliza una clave diferente.',
                                icon: 'warning',
                                confirmButtonText: 'Aceptar'
                            });
                            resolve(true);  // ← Resuelve con true (clave existe)
                        } else {
                            resolve(false); // ← Resuelve con false (clave NO existe)
                        }
                    } catch(error) {
                        console.error("Error al parsear JSON:", error);
                        reject(error);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log("Error en la petición: ", textStatus, errorThrown);
                    Swal.fire({
                        title: 'Error en la solicitud clave',
                        text: 'Hubo un error al procesar la solicitud. Inténtalo más tarde.',
                        icon: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                    resolve(true);  // ← Resuelve con true para evitar que continúe (trata error como "clave existe")
                }
            });
        });
    }  
    
    //Boton "Registrar Honorario" 
    $("#btn_registrar").on("click", async function(){
        let nombre = $("#nombre").val();
        let clave = $("#clave").val();
        let claveExists = await checkClaveExists(clave);
        if(claveExists) {
            return;
        }
        let modalidad = $("#modalidad option:selected").val();
        let programa = $("#programa option:selected").val();
        let id_temario = $("#temario option:selected").val();
        let siglas = $("#siglas").val();
        let id_cuota = $("#cuota option:selected").val();
        let observaciones = $("#observaciones").val(); 


        
        if(validarDatos(nombre, clave, modalidad, programa, id_temario, id_cuota, observaciones) && !claveExists){
            crearCursoInicial(nombre, clave, modalidad, programa, id_temario, siglas, id_cuota, observaciones);
        }
    });

    //Presionar tecla enter dentro de inputs de formulario, se validan datos
    $("#nombre, #clave, #modalidad, #temario, #programa, #siglas, #cuota, #observaciones").keypress(function(e) {
        var code = (e.keyCode ? e.keyCode : e.which);
        if(code == 13){
            
            let nombre = $("#nombre").val();
            let clave = $("#clave").val();
            let modalidad = $("#modalidad option:selected").val();
            let id_temario = $("#temario option:selected").val();
            let programa = $("#programa option:selected").val();
            let siglas = $("#siglas").val();
            let id_cuota = $("#cuota option:selected").val();
            let observaciones = $("#observaciones").val();

            if(validarDatos(nombre, clave, modalidad, programa, id_temario, id_cuota, observaciones)){
                crearCursoInicial(nombre, clave, modalidad, programa, id_temario, siglas, id_cuota, observaciones);
            }
            return false;
        } 
    });

    function crearCursoInicial(nombre, clave, modalidad, programa, id_temario, siglas, id_cuota, observaciones) {
        // AJAX
        $.ajax({
            method: "POST",
            url: "../class/administrador/crear_curso_inicial_admin.php",       
            async: false,
            data: {
                nombre: nombre,
                clave: clave,
                modalidad: modalidad, 
                programa: programa,
                id_temario: id_temario,
                siglas: siglas,
                id_cuota: id_cuota, 
                observaciones: observaciones
            },
            success: function(data) {  // Respuesta del servidor
                let datos = JSON.parse(data);  // Convertimos la respuesta en un objeto
                //console.log(data); 
                if (datos.estatus) {
                    Swal.fire({ 
                        title: datos.mensaje,
                        //text: "Por favor captura un usuario diferente para un registro exitoso.",
                        confirmButtonText: 'Aceptar',
                        icon: 'success',
                         confirmButtonColor: '#28a745'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirmas
                            $(location).attr('href','../views/menu_curso_inicial_admin.php');
                        }
                    });
                }else{
                    Swal.fire({ 
                        title: datos.mensaje,
                        confirmButtonText: 'Aceptar', 
                        icon: 'info',
                        confirmButtonColor: '#dc3741'
                    })
                }
                
            }, // Fin respuesta del servidor
            error: function(jqXHR, textStatus, errorThrown) {
                console.log("Error en la petición: ", textStatus, errorThrown);
                Swal.fire({
                    title: 'Error en la solicitud',
                    text: 'Hubo un error al procesar la solicitud. Inténtalo más tarde.',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            }
        }); // Fin ajax
    }


    muestraCursos();
    muestraCuotas();

});