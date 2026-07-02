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
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 9){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}
?>

<!doctype html>
<html class="no-js" lang="es">
    <head>
        <title>Agregar Temario</title>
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
                        <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">Agregar Temario</span>
                            <span class="divider-center"></span>
                        </h2>
                        <div class="col-md-8 offset-md-2 heading_space">
                            <p></p>
                        </div>
                        <a href="../views/menu_temarios.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
                    </div>
 
                    <div class="col-lg-12 col-md-12 col-sm-12 pr-lg-0 whitebox animate__animated animate__fadeInUp">
                        <div class="widget logincontainer">
                            <!--<h3 class="darkcolor bottom35 text-center ">Registro de eventos</h3>-->
                            <p class="darkcolor" style="font-size: 14px;">A continuación seleccione el tipo de temario que desea crear e ingrese los datos solicitados.</p>
                            <form class="login-form getin_form">
                                <div class="col-md-12 col-sm-12 text-center" style="margin-top: -5px;">
                                    <div class="form-group bottom20">
                                        <label> <b class="color_rojo">*</b> Selecciona el tipo de temario a generar:</label>
                                        <select class="text_lista" id="tipo_temario" style="appearance: auto;">
                                            <option value="" selected disabled hidden> Elige una opción</option>
                                            <option value="Curso">Curso</option>
                                            <option value="Diplomado">Diplomado</option>     
                                        </select> 
                                    </div>
                                </div>

                                <!-- Sección Datos Diplomado -->
                                <div class="row d-none" id="seccion_diplomado">
                                    <div class="col-md-12 col-sm-12">
                                        <h3 class="bottom20 text-center mt-5">Datos del diplomado</h3>
                                    </div>

                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Nombre:</label>
                                            <select class="text_lista" id="area" style="appearance: auto;">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Nivel de especialización:</label>
                                            <select class="text_lista" id="clasificacion" style="appearance: auto;">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b>Mes de creación:</label>
                                            <select class="text_lista" id="mes" style="appearance: auto;">
                                                <option value="" selected disabled hidden>Elige una opción</option>
                                                <option value="Enero">Enero</option>
                                                <option value="Febrero">Febrero</option>
                                                <option value="Marzo">Marzo</option>
                                                <option value="Abril">Abril</option>
                                                <option value="Mayo">Mayo</option>
                                                <option value="Junio">Junio</option>
                                                <option value="Julio">Julio</option>
                                                <option value="Agosto">Agosto</option>
                                                <option value="Septiembre">Septiembre</option>
                                                <option value="Octubre">Octubre</option>
                                                <option value="Noviembre">Noviembre</option>
                                                <option value="Diciembre">Diciembre</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Año de creación:</label>
                                            <select class="text_lista" id="year" style="appearance: auto;">
                                                <option value="" selected disabled hidden>Elige una opción</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Duración (horas):</label>
                                            <input class="form-control" type="number" id="duracion" min="40">
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Presentación del temario:</label>
                                            <textarea class="form-control" type="text" id="presentacion"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> Breve descripción del temario:</label>
                                            <textarea class="form-control" type="text" id="descripcion"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Objetivo del temario:</label>
                                            <textarea class="form-control" type="text" id="objetivo"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Perfil de ingreso:</label>
                                            <textarea class="form-control" type="text" id="perfil_ingreso"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label>Información para promoción - ¿Qué ofrece nuestro diplomado?</label>
                                            <textarea class="form-control" type="text" id="oferta"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label>Información para promoción - Habilidades que obtendrá el participante:</label>
                                            <textarea class="form-control" type="text" id="habilidades"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Perfil de egreso:</label>
                                            <textarea class="form-control" type="text" id="perfil_egreso"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Recursos informáticos "Hardware" y "Software" generales:</label>
                                            <textarea class="form-control" type="text" id="recursos_tecnicos"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label for ="numero_modulos"> <b class="color_rojo">*</b> Número de módulos del temario:</label>
                                            <select id="numero_modulos" class="text_lista" onchange="agregarModulo()" style="appearance: auto;">
                                                <option value="" selected disabled hidden>Elige el número de módulos</option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5">5</option>
                                                <option value="6">6</option>
                                                <option value="7">7</option>
                                                <option value="8">8</option>
                                                <option value="9">9</option>
                                                <option value="10">10</option>
                                                <option value="11">11</option>
                                                <option value="12">12</option>
                                                <option value="13">13</option>
                                                <option value="14">14</option>
                                                <option value="15">15</option>
                                                <option value="16">16</option>
                                                <option value="17">17</option>
                                                <option value="18">18</option>
                                                <option value="19">19</option>
                                                <option value="20">20</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div id="modulo_container">
                                        <div class="row">
                                        </div>
                                    </div>
                                </div>
                                <!-- Fin Datos del diplomado -->
                                 <!-- Inicio Datos del curso -->
                                <div class="row d-none" id="seccion_curso">
                                    <div class="col-md-12 col-sm-12">
                                        <h3 class="bottom20 text-center mt-5">Datos del curso</h3>
                                    </div>

                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Revisor del temario:</label>
                                            <select class="text_lista" id="revisor_curso" name="revisorC" style="appearance: auto;">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Nombre:</label>
                                            <input class="form-control" type="text" id="nombre_curso">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Área temática del temario:</label>
                                            <select class="text_lista" id="area_curso" style="appearance: auto;">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b>Nivel de especialización:</label>
                                            <select class="text_lista" id="clasificacion_curso" style="appearance: auto;">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Mes de creación:</label>
                                            <select class="text_lista" id="mes_curso" style="appearance: auto;">
                                                <option value="" selected disabled hidden>Elige una opción</option>
                                                <option value="Enero">Enero</option>
                                                <option value="Febrero">Febrero</option>
                                                <option value="Marzo">Marzo</option>
                                                <option value="Abril">Abril</option>
                                                <option value="Mayo">Mayo</option>
                                                <option value="Junio">Junio</option>
                                                <option value="Julio">Julio</option>
                                                <option value="Agosto">Agosto</option>
                                                <option value="Septiembre">Septiembre</option>
                                                <option value="Octubre">Octubre</option>
                                                <option value="Noviembre">Noviembre</option>
                                                <option value="Diciembre">Diciembre</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Año de creación:</label>
                                            <select class="text_lista" id="year_curso" style="appearance: auto;">
                                                <option value="" selected disabled hidden>Elige una opción</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Duración (horas):</label>
                                            <input class="form-control" type="number" id="duracion_curso" min="5">
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Presentación del temario:</label>
                                            <textarea class="form-control" type="text" id="presentacion_curso"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Objetivo del temario:</label>
                                            <textarea class="form-control" type="text" id="objetivo_curso"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Perfil de ingreso:</label>
                                            <textarea class="form-control" type="text" id="perfil_ingreso_curso"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label>Información para promoción - Habilidades que obtendrás:</label>
                                            <textarea class="form-control" type="text" id="habilidades_curso"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label><b class="color_rojo">* </b>Competencias del experto en relación con los conocimientos requeridos para la enseñanza (150 caracteres):</label>
                                            <textarea  maxlength="150" class="form-control" type="text" id="habilidades_especialista_curso"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Perfil de egreso:</label>
                                            <textarea class="form-control" type="text" id="perfil_egreso_curso"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Recursos informáticos "Hardware" y "Software" para el experto especialista:</label>
                                            <textarea class="form-control" type="text" id="recursos_tecnicos_esp"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Recursos informáticos "Hardware" y "Software" para el participante:</label>
                                            <textarea class="form-control" type="text" id="recursos_tecnicos_al"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                         <div class="form-group bottom20">
                                             <label> <b class="color_rojo">*</b> Contenido del temario:</label>
                                             <div id="contenido_curso"></div>
                                         </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Bibliografía del temario:</label>
                                            <textarea class="form-control" type="text" id="bibliografia_curso"></textarea>
                                        </div>
                                    </div>
                                    <!--div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label>Rol:</label>
                                            <input type="text" class="form-control" id="rol_curso" value="Revisor" data-value="9" disabled>
                                            </select>
                                        </div>
                                    </div-->
                                </div>
                                <!-- Fin Cuenta Acceso -->

                                <div class="row justify-content-center">
                                    <div class="col-md-4 col-sm-4 text-center mt-4">
                                        <button type="button" class="btn btn-success mw-50" id="btn_registrar">Registrar</button>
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
        <!-- Bootstrap-->
        <script src="../libs/bootstrap5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
        <script src="../libs/bootstrap5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>

        <!-- JQuery--> 
        <script type="text/javascript" src="../js/jquery.min.js"></script>

        <!--Summernote-->
        <link href="../libs/summernote/summernote-lite.min.css" rel="stylesheet">
        <script src="../libs/summernote/summernote-lite.js"></script>
        <script src="../libs/summernote/lang/summernote-es-ES.js"></script>

        <!-- javascript-->
        <script type="text/javascript" src="../js/theme-vendors.min.js"></script>
        <script type="text/javascript" src="../js/main.js"></script>
        <script type="text/javascript" src="../js/modulos/tipo_temario.js"></script> 
        
    </body>
</html>