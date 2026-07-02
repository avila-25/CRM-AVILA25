<?php 
/*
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
*/
?>

<!doctype html>
<html class="no-js" lang="es">
    <head>
        <title>Plantilla Formulario</title>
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
                                    <a href="#caracteristicas" class="nav-link menu-link">Características</a>
                                    <i hidden class="fa fa-angle-down dropdown-toggle" data-toggle="dropdown" aria-hidden="true"></i>
                                </li>
                                <li class="nav-item dropdown megamenu">
                                    <a href="#estadisticas" class="nav-link menu-link">Estadísticas</a>
                                </li>
                                <li class="nav-item dropdown megamenu">
                                    <a href="#cursos" class="nav-link menu-link">Cursos</a>
                                </li>
                                <li class="nav-item dropdown megamenu">
                                    <a href="#mision" class="nav-link menu-link">Misión</a>
                                </li>
                                <li class="nav-item dropdown megamenu">
                                    <a href="#cifras" class="nav-link menu-link">Cifras</a>
                                </li>
                                <li class="nav-item dropdown megamenu">
                                    <a href="registrar_usuario.php" class="nav-link menu-link">Registrarme</a>
                                </li>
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

        <!-- form user register -->
        <section id="ourfaq" class="position-relative padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12 text-center animate__animated animate__fadeInDown position-relative mb-5" >
                        <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">Plantilla Formulario</span>
                            <span class="divider-center"></span>
                        </h2>
                        <div class="col-md-8 offset-md-2 heading_space">
                            <p></p>
                        </div>
                        <a href="inicio.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
                    </div>
 
                    <div class="col-lg-12 col-md-12 col-sm-12 pr-lg-0 whitebox animate__animated animate__fadeInUp">
                        <div class="widget logincontainer">
                            <!--<h3 class="darkcolor bottom35 text-center ">Registro de eventos</h3>-->
                            <p class="darkcolor" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum</p>
                            <form class="login-form getin_form">

                                <!-- Sección Datos personales -->
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">
                                        <h3 class="bottom20 text-center mt-5">Datos personales</h3>
                                    </div>

                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Nombre(s):</label>
                                            <input class="form-control" type="text" id="nombre">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Primer Apellido</label>
                                            <input class="form-control" type="text" id="apellido_pat">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Segundo Apellido</label>
                                            <input class="form-control" type="text" id="apellido_mat">
                                        </div>
                                    </div>
                        
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> CURP:</label>
                                            <input class="form-control" type="text" id="curp">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group">
                                            <label> <b class="color_rojo">*</b> Correo:</label>
                                            <input class="form-control" type="text" id="correo">
                                            <label for="correo" id="correo_valid" class="d-none" style="padding-left: 10px;"></label>
                                        </div>
                                    </div>
                               
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Rol de usuario:</label>
                                            <select class="text_lista" id="tipo_usuario">
                                                <option value="" selected disabled> Elige una opción...</option>
                                                <option value="2">Control Escolar</option>
                                                <option value="3">Informes</option>
                                                <option value="4">Participante</option>
                                                <option value="5">Experto Especialista</option>
                                                <option value="6">Coordinación</option>
                                                <option value="7">Dirección</option>
                                                <option value="8">Responsable Catalogo</option>
                                                
                                            </select> 
                                        </div>
                                    </div>
                                </div>
                                <!-- Fin Datos personales -->

                                <!-- Sección Cuenta Acceso -->
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">
                                        <h3 class="bottom20 text-center mt-5">Datos cuenta de acceso</h3>
                                    </div>

                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Nombre de usuario:</label>
                                            <input class="form-control" type="text" id="usuario" minlength="8" maxlength="16">
                                            <label style="color: #1d3dc9; padding-left: 10px;">Mímimo 8 y máximo 16 caracteres</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Contraseña:</label>
                                            <input class="form-control" type="password" id="contrasena" minlength="8" maxlength="16">
                                            <label style="color: #1d3dc9; padding-left: 10px;">Mímimo 8 y máximo 16 caracteres</label>
                                        </div>
                                    </div>                                    
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Repetir contraseña:</label>
                                            <input class="form-control" type="password" id="rep_contrasena" minlength="8" maxlength="16">
                                        </div>
                                    </div>
                                </div>
                                <!-- Fin Cuenta Acceso -->

                                <div class="row">
                                    <div class="col-md-6 col-sm-12 text-center mt-4">
                                        <button type="button" class="btn btn-block mw-50" id="btn_regis_user">Registrar</button>
                                    </div>
                                    <div class="col-md-6 col-sm-12 text-center mt-4">
                                        <button type="button" class="btn btn-block mw-50" id="btn_regresar">Regresar</button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>

                </diV>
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
        <script type="text/javascript" src="../js/validate/js_registrar_usuario.js"></script> 

        
    </body>
</html>