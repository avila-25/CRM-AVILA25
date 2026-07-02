function createSelectFieldNoAsterisk(label, id, className, options) {
    var div = document.createElement("div");
    div.className = className;

    var formGroup = document.createElement("div");
    formGroup.className = "form-group bottom20";

    var labelElement = document.createElement("label");
    labelElement.textContent = label; // sin asterisco

    var select = document.createElement("select");
    select.className = "form-control";
    select.id = id;
    select.style.padding = "0.375rem 0.75rem";
    select.style.appearance = "auto";

    var defaultOption = document.createElement("option");
    defaultOption.value = "";
    defaultOption.textContent = "Elige una opción";
    defaultOption.selected = true;
    defaultOption.disabled = true;
    defaultOption.hidden = true;
    select.style.color = "#828282";
    select.appendChild(defaultOption);

    options.forEach(function(option) {
        var optionElement = document.createElement("option");
        optionElement.value = option.value;
        optionElement.textContent = option.text;
        select.appendChild(optionElement);
    });

    formGroup.appendChild(labelElement);
    formGroup.appendChild(select);
    div.appendChild(formGroup);

    return div;
}


// Script para crear dinámicamente los módulos de los diplomados crear_curso_diplomado.php
function handleTextareaEnter(e) {
    if (e.key === "Enter" && !e.shiftKey) {
        e.preventDefault();
    }
}

function preventFormSubmission(e) {
    if (e.key === "Enter" && !e.shiftKey && e.target.tagName !== 'textarea') {
        e.preventDefault();
    }
}

function agregarModulo() {
    var container = document.getElementById("modulo_container");
    var cantidad = document.getElementById("numero_modulos").value;

    // Limpiar el contenido del contenedor
    container.innerHTML = '';

    for (var i = 1; i <= cantidad; i++) {
        fetchRevisores(i);
        // Crear el contenedor row
        var rowDiv = document.createElement("div");
        rowDiv.className = "row";

        // Título Módulo i:
        var tituloDiv = document.createElement("div");
        tituloDiv.className = "col-md-12 col-sm-12";

        var tituloh5Div = document.createElement("h5");
        tituloh5Div.className = "bottom20";
        tituloh5Div.textContent = 'Temario del Módulo ' + i + ':';

        tituloDiv.appendChild(tituloh5Div);
        rowDiv.appendChild(tituloDiv);

        // Revisor
        rowDiv.appendChild(createSelectRevisorField("Revisor del temario del Módulo " + i +":", "revisor_" + i, "col-md-12 col-sm-12"));
        // Nombre módulo
        rowDiv.appendChild(createInputField("Nombre " + i + ":", "modulo_" + i, "col-md-4 col-sm-12"));

        // Nivel del módulo
      /*  rowDiv.appendChild(createSelectField("Nivel del temario del Módulo " + i + ":", "nivel_modulo_" + i, "col-md-4 col-sm-12", [
            { value: "2", text: "Básico" },
            { value: "3", text: "Intermedio" },
            { value: "4", text: "Avanzado" }
        ]));*/

        rowDiv.appendChild(createSelectFieldNoAsterisk("Nivel del temario del Módulo " + i + ":", "nivel_modulo_" + i, "col-md-4 col-sm-12", [
    { value: "2", text: "Básico" },
    { value: "3", text: "Intermedio" },
    { value: "4", text: "Avanzado" }
]));

        // Duración*
        rowDiv.appendChild(createNumberField("Duración del Módulo " + i + ":" , "duracion_" + i, "col-md-4 col-sm-12"));
        // Presentación*
        rowDiv.appendChild(createTextareaField("Presentación del temario del Módulo " + i + ":", "presentacion_" + i, "col-md-12 col-sm-12"));
        // Objetivos*
        rowDiv.appendChild(createTextareaField("Objetivos específicos del Módulo " + i + ":", "objetivos_" + i, "col-md-12 col-sm-12"));
        // Perfil de ingreso
        // Habilidades especialista*
        rowDiv.appendChild(createTextareaField("Perfil de ingreso del Módulo " + i + ":", "perfil_ingreso_" + i, "col-md-12 col-sm-12", false, false));
        rowDiv.appendChild(createTextareaField("Competencias del experto del Módulo " + i + "(150 caracteres):", "habilidades_especialista_" + i, "col-md-12 col-sm-12"));
        // Perfil de egreso (sin asterisco)
        rowDiv.appendChild(createTextareaField("Perfil de egreso del Módulo " + i +":", "perfil_egreso_" + i, "col-md-12 col-sm-12", false, false));
        // Recursos informáticos "Hardware" y "Software" especialista*
        rowDiv.appendChild(createTextareaField("Recursos informáticos \"Hardware\" y \"Software\" especialista Módulo " + i +":", "recursos_ee_" + i, "col-md-12 col-sm-12"));
        // Recursos informáticos "Hardware" y "Software" alumno*
        rowDiv.appendChild(createTextareaField("Recursos informáticos \"Hardware\" y \"Software\" participante Módulo " + i +":", "recursos_a_" + i, "col-md-12 col-sm-12"));
        // Temario*
        rowDiv.appendChild(createTextareaField("Contenido del temario del Módulo " + i + ":", "temario_" + i, "col-md-12 col-sm-12", true));
        // Bibliografía*
        rowDiv.appendChild(createTextareaField("Bibliografía del temario del Módulo " + i + ":", "bibliografia_" + i, "col-md-12 col-sm-12"));
        // Añadir la fila al contenedor
        container.appendChild(rowDiv);

        $('#temario_' + i).summernote({
            height: 200,
            toolbar: [
                ['para', ['paragraph']]
            ]
        });
    }//for loop

}// agregarModulos

