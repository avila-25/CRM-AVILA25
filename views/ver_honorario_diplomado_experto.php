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
        <title>Ver Honorario Diplomado Instructor</title>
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
        <!-- form user register -->
        <section id="ourfaq" class="position-relative padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12 text-center animate__animated animate__fadeInDown position-relative mb-5" >
                        <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">Ver Honorario Diplomado Instructor</span>
                            <span class="divider-center"></span>
                        </h2>
                        <div class="col-md-8 offset-md-2 heading_space">
                            <p></p>
                        </div>
                        <a href="menu_honorarios_diplomados_instructores.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
                    </div>
                       
                
 
                    <div class="col-lg-12 col-md-12 col-sm-12 pr-lg-0 whitebox animate__animated animate__fadeInUp">
                        <div class="widget logincontainer">
                            <!--<h3 class="darkcolor bottom35 text-center ">Registro de eventos</h3>-->
                            <form class="login-form getin_form">
                                <div class="row">
                                    <div class="col-md-12 col-sm-12">
                                        <h3 class="bottom20 text-center mt-5">Datos Honorario Diplomado Instructor</h3>
                                    </div>
                                    
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Nombre:</label>
                                            <input class="form-control" type="text" id="nombre" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Modalidad:</label>
                                            <select class="text_lista" id="modalidad" style="background-color: #eaecef;" disabled>
                                                <option value="" selected disabled> Elige una opción...</option>
                                                <option value="Presencial">Presencial</option>
                                                <option value="Videoconferencia">Videoconferencia</option>
                                                <option value="Híbrido">Híbrido</option> 
                                                <option value="En línea">En línea</option>
                                                <option value="Autogestivo">Autogestivo</option>
                                            </select>  
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Tipo experto especialista / Nivel académico:</label>
                                            <select class="text_lista" id="tipo_experto" style="background-color: #eaecef;" disabled>
                                                <option value="" selected disabled> Elige una opción...</option>
                                                <option value="Experto especialista">Experto especialista</option>
                                                <option value="Ayudante experto especialista">Ayudante experto especialista</option>
                                            </select>  
                                        </div>
                                    </div>
                                    <!--
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Acto académico:</label>
                                            <select class="text_lista" id="acto_academico">
                                                <option value="" selected disabled> Elige una opción...</option>
                                                <option value="Cursos en línea de la SEP (Hidalgo y Morelos)">Cursos en línea de la SEP (Hidalgo y Morelos)</option>
                                                <option value="Cursos">Cursos</option>
                                                <option value="TIC en la educación">TIC en la educación</option>
                                                <option value="Inteligencia artificial con deep learning">Inteligencia artificial con deep learning</option>
                                                <option value="Introducción al diseño instruccional">Introducción al diseño instruccional</option>
                                                <option value="Taller de preparación para la certificación como scrum master certified">Taller de preparación para la certificación como scrum master certified</option>
                                                <option value="Líneas de especialización seguridad de la información">Líneas de especialización seguridad de la información</option>
                                                <option value="Diplomado desarrollo y despliegue de aplicaciones cloud native en ambientes híbridos">Diplomado desarrollo y despliegue de aplicaciones cloud native en ambientes híbridos</option>
                                                <option value="Diplomado agilidad para el desarrollo de software">Diplomado agilidad para el desarrollo de software</option>
                                                <option value="Diplomado: alta especialización en telecomunicaciones: panorama tecnológico, regulatorio y visión de futuro">Diplomado: alta especialización en telecomunicaciones: panorama tecnológico, regulatorio y visión de futuro</option>
                                                <option value="Diplomado dirección efectiva de proyectos">Diplomado dirección efectiva de proyectos</option>
                                                <option value="Diplomado ciencia de datos">Diplomado ciencia de datos</option>
                                                <option value="Diplomado inteligencia artificial aplicada">Diplomado inteligencia artificial aplicada</option>
                                                <option value="Desarrollo de sistemas con tecnología java">Desarrollo de sistemas con tecnología java</option>
                                                <option value="desarrollo de aplicaciones empresariales .net">desarrollo de aplicaciones empresariales .net</option>
                                                <option value="Aplicaciones para el  internet de las cosas">Aplicaciones para el  internet de las cosas</option>
                                                <option value="Desarrollo de aplicaciones para dispositivos móviles">Desarrollo de aplicaciones para dispositivos móviles</option>
                                                <option value="Diplomado administración de infraestructuras de cómputo de alto rendimiento">Diplomado administración de infraestructuras de cómputo de alto rendimiento</option>
                                                <option value="Diplomado tecnologías de bases de datos: on-premise, virtual y cloud">Diplomado tecnologías de bases de datos: on-premise, virtual y cloud</option>
                                                <option value="Diplomado e-commerce">Diplomado e-commerce</option>
                                                <option value="Diplomado transformación digital">Diplomado transformación digital</option>
                                                <option value="Diplomado ciberseguridad">Diplomado ciberseguridad</option>
                                                <option value="Diplomado soluciones digitales no code">Diplomado soluciones digitales no code</option>
                                                <option value="Desarrollo y optimización de sitios web">Desarrollo y optimización de sitios web</option>
                                            </select>
                                        </div>
                                    </div>
                                    -->
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Categoría:</label>
                                            <select class="text_lista" id="categoria" style="background-color: #eaecef;" disabled>
                                                <option value="" selected disabled> Elige una opción...</option>
                                                <option value="Altamente especializados">Altamente especializados</option>
                                                <option value="Alto nivel ">Alto nivel </option>
                                                <option value="Alto nivel ADS">Alto nivel ADS</option>
                                                <option value="alto nivel ciencia">Alto nivel ciencia</option>
                                                <option value="Alto nivel de TELECOM">Alto nivel de TELECOM</option>
                                                <option value="Alto nivel ia">Alto nivel IA</option>
                                                <option value="alto nivel inteligencia">Alto nivel inteligencia</option>
                                                <option value="Alto nivel LSEG">Alto nivel LSEG</option>
                                                <option value="Alto nivel Proy">Alto nivel PROY</option>
                                                <option value="Básicos">Básicos</option>
                                                <option value="Certificación SCRUM">Certificación SCRUM</option>
                                                <option value="Diplomado Alto Nivel">Diplomado alto nivel</option>
                                                <option value="diplomado muy especializado">Diplomado muy especializado</option>
                                                <option value="Especializados">Especializados</option>
                                                <option value="Muy especializados">Muy especializados</option>
                                                <option value="Tópicos01">Tópicos01</option>
                                                <option value="Tópicos 02">Tópicos 02</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!--
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Honorario hora/curso:</label>
                                            <select class="text_lista" id="hon_hora_curso">
                                                <option value="" selected disabled> Elige una opción...</option>
                                                <option value="180">$180.00</option>
                                                <option value="120">$120.00</option>
                                                <option value="240">$240.00</option>
                                                <option value="287">$287.00</option>
                                                <option value="388">$388.00</option>
                                                <option value="587">$587.00</option>
                                                <option value="300">$300.00</option>
                                                <option value="807">$807.00</option>
                                                <option value="647">$647.00</option>
                                            </select>
                                        </div>
                                    </div>
                                    --> 
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group">
                                            <label> <b class="color_rojo">*</b> Honorario hora/curso:</label>
                                            <input class="form-control" type="number" step="0.01" min="0" placeholder="0.00" id="hon_hora_curso" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Código tarifa:</label>
                                            <select class="text_lista" id="codigo_tarifa" style="background-color: #eaecef;" disabled>
                                                <option value="" selected disabled> Elige una opción...</option>
                                                <option value="00">00</option>
                                                <option value="01">01</option>
                                                <option value="02">02</option>
                                                <option value="03">03</option>
                                                <option value="04">04</option>
                                                <option value="05">05</option>
                                                <option value="06">06</option>
                                                <option value="07">07</option>
                                                <option value="08">08</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group bottom20">
                                        <label> Comentarios:</label>
                                        <textarea class="form-control" type="text" id="comentarios" disabled></textarea>
                                    </div>
                                </div>
                            
                                <div class="row justify-content-center d-none"> 
                                    <div class="col-md-4 col-sm-4 text-center mt-4">
                                        <button type="button" class="btn btn-success mw-50" id="btn_registrar_honrario">Registrar</button> 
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
        <script type="text/javascript" src="../js/administrador/ver_honorario_diplomado_profesor.js"></script>    

        
    </body>
</html>