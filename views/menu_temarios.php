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

$roles_no_permitidos = [3, 4, 5, 6, 7, 9];

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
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
        <title>Menú Temarios</title>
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
        <!-- Jquery -->
        <script src="../libs/jquery/jquery_3-6-0.js"></script>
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
                            <span class="font-normal">Temarios</span>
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
        <section id="caracteristicas" class="bg-white wow animate__fadeIn section_short">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb-2 left-2">
                        <!--<h4 class="alt-font font-weight-500 text-extra-dark-gray w-90">Crear Diplomado</h4>-->
                    </div>
                </div>
                <!--<div class="row row-cols-1 row-cols-lg-4 row-cols-sm-4">-->
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 row-cols-lg-4"> 
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="../views/crear_curso_diplomado.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-file-alt icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Agregar</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="areas_diplomados.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-tasks icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom " ></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM text-gradient-orange-pink-hover d-block margin-5px-bottom font-weight-500">Áreas diplomados</span>
                                    <!--<p>Capacítate a tu ritmo y a tus tiempos, no requieres asesor ni clases sincrónicas.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="../views/validar_diplomados.php" class="text-decoration-none" data-table-type="diplomados">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-file-signature icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM text-gradient-orange-pink-hover d-block margin-5px-bottom font-weight-500">Editar diplomados</span>
                                    <!--<p>No requieres ningún trámite para poder capacitarte, solo regístrate por primera vez con tu RFC.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="../views/revision_temarios.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-file-contract icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom " ></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM text-gradient-orange-pink-hover d-block margin-5px-bottom font-weight-500">Temarios en revisión</span>
                                    <!--<p>Capacítate a tu ritmo y a tus tiempos, no requieres asesor ni clases sincrónicas.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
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

        <!-- JQuery -->
        <script type="text/javascript" src="../js/jquery.min.js"></script>
        <!-- javascript -->
        <script type="text/javascript" src="../js/theme-vendors.min.js"></script>
        <script type="text/javascript" src="../js/main.js"></script>

    </body>
</html>