function fetchRevisores(numeroModulo) {
    $.ajax({
        url: '../class/busca_revisor_diplomado.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            var revisorSelect = $('#revisor_' + numeroModulo);
            if (revisorSelect.length === 0) {
                console.error('Select element not found for module: ' + numeroModulo);
                return;
            }

            revisorSelect.empty();
            revisorSelect.append('<option value="" selected disabled hidden>Elige un revisor</option>');

            $(revisorSelect).append(
                $('<option>', {
                    value: 'validado',
                    text: 'Validado'
                })
            );

            // Check if response is successful and has reviewers
            if (response.estado === 'success' && response.revisores && response.revisores.length > 0) {
                // Populate reviewers
                response.revisores.forEach(function(revisor) {
                    revisorSelect.append(
                        $('<option>', {
                            value: revisor.id_usuario,
                            text: revisor.nombre_completo
                        })
                    );
                });
                revisorSelect.prop('disabled', false);
            } else {
                revisorSelect.append('<option value="" disabled>No hay revisores disponibles</option>');
                revisorSelect.prop('disabled', true);
                console.warn('No reviewers found or invalid response');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching reviewers:', status, error);
            
            // Get the select element
            var revisorSelect = $('#revisor_' + numeroModulo);
            revisorSelect.empty();
            revisorSelect.append('<option value="" disabled>Error al cargar revisores</option>');
            revisorSelect.prop('disabled', true);
        }
    });
}

function createNumberField(label, id, className) {
    var div = document.createElement("div");
    div.className = className;

    var formGroup = document.createElement("div");
    formGroup.className = "form-group bottom20";

    var labelElement = document.createElement("label");
    labelElement.innerHTML = '<b class="color_rojo">*</b> ' + label;

    var input = document.createElement("input");
    input.type = "number";
    input.id = id;
    input.className = "form-control";

    input.addEventListener('keydown', preventFormSubmission);

    formGroup.appendChild(labelElement);
    formGroup.appendChild(input);
    div.appendChild(formGroup);

    return div;
}

function createInputField(label, id, className) {
    var div = document.createElement("div");
    div.className = className;

    var formGroup = document.createElement("div");
    formGroup.className = "form-group bottom20";

    var labelElement = document.createElement("label");
    labelElement.innerHTML = '<b class="color_rojo">*</b> ' + label;

    var input = document.createElement("input");
    input.type = "text";
    input.id = id;
    input.className = "form-control";

    input.addEventListener('keydown', preventFormSubmission);

    formGroup.appendChild(labelElement);
    formGroup.appendChild(input);
    div.appendChild(formGroup);

    return div;
}

