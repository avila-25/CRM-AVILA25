<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
    /*
    //Muestra notificaciones de errores php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    */
    
    //Desactiva todos las notificaciones de error de PHP
/*error_reporting(0);*/

    require 'class/conexion.php';
    require 'class/var_sesion.php';

    global $id_user;
    global $nom_user;
    global $rol_user;

    //Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
	if($rol_user == 1 || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){             //Validacion, si es cualquier rol de usuario, lo redirecciona a menu inicio
		header("Location: views/inicio.php"); 
		die();
	}
?>

<!doctype html>
<html class="no-js" lang="es">
    <head>
        <title>Iniciar sesión</title>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="author" content="ThemeZaa">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1" />
        <!-- favicon icon -->
        <link rel="shortcut icon" href="img/favicon_0.ico" type="image/vnd.microsoft.icon" />

        <!-- style sheets and font icons  -->
        <link rel="stylesheet" type="text/css" href="css/font-icons.min.css">
        <link rel="stylesheet" type="text/css" href="css/theme-vendors.min.css">
        <link rel="stylesheet" type="text/css" href="css/style.css" />
        <link rel="stylesheet" type="text/css" href="css/responsive.css" />
        <!-- Bootstrap -->
        <link href="libs/bootstrap5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
        <!-- Jquery -->
        <script src="libs/jquery/jquery_3-6-0.js"></script>
        <!-- animate -->
        <link rel="stylesheet" href="libs/animate/animate.min.css"/>
        <!-- SweetAlert -->
        <script src="libs/sweetalert/sweetalert2-v11_12_3.js"></script>
    </head>
    <body data-mobile-nav-style="classic">
        <header>
            <!-- start navigation -->
            <nav class="navbar navbar-expand-lg navbar-dark legales fixed-top header-reverse-scroll">
                <div class="container-lg nav-header-container">
                    <div class="col-lg-2 pl-lg-0">
                        <a class="navbar-brand" href="index.php">
                            <img src="img/DGTIC_blanco.png">
                        </a>
                    </div>
                    <span hidden  class="text-encabezado">Dirección de Docencia en <br> Tecnologías de Información y Comunicación</span>
                </div>
            </nav>
        </header>
        <!-- end header --> 
        <!-- start page title -->
    
        <section id="inicio" class="bg-extra-dark-gray">
            <div class="container">
                <div class="row align-items-stretch justify-content-center small-screen">
                    <div class="col-12 col-md-6 d-flex justify-content-center align-items-center">
                        <div class="login-container text-center">
                            <img src="img/logo_DGTIC_color.png" alt="" class="logotipo">
                            <form class="login-form" id="login">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="loginUser" id="loginUser" placeholder="Usuario:" maxlength="16" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <input type="password" class="form-control" name="loginPass" id="loginPass" placeholder="Contraseña:" maxlength="16" autocomplete="off">
                                </div>
                                <button type="button" class="btn-login" id="btn_login">Iniciar sesión</button>
                                <a hidden href="#" class="forgot-password">Forgot password?</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end page title -->

        <!-- start footer -->
        <footer>
            <div class="container-fluid pb-0 foot">
                <div class="container">
                    <div class="row py-5">
                        <div class="col-sm-3 text-center">
                            <p class="foot">UNAM</p>
                            <p class="h6">
                                <a href="https://www.transparencia.unam.mx/files/documentos/reglamento_transparencia2016.pdf" class="foot">
                                    Transparencia UNAM</a>
                            </p>
                            <p class="h6">
                                <a href="https://dgapa.unam.mx/" class="foot">DGAPA</a>
                            </p>
                            <p class="h6">
                                <a href="https://www.gaceta.unam.mx/" class="foot">Gaceta UNAM</a>
                            </p>
                            <p class="h6">
                                <a href="https://educacioncontinua.unam.mx/" class="foot">Red de Educación Continua UNAM</a>
                            </p>
                            <img src="img/REDEC.png" alt="imagen de REDEC">
                        </div>
                        <div class="col-sm-3 text-center">
                            <p class="foot">DDTIC</p>
                            <p class="h6">
                                <a href="https://docencia.tic.unam.mx/directorio.php" class="foot">Directorio</a>
                            </p>
                            <p class="h6">
                                <a href="https://docencia.tic.unam.mx/organigrama.php" class="foot">Organigrama</a>
                            </p>
                            <p class="h6">
                                <a href="https://docencia.tic.unam.mx/sedes.php" class="foot">Sedes</a>
                            </p>
                            <p class="foot h6">
                                <a href="#" target="_blank" class="foot">
                                    Comité de Educación Continua 
                                    <br>
                                     de la DGTIC
                                </a>
                            </p>
                        </div>
                        <div class="col-sm-3 text-center">
                            <p class="foot">DGTIC</p>
                            <p class="h6">
                                <a href="https://www.becasyss.tic.unam.mx/" class="foot" target="_blank">
                                    Becarios y servicio social</a>
                            </p>
                            <p class="h6">
                                <a href="https://bibliotecas.tic.unam.mx/" class="foot" target="_blank">
                                    Coordinación de bibliotecas</a>
                            </p>
                            <p class="h6">
                                <a href="https://www.tic.unam.mx/avisosprivacidad/" class="foot" target="_blank">
                                    Aviso de privacidad</a>
                            </p>
                        </div>
                        <div class="col-sm-3 text-center">
                            <p class="foot">REDES SOCIALES</p>
                            <p class="foot">
                                <img src="img/Iconos_Redes-08.png" alt="redes cursos diplomados" width="172" height="91" usemap="#Map1">
                                <map name="Map1">
                                    <area shape="rect" coords="8,3,35,33" href="https://www.facebook.com/aprendeTICunam/" target="_blank">
                                    <area shape="rect" coords="40,4,66,29" href="https://twitter.com/aprendeticunam?lang=es" target="_blank">
                                    <area shape="rect" coords="137,4,165,31" href="https://www.youtube.com/channel/UCRFPShip2bSQkVwSji2wBzA/videos" target="_blank">
                                    <area shape="rect" coords="70,5,100,28" href="https://www.instagram.com/aprendeticunam/?hl=es-la" target="_blank">
                                    <area shape="rect" coords="105,6,136,30" href="https://www.linkedin.com/company/aprendeticunam/" target="_blank">
                                </map>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid foot2">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-sm-6"></div>
                    </div>
                    <div class="row text-center">
                        <div class="col-sm-12">
                            <p class="textoFooter foot2">
                                Hecho en México. Universidad Nacional Autónoma de México (UNAM). 
                                Todos los derechos reservados 2024. Esta página puede ser 
                                reproducida con fines no lucrativos, siempre y cuando se cite la 
                                fuente completa y su dirección electrónica, y no se mutile; de 
                                otra forma requiere permiso previo por escrito de la institución.
                            </p>
                        </div>
                    </div>
                </div>
            </div> 
        </footer>
        <!-- end footer -->
        <!-- start scroll to top -->
        <a class="scroll-top-arrow" href="javascript:void(0);"><i class="feather icon-feather-arrow-up"></i></a>
        <!-- end scroll to top -->
        
        <!-- Bootstrap -->
        <script src="libs/bootstrap5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
        <script src="libs/bootstrap5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>
 
        <!-- javascript -->
        <script type="text/javascript" src="js/jquery.min.js"></script>
        <script type="text/javascript" src="js/theme-vendors.min.js"></script>
        <script type="text/javascript" src="js/main.js"></script>
        <script type="text/javascript" src="js/validate/js_login.js"></script>

    </body>
</html>