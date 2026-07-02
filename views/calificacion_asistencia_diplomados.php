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
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 3 || $rol_user == 4 || $rol_user == 6 || $rol_user == 7 || $rol_user == 9){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}
?>


<!doctype html>
<html class="no-js" lang="es">
    <head>
        <title>Calificaciones Diplomado</title>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="author" content="ThemeZaa">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1" />
        <!-- favicon icon -->
        <link rel="shortcut icon" href="../img/favicon_0.ico" type="image/vnd.microsoft.icon" />

        <!-- style sheets and font icons  -->
        <link rel="stylesheet" type="text/css" href="../css/font-icons.min.css">
        <link rel="stylesheet" type="text/css" href="../css/theme-vendors.min.css">
        <link rel="stylesheet" type="text/css" href="../css/style.css" />
        <link rel="stylesheet" type="text/css" href="../css/responsive.css" />
        <!-- Jquery -->
        <script src="../libs/jquery/jquery_3-6-0.js"></script>
        <!-- Bootstrap -->
        <link href="../libs/bootstrap5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
        <!-- animate -->
        <link rel="stylesheet" href="../libs/animate/animate.min.css"/>
        <!-- SweetAlert -->
        <script src="../libs/sweetalert/sweetalert2-v11_12_3.js"></script>
        <!-- DataTables -->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
        <style>
            .dataTables_wrapper {
                overflow-x: auto;
            }
            .btn-guardar {
                background-color: #28a745;
                color: white;
                border: none;
                padding: 5px 10px;
                border-radius: 4px;
                cursor: pointer;
            }
            .btn-guardar:hover {
                background-color: #218838;
            }
            .curso-info {
                background-color: #f8f9fa;
                padding: 15px;
                border-radius: 5px;
                margin-bottom: 20px;
            }
            .calificacion-input {
                width: 60px;
                padding: 5px;
                border: 1px solid #ced4da;
                border-radius: 4px;
                text-align: center;
            }
            .btn-guardar-todos {
                background-color: #007bff;
                color: white;
                border: none;
                padding: 10px 20px;
                border-radius: 4px;
                cursor: pointer;
                margin-top: 20px;
                font-weight: bold;
            }
            .btn-guardar-todos:hover {
                background-color: #0069d9;
            }
            /* Estilos para el buscador de folio */
            .input-group-append {
                margin-left: 10px;
            }
            .input-group-append .form-control {
                border-top-right-radius: 0;
                border-bottom-right-radius: 0;
            }
            .input-group-append .btn {
                border-top-left-radius: 0;
                border-bottom-left-radius: 0;
            }
            .input-group {
                display: flex;
            }
            .buscar-folio-container {
                display: flex;
                width: 100%;
            }
            .buscar-folio-input {
                flex: 1;
                border-top-right-radius: 0;
                border-bottom-right-radius: 0;
            }
            .buscar-folio-btn {
                border-top-left-radius: 0;
                border-bottom-left-radius: 0;
            }
        </style>
    </head>
    <body data-mobile-nav-style="classic">
        <header>
            <!-- start navigation -->
            <nav class="navbar navbar-expand-lg navbar-dark legales fixed-top header-reverse-scroll">
                <div class="container-lg nav-header-container">
                    <div class="col-auto col-sm-6 col-lg-2 mr-auto pl-lg-0">
                        <a class="navbar-brand" href="../index.php">
                            <img src="../img/DGTIC_blanco.png" alt="">
                        </a>
                    </div>
                    <span hidden  class="text-encabezado">Dirección de Docencia en <br> Tecnologías de Información y Comunicación</span>
                    <div class="col-auto menu-order px-lg-0 ml-auto">
                        <button class="navbar-toggler float-right" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-label="Toggle navigation">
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
        <!-- end header -->

        <!-- Tabla de Calificaciones -->
        <section id="ourfaq" class="position-relative padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12 text-center animate__animated animate__fadeInDown position-relative mb-5">
                        <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">Calificaciones Diplomado</span>
                            <span class="divider-center"></span>
                        </h2>
                        <div class="col-md-8 offset-md-2 heading_space">
                            <p></p>
                        </div>
                        <a href="menu_calificacion_asistencia.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
                    </div>

                    <div class="col-lg-12 col-md-12 col-sm-12 pr-lg-0 whitebox animate__animated animate__fadeInUp">
                        <div class="widget logincontainer">
                            <!-- Filtros -->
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

                            <!-- Tabla de alumnos -->
                            <div id="tabla_calificaciones"class="table-responsive">

                            </div> 
                            
                            <!-- Botón Guardar Todos -->
                            <div class="text-center">
                                <button id="btn_actualizar" style="display: none;" class="btn-guardar-todos">Guardar calificaciones</button>
                                <button id="btn_pdf_completo" style="display: none;" class="btn-guardar-todos">Descargar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- start footer -->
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
<!-- Form oculto para armar el pdf por modulo -->
    <form id="formPdfDiplomado" action="../class/pdf/views/calificaciones_diplomado_modulo.php" method="POST" target="_blank">
        <input type="hidden" id="pdf_payload_diplomado" name="pdf_payload">
    </form>

<!-- Nuevo form para el pdf completo -->
 <form id="formPdfDiplomadoCompleto" action="../class/pdf/views/pdf_calificaciones_diplomado_completo.php" method="POST" target="_blank">
    <input type="hidden" id="pdf_payload_diplomado_completo" name="pdf_payload">
 </form>

    <script type="text/javascript" src="../js/calificaciones/inscripcion_calificaciones_diplomados.js"></script>
</body>
</html> 