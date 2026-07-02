<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL); 
 
//Desactiva todos las notificaciones de error de PHP
//error_reporting(0);

require '../class/conexion.php';
require '../class/funciones.php';
require '../class/var_sesion.php';

global $id_user;  
global $nom_user; 
global $rol_user;   


//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();                                             
}  

?>
 
<!doctype html>
<html class="no-js" lang="es">
<head>
    <title>Cuestionarios de opinión diplomados</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="author" content="ThemeZaa">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1" />
    <link rel="shortcut icon" href="../img/favicon_0.ico" type="image/vnd.microsoft.icon" />
    <link rel="stylesheet" type="text/css" href="../css/font-icons.min.css">
    <link rel="stylesheet" type="text/css" href="../css/theme-vendors.min.css">
    <link rel="stylesheet" type="text/css" href="../css/style.css" />
    <link rel="stylesheet" type="text/css" href="../css/responsive.css" />
    <script src="../libs/jquery/jquery_3-6-0.js"></script>
    <link href="../libs/bootstrap5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="../libs/sweetalert/sweetalert2-v11_12_3.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .btn-generar { background-color: #28a745; color: white; padding: 10px 20px; border-radius: 4px; font-weight: bold; border: none; }
        .btn-generar:hover { background-color: #218838; }
    </style>
     <style>
            .dataTables_wrapper {
                overflow-x: auto;
            }
            .btn-asignar {
                background-color: #004179;
                color: white;
                border: none;
                padding: 5px 10px;
                border-radius: 4px;
                cursor: pointer;
            }
            .btn-asignar:hover {
                background-color: #00305a;
            }
            .btn-generar {
                background-color: #28a745;
                color: white;
                border: none;
                padding: 10px 20px;
                border-radius: 4px;
                cursor: pointer;
                font-weight: bold;
            }
            .btn-generar:hover {
                background-color: #218838;
            }
            .curso-info {
                background-color: #f8f9fa;
                padding: 15px;
                border-radius: 5px;
                margin-bottom: 20px;
            }
            .liga-unica {
                color: #1e88e5;
                font-weight: bold;
            }
            .liga-intermedia {
                color: #43a047;
                font-weight: bold;
            }
            .liga-final {
                color: #fb8c00;
                font-weight: bold;
            }
            .btn-actualizar {
                color: white;
                border: none;
                padding: 5px 10px;
                border-radius: 4px;
                cursor: pointer;
                margin-left: 10px;
                font-size: 12px;
            }
            .btn-actualizar.unica {
                background-color: #1e88e5;
            }
            .btn-actualizar.intermedia {
                background-color: #43a047;
            }
            .btn-actualizar.final {
                background-color: #fb8c00;
            }
            .btn-actualizar:hover {
                opacity: 0.9;
            }
            .btn-copiar {
                background-color: #f8f9fa;
                color: #495057;
                border: 1px solid #ced4da;
                padding: 5px 10px;
                border-radius: 4px;
                cursor: pointer;
                margin-left: 10px;
                font-size: 12px;
            }
            .btn-copiar:hover {
                background-color: #e9ecef;
            }
            .fecha-container {
                background-color: #f8f9fa;
                padding: 15px;
                border-radius: 5px;
                margin-top: 20px;
            }
            .enlaces-container {
                margin-top: 20px;
            }
            .enlace-item {
                display: flex;
                align-items: center;
                margin-bottom: 10px;
            }
            .enlace-label {
                min-width: 80px;
                margin-right: 10px;
            }
            .enlace-url {
                flex-grow: 1;
                margin-right: 10px;
                word-break: break-all;
            }
            .botones-enlace {
                display: flex;
                margin-left: 10px;
            }
        </style>
</head>
<body data-mobile-nav-style="classic">
         <!-- Modal para actualizar fechas unica-->
        <div class="modal fade" id="modalFechasunica" tabindex="-1" aria-labelledby="modalFechasLabelunica" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalFechasLabelunica">Actualizar fechas de evaluación Única</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>

                    </div>

                    <div class="modal-body">
                        <!-- Campo original: Folio del grupo -->
                        <div class="row g-2">
                            <div class="form-group">
                                <label>Folio del grupo</label>
                                <input id="folio1" type="text" name="folio" class="form-control" autocomplete="off" />
                            </div>
                            <div class="form-group">
                                <label>Fecha inicio</label>
                                <input id="finicio" name="finicio" type="date" class="form-control" />
                            </div>
                            <div class="form-group">
                                <label>Fecha fin</label>
                                <input id="ffin" name="ffin" type="date" class="form-control" />
                            </div>

                        </div>

                        </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                         <button type="button" id="btnGuardarUnica" class="btn btn-success">Guardar</button>

                        <!-- <button type="button" class="btn btn-primary" id="btnGuardarFechasUnica">Guardar</button>-->
                    </div>
                </div>
            </div>
        </div>
                 <!-- Modal para actualizar fechas intermedia-->
        <div class="modal fade" id="modalFechasintermedia" tabindex="-1" aria-labelledby="modalFechasLabelintermedia" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalFechasLabelintermedia">Actualizar fechas de evaluación Intermedia</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>

                    </div>
                          <div class="modal-body">
                        <!-- Campo original: Folio del grupo -->
                        <div class="row g-2">
                            <div class="form-group">
                                <label>Folio del grupo</label>
                                <input id="folio2" type="text" name="folio" class="form-control" autocomplete="off" />
                            </div>
                            <div class="form-group">
                                <label>Fecha inicio</label>
                                <input id="finicio2" name="finicio" type="date" class="form-control" />
                            </div>
                            <div class="form-group">
                                <label>Fecha fin</label>
                                <input id="ffin2" name="ffin" type="date" class="form-control" />
                            </div>

                        </div>

                        </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                         <button type="button" id="btnGuardarIntermedia" class="btn btn-success">Guardar</button>

                        <!-- <button type="button" class="btn btn-primary" id="btnGuardarFechasUnica">Guardar</button>-->
                    </div>
                </div>
            </div>
        </div>
                 <!-- Modal para actualizar fechas  final-->
        <div class="modal fade" id="modalFechasfinal" tabindex="-1" aria-labelledby="modalFechasLabelfinal" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalFechasLabelfinal">Actualizar fechas de evaluación Final</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>

                    </div>
                           <div class="modal-body">
                        <!-- Campo original: Folio del grupo -->
                        <div class="row g-2">
                            <div class="form-group">
                                <label>Folio del grupo</label>
                                <input id="folio3" type="text" name="folio" class="form-control" autocomplete="off" />
                            </div>
                            <div class="form-group">
                                <label>Fecha inicio</label>
                                <input id="finicio3" name="finicio" type="date" class="form-control" />
                            </div>
                            <div class="form-group">
                                <label>Fecha fin</label>
                                <input id="ffin3" name="ffin" type="date" class="form-control" />
                            </div>

                        </div>

                        </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                         <button type="button" id="btnGuardarFinal" class="btn btn-success">Guardar</button>

                        <!-- <button type="button" class="btn btn-primary" id="btnGuardarFechasUnica">Guardar</button>-->
                    </div>
                </div>
            </div>
        </div>
<header>
    <nav class="navbar navbar-expand-lg navbar-dark legales fixed-top header-reverse-scroll">
        <div class="container-lg nav-header-container">
            <div class="col-auto col-sm-6 col-lg-2 mr-auto pl-lg-0">
                <a class="navbar-brand" href="../index.php">
                    <img src="../img/DGTIC_blanco.png" alt="">
                </a>
            </div>
            <div class="col-auto menu-order px-lg-0 ml-auto">
                <button class="navbar-toggler float-right" type="button" data-toggle="collapse" data-target="#navbarNav">
                    <span class="navbar-toggler-line"></span>
                    <span class="navbar-toggler-line"></span>
                    <span class="navbar-toggler-line"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav alt-font">
                        <li class="nav-item dropdown megamenu">
                            <a href="../class/cerrar_sesion.php" class="nav-link menu-link">Cerrar Sesión</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>

<section id="ourfaq" class="position-relative padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12 text-center animate__animated animate__fadeInDown position-relative mb-5">
                <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">Cuestionarios de Opinión Diplomados</span>
                 <a href="menu_cuestionarios.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
                    </div> 
                    <span class="divider-center"></span>
                </h2>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 pr-lg-0 whitebox animate__animated animate__fadeInUp">
                <div class="widget logincontainer">
                 
                        <!-- BLOQUE INSERTADO: Buscar folio -->

                            <div class="row">
                            <div class="col-md-3">
                                <div class="form-group bottom20">
                                    <label class="required">Buscar folio:</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="buscar_folio" placeholder="Ingrese folio">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button" id="btn_buscar">Buscar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div><h5 id="curso-nombre" value="" style="margin-top: 2.4rem !important; color: #004179;" name=""></h5></div>
                            </div>
                        </div>

                  
  
                               <!-- Selectores de experto y evaluación -->
                            <div class="row mb-4">
                              

<div id="div_expertos">

                        

</div>


<div class="enlaces-container">
  <div class="enlace-item">
    <div class="botones-enlace"
         style="display:flex; justify-content:center; align-items:center; width:100%;">
      <button id="btn-actualizar-unica" type="button" class="btn-actualizar unica"
              data-tipo="unica" style="float:none; margin:0;">
        Actualizar Cuestionario
      </button>
    </div>
  </div>
</div>

                   

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal de carga crear-->
<div class="modal fade" id="modalCargando" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-4">
      <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
      <p class="mt-3 mb-0">Procesando, por favor espere...</p>
    </div>
  </div>
</div>

 
<!-- FOOTER INTEGRADO -->
       <footer class="space">
            <div class="container-fluid pb-0 mt-1 foot">
                <div class="container">
                    <br><br><center>Dirección de Docencia en Tecnologías de Información y Comunicación. <br>Derechos reservados 2025  ©</center><br><br>
                    </div>
                </div>
           
        </footer>
<!-- end footer -->

<a class="scroll-top-arrow" href="javascript:void(0);"><i class="feather icon-feather-arrow-up"></i></a>

<script>
function obtenerDatosfoliounica() {
    return {
        folio: document.getElementById('folio1').value,
        fechaInicio: document.getElementById('finicio').value,
        fechaFin: document.getElementById('ffin').value
    };
}

function obtenerDatosfoliointermedia() {
    return {
        folio: document.getElementById('folio2').value,
        fechaInicio: document.getElementById('finicio2').value,
        fechaFin: document.getElementById('ffin2').value
    };
}

function obtenerDatosfoliofinal() {
    return {
        folio: document.getElementById('folio3').value,
        fechaInicio: document.getElementById('finicio3').value,
        fechaFin: document.getElementById('ffin3').value
    };
}

function obtenerDatosNuevoCuest() {
    return {
        fechaInicio: document.getElementById('fechaInicio').value,
        fechaFin: document.getElementById('fechaFin').value,
        tipoCuest: document.getElementById('tipoCuest').value
    };
}




function insertar_ligas_diplomados(datos, liga) {
  // Recupera folio de sesión
  const folioGuardado = sessionStorage.getItem('folio_update');
  datos.folio = folioGuardado;

  // === Tomar módulo desde datos (1..20)
  let modulo = parseInt(datos.modulo, 10);
  if (!Number.isFinite(modulo)) modulo = 0;

  // Validaciones básicas antes de transformar
  const camposRequeridos = {
    'Folio': datos.folio,
    'Módulo': modulo,
    'Posición (experto)': datos.posicionExperto,
    'Modalidad': datos.modalidad,
    'Tipo de evaluación': datos.textoOpcion
  };

  const faltantes = Object.entries(camposRequeridos)
    .filter(([_, v]) => v === undefined || v === null || v === '' || v === 0)
    .map(([k]) => k);

  if (faltantes.length > 0) {
    Swal.fire({
      title: 'Datos incompletos',
      html: `<b>Faltan campos requeridos:</b><br>${faltantes.join('<br>')}`,
      icon: 'error',
      confirmButtonColor: '#dc3741'
    });
    return;
  }

  // Posición 1..2
  const posicion = parseInt(datos.posicionExperto, 10);
  if (!(posicion === 1 || posicion === 2)) {
    Swal.fire({
      title: 'Posición no válida',
      text: `Debe ser 1 o 2. Valor recibido: "${datos.posicionExperto}"`,
      icon: 'error',
      confirmButtonColor: '#dc3741'
    });
    return;
  }

  // Tipo: unico | intermedio | final
  const tipoEvaluacion = (() => {
    const t = String(datos.textoOpcion || '').toLowerCase();
    if (/único|unico/.test(t)) return 'unico';
    if (/intermedio/.test(t)) return 'intermedio';
    if (/final/.test(t)) return 'final';
    return null;
  })();
  if (!tipoEvaluacion) {
    Swal.fire({
      title: 'Tipo no reconocido',
      text: `El tipo de evaluación no es válido: "${datos.textoOpcion}"`,
      icon: 'error',
      confirmButtonColor: '#dc3741'
    });
    return;
  }

  // Modalidad EXACTA de la tabla: Videoconferencia | Presencial | enlinea
  const modalidadCol = (() => {
    const m = String(datos.modalidad || '').toLowerCase();
    if (/videoconferencia/.test(m)) return 'Videoconferencia';
    if (/presencial/.test(m)) return 'Presencial';
    if (/en\s*l[ií]nea/.test(m) || /en_linea/.test(m) || m === 'enlinea') return 'enlinea';
    if (/h[ií]brido/.test(m) || /hibrido/.test(m)) return 'Hibrido';
     if (/autogestivo/.test(m)) return 'Autogestivo';
    return null;
  })();
  if (!modalidadCol) {
    Swal.fire({
      title: 'Modalidad no válida',
      text: `La modalidad no es reconocida: "${datos.modalidad}"`,
      icon: 'error',
      confirmButtonColor: '#dc3741'
    });
    return;
  }

  // Liga requerida
  if (!liga || String(liga).trim() === '') {
    Swal.fire({
      title: 'Liga vacía',
      text: 'Debes proporcionar una liga.',
      icon: 'error',
      confirmButtonColor: '#dc3741'
    });
    return;
  }

  // === Construir nombre de columna para la tabla cuestionarios_diplomados ===
  const columna = `m${modulo}_e${posicion}_liga_${modalidadCol}_${tipoEvaluacion}`;

  // Log de depuración
  console.log('Datos a enviar al servidor:', {
    folio: datos.folio,
    modulo,
    columna,
    posicion,
    idUsuario: datos.idUsuario,
    tipo: tipoEvaluacion,
    modalidad: modalidadCol,
    liga
  });

  // Enviar al servidor
  $.ajax({
    method: "POST",
    url: "../class/cuestionarios/guardar_ligas_cuestionarios_diplomados.php",
    data: {
      folio: datos.folio,
      modulo: modulo,                 // <--- IMPORTANTE para el PHP
      columna: columna,               // útil para que el backend valide coherencia
      posicion: posicion,
      idUsuario: datos.idUsuario || 0, // si no asignas experto, manda 0
      tipo: tipoEvaluacion,
      modalidad: modalidadCol,
      liga: liga
    },
    dataType: "json",
    success: function(response) {
      if (response.estatus) {
        Swal.fire({
          title: '¡Éxito!',
          icon: 'success',
          confirmButtonColor: '#28a745'
        }).then(() => {
          recargarDatosExpertos(datos.folio);
        });
      } else {
        Swal.fire({
          title: 'Error',
          text: response.mensaje || 'Error desconocido',
          icon: 'error',
          confirmButtonColor: '#dc3741'
        });
        console.error('Respuesta servidor:', response);
      }
    },
    error: function(jqXHR) {
      const msg = (jqXHR.responseJSON && jqXHR.responseJSON.mensaje) ? jqXHR.responseJSON.mensaje : 'No se pudo conectar al servidor';
      Swal.fire({
        title: 'Error de conexión',
        text: msg,
        icon: 'error',
        confirmButtonColor: '#dc3741'
      });
      console.error('AJAX error:', jqXHR);
    }
  });
}


/*
function insertar_ligas_diplomados(datos, liga) {

    alert(datos.posicionExperto);
    alert(datos.modalidad);
    alert(datos.textoOpcion);
    alert(datos.idUsuario);

    alert(liga);
    // Para recuperarlo más tarde:
let folioGuardado = sessionStorage.getItem('folio_update');

    // Asignar folio fijo como solicitaste (luego lo cambiarás por variable de sesión)
    datos.folio = folioGuardado; // Folio hardcodeado temporalmente
    
    console.log('Datos completos para actualización:', datos);

    // Validación mejorada
    const camposRequeridos = {
        'Posición': datos.posicionExperto,
        'Modalidad': datos.modalidad,
        'Tipo de evaluación': datos.textoOpcion,
        'ID Usuario': datos.idUsuario
    };
    
    const camposFaltantes = Object.entries(camposRequeridos)
        .filter(([_, value]) => !value)
        .map(([nombre]) => nombre);
    
    if (camposFaltantes.length > 0) {
        Swal.fire({
            title: 'Datos incompletos',
            html: `<b>Faltan campos requeridos:</b><br>${camposFaltantes.join('<br>')}`,
            icon: 'error',
            confirmButtonColor: '#dc3741'
        });
        return;
    }

    // Determinar tipo de evaluación
    const tipoEvaluacion = (() => {
        const textoLower = datos.textoOpcion.toLowerCase();
        if (/único|unico/.test(textoLower)) return 'unico';
        if (/intermedio/.test(textoLower)) return 'intermedio';
        if (/final/.test(textoLower)) return 'final';
        return null;
    })();
    
    if (!tipoEvaluacion) {
        Swal.fire({
            title: 'Tipo no reconocido',
            text: `El tipo de evaluación no es válido: "${datos.textoOpcion}"`,
            icon: 'error',
            confirmButtonColor: '#dc3741'
        });
        return;
    }

    // Normalizar modalidad
    const modalidadCol = (() => {
        const modalidadLower = datos.modalidad.toLowerCase();
        if (/videoconferencia/.test(modalidadLower)) return 'Videoconferencia';
        if (/presencial/.test(modalidadLower)) return 'Presencial';
        if (/en línea|en linea/.test(modalidadLower)) return 'enlinea';
        return null;
    })();
    
    if (!modalidadCol) {
        Swal.fire({
            title: 'Modalidad no válida',
            text: `La modalidad no es reconocida: "${datos.modalidad}"`,
            icon: 'error',
            confirmButtonColor: '#dc3741'
        });
        return;
    }

    // Construir nombre de columna
    const columna = `e${datos.posicionExperto}_liga_${modalidadCol}_${tipoEvaluacion}`;
    
    // Mostrar datos que se enviarán (solo para depuración)
    console.log('Datos a enviar al servidor:', {
        folio: datos.folio,
        columna,
        posicion: datos.posicionExperto,
        idUsuario: datos.idUsuario,
        tipo: tipoEvaluacion,
        modalidad: modalidadCol
    });
 
    // Enviar al servidor
    $.ajax({
        method: "POST",
        url: "../class/cuestionarios/guardar_ligas_cuestionarios_diplomados.php",
        data: {
            folio: datos.folio,
            columna: columna,
            posicion: datos.posicionExperto,
            idUsuario: datos.idUsuario,
            tipo: tipoEvaluacion,
            modalidad: modalidadCol,
            liga:liga
        },
        dataType: "json",
        success: function(response) {
            if (response.estatus) {
                Swal.fire({
                    title: '¡Éxito!',
                    icon: 'success',
                    confirmButtonColor: '#28a745'
                }).then(() => {
                    recargarDatosExpertos(datos.folio);
                });
            } else {
                Swal.fire({
                    title: 'Error',
                    text: response.mensaje || 'Error desconocido',
                    icon: 'error',
                    confirmButtonColor: '#dc3741'
                });
            }
        },
        error: function(jqXHR) {
            Swal.fire({
                title: 'Error de conexión',
                text: jqXHR.responseJSON?.mensaje || 'No se pudo conectar al servidor',
                icon: 'error',
                confirmButtonColor: '#dc3741'
            });
        }
    });
}
*/

function recargarDatosExpertos() {
 $("#btn_buscar").trigger("click");
}

const folio = 333; // Reemplazar con variable de sesión cuando esté disponible

// Usamos el contenedor #div_expertos como "delegador"
document.getElementById('div_expertos').addEventListener('click', function (e) {
    if (e.target && e.target.id.startsWith('btnCrearCuest')) {
        const btn = e.target;
        const sufijo = btn.id.replace('btnCrearCuest', '');

        const selectTipoCuest = document.getElementById('tipoCuest' + sufijo);
        const opcionSeleccionada = selectTipoCuest && selectTipoCuest.options.length
            ? selectTipoCuest.options[selectTipoCuest.selectedIndex]
            : null;

        // Datos completos para enviar
        const folioGuardado = sessionStorage.getItem('folio_update');
        console.log('Folio recuperado de sesión:', folioGuardado);
        const datos = {
            experto: document.getElementById('experto' + sufijo)?.value ?? '',
            tipoCuest: selectTipoCuest?.value ?? '',
            textoOpcion: opcionSeleccionada ? opcionSeleccionada.text : '',
            fechaInicio: document.getElementById('fechaInicio' + sufijo)?.value ?? '',
            fechaFin: document.getElementById('fechaFin' + sufijo)?.value ?? '',
            idUsuario: document.getElementById('idUsuario' + sufijo)?.value ?? '',
            modalidad: document.getElementById('modalidad' + sufijo)?.value ?? '',
            posicionExperto: document.getElementById('posicionExperto' + sufijo)?.value ?? '',
            // 👇 Aquí recuperamos el módulo real del hidden
            modulo: parseInt(document.getElementById('modulo' + sufijo)?.value ?? '0', 10),
            botonId: btn.id,
            folio: folioGuardado // Agregar folio aquí
        };

        // ---- Validación previa ----
        const errores = [];
        let focusId = null;

        const tipoVacio = !datos.tipoCuest || datos.tipoCuest === '0' || /^seleccione/i.test(datos.tipoCuest);
        if (tipoVacio) {
            errores.push('Seleccione el tipo de cuestionario.');
            focusId = 'tipoCuest' + sufijo;
        }

        const fIniStr = (datos.fechaInicio || '').trim();
        const fFinStr = (datos.fechaFin || '').trim();

        if (!fIniStr) {
            errores.push('Seleccione la fecha de inicio.');
            if (!focusId) focusId = 'fechaInicio' + sufijo;
        }
        if (!fFinStr) {
            errores.push('Seleccione la fecha de fin.');
            if (!focusId) focusId = 'fechaFin' + sufijo;
        }

        if (fIniStr && fFinStr) {
            const fIni = new Date(fIniStr);
            const fFin = new Date(fFinStr);
            if (isNaN(fIni.getTime()) || isNaN(fFin.getTime())) {
                errores.push('Las fechas no tienen un formato válido.');
                if (!focusId) focusId = 'fechaInicio' + sufijo;
            } else if (fFin < fIni) {
                errores.push('La fecha de fin no puede ser anterior a la de inicio.');
                if (!focusId) focusId = 'fechaFin' + sufijo;
            }
        }

        if (errores.length > 0) {
            const html = '<ul style="text-align:left;margin:0;padding-left:18px;">' +
                         errores.map(e => `<li>${e}</li>`).join('') +
                         '</ul>';
            if (window.Swal && Swal.fire) {
                Swal.fire({
                    title: 'Revise los campos',
                    html,
                    icon: 'warning',
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    if (focusId) document.getElementById(focusId)?.focus();
                });
            } else {
                alert('Revise:\n- ' + errores.join('\n- '));
                if (focusId) document.getElementById(focusId)?.focus();
            }
            return; // No continuar
        }
        // ---- Fin validación ----

        // Mostrar modal de carga SÓLO si pasó la validación
        const modalCargandoEl = document.getElementById('modalCargando');
        let modalCargando = bootstrap.Modal.getInstance(modalCargandoEl);
        if (!modalCargando) {
            modalCargando = new bootstrap.Modal(modalCargandoEl);
        }
        modalCargando.show();
        btn.disabled = true;

        fetch('../evaluatic/procesar_fila.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ accion: 'crear', ...datos })
        })
        .then(res => res.json())
        .then(respuesta => {
            // ✅ Ya no va hardcodeado el "1"
            insertar_ligas_diplomados(datos, respuesta.mensaje);
        })
        .catch(error => {
            console.error('Error al guardar:', error);
            if (window.Swal && Swal.fire) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ocurrió un error al procesar la solicitud.',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            } else {
                alert('Ocurrió un error al procesar la solicitud.');
            }
        })
        .finally(() => {
            btn.disabled = false;
            modalCargando.hide();
        });
    }
});



