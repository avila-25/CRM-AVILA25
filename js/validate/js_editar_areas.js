$(document).ready(function() {
    let ultimoID = 0;

    //Función para mostrar el select de área del curso
    function muestraArea() {
        $.ajax({
            url: "../class/busca_areas_diplomado.php",
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                populateTable(response.areas_data);
                if (response.areas_data.length > 0){
                    ultimoID = Math.max(...response.areas_data.map(area => parseInt(area.id)));
                }
            },
            error: function(xhr, status, error) {
                console.error("Error fetching data:", error);
            }
        });
    }

    function populateTable(areas){
        var tableBody = $('#tablaAreas' + ' tbody');
        tableBody.empty();
        $.each(areas, function(index, area){
            var row = `
            <tr data-id="${area.id}">
                <td class="text-center">${area.id}</td>
                <td class="text-left editable-name">${area.nombre}</td>
                <td class="text-center">
                    <button class="btn btn-primary btn-sm edit-btn" data-id="${area.id}">Editar</button>
                </td>
            </tr>
        `;
            tableBody.append(row);
        });
        $('#areaBtn').prop('disabled', false);
    }

    $('#tablaAreas').on('click', '.edit-btn', function(){
        var row = $(this).closest('tr');
        var nombreActual = row.find('.editable-name').text();

        row.find('.editable-name').html(`
            <input type="text" class="form-control name-input" value="${nombreActual}">
        `);

        $(this).removeClass('btn-primary edit-btn')
               .addClass('btn-succes save-edit-btn')
               .text('Guardar');

        row.find('.name-input').data('original-name', nombreActual);
    });

    //Guardar row editado
    $('#tablaAreas').on('click', '.save-edit-btn', function(){
        var row = $(this).closest('tr');
        var id = row.data('id');
        var nuevoNombre = row.find('.name-input').val();

        if(!nuevoNombre){
            Swal.fire({
                title: 'Error',
                text: 'El nombre no puede estar vacío',
                icon: 'warning',
                confirmButtonText: 'Aceptar'
            });
            return;
        }

        $.ajax({
            url: "../class/busca_areas_diplomado.php",
            type: 'POST',
            data: {
                action: 'update',
                id: id,
                nombre: nuevoNombre
            },
            success: function(response){
                var result = JSON.parse(response);

                if(result.status === 'success'){
                    row.find('.editable-name').text(nuevoNombre);

                    row.find('.save-edit-btn')
                       .removeClass('btn-success save-edit-btn')
                       .addClass('btn-primary edit-btn')
                       .text('Editar');
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: result.message,
                        icon: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                }
            },
            error: function(xhr, status, error){
                Swal.fire({
                    title: 'Error',
                    text: 'No se pudo actualizar el área',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            }
        });
    });

    $('#areaBtn').on('click', function() {
        $(this).prop('disabled', true);

        var nuevoId = ultimoID + 1;

        var newRow = `
        <tr class="new-row">
            <td>${nuevoId}</td>
            <td><input type="text" class="form-control nombre-input" placeholder="Nombre área"></td>
            <td>
                <button class="btn btn-success btn-sm save-new-btn">Guardar</button>
                <button class="btn btn-danger btn-sm delete-new-btn">Eliminar</button>
            </td>
        </tr>
    `;
        $('#tablaAreas tbody').append(newRow);
    });

    $('#tablaAreas').on('click', '.save-new-btn', function(){
        var row = $(this).closest('tr');
        var id = row.find('td:first').text();
        var nombre = row.find('.nombre-input').val();

        if(!nombre){
            Swal.fire({
                title: `Campos vacíos`,
                text: `Por favor ingrese el nombre del área.`,
                confirmButtonText: 'Aceptar',
                icon: 'warning',
                confirmButtonColor: '#dc3741'
            });
            return false;
        }

        $.ajax({
            url: "../class/busca_areas_diplomado.php",
            type: 'POST',
            data: {
                action: 'add',
                id: id,
                nombre: nombre
            },
            success: function(response){
                var result = JSON.parse(response);
                if(result.status === 'success'){
                    muestraArea();
                    $('#areaBtn').prop('disabled', false);
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: result.message,
                        icon: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                }
            },
            error: function(xhr, status, error){
                console.error("Error adding area:", error);
                Swal.fire({
                    title: 'Error',
                    text: 'No se pudo agregar el área',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            }
        });
    });

    // Agregar funcionalidad de borrar para nuevos registros
    $('#tablaAreas').on('click', '.delete-new-btn', function(){
        $(this).closest('tr').remove();
        $('#areaBtn').prop('disabled', false);
    });

    muestraArea();
});