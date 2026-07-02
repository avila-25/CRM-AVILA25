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
        <title>Información Experto Espelcilista</title>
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

        <script type="text/javascript" src="../js/experto_especialista/ver_informacion_experto_especialista.js"></script>  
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
                        <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">Información Experto Especialista</span>
                            <span class="divider-center"></span>
                        </h2>
                        <div class="col-md-8 offset-md-2 heading_space">
                            <p></p>
                        </div>
                        <a href="tabla_expertos_especialistas.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
                    </div>

                    <!-- cards opciones de actualizacion -->
                    <div class="row row-cols-2 row-cols-sm-4 row-cols-md-4 row-cols-lg-4"> 
                        <!-- start feature box item --> 
                        <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                            <a href="javascript:void(0)" id="card_info_personal" class="text-decoration-none">
                                <div class="feature-box feature-box-shadow bord-ligth-2 padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-5px mt-2 mb-2">
                                    <div class="feature-box-content last-paragraph-no-margin">
                                        <span class="text-extra-medium alt-font color-AM-2 d-block margin-5px-bottom font-weight-500">Información personal</span>
                                        <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                    </div>
                                    <div class="feature-box-overlay bg-white border-radius-5px"></div>
                                </div>
                            </a>
                        </div> 
                        <!-- end feature box item -->

                        <!-- start feature box item -->
                        <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                            <a href="javascript:void(0)" id="card_info_contacto" class="text-decoration-none">
                                <div class="feature-box feature-box-shadow bord-ligth-2 padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-5px mt-2 mb-2">
                                    <div class="feature-box-content last-paragraph-no-margin">

                                        <span class="text-extra-medium alt-font color-AM-2 d-block margin-5px-bottom font-weight-500">Información de contacto</span>
                                        <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                    </div>
                                    <div class="feature-box-overlay bg-white border-radius-5px"></div>
                                </div>
                            </a>
                        </div> 
                        <!-- end feature box item -->

                        <!-- start feature box item -->
                        <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                            <a href="javascript:void(0)" id="card_info_pago" class="text-decoration-none">
                                <div class="feature-box feature-box-shadow bord-ligth-2 padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-5px mt-2 mb-2">
                                    <div class="feature-box-content last-paragraph-no-margin">
                                        <span class="text-extra-medium alt-font color-AM-2 d-block margin-5px-bottom font-weight-500">Información de pago</span>
                                        <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                    </div>
                                    <div class="feature-box-overlay bg-white border-radius-5px"></div>
                                </div>
                            </a>
                        </div> 
                        <!-- end feature box item -->

                        <!-- start feature box item -->
                        <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                            <a href="javascript:void(0)" id="card_datos_academicos" class="text-decoration-none">
                                <div class="feature-box feature-box-shadow bord-ligth-2 padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-5px mt-2 mb-2">
                                    <div class="feature-box-content last-paragraph-no-margin">
                                        <span class="text-extra-medium alt-font color-AM-2 d-block margin-5px-bottom font-weight-500">Datos académicos</span>
                                        <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                    </div>
                                    <div class="feature-box-overlay bg-white border-radius-5px"></div>
                                </div>
                            </a>
                        </div> 
                        <!-- end feature box item -->
                    </div>
                    <!-- FIN cards opciones de actualizacion -->




                    
                    <div class="col-lg-12 col-md-12 col-sm-12 pr-lg-0 whitebox animate__animated animate__fadeInUp mt-3 d-none" id="formulario">
                        <div class="widget logincontainer">
                            <!--<h3 class="darkcolor bottom35 text-center ">Registro de eventos</h3>-->
                            <!--<p class="darkcolor" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum</p>-->
                            <form enctype="multipart/form-data" method="post" class="login-form getin_form" id="secc_formulario">
                                <!--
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
                                -->
                                <!-- Sección Información Personal -->
                                <div class="row d-none" id="informacion_personal">
                                    <div class="col-md-12 col-sm-12">
                                        <h3 class="bottom20 text-center mt-5">Información Personal</h3>
                                    </div>

                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Nombre(s):</label>
                                            <input class="form-control" type="text" id="nombre" pattern="[A-Za-z ]+" title="Only letters are allowed " disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Primer Apellido:</label>
                                            <input class="form-control" type="text" id="primer_apellido" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Segundo Apellido:</label>
                                            <input class="form-control" type="text" id="segundo_apellido" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Fecha de Nacimiento:</label>
                                            <input class="form-control" type="date" id="fecha_nacimiento" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Nacionalidad:</label>
                                            <input class="form-control" type="text" id="nacionalidad" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Subir Fotografía Reciente (formatos aceptados png, jpeg y jpg con peso máximo de 500 mb):</label>
                                            <input type="file" name="fotografia" id="file_foto" accept="image/png, image/jpeg, image/jpg" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-2 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Disponibilidad de Horario:</label>
                                        </div>
                                    </div>
                                    <div class="col-md-10 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20 form-check form-check-inline" disabled>
                                            <input type="radio" name="turno" id="radio_matutino" value="Matutino" disabled>
                                            <label class="form-check-label" for="radio_matutino">Matutino &nbsp;&nbsp;</label>
                                            <input type="radio" name="turno" id="radio_vespertino" value="Vespertino" disabled>
                                            <label class="form-check-label" for="radio_vespertino">Vespertino &nbsp;&nbsp;</label>
                                            <input  type="radio" name="turno" id="radio_mixto" value="Mixto" disabled>
                                            <label class="form-check-label" for="radio_mixto">Mixto</label>
                                        
                                        </div>
                                    </div> 
                                    <div class="col-md-2 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo" disabled>*</b> Días Disponibles:</label>
                                        </div>
                                    </div>
                                    <div class="col-md-10 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20 form-check form-check-inline" >
                                            <input type="checkbox" name="dias[]" id="check_lunes" value="Lunes" disabled>
                                            <label class="form-check-label">Lu &nbsp;&nbsp;&nbsp;</label>
                                            <input type="checkbox" name="dias[]" id="check_martes" value="Martes" disabled>
                                            <label class="form-check-label">Ma &nbsp;&nbsp;&nbsp;</label>
                                            <input  type="checkbox" name="dias[]" id="check_miercoles" value="Miércoles" disabled>
                                            <label class="form-check-label">Mi &nbsp;&nbsp;&nbsp;</label>
                                            <input  type="checkbox" name="dias[]" id="check_jueves" value="Jueves" disabled>
                                            <label class="form-check-label">Ju &nbsp;&nbsp;&nbsp;</label>
                                            <input  type="checkbox" name="dias[]" id="check_viernes" value="Viernes" disabled>
                                            <label class="form-check-label">Vi &nbsp;&nbsp;&nbsp;</label>
                                            <input  type="checkbox" name="dias[]" id="check_sabado" value="Sábado" disabled>
                                            <label class="form-check-label">Sa &nbsp;&nbsp;&nbsp;</label>
                                            <input  type="checkbox" name="dias[]" id="check_domingo" value="Domingo" disabled>
                                            <label class="form-check-label">Do</label>
                                        
                                        </div>
                                    </div>

                                    <div class="col-md-2 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Modalidad de los Cursos:</label>
                                        </div>
                                    </div>
                                    <div class="col-md-10 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20 form-check form-check-inline" >
                                            <input type="checkbox" name="modalidad[]" id="check_presencial" value="Presencial" disabled>
                                            <label class="form-check-label">Presencial &nbsp;&nbsp;&nbsp;</label>
                                            <input type="checkbox" name="modalidad[]" id="check_videoconferencia" value="Videoconferencia" disabled>
                                            <label class="form-check-label">Videoconferencia &nbsp;&nbsp;&nbsp;</label>
                                            <input  type="checkbox" name="modalidad[]" id="check_hibrido" value="Híbrido" disabled>
                                            <label class="form-check-label">Híbrido &nbsp;&nbsp;&nbsp;</label>
                                            <input  type="checkbox" name="modalidad[]" id="check_linea" value="En línea" disabled>
                                            <label class="form-check-label">En línea &nbsp;&nbsp;&nbsp;</label>
                                            <input  type="checkbox" name="modalidad[]" id="check_autogestivo" value="Autogestivo" disabled>
                                            <label class="form-check-label">Autogestivo</label>
                                        </div>
                                    </div>
                                </div>
                                <!-- Fin Seccion Información Personal -->


                                <!-- Sección Información de Contacto -->
                                <div class="row d-none" id="informacion_contacto">
                                    <div class="col-md-12 col-sm-12">
                                        <h3 class="bottom20 text-center mt-5">Información de Contacto</h3>
                                    </div>
                                    <div class="col-md-12 col-sm-12">
                                        <h4 class="bottom20 text-center mtsub-5 bord-ligth-2 color-AM-2">Domicilio</h4>
                                    </div>

                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Calle:</label>
                                            <input class="form-control" type="text" id="calle" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Número exterior:</label>
                                            <input class="form-control" type="text" id="num_exterior" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> Número interior:</label>
                                            <input class="form-control" type="text" id="num_interior" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-5 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Colonia:</label>
                                            <input class="form-control" type="text" id="colonia" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-5 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Delegación / Municipio:</label>
                                            <input class="form-control" type="text" id="delegación_municipio" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Código Postal:</label>
                                            <input class="form-control" type="text" id="cod_postal" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Estado:</label>
                                            <select class="text_lista" id="estado" style="appearance: auto;" disabled>
                                                <option selected="" value="">Seleccione un estado:</option> 
                                                <option value="Aguascalientes">Aguascalientes</option>
                                                <option value="Baja California">Baja California</option>
                                                <option value="Baja California sur">Baja California sur</option>
                                                <option value="Campeche">Campeche</option>
                                                <option value="Chiapas">Chiapas</option>
                                                <option value="Chihuahua">Chihuahua</option>
                                                <option value="Coahuila">Coahuila</option>
                                                <option value="Colima">Colima</option>
                                                <option value="Ciudad de México">Ciudad de México</option>
                                                <option value="Durango">Durango</option>
                                                <option value="Estado de México">Estado de México</option>
                                                <option value="Guanajuato">Guanajuato</option>
                                                <option value="Guerrero">Guerrero</option>
                                                <option value="Hidalgo">Hidalgo</option>
                                                <option value="Jalisco">Jalisco</option>
                                                <option value="Michoacán">Michoacán</option>
                                                <option value="Morelos">Morelos</option>
                                                <option value="Nayarit">Nayarit</option>
                                                <option value="Nuevo León">Nuevo León</option>
                                                <option value="Oaxaca">Oaxaca</option>
                                                <option value="Puebla">Puebla</option>
                                                <option value="Querétaro">Querétaro</option>
                                                <option value="Quintana Roo">Quintana Roo</option>
                                                <option value="San Luis Potosí">San Luis Potosí</option>
                                                <option value="Sinaloa">Sinaloa</option>
                                                <option value="Sonora">Sonora</option>
                                                <option value="Tabasco">Tabasco</option>
                                                <option value="Tamaulipas">Tamaulipas</option>
                                                <option value="Tlaxcala">Tlaxcala</option>
                                                <option value="Veracruz">Veracruz</option>
                                                <option value="Yucatán">Yucatán</option>
                                                <option value="Zacatecas">Zacatecas</option>
                                            </select>
                                        </div>
                                    </div>
                                    <br>

                                    <div class="col-md-12 col-sm-12 mt-4">
                                        <h4 class="bottom20 text-center mtsub-5 bord-ligth-2 color-AM-2">Teléfono</h4>
                                    </div>
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b>Teléfono Principal:</label>
                                            <input class="form-control" type="text" id="tel_principal" minlength="8" maxlength="30" disabled>
                                        </div>
                                    </div>
                        
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label>Teléfono Recados:</label>
                                            <input class="form-control" type="text" id="tel_recados" minlength="8" maxlength="30" disabled>
                                        </div>
                                    </div>
                                    <br>

                                    <div class="col-md-12 col-sm-12 mt-4">
                                        <h4 class="bottom20 text-center mtsub-5 bord-ligth-2 color-AM-2">Correo</h4>
                                    </div>
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group">
                                            <label> <b class="color_rojo">*</b> Correo Personal:</label>
                                            <label for="correo" id="correo_personal_valid" class="d-none" style="padding-left: 10px;"></label>
                                            <input class="form-control" type="text" id="correo_personal" disabled>
                                            <label style="padding-left: 10px;"><b>*Cambio de correo:</b> Si desea cambiar el correo Personal por favor contacte a Control Escolar</label>
                                            
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;"> 
                                        <div class="form-group">
                                            <label> <b class="color_rojo">*</b> Correo para cursos:</label>
                                            <label for="correo" id="correo_cursos_valid" class="d-none" style="padding-left: 10px;"></label>
                                            <input class="form-control" type="text" id="correo_cursos" disabled>
                                        </div>
                                    </div>
                                </div>
                                <!-- Fin Información de Contacto -->

                                <!-- Información de Pago -->
                                <div class="row d-none" id="informacion_pago">
                                    <div class="col-md-12 col-sm-12">
                                        <h3 class="bottom20 text-center mt-5">Información de Pago</h3>
                                    </div>

                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label><b class="color_rojo">*</b> RFC con homoclave:</label>
                                            <input class="form-control mb-4" type="text" id="rfc" disabled>
                                            <label><b class="color_rojo">*</b> Subir RFC (formato PDF máximo 5 MB):</label>
                                            <input type="file" name="rfc" id="file_rfc" accept=".pdf" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label><b class="color_rojo">*</b> CURP: <a href="https://www.gob.mx/curp/" target="_blank">https://www.gob.mx/curp/</a></label>
                                            <input class="form-control mb-4" type="text" id="curp" disabled>
                                            <label><b class="color_rojo">*</b> Subir CURP (formato PDF máximo 5 MB):</label>
                                            <input type="file" name="curp" id="file_curp" accept=".pdf" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;" disabled>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label class=""><b class="color_rojo">*</b> INE:
                                                <a class="icon" data-bs-toggle="modal" data-bs-target="#exampleModal" style="padding: 0px; margin-top: 0px; background-color: #004179; color:white; border-radius: 4px;">
                                                    <i class="fas fa-question" style="cursor: pointer; font-size:12px; margin:3px;"></i>
                                                </a>
                                            </label>
                                            <input class="form-control mb-4" type="text" id="ine" disabled>
                                            <label><b class="color_rojo">*</b> Subir INE (formato PDF máximo 5 MB):</label>
                                            <input type="file" name="ine" id="file_ine" accept=".pdf" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;" disabled>
                                        </div>
                                    </div>


                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label><b class="color_rojo">*</b> Proveedor UNAM:</label>
                                            <input class="form-control mb-4" type="text" id="prov_unam" disabled>
                                            <label><b class="color_rojo">*</b> Subir Archivo Proveedor UNAM (formato PDF máximo 5 MB):</label>
                                            <input type="file" name="prov_unam" id="file_prov_unam" accept=".pdf" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label><b class="color_rojo">*</b> Tipo de Contratación:</label>
                                            <div class="form-group bottom20 form-check">
                                                <input type="radio" name="contratacion" id="radio_externo" value="Externo" disabled>
                                                <label class="form-check-label" for="radio_externo">Externo &nbsp;&nbsp;&nbsp;&nbsp;</label>
                                                <input type="radio" name="contratacion" id="radio_unam" value="UNAM" disabled>
                                                <label class="form-check-label" for="radio_unam">UNAM</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-9 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label>
                                                <b>*Externo:</b> Subir constancia de situación fiscal (no mayor a 3 meses, formato PDF máximo 5 MB).<br>
                                                <b>*UNAM:</b> Subir último talón de pago (formato PDF máximo 5 MB).<br>
                                            </label>
                                            <input type="file" name="archivo_contratacion" id="file_contratacion" accept=".pdf" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;" disabled>
                                        </div>
                                    </div>
                                </div>
                                <!-- Fin Información de Pago -->

                                <!-- Datos Académicos -->
                                <div class="row d-none" id="datos_academicos">
                                    <div class="col-md-12 col-sm-12">
                                        <h3 class="bottom20 text-center mt-5">Datos Académicos</h3>
                                    </div>
                                    <div class="col-md-12 col-sm-12">
                                        <h4 class="bottom20 text-center mtsub-5 bord-ligth-2 color-AM-2">Grado Académico y Carrera</h4>
                                    </div>

                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Grado Máximo de Estudios:</label>
                                            <select class="text_lista" id="grado_estudios" disabled>
                                                <option selected="" disabled="" value="">Elija una opción</option>
                                                <option value="Licenciatura">Licenciatura</option>
                                                <option value="Maestría">Maestría</option>
                                                <option value="Posgrado">Posgrado</option>
                                                <option value="Doctorado">Doctorado</option>
                                                <option value="Especialidad">Especialidad</option>
                                                
                                            </select> 
                                        </div>
                                    </div>
                                        
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label>Status:</label>
                                            <select class="text_lista" id="status_estudios" disabled>
                                                <option selected="" disabled="" value="">Elija primero un grado de estudios</option>
                                                <option value="Titulado">Titulado</option>
                                                <option value="En proceso">En proceso</option> 
                                            </select> 
                                        </div>
                                    </div> 

                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Escuela:</label>
                                            <input class="form-control" type="text" id="escuela" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Carrera:</label>
                                            <input class="form-control" type="text" id="carrera" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Título de último grado académico<br>(formato PDF máximo 5 MB):</label><br>
                                            <input type="file" name="file_titulo_profesional" id="titulo_profesional" accept=".pdf" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Cédula profesional<br>(formato PDF máximo 5 MB):</label><br>
                                            <input type="file" name="file_cedula_profesional" id="cedula_profesional" accept=".pdf" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> No. de cédula profesional:</label>
                                            <input class="form-control" type="text" id="num_cedula" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-12 col-sm-12">
                                        <h4 class="bottom20 text-center mtsub-5 bord-ligth-2 color-AM-2">Cursos Extracurriculares (de los ultimos 2 años relacionadas con las TICS)</h4>
                                    </div>

                                    <div class="row" id="seccion_cursos_extracurricular">
                                        <div class="row" id="seccion_cursos_extra_1" value="0">
                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20 d-flex justify-content-between align-items-center">
                                                    <h5 style="margin: 0;">Curso #1:</h5>
                                                    <button type="button" class="btn-borrar" id="btn_eliminar_curso_extra">
                                                        <i class="fas fa-trash"></i> <!-- Ícono de bote de basura -->
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label> <b class="color_rojo">*</b> Curso extracurricular:</label>
                                                    <input class="form-control" type="text" id="nom_curso_extra_1" placeholder="Nombre del curso" disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-1 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label> <b class="color_rojo">*</b> Año:</label>
                                                    
                                                    <input class="form-control" type="number" min="2023" max="2035" id="anio_curso_1" disabled>
                                                
                                                    <!--<select class="form-control input_anio_cursos" id="anio_curso_1" style="padding: 6px;">-->
                                                        <!-- Las opciones se agregarán dinámicamente mediante JavaScript -->
                                                    <!--</select>-->
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label> <b class="color_rojo">*</b> Tipo de curso:</label>
                                                    <select class="text_lista" id="tipo_curso_1" disabled>
                                                        <option value="" selected disabled> Elige una opción...</option>
                                                        <option value="Técnico">Técnico</option>
                                                        <option value="Formación docente">Formación docente</option>
                                                        <option value="Derechos humanos y equidad de género">Derechos humanos y equidad de género</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            <div class="col-md-5 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label> <b class="color_rojo">*</b> Documento obtenido (formato PDF máximo 5 MB):</label> 
                                                    <input type="file" name="doc_curso_1" id="file_curso_extra_1" accept=".pdf" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20" title="Agregar Otro Curso Extracurricular">
                                            <button type="button" class="btn-mas" id="btn_agregar_curso_extr">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>

                                    
                                    <div class="col-md-12 col-sm-12">
                                        <h4 class="bottom20 text-center mtsub-5 bord-ligth-2 color-AM-2">Certificaciones Obtenidas (vigentes obtenidas en los últimos 2 años)</h4>
                                    </div>

                                    <div class="row" id="seccion_certificaciones_obtenidas">
                                        <div class="row" id="seccion_certificacion_1" value="0">
                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20 d-flex justify-content-between align-items-center">
                                                    <h5 style="margin: 0;">Certificación #1:</h5>
                                                    <button type="button" class="btn-borrar" id="btn_eliminar_certificacion">
                                                        <i class="fas fa-trash"></i> <!-- Ícono de bote de basura -->
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>  <b class="color_rojo">*</b> Nombre de la certificación:</label>
                                                    <input class="form-control" type="text" id="nom_certificado_1" placeholder="Nombre del curso" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>  <b class="color_rojo">*</b> Año del certificado:</label>
                                                    <input class="form-control" type="number" min="1950" max="2080" id="anio_certificado_1" disabled>
                                                </div>
                                            </div> 
                                            <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>  <b class="color_rojo">*</b> Documento obtenido (formato PDF máximo 5 MB):</label>
                                                    <input type="file" name="doc_certificado_1" id="file_certificacion_1" accept=".pdf" class="w-100" style="color:#2e4de4; margin-bottom: 1rem;" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20" title="Agregar Otra Certificación">
                                            <button type="button" class="btn-mas" id="btn_agregar_certificacion">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>


                                    <div class="col-md-12 col-sm-12">
                                        <h4 class="bottom20 text-center mtsub-5 bord-ligth-2 color-AM-2">Lista de temas que puede impartir</h4>
                                    </div>
                                    <div class="row" id="seccion_cursos_diplomados">
                                        <div class="row" id="secc_tema_1" value="0">
                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20 d-flex justify-content-between align-items-center">
                                                    <h5 style="margin: 0;">Tema #1:</h5>
                                                    <button type="button" class="btn-borrar" id="btn_eliminar" value="0">
                                                        <i class="fas fa-trash"></i> <!-- Ícono de bote de basura -->
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Área Temática:</label>
                                                    <select class="text_lista input_area_tematica" id="area_tematica_1" disabled>
                                                        <option selected="" disabled="" value="">Elija una opción</option>

                                                    </select> 
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Área Temática:</label>
                                                    <select class="text_lista input_curso_diplomado" id="curso_diplomado_1" disabled>
                                                        <option selected="" disabled="" value="">Elija una opción</option>

                                                    </select> 
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Versión</label>
                                                    <input class="form-control" type="text" id="version_1" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Nivel</label>
                                                    <select class="text_lista" id="nivel_1" disabled>
                                                        <option selected="" disabled="" value="">Elija una opción</option>

                                                    </select> 
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group" style="margin-bottom: 5px;">
                                                    <label>Sistema Operativo:</label>
                                                </div>
                                                <div class="form-group bottom20 form-check form-check-inline">
                                                    <input type="checkbox" name="so1[]" id="check_windows_1" value="Windows" disabled>
                                                    <label class="form-check-label">Windows &nbsp;&nbsp;&nbsp;</label>
                                                    <input type="checkbox" name="so1[]" id="check_linux_1" value="Linux" disabled>
                                                    <label class="form-check-label">Linux &nbsp;&nbsp;&nbsp;</label>
                                                    <input  type="checkbox" name="so1[]" id="check_mac_1" value="Mac" disabled>
                                                    <label class="form-check-label">Mac &nbsp;&nbsp;&nbsp;</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20" title="Agregar Otro Tema a Impartir">
                                            <button type="button" class="btn-mas" id="btn_agregar_curso">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>



                                    <div class="col-md-12 col-sm-12">
                                        <h4 class="bottom20 text-center mtsub-5 bord-ligth-2 color-AM-2">Experiencia Profesional Previa (últimos 3 años)</h4>
                                    </div>
                                    <div class="row" id="seccion_experiencia_profesional">
                                        <div class="row" id="seccion_exp_prof_1" value="0">
                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20 d-flex justify-content-between align-items-center">
                                                    <h5 style="margin: 0;">Experiencia Profesional #1:</h5>
                                                    <button type="button" class="btn-borrar" id="btn_eliminar_exp_prof">
                                                        <i class="fas fa-trash"></i> 
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label> <b class="color_rojo">*</b> Nombre de la Institución</label>
                                                    <input class="form-control" type="text" id="institucion_1" disabled>
                                                </div>
                                            </div> 
                                            <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label> <b class="color_rojo">*</b> Periodo</label>
                                                    <input class="form-control" type="text" id="periodo_1" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label> <b class="color_rojo">*</b> Cargo</label>
                                                    <input class="form-control" type="text" id="cargo_1" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label> <b class="color_rojo">*</b> Actividades principales:</label>
                                                    <textarea class="form-control" type="text" id="recursos_tecnicos_1" disabled></textarea>
                                                </div> 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20" title="Agregar Otra Experiencia Profesional">
                                            <button type="button" class="btn-mas" id="btn_agregar_exp_prof">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>


                                    <div class="col-md-12 col-sm-12">
                                        <h4 class="bottom20 text-center mtsub-5 bord-ligth-2 color-AM-2">Ocupación Actual</h4>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Ocupación Actual:</label>
                                            <textarea class="form-control" type="text" id="ocupacion_actual" disabled></textarea>
                                        </div>
                                    </div>

                                </div>
                                <!-- Fin Datos Académicos -->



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
        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Información datos INE</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Aquí poner imagen INE parte trasera indicando los números que debe registrar
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <!--<button type="button" class="btn btn-primary">Save changes</button>-->
                </div>
                </div>
            </div>
        </div>
        <!-- END Modal -->
 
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
        <!--<script type="text/javascript" src="../js/modulos/tipo_temario.js"></script>-->


    </body>
</html>