<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../class/conexion.php';
require '../class/funciones.php';
require '../class/var_sesion.php';

global $id_user;
global $nom_user;
global $rol_user;

if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 9){
    header("Location: ../index.php");
    die();
}
?>

<!doctype html>
<html class="no-js" lang="es">
<head>
    <title>Monitoreo Curso</title>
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
    <link rel="stylesheet" href="../libs/animate/animate.min.css"/>
    <script src="../libs/sweetalert/sweetalert2-v11_12_3.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .dataTables_wrapper { overflow-x: auto; }
        .btn-descargar { background-color: #28a745; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
        .btn-editar { background-color: #ffc107; color: #212529; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-descargar:hover { background-color: #218838; }
        .btn-editar:hover { background-color: #e0a800; color: #212529; }
        .curso-info { background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .badge-no { background-color: #dc3545; font-weight: bold; padding: 5px 10px; border-radius: 4px; }
        .resumen-montos { margin-top: 20px; padding: 15px; background-color: #f8f9fa; border-radius: 5px; }
        .resumen-montos label { font-weight: bold; margin-right: 10px; }
        .resumen-montos span { margin-right: 30px; }
        #tablaParticipantes { border-collapse: collapse; width: 100%; font-size: 0.85rem; }
        #tablaParticipantes th, #tablaParticipantes td { border: 1px solid #ddd; padding: 8px; }
        #tablaParticipantes th { background-color: #f2f2f2; }
        .modal-content { border-radius: 10px; }
        .modal-header { background-color: #004179; color: white; border-bottom: none; }
        .modal-footer { border-top: none; }
        .modal-section-title { font-size: 1.1rem; font-weight: 600; color: #004179; margin-top: 20px; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 1px solid #dee2e6; }
        .btn-adjuntar { margin-top: 5px; font-size: 0.85rem; }
        .form-group { margin-bottom: 1rem; }
    </style>
</head>
<body data-mobile-nav-style="classic">
    <!-- Header y navegación -->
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

    <!-- Sección principal -->
    <section id="ourfaq" class="position-relative padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12 text-center animate__animated animate__fadeInDown position-relative mb-5">
                    <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">Monitoreo Inscripción Curso</span>
                        <span class="divider-center"></span>
                    </h2>
                    <a href="menu_monitoreo_pago.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 pr-lg-0 whitebox animate__animated animate__fadeInUp">
                    <div class="widget logincontainer">
                        <!-- Filtros -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="form-group bottom20">
                                    <label class="required">Año:</label>
                                    <select class="form-control" id="anio">
                                        <option value="" selected disabled hidden>Seleccione el año</option>
                                        <option value="2024">2024</option>
                                        <option value="2025">2025</option>
                                        <option value="2026">2026</option>
                                        <option value="2027">2027</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group bottom20">
                                    <label class="required">Código del curso:</label>
                                    <select class="form-control" id="codigo_curso">
                                        <option value="" selected disabled hidden>Seleccione el código</option>
                                        <option value="101100-01">101100-01 - Excel Avanzado</option>
                                        <option value="101100-02">101100-02 - Programación Python</option>
                                        <!-- Más opciones... -->
                                    </select>
                                </div>
                            </div>
                          
                        </div>

                        <!-- Tabla -->
                        <div class="table-responsive">
                            <table id="tablaParticipantes" class="display nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Apellido Paterno</th>
                                        <th>Apellido Materno</th>
                                        <th>Correo Electrónico</th>
                                        <th>Teléfono Móvil</th>
                                        <th>Monto a Pagar</th>
                                        <th>Pagado</th>
                                        <th>Formato de Inscripción</th>
                                        <th>Editar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Eduardo</td>
                                        <td>López</td>
                                        <td>Molina</td>
                                        <td>eddy@hotmail.com</td>
                                        <td>5536478900</td>
                                        <td>$2,000</td>
                                        <td><span class="badge badge-no">No</span></td>
                                        <td><button class="btn-descargar">Descargar</button></td>
                                        <td><button class="btn-editar" data-toggle="modal" data-target="#editarModalEduardo">Editar</button></td>
                                    </tr>
                                    <!-- Más filas... -->
                                </tbody>
                            </table>
                        </div>

                        <!-- Resumen de montos -->
                        <div class="resumen-montos">
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Monto mínimo:</label>
                                    <span style="color: #004179; font-weight: bold;">$40,000</span>
                                    <label>Monto recibido:</label>
                                    <span style="color: #28a745; font-weight: bold;">$30,000</span>
                                    <label>Monto faltante:</label>
                                    <span style="color: #dc3545; font-weight: bold;">$10,000</span>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <label>Cuota particular:</label>
                                    <span style="color: #6f42c1; font-weight: bold;">$2,000</span>
                                    <label>Cuota con descuento:</label>
                                    <span style="color: #fd7e14; font-weight: bold;">$1,500</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal para Eduardo López Molina -->
    <div class="modal fade" id="editarModalEduardo" tabindex="-1" aria-labelledby="editarModalEduardoLabel">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Participante: Eduardo López Molina</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <!-- Datos personales -->
                        <h5 class="modal-section-title">Datos personales</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Apellido paterno</label>
                                    <input type="text" class="form-control" value="López">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Apellido materno</label>
                                    <input type="text" class="form-control" value="Molina">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Nombre(s)</label>
                                    <input type="text" class="form-control" value="Eduardo">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Correo electrónico</label>
                                    <input type="email" class="form-control" value="eddy@hotmail.com">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>CURP</label>
                                    <input type="text" class="form-control" placeholder="Ingrese CURP">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>RFC</label>
                                    <input type="text" class="form-control" placeholder="Ingrese RFC">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Teléfono móvil</label>
                                    <input type="tel" class="form-control" value="5536478900">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Teléfono particular</label>
                                    <input type="tel" class="form-control" placeholder="Ingrese teléfono">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Datos del curso -->
                        <h5 class="modal-section-title">Datos del curso</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Periodo</label>
                                    <select class="form-control">
                                        <option value="">Seleccione periodo</option>
                                        <option value="enero-febrero">Enero - Febrero</option>
                                        <option value="marzo-abril">Marzo - Abril</option>
                                        <option value="mayo-junio">Mayo - Junio</option>
                                        <option value="julio-agosto">Julio - Agosto</option>
                                        <option value="septiembre-octubre">Septiembre - Octubre</option>
                                        <option value="noviembre-diciembre">Noviembre - Diciembre</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Horario</label>
                                    <select class="form-control">
                                        <option value="">Seleccione horario</option>
                                        <option value="matutino">Matutino</option>
                                        <option value="vespertino">Vespertino</option>
                                        <option value="sabatino">Sabatino</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Procedencia y descuentos -->
                        <h5 class="modal-section-title">Procedencia y descuentos</h5>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Tipo de pago/descuento</label>
                                    <select class="form-control">
                                        <option value="">Seleccione opción</option>
                                        <option value="particular">Particular</option>
                                        <option value="unam20">Comunidad UNAM 20%</option>
                                        <option value="instituciones20">Otra institución educativa de incorporación UNAM e instituciones educativas con reconocimiento oficial de la SEP 20%</option>
                                        <option value="exalumno20">Exalumno o egresado UNAM 20%</option>
                                        <option value="mayores20">Adultos mayores y jubilados 20%</option>
                                        <option value="institucion20">Personal de una misma Institución 20%</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Comprobante de descuento</label>
                                    <button type="button" class="btn btn-secondary btn-block btn-adjuntar">
                                        <i class="fas fa-paperclip"></i> Adjuntar archivo
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Cómo se enteró -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>¿Cómo se enteró del curso?</label>
                                    <select class="form-control">
                                        <option value="">Seleccione opción</option>
                                        <option value="facebook">Facebook</option>
                                        <option value="instagram">Instagram</option>
                                        <option value="google">Google</option>
                                        <option value="impreso">Material impreso</option>
                                        <option value="recomendacion">Recomendación</option>
                                        <option value="otro">Otro</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Forma de pago -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Forma de pago</label>
                                    <select class="form-control">
                                        <option value="">Seleccione forma de pago</option>
                                        <option value="linea">Pago en línea con tarjeta de crédito o débito (excepto American Express). Se enviará correo electrónico con la liga para realizar su pago.</option>
                                        <option value="bbva">App o sitio Web del Banco BBVA, mediante opción "Pago de Servicios" Sólo cuentahabientes de Banco BBVA. Se enviará vía correo electrónico una ficha referenciada.</option>
                                        <option value="deposito">Depósito bancario en efectivo en BBVA. Se enviará una ficha referenciada</option>
                                        <option value="sede">Pago en Sede Ciudad Universitaria con tarjeta de crédito o débito (excepto American Express). Acudir de lunes a viernes de 09:00 a 18:30 hrs.</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Factura -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>¿Requiere factura?</label>
                                    <select class="form-control">
                                        <option value="">Seleccione opción</option>
                                        <option value="si">Sí</option>
                                        <option value="no">No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Constancia de situación fiscal</label>
                                    <button type="button" class="btn btn-secondary btn-block btn-adjuntar">
                                        <i class="fas fa-paperclip"></i> Adjuntar archivo
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Beca -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>¿Está considerando solicitar beca?</label>
                                    <select class="form-control">
                                        <option value="">Seleccione opción</option>
                                        <option value="no">NO APLICA</option>
                                        <option value="stunam">STUNAM</option>
                                        <option value="aapaunam">AAPAUNAM</option>
                                        <option value="interna">Interna</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Formato de beca</label>
                                    <button type="button" class="btn btn-secondary btn-block btn-adjuntar">
                                        <i class="fas fa-paperclip"></i> Adjuntar archivo
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="space">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-sm-12 text-center">
                    <p class="mb-0">© 2024 DGTIC - UNAM. Todos los derechos reservados.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="../libs/bootstrap5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/jquery.min.js"></script>
    <script src="../js/theme-vendors.min.js"></script>
    <script src="../js/main.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#tablaParticipantes').DataTable({
                "scrollX": true,
                "language": { "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/es-MX.json" },
                dom: 'Bfrtip',
                buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', { extend: 'pdfHtml5', orientation: 'landscape', pageSize: 'LEGAL' }]
            });
            
            // Resto de la funcionalidad JavaScript...
        });
    </script>
</body>
</html>