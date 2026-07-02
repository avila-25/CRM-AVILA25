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

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 9){
    header("Location: ../index.php");
    die();
}
?> 

<!doctype html>
<html class="no-js" lang="es">
<head>
    <title>Inscripción Participante Diplomado</title> 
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
    <!-- SweetAlert -->
    <script src="../libs/sweetalert/sweetalert2-v11_12_3.js"></script>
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
        .btn-adjuntar { 
            margin-top: 5px; 
            font-size: 0.85rem; 
        }
        .required:after {
            content: " *";
            color: red;
        }
        .terminos-link {
            color: #004179;
            text-decoration: underline;
            cursor: pointer;
        }
        .terminos-link:hover {
            color: #002752;
        }
        .modal-terminos .modal-content {
            border-radius: 10px;
        }
        .modal-terminos .modal-header {
            background-color: #004179;
            color: white;
            border-bottom: none;
        }
        .modal-terminos .modal-body {
            max-height: 70vh;
            overflow-y: auto;
        }
        .curso-nombre {
            font-size: 1.2rem;
            font-weight: 600;
            color: #004179;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        .hidden-field {
            display: none;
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
                    <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">Inscripción Participante Diplomado</span>
                        <span class="divider-center"></span>
                    </h2>
                    <a href="menu_inscripciones.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 pr-lg-0 whitebox animate__animated animate__fadeInUp">
                    <div class="widget logincontainer">
                        <!-- Filtros -->
                        <!--<div class="row mb-4">-->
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
                            <!--
                            <div class="col-md-3">
                                <div class="form-group bottom20">
                                    <label class="required">Seleccionar folio:</label>
                                    <div class="input-group">
                                        <select class="text_lista" id="buscar_folio">
                                      
                                        </select>  
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div><h5 id="curso-nombre" value="" style="margin-top: 2.4rem !important; color: #004179;"></h5>
                                </div>
                            </div>
                            -->
                        <!--</div>-->

                        <!-- Formulario de inscripción -->
                        <form id="formInscripcion" enctype="multipart/form-data" method="post" > <!-- class="login-form getin_form" -->
                            <!-- Datos personales -->
                            <h5 class="form-section-title">Datos personales</h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label><b class="color_rojo">*</b> Apellido paterno</label>
                                        <input type="text" class="form-control" id="apellido_paterno" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label><!-- <b class="color_rojo">*</b> --> Apellido materno</label>
                                        <input type="text" class="form-control" id="apellido_materno">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group"> 
                                        <label><b class="color_rojo">*</b> Nombre(s)</label>
                                        <input type="text" class="form-control" id="nombres" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><b class="color_rojo">*</b> Correo electrónico</label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><b class="color_rojo">*</b> CURP</label>
                                        <input type="text" class="form-control" id="curp" placeholder="Ingrese CURP">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>RFC</label>
                                        <input type="text" class="form-control" id="rfc" placeholder="Ingrese RFC">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Teléfono móvil</label>
                                        <input type="tel" class="form-control" id="telefono_movil" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Teléfono particular</label>
                                        <input type="tel" class="form-control" id="telefono_particular" placeholder="Ingrese teléfono">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Procedencia y descuentos -->
                            <h5 class="form-section-title">Procedencia y descuentos</h5>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>Tipo de pago/descuento</label>
                                        <select class="form-control" id="tipo_descuento">
                                            <option value="" selected disabled hidden>Seleccione opción</option>
                                            <option value="Particular">Particular</option>
                                            <option value="UNAM 20">Comunidad UNAM 20%</option>
                                            <option value="Instituciones 20">Otra institución educativa de incorporación UNAM e instituciones educativas con reconocimiento oficial de la SEP 20%</option>
                                            <option value="Exalumnos 20">Exalumno o egresado UNAM 20%</option>
                                            <option value="Mayores 20">Adultos mayores y jubilados 20%</option>
                                            <option value="Institucion 20">Personal de una misma Institución 20%</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 hidden-field" id="comprobante-descuento-container">
                                    <div class="form-group">
                                        <label>Comprobante de descuento</label>
                                        <!--
                                        <button type="button" class="btn btn-secondary btn-block btn-adjuntar">
                                            <i class="fas fa-paperclip"></i> Adjuntar archivo
                                        </button>
                                        -->
                                        <input type="file" accept=".pdf" id="comprobante_descuento" name="file_descuento">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>¿Cómo se enteró del curso?</label>
                                        <select class="form-control" id="medio_difusion">
                                            <option value="" selected disabled hidden>Seleccione opción</option>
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
                                        <select class="form-control" id="forma_pago">
                                            <option value="" selected disabled hidden>Seleccione forma de pago</option>
                                            <option value="Línea">Pago en línea con tarjeta de crédito o débito (excepto American Express). Se enviará correo electrónico con la liga para realizar su pago.</option>
                                            <option value="BBVA">App o sitio Web del Banco BBVA, mediante opción "Pago de Servicios" Sólo cuentahabientes de Banco BBVA. Se enviará vía correo electrónico una ficha referenciada.</option>
                                            <option value="Deposito">Depósito bancario en efectivo en BBVA. Se enviará una ficha referenciada</option>
                                            <option value="Sede">Pago en Sede Ciudad Universitaria con tarjeta de crédito o débito (excepto American Express). Acudir de lunes a viernes de 09:00 a 18:30 hrs.</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Factura -->
                            <div class="row">
                                <div class="col-md-6 ">
                                    <div class="form-group">
                                        <label>¿Requiere factura?</label>
                                        <select class="form-control" name="requiere_factura" id="requiere_factura">
                                            <option value="" selected disabled hidden>Seleccione opción</option>
                                            <option value="Si">Sí</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 hidden-field" id="constancia-fiscal-container">
                                    <div class="form-group"> 
                                        <label>Constancia de situación fiscal</label>
                                        <!--
                                        <button type="button" class="btn btn-secondary btn-block btn-adjuntar">
                                            <i class="fas fa-paperclip"></i> Adjuntar archivo
                                        </button>
                                        -->
                                        <input type="file" accept=".pdf"  id="constancia_fiscal" name="file_constancia_fiscal">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Beca -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>¿Está considerando solicitar beca?</label>
                                        <select class="form-control" name="solicitar_beca" id="solicitar_beca">
                                            <option value="" selected disabled hidden>Seleccione opción</option>
                                            <option value="No">NO APLICA</option>
                                            <option value="STUNAM">STUNAM</option>
                                            <option value="AAPAUNAM">AAPAUNAM</option>
                                            <option value="Interna">Interna</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 hidden-field" id="formato-beca-container">
                                    <div class="form-group">
                                        <label>Formato de beca</label>
                                        <!--
                                        <button type="button" class="btn btn-secondary btn-block btn-adjuntar">
                                            <i class="fas fa-paperclip"></i> Adjuntar archivo
                                        </button>
                                        -->
                                        <input type="file" accept=".pdf"  id="formato_beca" name="file_beca">
                                    </div>
                                </div>
                            </div>
                            <!-- Pagado -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>¿Realizó el pago?</label>
                                        <select class="form-control" name="pago" id="pago">
                                            <option value="" selected disabled hidden>Seleccione opción</option>
                                            <option value="Si">Sí</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            
                            
                            <!-- Botones de acción -->
                            <div class="row mt-4">
                                <div class="col-md-12 text-right">
                                    <button type="reset" class="btn btn-secondary">Limpiar</button>
                                    <button type="button" class="btn btn-primary" id="btn_registrar">Guardar</button>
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
    <script type="text/javascript" src="../js/inscripcion/inscripcion_participante_diplomado.js"></script>


</body>
</html>