function createOptionalField(label, id, className) {
    var div = document.createElement("div");
    div.className = className;

    var formGroup = document.createElement("div");
    formGroup.className = "form-group bottom20";

    var labelElement = document.createElement("label");
    labelElement.innerHTML = label;

    var input = document.createElement("input");
    input.type = "text";
    input.id = id;
    input.className = "form-control";

    input.addEventListener('keydown', preventFormSubmission);

    formGroup.appendChild(labelElement);
    formGroup.appendChild(input);
    div.appendChild(formGroup);

    return div;
}


function createTextareaField(label, id, className, isSummernote = false, showAsterisk = true) {
    var div = document.createElement("div");
    div.className = className;

    var formGroup = document.createElement("div");
    formGroup.className = "form-group bottom20";

    var labelElement = document.createElement("label");
    // Solo agregar el asterisco si showAsterisk es true
    if (showAsterisk) {
        labelElement.innerHTML = '<b class="color_rojo">*</b> ' + label;
    } else {
        labelElement.innerHTML = label;
    }

    var textarea = document.createElement("textarea");
    textarea.id = id;
    if(id.includes("habilidades_especialista_"))
        textarea.setAttribute("maxlength", "140");
        
    
    textarea.className = "form-control";

    if (label.includes('Bibliografía')){
        textarea.addEventListener('keydown', function(e){
            if (e.key === 'Enter'){
                e.preventDefault();
                var start = this.selectionStart;
                var end = this.selectionEnd;
                this.value = this.value.substring(0, start) + '\n' + this.value.substring(end);
                this.selectionStart = this.selectionEnd = start +1;
            }
        });
    } else if (!isSummernote) {
        textarea.addEventListener('keydown', handleTextareaEnter);
    }

    formGroup.appendChild(labelElement);
    formGroup.appendChild(textarea);
    div.appendChild(formGroup);

    return div;
}

function createSelectField(label, id, className, options) {
    var div = document.createElement("div");
    div.className = className;

    var formGroup = document.createElement("div");
    formGroup.className = "form-group bottom20";

    var labelElement = document.createElement("label");
    labelElement.innerHTML = '<b class="color_rojo">*</b> ' + label;

    var select = document.createElement("select");
    select.className = "form-control";
    select.id = id;
    select.style.padding = "0.375rem 0.75rem";
    select.style.appearance = "auto";

    var defaultOption = document.createElement("option");
    defaultOption.value = "";
    defaultOption.textContent = "Elige una opción";
    defaultOption.selected = true;
    defaultOption.disabled = true;
    defaultOption.hidden = true;
    select.style.color = "#828282";
    select.appendChild(defaultOption);

    options.forEach(function(option) {
        var optionElement = document.createElement("option");
        optionElement.value = option.value;
        optionElement.textContent = option.text;
        select.appendChild(optionElement);
    });

    formGroup.appendChild(labelElement);
    formGroup.appendChild(select);
    div.appendChild(formGroup);

    return div;
}


function createSelectRevisorField(label, id, className) {
    var div = document.createElement("div");
    div.className = className;

    var formGroup = document.createElement("div");
    formGroup.className = "form-group bottom20";

    var labelElement = document.createElement("label");
    labelElement.innerHTML = label;

    var select = document.createElement("select");
    select.className = "text_lista";
    select.id = id;
    select.style.padding = "0.375rem 0.75rem";
    select.style.appearance = "auto";

    var defaultOption = document.createElement("option");
    defaultOption.value = "";
    defaultOption.textContent = "Elige una opción";
    defaultOption.selected = true;
    defaultOption.disabled = true;
    defaultOption.hidden = true;
    select.style.color = "#828282";
    select.appendChild(defaultOption);

    formGroup.appendChild(labelElement);
    formGroup.appendChild(select);
    div.appendChild(formGroup);

    return div;
}

function getSummernoteContent(id) {
    return $('#' + id).summernote('code');
}

$(document).ready(function() {
    // 
    $(document).on('keydown', 'input:not([type="textarea"])', preventFormSubmission);
    $(document).on('keydown', 'select', preventFormSubmission);
    $(document).on('keydown', 'textarea:not(.note-editor *)', handleTextareaEnter);
});