/*
// Usamos el contenedor #div_expertos como "delegador"
document.getElementById('div_expertos').addEventListener('click', function (e) {
    if (e.target && e.target.id.startsWith('btnCrearCuest')) {
        const btn = e.target;
        const sufijo = btn.id.replace('btnCrearCuest', '');

        const selectTipoCuest = document.getElementById('tipoCuest' + sufijo);
        const opcionSeleccionada = selectTipoCuest && selectTipoCuest.options.length
            ? selectTipoCuest.options[selectTipoCuest.selectedIndex]
            : null;

        // Datos completos para enviar
        const datos = {
            experto: document.getElementById('experto' + sufijo)?.value ?? '',
            tipoCuest: selectTipoCuest?.value ?? '',
            textoOpcion: opcionSeleccionada ? opcionSeleccionada.text : '',
            fechaInicio: document.getElementById('fechaInicio' + sufijo)?.value ?? '',
            fechaFin: document.getElementById('fechaFin' + sufijo)?.value ?? '',
            idUsuario: document.getElementById('idUsuario' + sufijo)?.value ?? '',
            modalidad: document.getElementById('modalidad' + sufijo)?.value ?? '',
            posicionExperto: document.getElementById('posicionExperto' + sufijo)?.value ?? '',
            botonId: btn.id
        };

        // ---- Validación previa ----
        const errores = [];
        let focusId = null;

        const tipoVacio = !datos.tipoCuest || datos.tipoCuest === '0' || /^seleccione/i.test(datos.tipoCuest);
        if (tipoVacio) {
            errores.push('Seleccione el tipo de cuestionario.');
            focusId = 'tipoCuest' + sufijo;
        }

        const fIniStr = (datos.fechaInicio || '').trim();
        const fFinStr = (datos.fechaFin || '').trim();

        if (!fIniStr) {
            errores.push('Seleccione la fecha de inicio.');
            if (!focusId) focusId = 'fechaInicio' + sufijo;
        }
        if (!fFinStr) {
            errores.push('Seleccione la fecha de fin.');
            if (!focusId) focusId = 'fechaFin' + sufijo;
        }

        // Validar formato y orden solo si ambas existen
        if (fIniStr && fFinStr) {
            const fIni = new Date(fIniStr);
            const fFin = new Date(fFinStr);
            if (isNaN(fIni.getTime()) || isNaN(fFin.getTime())) {
                errores.push('Las fechas no tienen un formato válido.');
                if (!focusId) focusId = 'fechaInicio' + sufijo;
            } else if (fFin < fIni) {
                errores.push('La fecha de fin no puede ser anterior a la de inicio.');
                if (!focusId) focusId = 'fechaFin' + sufijo;
            }
        }

        if (errores.length > 0) {
            const html = '<ul style="text-align:left;margin:0;padding-left:18px;">' +
                         errores.map(e => `<li>${e}</li>`).join('') +
                         '</ul>';
            if (window.Swal && Swal.fire) {
                Swal.fire({
                    title: 'Revise los campos',
                    html,
                    icon: 'warning',
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    if (focusId) document.getElementById(focusId)?.focus();
                });
            } else {
                alert('Revise:\n- ' + errores.join('\n- '));
                if (focusId) document.getElementById(focusId)?.focus();
            }
            return; // No continuar
        }
        // ---- Fin validación ----

        // Mostrar modal de carga SÓLO si pasó la validación
        const modalCargandoEl = document.getElementById('modalCargando');
        let modalCargando = bootstrap.Modal.getInstance(modalCargandoEl);
        if (!modalCargando) {
            modalCargando = new bootstrap.Modal(modalCargandoEl);
        }
        modalCargando.show();
        btn.disabled = true;

        fetch('../evaluatic/procesar_fila.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ accion: 'crear', ...datos })
        })
        .then(res => res.json())
        .then(respuesta => {
            // Llamamos a la nueva función con todos los datos
            insertar_ligas_diplomados(datos, respuesta.mensaje, 1);
        })
        .catch(error => {
            console.error('Error al guardar:', error);
            if (window.Swal && Swal.fire) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ocurrió un error al procesar la solicitud.',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            } else {
                alert('Ocurrió un error al procesar la solicitud.');
            }
        })
        .finally(() => {
            btn.disabled = false;
            modalCargando.hide();
        });
    }
});

*/
//Para modals

