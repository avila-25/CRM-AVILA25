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
    <title>Formulario de Contrato</title>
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
    <style>
        .form-section-title { 
            font-size: 1.1rem; 
            font-weight: 600; 
            color: #004179; 
            margin-top: 20px; 
            margin-bottom: 15px; 
            padding-bottom: 8px; 
            border-bottom: 1px solid #dee2e6; 
        }
        .required:after {
            content: " *";
            color: red;
        }
        .readonly-field {
            background-color: #f8f9fa;
            cursor: not-allowed;
        }
        .form-group label {
            font-weight: 500;
            margin-bottom: 5px;
        }
        .filter-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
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
                    <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">Formulario de Contrato</span>
                        <span class="divider-center"></span>
                    </h2>
                    <a href="menu_monitoreo_pago.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 pr-lg-0 whitebox animate__animated animate__fadeInUp">
                    <div class="widget logincontainer">
                        <!-- Filtros -->
                        <div class="filter-section">
                            <div class="row">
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
                                            <option value="101100-03">101100-03 - Diseño Gráfico</option>
                                            <option value="101100-04">101100-04 - Bases de Datos</option>
                                            <option value="101100-05">101100-05 - Desarrollo Web</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group bottom20">
                                        <label>Buscar contrato:</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Ingrese número de contrato">
                                            <button class="btn btn-primary" type="button">Buscar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Formulario de contrato -->
                        <form id="formContrato">
                            <!-- Información básica del contrato -->
                            <h5 class="form-section-title">Información básica del contrato</h5>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>No. Contrato</label>
                                        <input type="text" class="form-control readonly-field" value="171321" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Folio Grupo</label>
                                        <input type="text" class="form-control readonly-field" value="GRP-2025-023" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Consecutivo Contr.</label>
                                        <input type="text" class="form-control readonly-field" value="125" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select class="form-control" name="status" required>
                                            <option value="" selected disabled hidden>Seleccione status</option>
                                            <option value="Solicitado">Solicitado</option>
                                            <option value="Cancelado">Cancelado</option>
                                            <option value="Pendiente">Pendiente</option>
                                            <option value="Pagado">Pagado</option>
                                            <option value="En proceso">En proceso</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Información del curso -->
                            <h5 class="form-section-title">Información del curso</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Nombre Curso</label>
                                        <input type="text" class="form-control readonly-field" value="SQL ESTÁNDAR básico" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Tipo Curso</label>
                                        <input type="text" class="form-control readonly-field" value="Especializado" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Número de Hrs</label>
                                        <input type="text" class="form-control readonly-field" value="20" readonly>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Período en que impartió el curso</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" value="10/03/2025" placeholder="Fecha inicio">
                                            <span class="input-group-text">al</span>
                                            <input type="text" class="form-control" value="24/03/2025" placeholder="Fecha fin">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Hora de Inicio</label>
                                        <input type="text" class="form-control readonly-field" value="18:00" readonly>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Hora de Fin</label>
                                        <input type="text" class="form-control readonly-field" value="20:00" readonly>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Información del profesor -->
                            <h5 class="form-section-title">Información del profesor</h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Profesor</label>
                                        <input type="text" class="form-control readonly-field" value="Dr. Juan Pérez López" readonly>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Categoría Profesor</label>
                                        <input type="text" class="form-control readonly-field" value="Evi" readonly>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Ayudante</label>
                                        <input type="text" class="form-control readonly-field" value="Lic. María García Sánchez" readonly>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Información financiera -->
                            <h5 class="form-section-title">Información financiera</h5>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Año Aplicable</label>
                                        <input type="text" class="form-control readonly-field" value="2025" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Honorarios/Hora</label>
                                        <input type="text" class="form-control readonly-field" value="287" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Honorarios</label>
                                        <input type="text" class="form-control readonly-field" value="5740" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Consejo Asesor Revisor</label>
                                        <select class="form-control" name="consejo_asesor" required>
                                            <option value="" selected disabled hidden>Seleccione consejo</option>
                                            <option value="1">Consejo de Educación Continua</option>
                                            <option value="2">Consejo de Capacitación</option>
                                            <option value="3">Consejo de Tecnologías</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Información de pago -->
                            <h5 class="form-section-title">Información de pago</h5>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>No. Contrato Oficial</label>
                                        <input type="text" class="form-control" name="no_contrato_oficial" placeholder="Ingrese número">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Fecha de envío de solicitud</label>
                                        <input type="date" class="form-control" name="fecha_envio_solicitud">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Fecha de recepción del cheque</label>
                                        <input type="date" class="form-control" name="fecha_recepcion_cheque">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>No. de Cheque</label>
                                        <input type="text" class="form-control" name="no_cheque" placeholder="Ingrese número">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Consecutivo Cheque</label>
                                        <input type="text" class="form-control" name="consecutivo_cheque" placeholder="Ingrese número">
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <label>Observaciones</label>
                                        <textarea class="form-control" name="observaciones" rows="2" placeholder="Ingrese observaciones"></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Botones de acción -->
                            <div class="row mt-4">
                                <div class="col-md-12 text-right">
                                    <button type="reset" class="btn btn-secondary">Limpiar</button>
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

       <footer class="space">
            <div class="container-fluid pb-0 mt-1 foot">
                <div class="container">
                    <br><br><center>Dirección de Docencia en Tecnologías de Información y Comunicación. <br>Derechos reservados 2025  ©</center><br><br>
                    </div>
                </div>
           
        </footer>

    <!-- Scripts -->
    <script src="../libs/bootstrap5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/jquery.min.js"></script>
    <script src="../js/theme-vendors.min.js"></script>
    <script src="../js/main.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
        $(document).ready(function() {
            // Validar formulario antes de enviar
            $('#formContrato').submit(function(e) {
                e.preventDefault();
                
                // Validar campos requeridos
                var isValid = true;
                $(this).find('[required]').each(function() {
                    if($(this).val() === '') {
                        $(this).addClass('is-invalid');
                        isValid = false;
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });
                
                if(isValid) {
                    // Aquí puedes agregar el código para enviar el formulario
                    alert('Formulario válido, listo para enviar');
                    // this.submit();
                } else {
                    alert('Por favor complete todos los campos requeridos');
                }
            });
        });
    </script>
</body>
</html>