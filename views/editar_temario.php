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
        <title>Temarios</title>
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

         <!--docxjs-->
         <script src="../libs/docx/index_docx.js"></script>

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
                       <!-- <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">EDITAR TEMARIO</span>-->
                            <span class="divider-center"></span>
                        </h2>
                        <div class="col-md-8 offset-md-2 heading_space">
                            <p></p>
                        </div>
                        <a href="../views/validar_temarios.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
                    </div>
 
                    <div class="col-lg-12 col-md-12 col-sm-12 pr-lg-0 whitebox animate__animated animate__fadeInUp">
                        <div class="widget logincontainer">
                            <!--<h3 class="darkcolor bottom35 text-center ">Registro de eventos</h3>-->
                            <p class="darkcolor" style="font-size: 14px;"></p>
                            <form class="login-form getin_form">
                                <!-- Sección Datos Diplomado -->
                                <div class="row" id="seccion_modulo">
                                    <div class="col-md-12 col-sm-12">
                                        <h3 class="bottom20 text-center mt-5">Datos del módulo</h3>
                                    </div>
                                    <div class="col-md-12 col-sm-12 d-none" style="margin-top: -5px;" id="seccion_revisores_modulos">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Revisor del temario:</label>
                                            <select class="text_lista" id="revisor_modulo" name="revisor_modulo" style="appearance: auto;">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Nombre:</label>
                                            <input class="form-control" type="text" id="nombre_modulo">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Nivel del temario:</label>
                                            <select class="text_lista" id="nivel_modulo" style="appearance: auto;">
                                                <option value="" selected disabled hidden>Elige una opción</option>
                                                <option value="2">Básico</option>
                                                <option value="3">Intermedio</option>
                                                <option value="4">Avanzado</option>
                                            </select>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Duración (horas):</label>
                                            <input class="form-control" type="number" id="duracion_modulo" min="5">
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Presentación del temario:</label>
                                            <textarea class="form-control" type="text" id="presentacion_modulo"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Objetivo del temario:</label>
                                            <textarea class="form-control" type="text" id="objetivo_modulo"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> Perfil de ingreso:</label>
                                            <textarea class="form-control" type="text" id="ingreso_modulo"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label><b class="color_rojo">* </b>Competencias del experto en relación con los conocimientos requeridos para la enseñanza (150 caracteres)</label>
                                            <textarea maxlength="150" class="form-control" type="text" id="habilidades_modulo"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> Perfil de egreso:</label>
                                            <textarea class="form-control" type="text" id="egreso_modulo"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Recursos informáticos "Hardware" y "Software" para el experto especialista:</label>
                                            <textarea class="form-control" type="text" id="rtee_modulo"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Recursos informáticos "Hardware" y "Software" para el participante:</label>
                                            <textarea class="form-control" type="text" id="rta_modulo"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                         <div class="form-group bottom20">
                                             <label> <b class="color_rojo">*</b> Contenido del temario:</label>
                                             <div id="contenido_modulo"></div>
                                         </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Bibliografía del temario:</label>
                                            <textarea class="form-control" type="text" id="bibliografia_modulo"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label><b> Comentarios para el revisor:</b></label>
                                            <textarea id= "comentarios_modulo" name= "comentarios_modulo" class="form-control" type="text"></textarea>
                                        </div>
                                    </div>
                                   <!-- <div class="col-md-6 col-sm-12 d-none" style="margin-top: -5px;" id="seccion_roles_modulos">
                                        <div class="form-group bottom20">
                                            <label>Rol:</label>
                                            <input type="text" class="form-control" id="rol_modulo" value="Revisor" data-value="9" disabled>
                                            </select>
                                        </div>
                                    </div-->
                                </div>
                                <!-- Fin Datos del diplomado -->
                                 <!-- Inicio Datos del curso -->
                                <div class="row" id="seccion_curso">
                                    <div class="col-md-12 col-sm-12">
                                        <h3 class="bottom20 text-center mt-5">Datos del curso</h3>
                                    </div>

                                    <div class="col-md-12 col-sm-12 d-none" style="margin-top: -5px;" id="seccion_revisores">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Revisor del temario:</label>
                                            <select class="text_lista" id="revisor_curso" name="revisor_curso" style="appearance: auto;">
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
                                            <label> <b class="color_rojo">*</b> Nivel de especialización:</label>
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
                                            <label> <b class="color_rojo">*</b> Duración:</label>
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
                                            <label>Información para promoción - Habilidades que obtendrá el participante:</label>
                                            <textarea class="form-control" type="text" id="habilidades_curso"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label><b class="color_rojo">*</b>Competencias del experto en relación con los conocimientos requeridos para la enseñanza (150 caracteres):</label>
                                            <textarea maxlength="150" class="form-control" type="text" id="habilidades_especialista_curso"></textarea>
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
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label><b> Comentarios para el revisor:</b></label>
                                            <textarea id= "comentarios_curso" name= "comentarios_curso" class="form-control" type="text"></textarea>
                                        </div>
                                    </div>
                                    <!--div class="col-md-6 col-sm-12 d-none" style="margin-top: -5px;" id="seccion_roles">
                                        <div class="form-group bottom20">
                                            <label>Rol:</label>
                                            <input type="text" class="form-control" id="rol_curso" value="Revisor" data-value="9" disabled>
                                            </select>
                                        </div>
                                    </div-->
                                </div>
                                <!-- Fin Cuenta Acceso -->
                                <!-- Botones para guardar y enviar a revisión -->
                                <div class="row justify-content-center">
                                    <div class="col-md-6 col-sm-6 text-center mt-4 d-flex justify-content-center gap-3" id="divButtons">
                                        <button type="button" class="btn btn-primary btn-sm" id="btn_guardar">Guardar y salir</button>
                                        <button type="button" class="btn btn-success btn-sm" id="btn_validar">Enviar</button>
                                        <button type="button" class="btn btn-danger btn-sm" id="btn_rechazar">Asignar</button>
                                    </div>
                                </div>
                                <div class="row justify-content-center">
                                    <div class="col-md-4 col-sm-4 text-center" id="downloadDiv" style="display: none;">
                                        <button type="button" class="btn btn-primary mw-50" onclick="downloadWord('word')">
                                            <i class="fas fa-file-word"></i>    Descargar
                                        </button>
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
        <script type="text/javascript" src="../js/validate/js_editar_temarios.js"></script>
        <script type="text/javascript" src="../js/validate/js_download.js"></script>

    </body>
</html>