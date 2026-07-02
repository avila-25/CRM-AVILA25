class DocumentGenerator { 
    constructor() {
        this.docx = window.docx;
    }

    async generateWord(data) {
        try {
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

            const imageData = await fetch('../img/encabezado.jpg').then(r => r.arrayBuffer());
            const imageWaterMark = await fetch('../img/escudo.png').then(r => r.arrayBuffer());
            const imageFooter = await fetch('../img/pleca_presenciales.jpg').then(r => r.arrayBuffer());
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
            let contentParagraphs = contentLines.map(line => new Paragraph({ children: [ new TextRun({ text: line,size: 22, font: { name: "Open sans" } }), ], alignment: AlignmentType.JUSTIFIED, spacing: { after: 100, }, }) );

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
        } catch (error) {
            console.error('Error generating Word document:', error);
            throw error;
        }
    }
}

function getFormData() {
    let nivelModuloSelect = document.getElementById('nivel_modulo');
    let nivelModuloTexto = nivelModuloSelect.options[nivelModuloSelect.selectedIndex].text;
    var plainText = $($("#contenido_modulo").summernote?.("code")).text();

    return {
        nombre_modulo: document.getElementById('nombre_modulo').value,
        nivel_modulo: nivelModuloTexto,
        duracion_modulo: document.getElementById('duracion_modulo').value,
        presentacion_modulo: document.getElementById('presentacion_modulo').value,
        ingreso_modulo: document.getElementById('ingreso_modulo').value,
        egreso_modulo: document.getElementById('egreso_modulo').value,
        objetivo_modulo: document.getElementById('objetivo_modulo').value,
        contenido_modulo: plainText,  // Pass the plain text to be formatted in generateWord
        recursos_esp: document.getElementById('rtee_modulo').value,
        recursos_alumno: document.getElementById('rta_modulo').value,
        bibliografia_modulo: document.getElementById('bibliografia_modulo').value,
    };
}

function formatContentList(plainText) {
    let cleanText = plainText.replace(/\s+/g, ' ').trim();
    let lines = cleanText.match(/\d+\.(?:\d+)?\s+[^0-9]+/g) || [];
    
    return lines
        .map(line => {
            line = line.trim();
            if (line.match(/^\d+\.\s/)) {
                return line;
            }
            return '    ' + line;
        });
}

function formatBibliographyList(bibliographyText) {
    let lines = bibliographyText.split('\n').map(line => line.trim()).filter(line => line.length > 0);

    return lines;
}

async function downloadWord() {
    const data = getFormData();
    const docGen = new DocumentGenerator();
    await docGen.generateWord(data);
}
