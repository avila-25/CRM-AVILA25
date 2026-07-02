class DocumentGenerator {
    constructor() {
        this.docx = window.docx;
    }

    async generateModuleWord(data) {
        const { 
            Document,
            Paragraph,
            TextRun,
            AlignmentType,
            ImageRun,
            Header,
            Footer,
            HorizontalPositionRelativeFrom,
            HorizontalPositionAlign,
            VerticalPositionRelativeFrom,
            VerticalPositionAlign
        } = window.docx;

        const imageData = await fetch('../img/header.png').then(r => r.arrayBuffer());
        const imageWaterMark = await fetch('../img/escudo.png').then(r => r.arrayBuffer());
        const imageFooter = await fetch('../img/footer.png').then(r => r.arrayBuffer());
        const header = new Header({
            children: [
                new Paragraph({ children: [ new ImageRun({ data: imageData, transformation: { width: 800, height: 100, }, }), ], spacing: { before: 0, after: 700, }, indent: { left: -1500, } }),
                new Paragraph({ children: [ new ImageRun({ data: imageWaterMark, transformation:{ width: 300, height: 280, }, floating: { zIndex: 5, horizontalPosition: { relative: HorizontalPositionRelativeFrom.PAGE, align: HorizontalPositionAlign.CENTER, offset: 0, }, verticalPosition: { relative: VerticalPositionRelativeFrom.PAGE, align: VerticalPositionAlign.CENTER, offset: 0, }, allowOverlap: true, layoutInCell: true, }, }), ], }),
            ],
        });

        const footer = new Footer({
            children: [ new Paragraph({ children: [ new ImageRun({ data: imageFooter, transformation: { width: 700, height: 35, }, floating: { horizontalPosition: { relative: HorizontalPositionRelativeFrom.PAGE, align: HorizontalPositionAlign.CENTER, }, verticalPosition: { relative: VerticalPositionRelativeFrom.PARAGRAPH , align: VerticalPositionAlign.CENTER, }, }, }), ], }),],
        });

        let contentLines = formatContentList(data.contenido_modulo);
        let contentParagraphs = [];

        // Create a separate paragraph for each line
        contentLines.forEach(line => {
            contentParagraphs.push(
                new Paragraph({
                    children: [
                        new TextRun({
                            text: line,
                            size: 22,
                            font: { name: "Open sans" }
                        })
                    ],
                    alignment: AlignmentType.JUSTIFIED,
                    spacing: { 
                        after: 200,  // Space after each paragraph
                        line: 360,   // Line spacing
                    }
                })
            );
        });

        let bibliographyLines = formatBibliographyList(data.bibliografia_modulo);
        let bibliographyParagraphs = bibliographyLines.map(line => new Paragraph({ children: [ new TextRun({ text: line, size: 22, font: { name: "Open sans" } }), ], bullet: { level: 0 }, alignment: AlignmentType.JUSTIFIED, spacing: { after: 100, }, }) );

        const doc = new Document({
            sections: [{
                properties: { page: { margin: { header: 0, footer: 900, } } },
                headers: { default: header },
                footers: { default: footer },
                children: [
                    new Paragraph({ children: [ new TextRun({ text: data.nombre_modulo, color: "#004179", bold: true, size: 36, font: { name: "Open sans" } }), ], alignment: AlignmentType.CENTER, spacing: { before: 200, after: 200, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "NIVEL: ", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }), new TextRun({ text: data.nivel_modulo, allCaps: true, color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.RIGHT, spacing: { before: 700, after: 200, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "PRESENTACIÓN", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { before: 700, after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: data.presentacion_modulo, size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.JUSTIFIED, spacing: { after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "PERFIL DE INGRESO", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: data.ingreso_modulo, size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.JUSTIFIED, spacing: { after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "OBJETIVO", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { before: 100, after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: data.objetivo_modulo, size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.JUSTIFIED, spacing: { after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "TEMARIO", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { before: 100, after: 300, }, }),
                    ...contentParagraphs,
                    new Paragraph({ children: [ new TextRun({ text: "PERFIL DE EGRESO", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { before: 300, after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: data.egreso_modulo, size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.JUSTIFIED, spacing: { after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "Recursos informáticos PARA EL EXPERTO ESPECIALISTA", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { before: 100, after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: data.recursos_esp, size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.JUSTIFIED, spacing: { after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "DURACIÓN", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.LEFT, spacing: { before: 100, after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: data.duracion_modulo, size: 22, font: { name: "Open sans" } }), new TextRun({ text: " horas", size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.JUSTIFIED, spacing: { after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "Recursos informáticos PARA EL ALUMNO", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { before: 100, after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: data.recursos_alumno, size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.JUSTIFIED, spacing: { after: 300,}, }),
                    new Paragraph({ children: [ new TextRun({ text: "BIBLIOGRAFÍA", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { before: 100, after: 300, }, }),
                    ...bibliographyParagraphs,
                ],
            }],
        });

        const blob = await window.docx.Packer.toBlob(doc);
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'temario_' + data.nombre_modulo + '.docx';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }

    async generateCourseWord(data) {
        const { 
            Document,
            Paragraph,
            TextRun,
            AlignmentType,
            ImageRun,
            Header,
            Footer,
            HorizontalPositionRelativeFrom,
            HorizontalPositionAlign,
            VerticalPositionRelativeFrom,
            VerticalPositionAlign
        } = window.docx;

        const imageData = await fetch('../img/header.png').then(r => r.arrayBuffer());
        const imageWaterMark = await fetch('../img/escudo.png').then(r => r.arrayBuffer());
        const imageFooter = await fetch('../img/footer.png').then(r => r.arrayBuffer());
        const header = new Header({
            children: [
                new Paragraph({ children: [ new ImageRun({ data: imageData, transformation: { width: 800, height: 100, }, }), ], spacing: { before: 0, after: 700, }, indent: {left: -1500, } }),
                new Paragraph({ children: [ new ImageRun({ data: imageWaterMark, transformation:{ width: 300, height: 280, }, floating: { zIndex: 5, horizontalPosition: { relative: HorizontalPositionRelativeFrom.PAGE, align: HorizontalPositionAlign.CENTER, offset: 0, }, verticalPosition: { relative: VerticalPositionRelativeFrom.PAGE, align: VerticalPositionAlign.CENTER, offset: 0, }, allowOverlap: true, layoutInCell: true, }, }), ], }), ],
        });

        const footer = new Footer({ children: [ new Paragraph({ children: [ new ImageRun({ data: imageFooter, transformation: { width: 700, height: 35, }, floating: { horizontalPosition: { relative: HorizontalPositionRelativeFrom.PAGE, align: HorizontalPositionAlign.CENTER, }, verticalPosition: { relative: VerticalPositionRelativeFrom.PARAGRAPH , align: VerticalPositionAlign.CENTER , }, }, }), ], }), ],
        });

        let contentLines = formatCourseContentList(data.contenido_curso);
        let contentParagraphs = contentLines.map(line => {
            if (!line.trim()) return null; // Skip empty lines
            
            return new Paragraph({
                children: [
                    new TextRun({
                        text: line,
                        size: 22,
                        font: { name: "Open sans" }
                    })
                ],
                alignment: AlignmentType.JUSTIFIED,
                spacing: {
                    after: 250,
                    line: 200
                }
            });
        }).filter(p => p !== null); 

        let bibliographyLines = formatCourseBibliographyList(data.bibliografia_curso);
        let bibliographyParagraphs = bibliographyLines.map(line => new Paragraph({ children: [ new TextRun({ text: line, size: 22, font: { name: "Open sans" } }), ], bullet: { level: 0 }, alignment: AlignmentType.JUSTIFIED, spacing: { after: 200, }, }) );

        const doc = new Document({
            sections: [{
                properties: { page: { margin: { header: 0, footer: 900, } } },
                headers: { default: header },
                footers: { default: footer },
                children: [
                    new Paragraph({ children: [ new TextRun({ text: data.nombre_curso, color: "#004179", bold: true, size: 36, font: { name: "Open sans" } }), ], alignment: AlignmentType.CENTER, spacing: { before: 200, after: 200, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "ÁREA: ", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }), new TextRun({ text: data.area_curso_nombre, allCaps: true, color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.RIGHT, spacing: { before: 700, after: 200, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "PRESENTACIÓN", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { before: 700, after: 300, },  }),
                    new Paragraph({ children: [ new TextRun({ text: data.presentacion_curso, size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.JUSTIFIED, spacing: { after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "PERFIL DE INGRESO", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: data.ingreso_curso, size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.JUSTIFIED, spacing: { after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "OBJETIVO", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { before: 100, after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: data.objetivo_curso, size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.JUSTIFIED, spacing: { after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "TEMARIO", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { before: 100, after: 300, }, }),
                    ...contentParagraphs,
                    new Paragraph({ children: [ new TextRun({ text: "PERFIL DE EGRESO", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { before: 100, after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: data.egreso_curso, size: 22, font: { name: "Open sans"} }), ], alignment: AlignmentType.JUSTIFIED, spacing: { after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "Recursos informáticos PARA EL EXPERTO ESPECIALISTA", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { before: 100, after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: data.recursos_esp, size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.JUSTIFIED, spacing: { after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "DURACIÓN", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.LEFT, spacing: { before: 100, after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: data.duracion_curso, size: 22, font: { name: "Open sans" } }), new TextRun({ text: " horas", size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.JUSTIFIED, spacing: { after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "Recursos informáticos PARA EL ALUMNO", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { before: 100, after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: data.recursos_alumno, size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.JUSTIFIED, spacing: { after: 300, }, }),
                    new Paragraph({ children: [ new TextRun({ text: "BIBLIOGRAFÍA", color: "#004179", bold: true, size: 22, font: { name: "Open sans" } }) ], alignment: AlignmentType.LEFT, spacing: { before: 100, after: 300, }, }),
                    ...bibliographyParagraphs,
                ],
            }],
        });

        const blob = await window.docx.Packer.toBlob(doc);
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'temario_' + data.nombre_curso + '.docx';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
    }

    async generateDocument(data, tipo) {
        try {
            if (tipo === "modulo") {
                await this.generateModuleWord(data);
            } else if (tipo === "curso") {
                await this.generateCourseWord(data);
            } else {
                console.error("Tipo de documento no válido. Debe ser 'modulo' o 'curso'.");
            }
        } catch (error) {
            console.error('Error al generar el documento Word:', error);
            throw error;
        }
    }
}

function getCourseFormData() {
    // Ajuste específico según el tipo
        let areaCursoSelect = document.getElementById('area_curso');
        let areaCursoTexto = areaCursoSelect.options[areaCursoSelect.selectedIndex].text;
        var htmlContent = $("#contenido_curso").summernote('code');
    
        return {
            nombre_curso: document.getElementById('nombre_curso').value,
            area_curso_nombre: areaCursoTexto,
            duracion_curso: document.getElementById('duracion_curso').value,
            presentacion_curso: document.getElementById('presentacion_curso').value,
            ingreso_curso: document.getElementById('perfil_ingreso_curso').value,
            egreso_curso: document.getElementById('perfil_egreso_curso').value,
            objetivo_curso: document.getElementById('objetivo_curso').value,
            contenido_curso: htmlContent,
            recursos_esp: document.getElementById('recursos_tecnicos_esp').value,
            recursos_alumno: document.getElementById('recursos_tecnicos_al').value,
            bibliografia_curso: document.getElementById('bibliografia_curso').value,
        };
}

function formatCourseBibliographyList(bibliographyText) {
    // Divide el texto en líneas usando saltos de línea
    let lines = bibliographyText.split('\n').map(line => line.trim()).filter(line => line.length > 0);

    // Regresa las líneas como un array
    return lines;
}

//Funciones módulo
function getFormData() {
    let nivelModuloSelect = document.getElementById('nivel_modulo');
    let nivelModuloTexto = nivelModuloSelect.options[nivelModuloSelect.selectedIndex].text;
    var htmlContent = $("#contenido_modulo").summernote('code');

    return {
        nombre_modulo: document.getElementById('nombre_modulo').value,
        nivel_modulo: nivelModuloTexto,
        duracion_modulo: document.getElementById('duracion_modulo').value,
        presentacion_modulo: document.getElementById('presentacion_modulo').value,
        ingreso_modulo: document.getElementById('ingreso_modulo').value,
        egreso_modulo: document.getElementById('egreso_modulo').value,
        objetivo_modulo: document.getElementById('objetivo_modulo').value,
        contenido_modulo: htmlContent,  // Pass the plain text to be formatted in generateWord
        recursos_esp: document.getElementById('rtee_modulo').value,
        recursos_alumno: document.getElementById('rta_modulo').value,
        bibliografia_modulo: document.getElementById('bibliografia_modulo').value,
    };
}

function formatContentList(htmlContent) {
    return formatCourseContentList(htmlContent);
}

function formatCourseContentList(htmlContent) {

    console.log('Received HTML content:', htmlContent);

    const div = document.createElement('div');
    div.innerHTML = htmlContent || '';

    function processElement(element){
        const marginLeft = parseInt(element.style.marginLeft) || 0;
        const level = Math.floor(marginLeft / 12.5);

        const text = element.textContent.trim();
        if (!text) return null;
        
        // Add indentation
        const indentation = '  '.repeat(level);
        return indentation + text;
    }

    const lines = Array.from(div.querySelectorAll('p'))
    .map(p => processElement(p))
    .filter(line => line !== null);

    // Add logging to debug
    console.log('Processed lines:', lines);

    return lines;
}

function formatBibliographyList(bibliographyText) {
    let lines = bibliographyText.split('\n').map(line => line.trim()).filter(line => line.length > 0);

    return lines;
}

// Obtiene el valor del parámetro "tipo"
async function downloadWord() {
    const tipo = sessionStorage.getItem('temarioTipo'); // Determina el tipo
    const docGen = new DocumentGenerator();

    if (tipo === 'modulo') {
        const data = getFormData();
        await docGen.generateModuleWord(data); // Llama a la función de generación de módulos
    } else if (tipo === 'curso') {
        const data = getCourseFormData();
        await docGen.generateCourseWord(data); // Llama a la función de generación de cursos
    } else {
        console.error('Tipo no especificado o no válido en la URL');
    }
}