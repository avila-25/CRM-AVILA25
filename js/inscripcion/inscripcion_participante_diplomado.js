
$(document).ready(function(){


    // Función para manejar la visibilidad del comprobante de descuento
    function handleDescuentoVisibility() {
        const tipoDescuento = $('#tipo_descuento').val();
        const comprobanteContainer = $('#comprobante-descuento-container');
        
        if (tipoDescuento === 'Particular') {
            comprobanteContainer.addClass('hidden-field');
        } else {
            comprobanteContainer.removeClass('hidden-field');
        }
    }

    // Función para manejar la visibilidad de la constancia fiscal
    function handleFacturaVisibility() {
        const requiereFactura = $('#requiere_factura option:selected').val();
        const facturaContainer = $('#constancia-fiscal-container');
        
        if (requiereFactura === 'Si') {
            facturaContainer.removeClass('hidden-field');
        } else {
            facturaContainer.addClass('hidden-field');
        } 
    }

    // Función para manejar la visibilidad del formato de beca - CORREGIDA
    function handleBecaVisibility() {
        const solicitarBeca = $('#solicitar_beca option:selected').val();
        const becaContainer = $('#formato-beca-container');
        
        // Ocultar solo cuando sea "NO APLICA" o no haya selección
        if (solicitarBeca === 'No') {
            becaContainer.addClass('hidden-field');
        } else {
            becaContainer.removeClass('hidden-field');
        }
    }

    // Eventos para los selectores
    $('#tipo_descuento').on('change', handleDescuentoVisibility);
    $('#requiere_factura').on('change', handleFacturaVisibility);
    $('#solicitar_beca').on('change', handleBecaVisibility);

    // Inicializar visibilidad al cargar la página
    //handleDescuentoVisibility();
    //handleFacturaVisibility();
    //handleBecaVisibility();

    // Manejar clic en botones de adjuntar archivo
    $('.btn-adjuntar').click(function() {
        var inputId = $(this).closest('.form-group').find('input[type="file"]').attr('id');
        $('#' + inputId).click();
    });
    
    // Manejar cambio en inputs de archivo
    $('input[type="file"]').change(function() {
        var fileName = $(this).val().split('\\').pop();
        if(fileName) {
            $(this).prev('.btn-adjuntar').html('<i class="fas fa-paperclip"></i> ' + fileName);
        }
    });
    

    function datosValidados(id_folio, apellido_paterno, apellido_materno, nombres, email, curp){
        if(id_folio != ""){
            if(apellido_paterno != ""){
                //if(apellido_materno != ""){
                    if(nombres != ""){
                        if(email != ""){
                            if(curp != ""){
                                if(validarEmail(email)){
                                    
                                    return true
                                }else{     
                                    $("#email").focus();
                                    Swal.fire({
                                        title: '"Correo" incorrecto',
                                        text: "Favor de verificar el formato correcto del correo",
                                        confirmButtonText: 'Aceptar',
                                        icon: 'warning',
                                        confirmButtonColor: '#dc3741'
                                    });
                                }
                                
                            }else{     
                                $("#curp").focus();
                                Swal.fire({
                                    title: '"CURP" vacío',
                                    text: "Favor de registrar el CURP",
                                    confirmButtonText: 'Aceptar',
                                    icon: 'warning',
                                    confirmButtonColor: '#dc3741'
                                });
                            }
                        }else{     
                            $("#email").focus();
                            Swal.fire({
                                title: '"Correo" vacío',
                                text: "Favor de registrar el correo",
                                confirmButtonText: 'Aceptar',
                                icon: 'warning',
                                confirmButtonColor: '#dc3741'
                            });
                        }
                    }else{     
                        $("#nombres").focus();
                        Swal.fire({
                            title: '"Nombre" vacío',
                            text: "Favor de registrar el nombre o nombres",
                            confirmButtonText: 'Aceptar',
                            icon: 'warning',
                            confirmButtonColor: '#dc3741'
                        });
                    }
                /* }else{    
                    $("#apellido_materno").focus();
                    Swal.fire({
                        title: '"Apellido Materno" vacío',
                        text: "Favor de registrar el apellido materno",
                        confirmButtonText: 'Aceptar',
                        icon: 'warning',
                        confirmButtonColor: '#dc3741'
                    });
                } */
            }else{  
                $("#apellido_paterno").focus();
                Swal.fire({
                    title: '"Apellido Paterno" vacío',
                    text: "Favor de registrar el apellido paterno",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
            } 
        }else{      
            $("#buscar_folio").focus();
            Swal.fire({
                title: '"Folio" no seleccionado',
                text: "Favor de elegir el folio del curso",
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
        }
        return false;
    }

    function registrarParticipante(id_folio, apellido_paterno, apellido_materno, nombres, email, curp, rfc, telefono_movil, telefono_particular, tipo_descuento, medio_difusion, forma_pago, factura, beca, pago, e) {
        //alert(id_folio +" - "+ apellido_paterno +" - "+ apellido_materno +" - "+ nombres +" - "+ email +" - "+ curp +" - "+ rfc +" - "+ telefono_movil +" - "+ telefono_particular +" - "+ tipo_descuento +" - "+ medio_difusion +" - "+ forma_pago +" - "+ factura +" - "+ beca +" - "+ pago);
        
        let formData = new FormData(document.getElementById("formInscripcion"));    //Gerenado instancia de formulario para posteriormente almacenar sus datos
        //AJAX con javascript
        let peticion = new XMLHttpRequest(); 

        peticion.open("post","../class/inscripcion/crear_inscripcion_participante_diplomado.php"), false;     //Definiendo ruta de AJAX y tipo     
        formData.append("id_folio", id_folio);            //Agregando datos que se psaran por parametros de objeto FormData para enviar por ajax
        formData.append("apellido_paterno", apellido_paterno); 
        formData.append("apellido_materno", apellido_materno); 
        formData.append("nombres", nombres); 
        formData.append("email", email); 
        formData.append("curp", curp); 
        formData.append("rfc", rfc); 
        formData.append("telefono_movil", telefono_movil); 
        formData.append("telefono_particular", telefono_particular); 
        formData.append("tipo_descuento", tipo_descuento); 
        formData.append("medio_difusion", medio_difusion); 
        formData.append("forma_pago", forma_pago); 
        formData.append("factura", factura); 
        formData.append("beca", beca); 
        formData.append("pago", pago);

        peticion.send(formData);                             //Enviando objeto con parametros por ajax (ya incluye el archivo)

        peticion.onreadystatechange = function (response) {     //REspuesta de servidor
            if (peticion.readyState === 4) {
                if (peticion.status === 200) { // Verificar si la respuesta fue exitosa

                    let data = peticion.responseText.trim();    //Limpiando la cadena de espacios en blanco 
                    try{
                        //alert("Respuesta -> " + peticion.responseText);
                        console.log(peticion.responseText);
                        
                        let dato = JSON.parse(data);   //Decodificando JSON
              
                        if(dato.estatus){
                             Swal.fire({
                                title: dato.mensaje,
                                confirmButtonText: 'Aceptar',
                                icon: 'success',
                                confirmButtonColor: '#28a745',
                            }).then((result) => {
                                if (result.isConfirmed) {          //Si usuario confirmas
                                    $(location).attr('href','../views/inscripcion_participante_diplomado.php');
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

                    }catch{
                        console.error("Error al analizar JSON: ");
                        Swal.fire({
                            title: "Error al analizar JSON: ", 
                            confirmButtonText: 'Aceptar',
                            icon: 'error',
                            confirmButtonColor: '#CB383B'
                        })
                    }

                } else {
                    console.error("Error en la petición: " + peticion.status);
                    Swal.fire({
                        title: "Error en la petición: " + peticion.status,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    })
                }
            }
            
        };  //Fin respuesta AJAX     
    }


         //Boton "Registrar" 
    $("#btn_registrar").on("click", function(e){
        e.preventDefault();
        const id_folio = $("#curso-nombre").attr("name");
        const apellido_paterno = $("#apellido_paterno").val();
        const apellido_materno = $("#apellido_materno").val();
        const nombres = $("#nombres").val();
        const email = $("#email").val();
        const curp = $("#curp").val();
        const rfc = $("#rfc").val();
        const telefono_movil = $("#telefono_movil").val();
        const telefono_particular = $("#telefono_particular").val();

        const tipo_descuento = $("#tipo_descuento option:selected").val();
        const medio_difusion = $("#medio_difusion option:selected").val();
        const forma_pago = $("#forma_pago option:selected").val();
        const factura = $("#requiere_factura option:selected").val();
        const beca = $("#solicitar_beca option:selected").val();
        const pago = $("#pago option:selected").val();
 
        //alert(id_folio + " - " + apellido_paterno + " - " + apellido_materno + " - " + nombres + " - " + email + " - " + curp);

        if(datosValidados(id_folio, apellido_paterno, apellido_materno, nombres, email, curp)){
            registrarParticipante(id_folio, apellido_paterno, apellido_materno, nombres, email, curp, rfc, telefono_movil, telefono_particular, tipo_descuento, medio_difusion, forma_pago, factura, beca, pago, e)
        }
        
    })

    //Boton Buscar Folio
    $("#btn_buscar").on("click", function(){
        let id = $("#buscar_folio").val();
        $("#curso-nombre").val("");
        $("#curso-nombre").text("");
        $("#curso-nombre").attr("name", "");
        $.ajax({ 
            method: "GET", 
            url: "../class/inscripcion/muestra_lista_folios_arranques_diplomados.php",    
            async: false,
            data:{
                id: id 
            },
            success: function(data){
                //alert(data);
                datos = JSON.parse(data);
                if(datos.estatus){
                    $("#curso-nombre").val(datos.nombre);
                    $("#curso-nombre").text(datos.nombre);
                    $("#curso-nombre").attr("name", datos.folio_encontrado);
                }else{
                    Swal.fire({ 
                        title: datos.mensaje,
                        confirmButtonText: 'Aceptar', 
                        icon: 'error',
                        confirmButtonColor: '#dc3741'
                    })
                }
            } 
        });
    });

    function validarEmail(email) {
        var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }
    
    
    
    
    
    
    
    
    
    
    //muestraFoliosArranqueCursos();

})