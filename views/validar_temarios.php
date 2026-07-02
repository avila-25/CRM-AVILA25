<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

//Desactiva todos las notificaciones de error de PHP
//error_reporting(0);

require '../class/conexion.php';
require '../class/funciones.php';
require '../class/var_sesion.php';

//require '../class/fetch_temarios_revisor.php';

global $id_user;
global $nom_user; 
global $rol_user;   

$roles_no_permitidos = [4, 5, 6, 7];

if (is_array($rol_user) || $id_user == null || $id_user == '' || $nom_user == null || $nom_user == '') {
    // Si todos los roles del usuario están en la lista de prohibidos, redirigir
    if (empty(array_diff($rol_user, $roles_no_permitidos))) {
        header("Location: ../views/inicio.php");
        die();
    }
} else {
    // Si solo tiene un rol, verificar normalmente
    if (in_array($rol_user, $roles_no_permitidos)) {
        header("Location: ../views/inicio.php");
        die();
    }
}
?>
<!doctype html>
<html class="no-js" lang="es">
    <head>
        <title>Revisar Temarios</title>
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
        <!-- Bootstrap -->
        <link href="../libs/bootstrap5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
        
        <!-- animate -->
        <link rel="stylesheet" href="../libs/animate/animate.min.css"/>
        <!-- SweetAlert -->
        <script src="../libs/sweetalert/sweetalert2-v11_12_3.js"></script>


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

        <!-- Sección --> 
        <section id="ourfaq" class="position-relative padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12 text-center animate__animated animate__fadeInDown position-relative">
                        <h2 class="heading bottom40 darkcolor font-light2">
                            <span class="font-normal">Revisar Temarios</span>
                            <span class="divider-center"></span>
                        </h2>
                        <div class="col-md-8 offset-md-2 heading_space">
                            <p></p>
                        </div>
                        <a href="inicio.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
                    </div>
                </div>
            </div>
        </section>
        <!-- Section -->
        <section id="temarios_validar" class="bg-white wow animate__fadeIn section_short">
            <div class="container">
               
                <!--Tabla temarios por editar-->
                <div class="row">
                    <div class="col-12 d-none" id="tablaBorrador">
                        <div class="feature-box padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr bord-ligth mt-2 mb-2">
                            <div class="table-responsive">
                                <table class="table table-sm w-100" id="tBorrador">
                                    <thead>
                                        <tr class="table-light">
                                            <th>Tipo</th>
                                            <th>Nombre</th>
                                            <th>Área</th>
                                            <th>Fecha de emisión</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Tabla temarios por revisar-->
                <div class="row">
                    <div class="col-12 mb-2 left-2">
                        <h4 class="alt-font font-weight-500 text-extra-dark-gray w-90 d-none" id="tituloRevisar">Temarios por validar</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 d-none" id= "tablaRevisar">
                        <div class="feature-box padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr bord-ligth mt-2 mb-2">
                            <div class="table-responsive">
                                <table class="table table-sm w-100" id="tRevisar">
                                    <thead>
                                        <tr class="table-light">
                                            <th>Tipo</th>
                                            <th>Nombre</th>
                                            <th>Área</th>
                                            <th>Fecha de emisión</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 mb-2 left-2">
                        <h4 class="alt-font font-weight-500 text-extra-dark-gray w-90 d-none" id="tituloValidados"></h4>
                    </div>
                </div>
                <!--Tabla temarios validados-->
                <div class="row">
                    <div class="col-12 d-none" id="tablaValidar">
                        <div class="mt-2 mb-2">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered cell-border" style="width:100%" id="tValidar">
                                    <thead>
                                        <tr>
                                            <th>Tipo</th>
                                            <th>Nombre</th>
                                            <th>Área</th>
                                            <th>Fecha de emisión</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Section -->
        <!-- start footer -->
       <footer class="space">
            <div class="container-fluid pb-0 mt-1 foot">
                <div class="container">
                    <br><br><center>Dirección de Docencia en Tecnologías de Información y Comunicación. <br>Derechos reservados 2025  ©</center><br><br>
                    </div>
                </div>
           
        </footer>
        <!-- end footer -->
        <!-- start scroll to top -->
        <a class="scroll-top-arrow" href="javascript:void(0);"><i class="feather icon-feather-arrow-up"></i></a>
        <!-- end scroll to top -->

        <!-- Bootstrap -->
        <script src="../libs/bootstrap5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
        <script src="../libs/bootstrap5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>

        <!-- jQuery (debe estar antes de DataTables) -->
        <link href="../libs/datatable/css/dataTables.dataTables.css" rel="stylesheet">

        <!-- jQuery -->
        <script src="../libs/datatable/js/jquery-3.6.0.min.js"></script>

        <!-- Bootstrap JS -->
        <script src="../libs/datatable/js/dataTables.js"></script>
        <!-- javascript -->
        <script type="text/javascript" src="../js/theme-vendors.min.js"></script>
        <script type="text/javascript" src="../js/main.js"></script>
        <script type="text/javascript" src="../js/validate/js_editar_temarios.js"></script>

    </body>
</html>