document.getElementById('btnGuardarUnica').addEventListener('click', function() {

const modalEl = document.getElementById('modalFechasunica');
const modal = bootstrap.Modal.getInstance(modalEl);
modal.hide();

    const datos = obtenerDatosfoliounica();
    fetch('../evaluatic/procesar_fila.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ accion: 'guardar', ...datos })
    })
    .then(res => res.json())
    .then(respuesta => alert(respuesta.mensaje))
    .catch(error => console.error("Error al guardar:", error));
});

document.getElementById('btnGuardarIntermedia').addEventListener('click', function() {

const modalE2 = document.getElementById('modalFechasintermedia');
const modal = bootstrap.Modal.getInstance(modalE2);
modal.hide();

    const datos = obtenerDatosfoliointermedia();
    fetch('../evaluatic/procesar_fila.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ accion: 'guardar', ...datos })
    })
    .then(res => res.json())
    .then(respuesta => alert(respuesta.mensaje))
    .catch(error => console.error("Error al guardar:", error));
});

document.getElementById('btnGuardarFinal').addEventListener('click', function() {

const modalE3 = document.getElementById('modalFechasfinal');
const modal = bootstrap.Modal.getInstance(modalE3);
modal.hide();

    const datos = obtenerDatosfoliofinal();
    fetch('../evaluatic/procesar_fila.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ accion: 'guardar', ...datos })
    })
    .then(res => res.json())
    .then(respuesta => alert(respuesta.mensaje))
    .catch(error => console.error("Error al guardar:", error));
});

