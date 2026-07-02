//Script para mostrar y editar el revisor de  los temarios en revisión en revision_temarios.php
$(document).ready(function() {

    //Función para mostrar el select de área del curso
    function muestraTemarios() {
        $.ajax({
            url: "../class/fetch_temarios_revision.php",
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                populateTable(response.temarios);
            },
            error: function(xhr, status, error) {
                console.error("Error fetching data:", error);
            }
        });
    }

    function populateTable(temarios){
        var tableBody = $('#tablaRevisiones' + ' tbody');
        tableBody.empty();
        $.each(temarios, function(index, temario){
            const tipoDisplay = temario.tipo === 'curso' ? 'Curso' :
                                temario.tipo === 'modulo' ? 'Módulo' :
                                temario.tipo;

            var row = `
            <tr data-id="${temario.id}" data-tipo="${tipoDisplay}">
                <td class="text-center">${temario.id}</td>
                <td class="text-center">${tipoDisplay}</td>
                <td class="text-center">${temario.nombre}</td>
                <td class="text-center">${temario.area}</td>
                <td class="text-center">${temario.fecha_emision}</td>
                <td class="text-center editable-revisor">${temario.revisor}</td>
                <td class="text-center">
                    <button class="btn btn-primary btn-sm edit-btn" data-id="${temario.id}">Editar</button>
                </td>
            </tr>
        `;
            tableBody.append(row);
        });
    }

    //Edición del Revisor
    $('#tablaRevisiones').on('click', '.edit-btn', function(){
        var row = $(this).closest('tr');
        var revisorActual = row.find('.editable-revisor').text();
        var boton = $(this);

        $.ajax({
            url: '../class/busca_revisor_curso.php',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.estado === 'success') {
                    var selectRevisor = '<select class="form-control revisor-select">';
                    $.each(response.revisores, function(index, revisor) {
                        var selected = (revisor.nombre_completo === revisorActual) ? 'selected' : '';
                        selectRevisor += `<option value="${revisor.id_usuario}" ${selected}>${revisor.nombre_completo}</option>`;
                    });
                    selectRevisor += '</select>';
    
                    row.find('.editable-revisor').html(selectRevisor);
    
                    // Cambiar botón a Guardar
                    boton.removeClass('btn-primary edit-btn')
                         .addClass('btn-success save-edit-btn')
                         .text('Guardar');
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    title: 'Error',
                    text: 'No se pudieron obtener los revisores',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            }
        });
    });

    //Guardar Revisor editado
    $('#tablaRevisiones').on('click', '.save-edit-btn', function(){
        var row = $(this).closest('tr');
        var idTemario = row.data('id');
        var tipo = row.data('tipo');
        var nuevoRevisorId = row.find('.revisor-select').val();
        var nuevoRevisorNombre = row.find('.revisor-select option:selected').text();
        var boton = $(this);

        $.ajax({
            url: "../class/fetch_temarios_revision.php",
            type: 'POST',
            data: {
                id: idTemario,
                revisor_id: nuevoRevisorId,
                tipo: tipo
            },
            dataType: 'json',
            success: function(response){

                if(response.estado === 'success'){
                    row.find('.editable-revisor').text(nuevoRevisorNombre);

                    Swal.fire({
                        title: 'Revisor actualizado',
                        text: response.mensaje,
                        icon: 'success',
                        confirmButtonText: 'Aceptar'
                    });
                    boton.removeClass('btn-success save-edit-btn')
                       .addClass('btn-primary edit-btn')
                       .text('Editar');
                } else {
                    Swal.fire({
                        title: 'Error al actualizar al revisor',
                        text: response.mensaje,
                        icon: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                }
            },
            error: function(xhr, status, error){
                Swal.fire({
                    title: 'Error',
                    text: 'No se pudo actualizar',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            }
        });
    });


    muestraTemarios();
});