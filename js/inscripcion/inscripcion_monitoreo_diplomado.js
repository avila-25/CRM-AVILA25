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
            url: "../class/inscripcion/muestra_lista_folios_arranques_diplomados.php",        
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
                    $("#curso-nombre").attr("name", datos.folio_encontrado);
                    
                    if(!datos.estatus_diplomado){              //Si curso no está abierto o cerrado, muestra botón de abrir
                        $("#btn_abrir").removeClass("d-none");
                    }else{
                        $("#estatus_curso").removeClass("d-none");
                        $("#estatus_curso").text("Curso "+datos.estatus_diplomado);
                        if(datos.estatus_diplomado == "Abierto"){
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
            url: "../class/inscripcion/muestra_lista_participantes_diplomado_modulo.php",       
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


    //Validando peso del archivo DESCUENTO
    document.getElementById('comprobante_descuento').addEventListener('change', function () {
        const file_descuento = this.files[0]; // Obtiene el archivo seleccionado
        if (file_descuento) {
            const maxSize = 2 * 1024 * 1024; // 2 MB en bytes
            if (file_descuento.size > maxSize) {
                $("#comprobante_descuento").focus();
                Swal.fire({
                    title: 'El archivo supera el tamaño máximo permitido (2 MB)',
                    //text: "Favor de verificar el formato correcto del correo",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                this.value = ""; // Limpia el input
            }
        }
    });

        //Validando peso del archivo Constancia Fiscal
    document.getElementById('constancia_fiscal').addEventListener('change', function () {
        const file_constancia = this.files[0]; // Obtiene el archivo seleccionado
        if (file_constancia) {
            const maxSize = 2 * 1024 * 1024; // 2 MB en bytes
            if (file_constancia.size > maxSize) {
                $("#constancia_fiscal").focus(); 
                Swal.fire({
                    title: 'El archivo supera el tamaño máximo permitido (2 MB)',
                    //text: "Favor de verificar el formato correcto del correo",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                this.value = ""; // Limpia el input
            }
        }
    });

        //Validando peso del archivo BECA
    document.getElementById('formato_beca').addEventListener('change', function () {
        const file_beca = this.files[0]; // Obtiene el archivo seleccionado
        if (file_beca) {
            const maxSize = 2 * 1024 * 1024; // 2 MB en bytes
            if (file_beca.size > maxSize) {
                $("#formato_beca").focus();
                Swal.fire({
                    title: 'El archivo supera el tamaño máximo permitido (2 MB)',
                    //text: "Favor de verificar el formato correcto del correo",
                    confirmButtonText: 'Aceptar',
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                });
                this.value = ""; // Limpia el input
            }
        }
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

    let id_inscripcion_actual = 0;   //Variable global para almacenar el ID del alumno que se está editando
    //Boton "Editar"
    $(document).on('click', '#btnEditar', function(){ 
        $('.pago_container').removeClass('d-none'); 
        $('.pago_container').show();
        let id_inscripcion = $(this).val();
        $("#btn_guardar").val(id_inscripcion);        //Asignando el ID al boton de actualizar para guardar la info en BD
        id_inscripcion_actual = id_inscripcion;   // <-- guardamos el alumno actual
        $("#btn_guardar").val(id_inscripcion);        //Asignando el ID al boton de actualizar para guardar la info en BD
        //alert("BTN editar -> " + id_inscripcion);

        //Ajax   por JQUERY
        $.ajax({ 
            method:"POST",  
            url: "../class/inscripcion/muestra_participante_diplomado_inscrito.php",            
            async: false, 
            data:{ 
                id_inscripcion: id_inscripcion 
            },
            success: function(data){  //RESPUESTA DE SERVIDOR  
                let datos = JSON.parse(data);
                //console.log(data);
                
                if(datos.estatus){  
                        //$('#tipo_descuento').before(Link_tipo_pago);  
                        // refrescar estado de pagos al abrir el modal
                        const idIns = $("#btn_guardar").val();
                        //if (idIns) consultarPagoDiplomadoPorInscripcion(idIns);
                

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

                        $("#recursador").val(datos.recursador);
                        $("#costo_recursar").val(datos.costo_recursador);
                        $("#observaciones").val(datos.observaciones);
                        $("#bajaTemporal").val(datos.temporal);
                        console.log("Contacto ID -> " + datos.contacto);
                        $("#contactosSelect").val(datos.contacto == null ? 0 : datos.contacto);
                        // console.log("Temporal -> " + datos.temporal);

                        if(datos.recursador === "Si"){
                            $("#secc_costo_recurso").removeClass("d-none");
                        }else{
                            $("#secc_costo_recurso").addClass("d-none");
                        }

                        //Removiendo link previamente cargados para no acumularlos si busca info de 2 o más usuarios
                        $('a[id="archivo_descuento"]').remove();
                        $('a[id="archivo_rfc"]').remove();
                        $('a[id="archivo_beca"]').remove();
                        
                        let descuento = "Particular"; 
                        let factura = "No"; 
                        let beca = "No"; 

                        if(datos.tipo_pago != descuento && datos.tipo_pago != ""){                                        //Si tiene descuento en el pago entonces se muestra link 
                            $("#comprobante-descuento-container").removeClass("d-none");         //Mostrando boton de cargar archivo
                            const Link_tipo_pago = '<a href="../documentos/inscripciones/descuentos_diplomados/'+id_inscripcion+'_descuento.pdf" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="archivo_descuento" value="">Ver descuento previamente cargado</a>';
                            $('#tipo_descuento').before(Link_tipo_pago);
                        }/*else{
                            $("#comprobante-descuento-container").addClass("d-none");        //Ocultando boton de cargar adjuntar archivo
                        }*/
                        
                        if(datos.factura != factura && datos.factura != ""){                                        //Si tiene rfc entoncess se muestra link de constancia fiscal
                            $("#constancia-fiscal-container").removeClass("d-none");         //Mostrando boton de cargar archivo
                            const Link_tipo_pago = '<a href="../documentos/inscripciones/constancia_fiscal_diplomados/'+id_inscripcion+'_rfc.pdf" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="archivo_rfc" value="">Ver constancia fiscal previamente cargado</a>';
                            $('#requiere_factura').before(Link_tipo_pago);
                        }/*else{
                            $("#constancia-fiscal-container").addClass("d-none");            //Ocultando boton de cargar adjuntar archivo
                        }*/

                        if(datos.beca != beca && datos.beca != ""){                                        //Si tiene rfc entoncess se muestra link de beca
                            $("#formato-beca-container").removeClass("d-none");        //Mostrando boton de cargar archivo
                            const Link_tipo_pago = '<a href="../documentos/inscripciones/becas_diplomados/'+id_inscripcion+'_beca.pdf" target="_blank" style="display: block; margin-bottom: 10px; color: blue;" id="archivo_beca" value="">Ver archivo beca previamente cargado</a>';
                            $('#solicitar_beca').before(Link_tipo_pago);
                        }/*else{
                            $("#formato-beca-container").addClass("d-none");        //Ocultando boton de cargar adjuntar archivo
                        }*/

                        let folio = $("#curso-nombre").attr("name");
                        // 1. Buscar la fila del alumno en la tabla
                        let $fila = $('#tablaParticipantes')
                            .find('button#btnEditar[value="' + id_inscripcion_actual + '"]')
                            .closest('tr');
                        // 2. Tomar la celda de "Monto a Pagar"
                        //    Columnas: 0=Nombre, 1=ApPat, 2=ApMat, 3=Correo, 4=Tel, 5=Monto a Pagar
                        console.log("Fila encontrada:", $fila);
                        console.log("id_inscripcion_actual:", id_inscripcion_actual);   
                        let montoTexto = $fila.find('td').eq(5).text().trim(); // p.ej. "$20,072.00"
                        

                        // ponerlo en moneda
                        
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
                        $("#dip_total").val(amount.toFixed(2));

                        console.log("Folio:", folio);
                        //console.log("Forma de pago:", forma_pago);
                        console.log("Monto a pagar:", amount);
                        console.log("ID Inscripción Actual:", id_inscripcion_actual);
                        console.log("Generando pago para:", nombreCompleto);
                        console.log("Correo:", correoAlumno);
                        console.log("Teléfono:", telefonoAlumno);
                        console.log("Curso:", nombreCurso);
                        recalcularSaldoDiplomado();
                        if (idIns) consultarPagoDiplomadoPorInscripcion(idIns);
                    
                }else{      //Hubo un error al intentar mostrar la información
                    Swal.fire({
                        title: dato.mensaje,
                        confirmButtonText: 'Aceptar',
                        icon: 'error',
                        confirmButtonColor: '#CB383B'
                    }).then((result) => {
                        if (result.isConfirmed) {          //Si usuario confirma actualizar página
                            $(location).attr('href','../vistas/inscripcion_monitoreo_diplomado.php');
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

    function registrarParticipante(id_inscripcion, id_participante, apellido_paterno, apellido_materno, nombres, email, rfc, telefono_movil, telefono_particular, tipo_descuento, medio_difusion, forma_pago, factura, beca, pago, recursador, costo_recursar, observaciones, temporal, contacto){
        //alert(id_inscripcion +" - "+ id_participante +" - "+ apellido_paterno +" - "+ apellido_materno +" - "+ nombres +" - "+ email +" - "+ rfc +" - "+ telefono_movil +" - "+ telefono_particular +" - "+ tipo_descuento +" - "+ medio_difusion +" - "+ forma_pago +" - "+ factura +" - "+ beca +" - "+ pago);
        
        let formData = new FormData(document.getElementById("formInscripcion"));    //Gerenado instancia de formulario para posteriormente almacenar sus datos
        //AJAX con javascript
        let peticion = new XMLHttpRequest();  

        peticion.open("post","../class/inscripcion/actualizar_inscripcion_participante_diplomado.php"), false;     //Definiendo ruta de AJAX y tipo      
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
        formData.append("recursador", recursador);
        formData.append("costo_recursar", costo_recursar);
        formData.append("observaciones", observaciones); 
        formData.append("temporal", temporal); 
        formData.append("contacto", contacto);

        //alert(observaciones);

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
                                    //$(location).attr('href','../views/inscripcion_monitoreo_diplomado.php'); 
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
                            text: "Los archivos pesan demasiado, favor de verificarlo",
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

    //Select recursador
    $("#recursador").on("change", function(){
        let recursador = $("#recursador option:selected").val();
        let seccion = $("#secc_costo_recurso");
        if(recursador === "Si"){
            seccion.removeClass("d-none");
        }else{
            seccion.addClass("d-none");
            $("#costo_recursar").val("0");
        }
    })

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
        const recursador = $("#recursador option:selected").val();
        const costo_recursar = $("#costo_recursar").val();
        const observaciones = $("#observaciones").val();
        const temporal = $("#bajaTemporal option:selected").val();
        const contacto = $("#contactosSelect option:selected").val();

        if(datosValidados(apellido_paterno, apellido_materno, nombres, email)){
            registrarParticipante(id_inscripcion, id_participante, apellido_paterno, apellido_materno, nombres, email, rfc, telefono_movil, telefono_particular, tipo_descuento, medio_difusion, forma_pago, factura, beca, pago, recursador, costo_recursar, observaciones, temporal, contacto)
        }
        
    });

    //Boton abrir curso
    $("#btn_abrir").on("click", function(){
        const id_inscripcion = $("#curso-nombre").attr("name");
        const estatus = "Abierto";

        //alert(id_inscripcion);
        //Guarda estatus del arranque curso en BD
        $.ajax({ 
            method: "GET", 
            url: "../class/inscripcion/actualizar_estatus_diplomado_arranque_abierto.php",        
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

    function muestraContactos() {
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

    function setBadgePagado(parcialidad, pagado) {
        const $badge = $('#dip_p' + parcialidad + '_pagado');
        if (pagado) {
            $badge.text('Sí')
            .removeClass('badge-no')
            .addClass('badge-success')
            .css({ backgroundColor: '#49a846', color: '#fff', padding: '5px 10px', borderRadius: '4px' });
        } else {
            $badge.text('No')
            .removeClass('badge-success')
            .addClass('badge-no')
            .css({ backgroundColor: '#dc3545', color: '#fff', padding: '5px 10px', borderRadius: '4px' });
        }
    }

    function toggleAccionesParcialidad(parcialidad, pagado) {
        // si está pagado, deshabilita generar (comprobar lo dejamos habilitado)
        const $row = $('#tablaParcialidades tr[data-parcialidad="' + parcialidad + '"]');

        $row.find('.btnGenerarPagoDiplomado').prop('disabled', !!pagado);

        // OJO: NO bloqueamos tipo, y NO bloqueamos monto aquí.
        // El monto lo vamos a bloquear SOLO si ya existe un pago generado en esa parcialidad
    }

    function toggleAccionesParcialidad(parcialidad, pagado, tieneRegistro, montoFijo) {

        const $row = $('#tablaParcialidades tr[data-parcialidad="' + parcialidad + '"]');

        // Si está pagado -> NO dejamos generar más en esa parcialidad
        $row.find('.btnGenerarPagoDiplomado').prop('disabled', !!pagado);

        // ✅ NO bloqueamos tipo (para poder generar el otro tipo: ficha o línea)
        $row.find('.dip-tipo').prop('disabled', false);

        // ✅ SOLO bloqueamos MONTO si ya existe un pago generado (ficha o línea)
        const $monto = $row.find('.dip-parcialidad-monto');

        if (montoFijo !== null && montoFijo !== undefined && montoFijo !== '') {
            const n = Number(montoFijo);
            if (!isNaN(n)) {
                $monto.val(n.toFixed(2));
            }
        }

        $monto.prop('disabled', !!tieneRegistro);
    }

    function actualizarResumenPagadoTotal(info) {
        if (info.pagado_total === null || info.pagado_total === undefined) {
            $('#dip_pagado_total').val('—');
            return;
        }
        $('#dip_pagado_total').val(info.pagado_total ? 'Sí' : 'No');
    }
    const URL_GENERAR_PAGO_DIP = '../app/api/generar_pago_diplomado.php';
    const URL_CONSULTAR_PAGO_DIP = '../app/api/consultar_pago_diplomado_por_inscripcion.php';

    $(document).on('click', '.btnGenerarPagoDiplomado', function () {
        const parcialidad = parseInt($(this).data('parcialidad'), 10);
        const inscripcionId = $("#btn_guardar").val();

        if (!inscripcionId) {
            Swal.fire({ title:'Error', text:'No se detectó id_inscripcion.', icon:'error' });
            return;
        }

        if (!validarParcialidadesVsTotal()) return;

        const monto = getMonto('#dip_p' + parcialidad + '_monto');
        if (!monto || monto <= 0) {
            Swal.fire({
            title: 'Monto requerido',
            text: 'Captura un monto válido para la parcialidad ' + parcialidad,
            icon: 'warning',
            confirmButtonColor: '#dc3741'
            });
            return;
        }

        const tipo = $('#dip_p' + parcialidad + '_tipo').val(); // 'linea' | 'ficha'

        Swal.fire({
            title: 'Generando pago...',
            html: `Parcialidad ${parcialidad} (${tipo}) por ${money(monto)}`,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading()
        });

        $.ajax({
            method: 'POST',
            url: URL_GENERAR_PAGO_DIP,
            dataType: 'json',
            timeout: 15000,
            data: {
            diplomado_inscripcion_id: inscripcionId,
            parcialidad: parcialidad,
            tipo: tipo,
            alumno: {
                nombre: ($("#nombres").val() + ' ' + $("#apellido_paterno").val() + ' ' + $("#apellido_materno").val()).trim(),
                email: $("#email").val(),
                telefono: $("#telefono_movil").val(),
                curso: $("#curso-nombre").text(),
                importe: monto
            }
            },
            success: function(resp){
                Swal.close();
                        
                if (!resp.ok) {
                    showRespError(resp, 'No se pudo generar el pago', 'error');
                    return;
                }

                // ✅ Refrescar y mostrar resumen como en CURSO
                consultarPagoDiplomadoPorInscripcion(inscripcionId, parcialidad, {
                    showSwal: true,
                    swalTitle: 'Pago generado',
                    swalIcon: 'success'
                });
                recalcularSaldoDiplomado();
                /* if (!resp.ok) {
                    Swal.fire({
                    title: resp.message || 'No se pudo generar el pago',
                    text: (resp.errors && resp.errors.length) ? resp.errors.join('\n') : (resp.error || ''),
                    icon: 'error',
                    confirmButtonColor: '#dc3741'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Pago generado',
                    html: `<p><strong>Parcialidad:</strong> ${parcialidad}</p>
                        <p><strong>Tipo:</strong> ${resp.tipo}</p>
                        <p><strong>Estado:</strong> ${resp.estado}</p>`,
                    icon: 'success',
                    confirmButtonColor: '#28a745'
                }).then(() => {
                    // refrescar estado por inscripción (pinta badges)
                    consultarPagoDiplomadoPorInscripcion(inscripcionId);
                }); */
            },
            error: function(xhr, status){
                Swal.close();
                showAjaxError(xhr, status, 'No se pudo generar el pago', 'Intenta de nuevo.');
            }
        });
    });

    $(document).on('click', '.btnComprobarPagoDiplomado', function () {
        const parcialidad = parseInt($(this).data('parcialidad'), 10);
        const inscripcionId = $("#btn_guardar").val();

        if (!inscripcionId) {
            Swal.fire({ title:'Error', text:'No se detectó id_inscripcion.', icon:'error' });
            return;
        }

        Swal.fire({
            title: 'Comprobando pago...',
            html: `Consultando parcialidad ${parcialidad}`,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading()
        });

        $.ajax({
            method: 'POST',
            url: URL_CONSULTAR_PAGO_DIP,
            dataType: 'json',
            timeout: 15000,
            data: {
                diplomado_inscripcion_id: inscripcionId,
                parcialidad: parcialidad,
                amount: getMonto('#dip_total'),
                p1: getMonto('#dip_p1_monto'),
                p2: getMonto('#dip_p2_monto'),
                p3: getMonto('#dip_p3_monto'),
            },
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
            success: function(resp){
                Swal.close();
                if (!resp.ok) {
                    showRespError(resp, 'No se pudo consultar', 'warning');
                    return;
                }

                pintarEstadoPagosDiplomado(resp);

                //const pagado = !!(resp.pagado_por_parcialidad || {})[parcialidad];
                const pagadoTotal = !!resp.pagado_total;
                const pagadoParcial = !!(resp.pagado_por_parcialidad || {})[parcialidad];

                const pagado = pagadoTotal || pagadoParcial;

                Swal.fire({
                title: pagado ? '✅ Pago confirmado' : '⏳ Aún no pagado',
                html: buildResumenHtmlDiplomado(resp, parcialidad),
                icon: pagado ? 'success' : 'warning',
                confirmButtonColor: pagado ? '#28a745' : '#dc3741',
                width: 700
                });

                Swal.fire({
                    title: pagado ? '✅ Pago confirmado' : '⏳ Aún no pagado',
                    html: buildResumenHtmlDiplomado(resp, parcialidad),
                    icon: pagado ? 'success' : 'warning',
                    confirmButtonColor: pagado ? '#28a745' : '#dc3741',
                    width: 700
                });
                recalcularSaldoDiplomado();
                /* Swal.close();

                if (!resp.ok) {
                    Swal.fire({
                    title: resp.message || 'No se pudo consultar',
                    text: (resp.errors && resp.errors.length) ? resp.errors.join('\n') : (resp.error || ''),
                    icon: 'warning',
                    confirmButtonColor: '#dc3741'
                    });
                    return;
                }

                // Esperado: resp.pagado_por_parcialidad = {1:true/false,2:...,3:...}, resp.pagado_total bool
                const map = resp.pagado_por_parcialidad || {};
                const pagado = !!map[parcialidad];

                setBadgePagado(parcialidad, pagado);

                // ✅ refresca montos fijos y bloqueo de inputs según pagos existentes
                consultarPagoDiplomadoPorInscripcion(inscripcionId);

                actualizarResumenPagadoTotal(resp);
                recalcularSaldoDiplomado();


                Swal.fire({
                    title: pagado ? '✅ Pago confirmado' : '⏳ Aún no pagado',
                    text: pagado ? 'La parcialidad ya quedó pagada.' : 'Sigue pendiente, intenta más tarde.',
                    icon: pagado ? 'success' : 'warning',
                    confirmButtonColor: pagado ? '#28a745' : '#dc3741'
                }); */
            },
            error: function(xhr, status){
                Swal.close();
                showAjaxError(xhr, status, 'No se pudo comprobar el pago', 'Intenta más tarde.');
            }
        });
    });

    function consultarPagoDiplomadoPorInscripcion(inscripcionId, parcialidadFocus = null, options = {}) {
        return $.ajax({
            method: 'POST',
            url: URL_CONSULTAR_PAGO_DIP,
            dataType: 'json',
            timeout: 15000,
             data: {
                diplomado_inscripcion_id: inscripcionId,

                // ✅ Total del diplomado
                amount: getMonto('#dip_total'),

                // ✅ Montos definidos por el usuario (tu “plan” real)
                p1: getMonto('#dip_p1_monto'),
                p2: getMonto('#dip_p2_monto'),
                p3: getMonto('#dip_p3_monto'),

                ...(parcialidadFocus ? { parcialidad: parcialidadFocus } : {})
            },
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
            success: function(resp){
                Swal.close();
                if (!resp.ok) return;

                pintarEstadoPagosDiplomado(resp);

                if (options.showSwal) {
                    Swal.fire({
                        title: options.swalTitle || 'Resumen de pago',
                        html: buildResumenHtmlDiplomado(resp, parcialidadFocus),
                        icon: options.swalIcon || 'info',
                        confirmButtonColor: '#004179',
                        width: 700
                    });
                    recalcularSaldoDiplomado();
                }
            },
            error: function(xhr, status){
                // opcional: solo log o modal de error
                // showAjaxError(xhr, status, 'Error al consultar', 'No se pudo consultar el pago.');
            }
        });
    }



    function validarParcialidadesVsTotal() {
        // Helpers locales (por si no existen globalmente)
        const parseMonto = (v) => {
            if (v === null || v === undefined) return 0;
            if (typeof v === 'number') return v;
            let s = String(v).trim();
            if (!s) return 0;
            // quita $ y comas
            s = s.replace(/\$/g, '').replace(/,/g, '');
            const n = parseFloat(s);
            return isNaN(n) ? 0 : n;
        };

        // Si ya tienes getMonto() global, úsalo; si no, usa el parser de arriba.
        const getMontoSafe = (selector) => {
            if (typeof window.getMonto === 'function') return window.getMonto(selector);
            return parseMonto($(selector).val());
        };

        const total = getMontoSafe('#dip_total');
        if (!total || total <= 0) {
            Swal.fire({
                title: 'Total inválido',
                text: 'No se detectó el total del diplomado. Revisa que esté cargado en el campo Total.',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
            return false;
        }

        const p1 = getMontoSafe('#dip_p1_monto');
        const p2 = getMontoSafe('#dip_p2_monto');
        const p3 = getMontoSafe('#dip_p3_monto');

        // No negativos
        if (p1 < 0 || p2 < 0 || p3 < 0) {
            Swal.fire({
                title: 'Monto inválido',
                text: 'Las parcialidades no pueden ser negativas.',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
            return false;
        }

        const sum = (p1 || 0) + (p2 || 0) + (p3 || 0);

        // No exceder el total
        if (sum > total + 0.009) {
            Swal.fire({
                title: 'Suma excede el total',
                text: `La suma de parcialidades (${sum.toFixed(2)}) no puede ser mayor al total (${total.toFixed(2)}).`,
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
            return false;
        }

        // Si ya capturaron las 3 parcialidades, entonces deben cuadrar al total
        const capturadas = [p1, p2, p3].filter(x => x > 0).length;
        if (capturadas === 3 && Math.abs(sum - total) > 0.009) {
            Swal.fire({
                title: 'Parcialidades no cuadran',
                text: `Si vas a usar 3 parcialidades, la suma (${sum.toFixed(2)}) debe ser igual al total (${total.toFixed(2)}).`,
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
            return false;
        }

        return true;
    }

    function getMonto(selector) {
        // Lee el valor del input (o texto si no es input)
        let v = $(selector).val();
        if (v === undefined) v = $(selector).text();

        if (v === null || v === undefined) return 0;

        // Normaliza: quita $ , espacios, y convierte coma decimal si aplica
        let s = String(v).trim();
        if (!s) return 0;

        // Quita símbolos comunes
        s = s.replace(/\$/g, '').replace(/,/g, '').replace(/\s+/g, '');

        const n = parseFloat(s);
        return isNaN(n) ? 0 : n;
    }

    function money(n) {
        const num = (typeof n === 'number') ? n : parseFloat(n);
        const safe = isNaN(num) ? 0 : num;
        return '$' + safe.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function pintarPagadoEnTablaPrincipal(inscripcionId, pagadoTotal) {
        if (!inscripcionId) return;

        const $fila = $('#tablaParticipantes')
            .find('button#btnEditar[value="' + inscripcionId + '"]')
            .closest('tr');

        if (!$fila.length) return;

        // Ajusta el índice según tu tabla de diplomado:
        // En curso era td.eq(6). En diplomado puede variar.
        const colEstatusPago = 6;

        if (pagadoTotal) {
            $fila.find('td').eq(colEstatusPago).html(
            '<span class="badge badge-no" style="background-color: #28a745; color: #ffffff; font-weight: bold;">Sí</span>'
            );
        } else {
            /* $fila.find('td').eq(colEstatusPago).html(
            '<span class="badge badge-no" style="background-color: #dc3545; color: #ffffff; font-weight: bold;">No</span>'
            ); */
        }
    }

    function recalcularSaldoDiplomado() {
        console.log("Recalculando saldo...");
        const total = getMonto('#dip_total');
        const p1 = getMonto('#dip_p1_monto');
        const p2 = getMonto('#dip_p2_monto');
        const p3 = getMonto('#dip_p3_monto');

        const suma = p1 + p2 + p3;
        console.log(`Total: ${total}, Suma parcialidades: ${suma}`);
        console.log(`Saldo calculado: ${total} - ${suma} = ${total - suma}`);
        console.log(`Saldo ajustado (no negativo): ${money(Math.max(total - suma, 0))}`);
        console.log(`p1: ${p1}, p2: ${p2}, p3: ${p3}`); 
        const saldo = Math.max(total - suma, 0);

        $('#dip_saldo').val(money(saldo));
    }


    function escapeHtml(s) {
        return String(s ?? '').replace(/[&<>"']/g, (m) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;',
        }[m]));
    }

    function errorsToHtml(resp) {
        if (resp && Array.isArray(resp.errors) && resp.errors.length) {
            return `
            <ul style="text-align:left;margin:0;padding-left:18px;">
                ${resp.errors.map(e => `<li>${escapeHtml(e)}</li>`).join('')}
            </ul>`;
        }

        if (resp && resp.error) {
            return `<pre style="text-align:left;white-space:pre-wrap;margin:0;">${escapeHtml(resp.error)}</pre>`;
        }

        return '';
    }

    function showRespError(resp, fallbackTitle = 'Error', icon = 'error') {
        Swal.fire({
            title: resp?.message || fallbackTitle,
            html: errorsToHtml(resp) || `<p style="margin:0;">Ocurrió un problema.</p>`,
            icon,
            confirmButtonColor: '#dc3741'
        });
    }

    function showAjaxError(xhr, status, fallbackTitle, fallbackText) {
        const resp = xhr?.responseJSON;
        if (resp && typeof resp === 'object') {
            // ✅ esto permite que se vea el message del back (409/422) como en CURSO
            const icon = (xhr.status === 409 || xhr.status === 422) ? 'warning' : 'error';
            showRespError(resp, fallbackTitle, icon);
            return;
        }

        let title = fallbackTitle || 'Error';
        let text = fallbackText || 'No se pudo completar la operación.';

        if (status === 'timeout') {
            title = 'Tiempo agotado';
            text = 'El servidor tardó demasiado en responder.';
        }

        Swal.fire({
            title,
            text,
            icon: 'error',
            confirmButtonColor: '#dc3741'
        });
    }

    function buildResumenHtmlDiplomado(resp, parcialidad = null) {
        const resumen = resp?.resumen || {};
        const mapPagado = resp?.pagado_por_parcialidad || {};

        const parciales = parcialidad ? [parcialidad] : [1,2,3];

        let html = `<div style="text-align:left;">`;

        if (resp?.pagado_total !== undefined) {
            html += `<p style="margin:0 0 8px 0;">
                <strong>Pagado total:</strong> ${resp.pagado_total ? '✅ Sí' : '⏳ No'}
            </p>`;
        }

        parciales.forEach(p => {
            const item = resumen[p] || {};
            const pagado = !!mapPagado[p];

            html += `<hr style="margin:10px 0;" />`;
            html += `<h6 style="margin:0 0 6px 0;">Parcialidad ${p} — ${pagado ? '✅ Pagado' : '⏳ Pendiente'}</h6>`;

            const ficha = item.ficha;
            const linea = item.linea;

            if (!ficha && !linea) {
                html += `<p style="margin:0;"><em>Sin pagos generados.</em></p>`;
                return;
            }

            if (ficha) {
                html += `<p style="margin:0 0 6px 0;">
                    <strong>Ficha:</strong> #${escapeHtml(ficha.id)} — ${escapeHtml(ficha.estado)} — ${money(ficha.importe)}
                    ${ficha.pdf ? ` · <a href="${escapeHtml(ficha.pdf)}" target="_blank">Ver PDF</a>` : ''}
                </p>`;
            }

            if (linea) {
                const urlPago = linea.url_pago || linea.postUrl;
                html += `<p style="margin:0;">
                    <strong>En línea:</strong> #${escapeHtml(linea.id)} — ${escapeHtml(linea.estado)} — ${money(linea.importe)}
                    ${urlPago ? ` · <a href="${escapeHtml(urlPago)}" target="_blank">Ir a pagar</a>` : ''}
                </p>`;
            }
        });

        html += `</div>`;
        return html;
    }

    function aplicarMontoFijoSiYaHayPago(resp) {
        // ✅ Si hay ficha/linea en una parcialidad, fijamos el monto y ya no se mueve
        const resumen = resp?.resumen || {};

        [1,2,3].forEach(p => {
            const info = resumen[p] || {};
            const pago = info.ficha || info.linea;

            const $monto = $('#dip_p' + p + '_monto');
            if (!$monto.length) return;

            if (pago && pago.importe !== undefined && pago.importe !== null) {
                const fijo = parseFloat(pago.importe) || 0;
                $monto.val(fijo.toFixed(2));
                $monto.prop('disabled', true); // ✅ SOLO monto
            } else {
                $monto.prop('disabled', false);
            }
        });
    }
    function setPagadoTotalUI(pagadoTotal) {
        $('#dip_pagado_total').val(pagadoTotal ? 'Sí' : 'No');

        // reflejar también en el select "¿Realizó el pago?"
        if (pagadoTotal) {
            $('#pago').val('Si');
        }
        }

        function lockPagosDiplomado(isLocked) {
        // Bloquea inputs de montos y tipo
        $('#dip_p1_monto, #dip_p2_monto, #dip_p3_monto').prop('disabled', isLocked);
        $('#dip_p1_tipo, #dip_p2_tipo, #dip_p3_tipo').prop('disabled', isLocked);

        // Bloquea botones de generar (comprobar lo puedes dejar habilitado si quieres)
        $('.btnGenerarPagoDiplomado').prop('disabled', isLocked);

        // Opcional: bloquear también "Comprobar"
        // $('.btnComprobarPagoDiplomado').prop('disabled', isLocked);

        // Opcional: bloquear select pago manual
        $('#pago').prop('disabled', isLocked);
    }

    function pintarEstadoPagosDiplomado(resp) {
        const map = resp.pagado_por_parcialidad || {};

        // 1) Pintar badges por parcialidad (esto sí)
        [1,2,3].forEach(p => {
            const pagado = !!map[p];
            setBadgePagado(p, pagado);
            toggleAccionesParcialidad(p, pagado);
        });

        // 2) Pintar “Pagado total”
        actualizarResumenPagadoTotal(resp);

        // 3) Si está pagado total => BLOQUEAR TODO (incluye COMPROBAR)
        if (resp && resp.pagado_total) {
            // saldo se debe ver 0 (o el que corresponda)
            $('#dip_saldo').val(money(0));

            bloquearAccionesSiPagadoTotal(true);
            // ✅ aquí: sincronizar tabla principal
            const inscripcionId = $("#btn_guardar").val(); // id de inscripción actual
            console.log("***********Inscripción ID para sincronizar tabla principal:", inscripcionId);
            const pagadoTotal = !!resp.pagado_total;

            pintarPagadoEnTablaPrincipal(inscripcionId, pagadoTotal);

            // IMPORTANTE: aquí salimos para que NO se re-habilite nada por otras funciones
            return;
        }

        // 4) Si NO está pagado total => comportamiento normal
        bloquearAccionesSiPagadoTotal(false);
        aplicarMontoFijoSiYaHayPago(resp);
        recalcularSaldoDiplomado();
    }


    function bloquearAccionesSiPagadoTotal(pagadoTotal) {
        const isPaid = !!pagadoTotal;

        // Generar + comprobar
        $('.btnGenerarPagoDiplomado').prop('disabled', isPaid);
        $('.btnComprobarPagoDiplomado').prop('disabled', isPaid);

        // Bloquea también selects y montos (para que no “muevan” cosas ya pagadas)
        $('.dip-tipo').prop('disabled', isPaid);
        $('.dip-parcialidad-monto').prop('disabled', isPaid);

        // Si quieres dejar visible el resumen pero bloquear todo:
        // nada más con eso queda perfecto.
    }
    //muestraContactos();
   if (window.location.pathname.includes('inscripcion_monitoreo_diplomado.php')) {
            muestraContactos();
    }

})