</script>
    <!-- DataTables Script -->
        <script>
            $(document).ready(function() {

               $(document).on('click', '#btn-actualizar-unica', function () {
    const modal = new bootstrap.Modal(document.getElementById('modalFechasunica'));
    modal.show();
});

$(document).on('click', '#btn-actualizar-intermedia', function () {
    const modal = new bootstrap.Modal(document.getElementById('modalFechasintermedia'));
    modal.show();
});

$(document).on('click', '#btn-actualizar-final', function () {
    const modal = new bootstrap.Modal(document.getElementById('modalFechasfinal'));
    modal.show();
});



// Delegación de eventos para botones que se crean dinámicamente
$(document).on('click', '.btn-copiar', function() {
    var url = $(this).data('url');

    // Copiar al portapapeles
    var input = document.createElement('input');
    input.setAttribute('value', url);
    document.body.appendChild(input);
    input.select();
    document.execCommand('copy');
    document.body.removeChild(input);

    // Notificación
    Swal.fire({
        position: 'top-end',
        icon: 'success',
        title: 'Enlace copiado',
        text: 'El enlace ha sido copiado al portapapeles',
        showConfirmButton: false,
        timer: 1500
    });

    // Cambiar temporalmente el texto del botón
    var boton = $(this);
    boton.text('¡Copiado!');
    setTimeout(function() {
        boton.text('Copiar liga');
    }, 1500);
});



            });
        </script>

            <script type="text/javascript" src="../js/cuestionarios/inscripcion_cuestionarios_diplomados.js"></script>
</body>
</html>
