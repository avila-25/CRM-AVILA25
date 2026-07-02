$(document).ready(function() {

    //Boton Buscar Folio
    $("#btn_buscar").on("click", function(){
        let id = $("#buscar_folio").val();
        $("#curso-nombre").val("");
        $("#curso-nombre").text("");
        $("#curso-nombre").attr("name", "");
        $("#btn_abrir").addClass("d-none");
        $("#estatus_curso").addClass("d-none");


        //Muestra nombre del curso en ventana
        $.ajax({ 
            method: "GET", 
            url: "../class/inscripcion/muestra_lista_folios_arranques_cursos.php",      
            async: false, 
            data:{
                id: id
            },
            success: function(data){
                datos = JSON.parse(data);
                let color_fondo = "#ff643e";
                if(datos.estatus){
                    $("#curso-nombre").val(datos.nombre);
                    $("#curso-nombre").text(datos.nombre);
                    $("#curso-nombre").attr("name", datos.id_arranque_curso);
                    
                    if(!datos.estatus_curso){              //Si curso no está abierto o cerrado, muestra botón de abrir
                        $("#btn_abrir").removeClass("d-none");
                    }else{
                        $("#estatus_curso").removeClass("d-none");
                        $("#estatus_curso").text("Curso "+datos.estatus_curso);
                        if(datos.estatus_curso == "Abierto"){
                            color_fondo = "#49a846";
                        }
                        $("#estatus_curso").css("background-color", color_fondo).css("color", "#ffffff")   
                    }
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
    


        //Muestra lista de participantes inscritos en el curso
        $.ajax({ 
            method: "GET", 
            url: "../class/inscripcion/muestra_lista_participantes_curso.php",     
            async: false,
            data:{
                id: id
            },
            success: function(data){
                //alert(data);
                datos = JSON.parse(data);
                $("#tablaParticipantes").html(datos)
            } 
        });
    });  //FIN boton buscar folio

    //Boton "Editar"
    $(document).on('click', '#btnEditar', function(){ 
        //Mostraar contenedor de pago 
        $('.pago_container').removeClass('d-none'); 
        $('.pago_container').show();
        let id_inscripcion = $(this).val();
        $("#btn_guardar").val(id_inscripcion);        //Asignando el ID al boton de actualizar para guardar la info en BD
        id_inscripcion_actual = id_inscripcion;   // <-- guardamos el alumno actual
        //alert("BTN editar -> " + id_inscripcion);

        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST", 
            url: "../class/inscripcion/muestra_participante_curso_inscrito.php",          
            async: false, 
            data:{ 
                id_inscripcion: id_inscripcion 
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                //console.log(data);
                
                if(datos.estatus){  
                        //$('#tipo_descuento').before(Link_tipo_pago);                  

                        $("#nombres").attr("name", datos.fk_id_participante);
                        $("#nombres").val(datos.nombre);
                        $("#apellido_paterno").val(datos.apellido_paterno);
                        $("#apellido_materno").val(datos.apellido_materno);
                        $("#email").val(datos.correo);
                        $("#curp").val(datos.curp);
                        $("#rfc").val(datos.rfc);
                        $("#telefono_movil").val(datos.celular);
                        $("#telefono_particular").val(datos.particular);

                        $("#tipo_descuento").val(datos.tipo_pago);
                        $("#medio_difusion").val(datos.enterado);
                        $("#forma_pago").val(datos.forma_pago);
                        $("#requiere_factura").val(datos.factura);
                        $("#solicitar_beca").val(datos.beca);
                        $("#pago").val(datos.pagado);
                        $("#bajaTemporal").val(datos.temporal);
                        $("#contactosSelect").val(datos.contacto_id == null ? 0 : datos.contacto_id);
                        //console.log("bajaTemporal " + datos.temporal)

                        //Removiendo link previamente cargados para no acumularlos si busca info de 2 o más usuarios
                        $('a[id="archivo_descuento"]').remove();
                        $('a[id="archivo_rfc"]').remove();
                        $('a[id="archivo_beca"]').remove();
                        
                        let descuento = "Particular";
                        let factura = "No";
                        let beca = "No";

                        if(datos.tipo_pago != descuento && datos.tipo_pago != ""){                                        //Si tiene descuento en el pago entonces se muestra link 
                            $("#comprobante-descuento-container").removeClass("d-none");         //Mostrando boton de cargar archivo
                            const Link_tipo_pago = '<a href="../documentos/inscripciones/descuentos_cursos/'+id_inscripcion+'_descuento.pdf" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="archivo_descuento" value="">Ver descuento previamente cargado</a>';
                            $('#tipo_descuento').before(Link_tipo_pago);
                        }/*else{
                            $("#comprobante-descuento-container").addClass("d-none");        //Ocultando boton de cargar adjuntar archivo
                        }*/
                        
                        if(datos.factura != factura && datos.factura != ""){                                        //Si tiene rfc entoncess se muestra link de constancia fiscal
                            $("#constancia-fiscal-container").removeClass("d-none");         //Mostrando boton de cargar archivo
                            const Link_tipo_pago = '<a href="../documentos/inscripciones/constancia_fiscal_cursos/'+id_inscripcion+'_rfc.pdf" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="archivo_rfc" value="">Ver constancia fiscal previamente cargado</a>';
                            $('#requiere_factura').before(Link_tipo_pago);
                        }/*else{
                            $("#constancia-fiscal-container").addClass("d-none");            //Ocultando boton de cargar adjuntar archivo
                        }*/

                        if(datos.beca != beca && datos.beca != ""){                                        //Si tiene rfc entoncess se muestra link de beca
                            $("#formato-beca-container").removeClass("d-none");        //Mostrando boton de cargar archivo
                            const Link_tipo_pago = '<a href="../documentos/inscripciones/becas_cursos/'+id_inscripcion+'_beca.pdf" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="archivo_beca" value="">Ver archivo beca previamente cargado</a>';
                            $('#solicitar_beca').before(Link_tipo_pago);
                        }/*else{
                            $("#formato-beca-container").addClass("d-none");        //Ocultando boton de cargar adjuntar archivo
                        }*/
                }else{      //Hubo un error al intentar mostrar la información
                    Swal.fire({
                        title: dato.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/inscripcion_monitoreo_curso.php');
                        }
                    });
                }
                
            }
        });
    })  //Fin boton editar

    function datosValidados(apellido_paterno, apellido_materno, nombres, email){

            if(apellido_paterno != ""){
                //if(apellido_materno != ""){
                    if(nombres != ""){
                        if(email != ""){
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
        return false;
    }  //FIN datosValidados()

    function registrarParticipante(id_inscripcion, id_participante, apellido_paterno, apellido_materno, nombres, email, rfc, telefono_movil, telefono_particular, tipo_descuento, medio_difusion, forma_pago, factura, beca, pago, temporal, contacto) {
        //alert(id_inscripcion +" - "+ id_participante +" - "+ apellido_paterno +" - "+ apellido_materno +" - "+ nombres +" - "+ email +" - "+ rfc +" - "+ telefono_movil +" - "+ telefono_particular +" - "+ tipo_descuento +" - "+ medio_difusion +" - "+ forma_pago +" - "+ factura +" - "+ beca +" - "+ pago);
        
        let formData = new FormData(document.getElementById("formInscripcion"));    //Gerenado instancia de formulario para posteriormente almacenar sus datos
        //AJAX con javascript
        let peticion = new XMLHttpRequest(); 

        peticion.open("post","../class/inscripcion/actualizar_inscripcion_participante.php"), false;     //Definiendo ruta de AJAX y tipo    
        formData.append("id_inscripcion", id_inscripcion);
        formData.append("id_participante", id_participante);            //Agregando datos que se psaran por parametros de objeto FormData para enviar por ajax
        formData.append("apellido_paterno", apellido_paterno); 
        formData.append("apellido_materno", apellido_materno); 
        formData.append("nombres", nombres); 
        formData.append("email", email); 
        //formData.append("curp", curp); 
        formData.append("rfc", rfc); 
        formData.append("telefono_movil", telefono_movil); 
        formData.append("telefono_particular", telefono_particular); 
        formData.append("tipo_descuento", tipo_descuento); 
        formData.append("medio_difusion", medio_difusion); 
        formData.append("forma_pago", forma_pago); 
        formData.append("factura", factura); 
        formData.append("beca", beca); 
        formData.append("pago", pago);
        formData.append("temporal", temporal);
        formData.append("contacto", contacto );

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
                                      $("#btn_buscar").trigger("click");
                                    //$(location).attr('href','../views/inscripcion_monitoreo_curso.php');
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
    }   //FIN actualizarParticipante

    function validarEmail(email) {
        var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }

    //Botón guardar o actualizar informacion
    $("#btn_guardar").on("click", function(){

        const id_inscripcion = $("#btn_guardar").val();
        const id_participante = $("#nombres").attr("name");
        const apellido_paterno = $("#apellido_paterno").val();
        const apellido_materno = $("#apellido_materno").val();
        const nombres = $("#nombres").val();
        const email = $("#email").val();
        //const curp = $("#curp").val();
        const rfc = $("#rfc").val();
        const telefono_movil = $("#telefono_movil").val();
        const telefono_particular = $("#telefono_particular").val();

        const tipo_descuento = $("#tipo_descuento option:selected").val();
        const medio_difusion = $("#medio_difusion option:selected").val();
        const forma_pago = $("#forma_pago option:selected").val();
        const factura = $("#requiere_factura option:selected").val();
        const beca = $("#solicitar_beca option:selected").val();
        const pago = $("#pago option:selected").val();
        const temporal = $("#bajaTemporal option:selected").val();
        const contacto = $("#contactosSelect option:selected").val();


        if(datosValidados(apellido_paterno, apellido_materno, nombres, email)){
            registrarParticipante(id_inscripcion, id_participante, apellido_paterno, apellido_materno, nombres, email, rfc, telefono_movil, telefono_particular, tipo_descuento, medio_difusion, forma_pago, factura, beca, pago, temporal, contacto);
        }
    });

    //Boton abrir curso
    $("#btn_abrir").on("click", function(){
        const id_inscripcion = $("#curso-nombre").attr("name");
        const estatus = "Abierto";

        //Guarda estatus del arranque curso en BD
        $.ajax({ 
            method: "GET", 
            url: "../class/inscripcion/actualizar_estatus_curso_arranque_abierto.php",       
            async: false, 
            data:{
                id_inscripcion: id_inscripcion,
                estatus: estatus
            },
            success: function(data){
                datos = JSON.parse(data);
                if(datos.estatus){
                    Swal.fire({
                        title: datos.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'success',
                        confirmButtonColor: '#28a745',
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma
                            $(location).attr('href','../views/inicio.php');
                        }
                    });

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

    //Función para mostrar las instituciones en el select
    function muestraInstituciones() {
        $.ajax({
            method: "GET",
            url: "../class/administrador/busca_contactos.php",
            dataType: 'json',
            success: function(response) {
                $("#contactosSelect").html(response.select_html);
            },
            error: function(xhr, status, error) {
                console.error("Error fetching data: ", error);
            }
        });
    }
        
   // Revisar en qué página está para ejecutar la función apropiada
    if (window.location.pathname.includes('inscripcion_monitoreo_curso.php')) {
            muestraInstituciones();
    }

    let forma_pago_seleccionada;
    let id_inscripcion_actual = null;   // <-- id de la tabla inscripciones

    // Quiero un on change del select de forma_pago para ver que tipo de pago selecciona el usuario
    $("#forma_pago").on("change", function() {
        let forma_pago = $(this).val();
        forma_pago_seleccionada = forma_pago;
        console.log("Forma de pago seleccionada: " + forma_pago);
    });

    $("#btn_generar_pago").on("click", function() {
        // buscar variables necesarias para generar el pago 
        /* let folio = $("#curso-nombre").attr("name");
        let forma_pago = forma_pago_seleccionada;
        let amount = 0; */

        let folio = $("#curso-nombre").attr("name");
        let forma_pago = forma_pago_seleccionada ?? $("#forma_pago").val(); // valor por defecto si no se ha seleccionado nada
        //let id_inscripcion_actual = id_inscripcion_actual;
        let amount = 0;

        if (!id_inscripcion_actual) {
            alert("Primero selecciona un alumno (botón Editar).");
            return;
        }

        // 1. Buscar la fila del alumno en la tabla
        let $fila = $('#tablaParticipantes')
            .find('button#btnEditar[value="' + id_inscripcion_actual + '"]')
            .closest('tr');

        // vemos si esta pagado
        let estatus_pago = $fila.find('td').eq(6).text().trim().toLowerCase(); // columna 6 = estatus de pago
        if (estatus_pago === 'sí' || estatus_pago === 'si') {
            Swal.fire({
                title: 'El pago ya ha sido realizado',
                text: 'No es necesario generar un nuevo pago para este alumno.',
                icon: 'info',
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#28a745'
            });
           return;
        }


        // 2. Tomar la celda de "Monto a Pagar"
        //    Columnas: 0=Nombre, 1=ApPat, 2=ApMat, 3=Correo, 4=Tel, 5=Monto a Pagar
        let montoTexto = $fila.find('td').eq(5).text().trim(); // p.ej. "$20,072.00"
        let nombreAlumno = $fila.find('td').eq(0).text().trim();
        let apellido_paterno = $fila.find('td').eq(1).text().trim();
        let apellido_materno = $fila.find('td').eq(2).text().trim();

        let nombreCompleto = nombreAlumno + ' ' + apellido_paterno + ' ' + apellido_materno;
        let correoAlumno = $fila.find('td').eq(3).text().trim();
        let telefonoAlumno = $fila.find('td').eq(4).text().trim();

        let nombreCurso = $("#curso-nombre").text().trim();
        

        // 3. Limpiar formato y convertir a número
        montoTexto = montoTexto.replace(/\$/g, '').replace(/,/g, '');
        amount = parseFloat(montoTexto) || 0;

        console.log("Folio:", folio);
        console.log("Forma de pago:", forma_pago);
        console.log("Monto a pagar:", amount);
        console.log("ID Inscripción Actual:", id_inscripcion_actual);
        console.log("Generando pago para:", nombreCompleto);
        console.log("Correo:", correoAlumno);
        console.log("Teléfono:", telefonoAlumno);
        console.log("Curso:", nombreCurso);

        /**
         * // 1. Datos que vendrán de tu formulario / AJAX
            $inscripcionId = isset($_POST['inscripcion_id']) ? (int)$_POST['inscripcion_id'] : 0; -- folio
            $tipo          = $_POST['tipo'] ?? 'linea'; // 'ficha' | 'linea' -- forma de pago

            $alumno = [
                'nombre'   => 'Juan Pérez',  falta
                'email'    => 'erick.tapia@unam.mx', falta
                'telefono' => '5512345678', falta
                'curso'    => 'Curso X', falta
                'importe'  => 1234.56, -- amount
            ];
         */
        // datos para enviar a backend
        let pagoData = {
            inscripcion_id: id_inscripcion_actual,
            tipo: forma_pago.toLowerCase() === 'línea' ? 'linea' : 'ficha',
            alumno: {
                nombre: nombreCompleto,
                email: correoAlumno,
                telefono: telefonoAlumno ?? 8888888888,
                curso: nombreCurso,
                importe: amount
            }
        };

        $.ajax({
            method: 'POST',
            url: '../app/api/generar_pago.php',
            data: pagoData,
            dataType: 'json', // Muy importante para que jQuery ya lo entregue parseado
            timeout: 15000, // ⏱ 15 segundos de espera máximo
            beforeSend: function () {
                // Loader mientras se genera el pago
                Swal.fire({
                    title: 'Generando tu pago...',
                    html: 'Por favor espera un momento.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(dato) {
                console.log("Respuesta del backend:", dato);
                // Quitamos el loader
                Swal.close();
                // Caso éxito: ok = true
                if (dato.ok) {
                    Swal.fire({
                        title: 'Pago generado correctamente',
                        html: `
                            <p><strong>ID de pago:</strong> ${dato.pagoId}</p>
                            <p><strong>Tipo:</strong> ${dato.tipo}</p>
                            <p><strong>Estado:</strong> ${dato.estado}</p>
                        `,
                        icon: 'success',
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#28a745',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Aquí haces lo que quieras después de generar el pago
                            // Por ejemplo redirigir:
                            // window.location.href = '../views/inicio.php';
                        }
                    });
                    return;
                }

                // Caso error con ok = false pero 200 (por si algún día decides mandar 200)
                let titulo = dato.message || 'No se pudo generar el pago';
                let html = '';

                if (Array.isArray(dato.errors) && dato.errors.length > 0) {
                    html = '<ul style="text-align:left;">';
                    dato.errors.forEach(function(err) {
                        html += `<li>${err}</li>`;
                    });
                    html += '</ul>';
                } else if (dato.error) {
                    html = `<p>${dato.error}</p>`;
                }

                Swal.fire({
                    title: titulo,
                    html: html || 'Revisa la información e inténtalo de nuevo.',
                    icon: 'warning',
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#CB383B'
                });
            },
            error: function(xhr, status, error) {
                console.error("Error en la petición de pago:", status, error);
                // Quitamos el loader si sigue abierto
                Swal.close();
                
                let titulo = "Error en la petición de pago";
                let mensaje = "Ocurrió un error inesperado. Intenta nuevamente.";

                // Intentar leer el JSON que viene del backend (422 o 500)
                if (xhr.responseText) {
                    try {
                        const resp = JSON.parse(xhr.responseText);

                        if (resp.message) {
                            titulo = resp.message;
                        }
                        if (Array.isArray(resp.errors) && resp.errors.length > 0) {
                            mensaje = resp.errors.join('\n');
                        } else if (resp.error) {
                            mensaje = resp.error;
                        }
                    } catch (e) {
                        // Si no es JSON, dejamos el mensaje genérico
                        console.warn('No se pudo parsear respuesta de error como JSON');
                    }
                }

                Swal.fire({
                    title: titulo,
                    text: mensaje,
                    icon: 'error',
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#CB383B'
                });
            }
        });


        // Aquí ya puedes mandar amount a tu backend / pasarela de pago
    });
    console.log("Archivo JS cargado correctamente.");

    //detectarCambios en el select de tipo_descuento para mostrar u ocultar el contenedor de pago
    $("#tipo_descuento").on("change", function() {
        console.log("Tipo de descuento hide: " + $(this).val());
        $(".pago_container").addClass("d-none");
        $("#pago_container").hide();

    });

    // Otra forma de ver cambio en tipo_descuento con document
    document.getElementById("tipo_descuento").addEventListener("change", function() {
        console.log("Tipo de descuento 111 (document): " + this.value);
        document.getElementById("pago_container").classList.add("d-none");
    });

    // Monitor botón comprobar pago
    $("#btn_comprobar_pago").on("click", function() {
        //alert("Funcionalidad en desarrollo.");
        const pagoId = $('#pago_id').val(); // o de donde lo saques
        console.log("ID Inscripción Actual:", id_inscripcion_actual);
        //checar que id_inscripcion_actual no sea nulo y este pagado
        // vemos si esta pagado
        let $fila = $('#tablaParticipantes')
            .find('button#btnEditar[value="' + id_inscripcion_actual + '"]')
            .closest('tr')
        let estatus_pago = $fila.find('td').eq(6).text().trim().toLowerCase(); // columna 6 = estatus de pago
        if (estatus_pago === 'sí' || estatus_pago === 'si') {
            Swal.fire({
                title: 'El pago ya ha sido realizado',
                text: 'No es necesario comprobar el pago para este alumno.',
                icon: 'info',
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#28a745'
            });
           return;
        }
        if (!id_inscripcion_actual) {
            alert("Primero selecciona un alumno (botón Editar).");
            return;
        }
        consultarPago(id_inscripcion_actual);
    });

    function consultarPago(inscripcionId) {
         inscripcionId = parseInt(inscripcionId, 10);

        if (!inscripcionId || inscripcionId <= 0) {
            Swal.fire({
                title: 'Dato inválido',
                text: 'inscripcion_id debe ser un número mayor a 0.',
                icon: 'warning',
                confirmButtonColor: '#CB383B'
            });
            return;
        }

        $.ajax({
            method: 'POST',
            url: '../app/api/consultar_pago.php',
            data: { inscripcion_id: inscripcionId },
            dataType: 'json',
            timeout: 15000,

            beforeSend: function () {
                Swal.fire({
                    title: 'Consultando pago...',
                    html: 'Verificando estado de pago. Por favor espera.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => Swal.showLoading()
                });
            },

            success: function (resp) {
                Swal.close();
                console.log('Consulta por inscripción:', resp);

                if (!resp.ok) {
                    Swal.fire({
                        title: resp.message || 'No se pudo consultar',
                        text: (resp.errors && resp.errors.length) ? resp.errors.join('\n') : (resp.error || 'Intenta nuevamente.'),
                        icon: 'warning',
                        confirmButtonColor: '#CB383B'
                    });
                    return;
                }

                const estadoGlobal = (resp.estado || '').toLowerCase();
                const pagado = !!resp.pagado;

                const ficha = resp.pagos?.ficha;
                const linea = resp.pagos?.linea;

                let icon = 'info';
                let title = 'Estado de pago';
                if (pagado) { 
                    icon = 'success'; 
                    title = '✅ Pago confirmado';
                    //style="background-color: #28a745;"
                    //cambiar por medio de la id_inscripcion_actual el estatus de pago en la tabla
                    // en la tabla de participantes cambiar el estatus de pago a "Pagado"
                    // buscar la fila del participante
                    let $fila = $('#tablaParticipantes')
                        .find('button#btnEditar[value="' + inscripcionId + '"]')
                        .closest('tr');
                    // cambiar la celda de estatus de pago (suponiendo que es la columna 6)
                    // debe quedar algo asi <span class="badge badge-no" style="background-color: #28a745;">Sí</span>
                    $fila.find('td').eq(6).html('<span class="badge badge-no" style="background-color: #28a745; color: #ffffff; font-weight: bold;">Sí</span>');
                    //$fila.find('td').eq(6).text('Si').css('color', '#28a745').css('font-weight', 'bold');
                }
                else if (estadoGlobal === 'pendiente') { icon = 'warning'; title = '⏳ Pago pendiente'; }
                else { icon = 'info'; title = 'Estado de pago'; }

                // Construir detalle legible
                let html = `<p><strong>Inscripción:</strong> ${resp.inscripcionId}</p>
                            <p><strong>Estado global:</strong> ${resp.estado}</p>`;

                if (ficha) {
                    html += `<hr><p><strong>Ficha</strong> (ID: ${ficha.pagoId})</p>
                            <p>Estado: ${ficha.estado}</p>
                            ${ficha.pdf_url_abs ? `<p><a href="${ficha.pdf_url_abs}" target="_blank">Ver/Descargar ficha (PDF)</a></p>` : ''}`;
                }

                if (linea) {
                    html += `<hr><p><strong>Pago en línea</strong> (ID: ${linea.pagoId})</p>
                            <p>Estado: ${linea.estado}</p>`;
                    // Si tienes post_url, puedes mostrar botón o link (según tu flujo)
                    if (linea.url_pago) {
                        html += `<p><a href="${linea.url_pago}" target="_blank">Realizar pago en línea</a></p>`;
                    }
                }

                Swal.fire({
                    title,
                    html,
                    icon,
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#28a745'
                });
            },

            error: function (xhr, status, error) {
                Swal.close();
                console.error('Error consulta:', status, error);

                let title = 'Error al consultar';
                let text = 'Ocurrió un error inesperado.';

                if (status === 'timeout') {
                    title = 'Tiempo de espera agotado';
                    text = 'El servidor tardó demasiado en responder. Intenta nuevamente.';
                } else if (xhr.status === 404) {
                    title = 'Sin pagos';
                    text = 'No se encontraron pagos para esa inscripción.';
                } else if (xhr.status === 422) {
                    title = 'Validación';
                    text = 'inscripcion_id no es válido.';
                } else if (xhr.responseText) {
                    try {
                        const r = JSON.parse(xhr.responseText);
                        title = r.message || title;
                        if (Array.isArray(r.errors) && r.errors.length) text = r.errors.join('\n');
                        else if (r.error) text = r.error;
                    } catch (e) {}
                }

                Swal.fire({
                    title,
                    text,
                    icon: 'error',
                    confirmButtonColor: '#CB383B'
                });
            }
        });
    }


})