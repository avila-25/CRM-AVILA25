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
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();                                             
}  

?>

<!doctype html>
<html class="no-js" lang="es">
    <head>
        <title>Editar grupo Diplomado</title>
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
                        <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">Editar grupo Diplomado</span>
                            <span class="divider-center"></span>
                        </h2>
                        <div class="col-md-8 offset-md-2 heading_space">
                            <p></p>
                        </div> 
                        <a href="menu_arranque.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
                    </div>
                       
                    <div class="col-lg-12 col-md-12 col-sm-12 pr-lg-0 whitebox animate__animated animate__fadeInUp">
                        <div class="widget logincontainer">
                            <!--<h3 class="darkcolor bottom35 text-center ">Registro de eventos</h3>-->
                            <form class="login-form getin_form">
                                <!--
                                <div class="row">
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group">
                                            <label> <b class="color_rojo">*</b> Selecciona un diplomado:</label>
                                            <select class="text_lista" id="diplomados_base">
                                      
                                            </select>  
                                        </div>
                                    </div>
                                </div>
                                -->
                                
                                <div class="row" id="datos_form"> 
                                    <div class="col-md-12 col-sm-12">
                                        <h3 class="bottom20 text-center mt-3">Datos grupo Diplomado</h3>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Nombre:</label>
                                            <input class="form-control" type="text" id="nombre" disabled>
                                        </div>
                                    </div> 
                                     
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Clave diplomado:</label>
                                            <input class="form-control" type="number" id="clave" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Cuota:</label>
                                            <select class="text_lista" id="cuota" style="background-color: #eaecef;" disabled>
                              
                                            </select> 
                                        </div> 
                                    </div> 

                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group">
                                            <label> <b class="color_rojo">*</b> Temario:</label>
                                            <select class="text_lista" id="temario" style="background-color: #eaecef;" disabled>
                                      
                                            </select>  
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Clave arranque:</label>
                                            <input class="form-control" type="text" id="clave_arranque" placeholder="Clave + 01 (clave curso admin + su consecutivo en BD)" disabled>
                                        </div>
                                    </div> 

                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20"> 
                                            <label> <b class="color_rojo">*</b> Folio:</label>
                                            <input class="form-control" type="text" id="folio" disabled>
                                        </div>
                                    </div> 
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Modalidad:</label>
                                            <input class="form-control" type="text" id="modalidad" disabled>
                                        </div>
                                    </div> 

                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Horas:</label>
                                            <input class="form-control" type="number" id="horas" disabled>
                                        </div>
                                    </div> 
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Programa:</label>
                                            <input class="form-control" type="text" id="programa" disabled>
                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                            <div class="form-group bottom20">
                                                <label> <b class="color_rojo">*</b> Cuota particular:</label>
                                                <input class="form-control" type="number" id="cuota_particular" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                            <div class="form-group bottom20">
                                                <label> <b class="color_rojo">*</b> Honorarios Exp. Esp. + IVA:</label>
                                                <input class="form-control" type="text" id="honorario_experto" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                            <div class="form-group bottom20">
                                                <label> <b class="color_rojo">*</b> Cuota por hora:</label>
                                                <input class="form-control" type="text" id="cuota_hora" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                            <div class="form-group bottom20">
                                                <label> <b class="color_rojo">*</b> Cuota por grupo:</label>
                                                <input class="form-control" type="text" id="cuota_grupo" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Cupo máximo:</label>
                                            <input class="form-control" type="number" id="cupo">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Fecha inicio diplomado:</label>
                                            <input class="form-control" type="date" id="fecha_inicio">
                                        </div>
                                    </div>  
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Fecha fin diplomado:</label>
                                            <input class="form-control" type="date" id="fecha_fin">
                                        </div>
                                    </div> 

                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Hora inicio:</label>
                                            <input class="form-control" type="time" value="" id="hora_inicio" >
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Hora fin:</label>
                                            <input class="form-control" type="time" value="" id="hora_fin" >
                                        </div>
                                    </div>  
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Días a impartir:</label>
                                            <input class="form-control" type="text" id="dias_impartir">
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-12" id="institucionDiv" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label>Institución:</label>
                                            <select class="text_lista" id="institucionSelect">
                                                <option selected="" value="0"> Elige una opción</option>
                                                <option value="1">Institución 1</option>
                                                <option value="2">Institución 2</option>
                                                <option value="3">Institución 3</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group bottom20 mb-5">
                                        <label> Observaciones diplomado:</label>
                                        <textarea class="form-control" type="text" id="observaciones"></textarea>
                                    </div>
                                    <!--
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label>Número de coordinadores academicos:</label>
                                            <select class="text_lista" id="num_expertos">
                                                <option selected="" disabled="" value=""> Elige una opción</option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5">5</option>
                                            </select> 
                                        </div>
                                    </div>
                                    -->

                                    <div class="row" id="secc_exp_especialista">
                                        <div class="row">
                                            <div class="col-md-12 col-sm-12">
                                                <h5 class="bottom20 mt-3" style="color:#7651ce;">Coordinadores Académicos</h5>
                                                <select name="select_coordinador_academico" id="select_coordinador_academico" class="text_lista">
                                                    <option id="select_coord_1" value="1" selected="selected">1</option>
                                                    <option id="select_coord_2" value="2">2</option>
                                                    <option id="select_coord_3" value="3">3</option>
                                                    <option id="select_coord_4" value="4">4</option>
                                                    <option id="select_coord_5" value="5">5</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row" id="section_cordinador_1"> 
                                            <div class="col-md-12 col-sm-12">
                                                <h5 class="bottom20 mt-3" style="color:#7651ce;">Coordinador Académico 1</h5>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Coordinador académico:</label>
                                                    <select class="text_lista" id="nombre_coord_1">
                                            
                                                    </select>  
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Horas:</label>
                                                    <input class="form-control" type="number" id="horas_coord_1">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Tipo coordinador académico:</label>
                                                    <select class="text_lista" id="tipo_coord_1">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="">Ninguno</option>
                                                        <option value="Titular">Titular</option>
                                                        <option value="Ayudante">Ayudante</option>
                                                    </select> 
                                                </div>
                                            </div>
                            
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Se le asigna pago:</label>
                                                    <select class="text_lista" id="pago_coord_1">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="">Ninguno</option>
                                                        <option value="Sí">Sí</option>
                                                        <option value="No">No</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha inicio coordinador 1:</label>
                                                    <input class="form-control" type="date" id="fecha_ini_coord_1">
                                                </div>
                                            </div> 
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha fin coordinador 1:</label>
                                                    <input class="form-control" type="date" id="fecha_fin_coord_1">
                                                </div>
                                            </div> 

                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Hora inicio coordinador 1:</label>
                                                    <input class="form-control" type="time" value="" id="hora_ini_coord_1" >
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;"> 
                                                <div class="form-group bottom20">
                                                    <label>Hora fin coordinador 1:</label>
                                                    <input class="form-control" type="time" value="" id="hora_fin_coord_1" >
                                                </div>
                                            </div>  
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Días a impartir:</label>
                                                    <input class="form-control" type="text" id="dias_coord_1">
                                                </div>
                                            </div>

                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20 mb-5">
                                                    <label> Observaciones coordinador 1:</label>
                                                    <textarea class="form-control" type="text" id="observaciones_coord_1"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row" id="section_cordinador_2"> 
                                            <div class="col-md-12 col-sm-12">
                                                <h5 class="bottom20 mt-3" style="color:#7651ce;">Coordinador Académico 2</h5>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Coordinador académico:</label>
                                                    <select class="text_lista" id="nombre_coord_2">
                                            
                                                    </select>  
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Horas:</label>
                                                    <input class="form-control" type="number" id="horas_coord_2">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Tipo coordinador académico:</label>
                                                    <select class="text_lista" id="tipo_coord_2">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="">Ninguno</option>
                                                        <option value="Titular">Titular</option>
                                                        <option value="Ayudante">Ayudante</option>
                                                    </select> 
                                                </div>
                                            </div>
                            
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Se le asigna pago:</label>
                                                    <select class="text_lista" id="pago_coord_2">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="">Ninguno</option>
                                                        <option value="Sí">Sí</option>
                                                        <option value="No">No</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha inicio coordinador 2:</label>
                                                    <input class="form-control" type="date" id="fecha_ini_coord_2">
                                                </div>
                                            </div> 
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha fin coordinador 2:</label>
                                                    <input class="form-control" type="date" id="fecha_fin_coord_2">
                                                </div>
                                            </div> 

                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Hora inicio coordinador 2:</label>
                                                    <input class="form-control" type="time" value="" id="hora_ini_coord_2" >
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;"> 
                                                <div class="form-group bottom20">
                                                    <label>Hora fin coordinador 2:</label>
                                                    <input class="form-control" type="time" value="" id="hora_fin_coord_2" >
                                                </div>
                                            </div>  
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Días a impartir:</label>
                                                    <input class="form-control" type="text" id="dias_coord_2">
                                                </div>
                                            </div>

                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20 mb-5">
                                                    <label> Observaciones coordinador 2:</label>
                                                    <textarea class="form-control" type="text" id="observaciones_coord_2"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row" id="section_cordinador_3"> 
                                            <div class="col-md-12 col-sm-12">
                                                <h5 class="bottom20 mt-3" style="color:#7651ce;">Coordinador Académico 3</h5>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Coordinador académico:</label>
                                                    <select class="text_lista" id="nombre_coord_3">
                                            
                                                    </select>  
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Horas:</label>
                                                    <input class="form-control" type="number" id="horas_coord_3">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Tipo coordinador académico:</label>
                                                    <select class="text_lista" id="tipo_coord_3">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="">Ninguno</option>
                                                        <option value="Titular">Titular</option>
                                                        <option value="Ayudante">Ayudante</option>
                                                    </select> 
                                                </div>
                                            </div>
                            
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Se le asigna pago:</label>
                                                    <select class="text_lista" id="pago_coord_3">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="">Ninguno</option>
                                                        <option value="Sí">Sí</option>
                                                        <option value="No">No</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha inicio coordinador 3:</label>
                                                    <input class="form-control" type="date" id="fecha_ini_coord_3">
                                                </div>
                                            </div> 
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha fin coordinador 3:</label>
                                                    <input class="form-control" type="date" id="fecha_fin_coord_3">
                                                </div>
                                            </div> 

                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Hora inicio coordinador 3:</label>
                                                    <input class="form-control" type="time" value="" id="hora_ini_coord_3" >
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;"> 
                                                <div class="form-group bottom20">
                                                    <label>Hora fin coordinador 3:</label>
                                                    <input class="form-control" type="time" value="" id="hora_fin_coord_3" >
                                                </div>
                                            </div>  
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Días a impartir:</label>
                                                    <input class="form-control" type="text" id="dias_coord_3">
                                                </div>
                                            </div>

                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20 mb-5">
                                                    <label> Observaciones coordinador 3:</label>
                                                    <textarea class="form-control" type="text" id="observaciones_coord_3"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row" id="section_cordinador_4"> 
                                            <div class="col-md-12 col-sm-12">
                                                <h5 class="bottom20 mt-3" style="color:#7651ce;">Coordinador Académico 4</h5>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Coordinador académico:</label>
                                                    <select class="text_lista" id="nombre_coord_4">
                                            
                                                    </select>  
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Horas:</label>
                                                    <input class="form-control" type="number" id="horas_coord_4">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Tipo coordinador académico:</label>
                                                    <select class="text_lista" id="tipo_coord_4">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="">Ninguno</option>
                                                        <option value="Titular">Titular</option>
                                                        <option value="Ayudante">Ayudante</option>
                                                    </select> 
                                                </div>
                                            </div>
                            
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Se le asigna pago:</label>
                                                    <select class="text_lista" id="pago_coord_4">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="">Ninguno</option>
                                                        <option value="Sí">Sí</option>
                                                        <option value="No">No</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha inicio coordinador 4:</label>
                                                    <input class="form-control" type="date" id="fecha_ini_coord_4">
                                                </div>
                                            </div> 
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha fin coordinador 4:</label>
                                                    <input class="form-control" type="date" id="fecha_fin_coord_4">
                                                </div>
                                            </div> 

                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Hora inicio coordinador 4:</label>
                                                    <input class="form-control" type="time" value="" id="hora_ini_coord_4" >
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;"> 
                                                <div class="form-group bottom20">
                                                    <label>Hora fin coordinador 4:</label>
                                                    <input class="form-control" type="time" value="" id="hora_fin_coord_4" >
                                                </div>
                                            </div>  
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Días a impartir:</label>
                                                    <input class="form-control" type="text" id="dias_coord_4">
                                                </div>
                                            </div>

                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20 mb-5">
                                                    <label> Observaciones coordinador 4:</label>
                                                    <textarea class="form-control" type="text" id="observaciones_coord_4"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row" id="section_cordinador_5"> 
                                            <div class="col-md-12 col-sm-12">
                                                <h5 class="bottom20 mt-3" style="color:#7651ce;">Coordinador Académico 5</h5>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Coordinador académico:</label>
                                                    <select class="text_lista" id="nombre_coord_5">
                                            
                                                    </select>  
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Horas:</label>
                                                    <input class="form-control" type="number" id="horas_coord_5">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Tipo coordinador académico:</label>
                                                    <select class="text_lista" id="tipo_coord_5">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="">Ninguno</option>
                                                        <option value="Titular">Titular</option>
                                                        <option value="Ayudante">Ayudante</option>
                                                    </select> 
                                                </div>
                                            </div>
                            
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Se le asigna pago:</label>
                                                    <select class="text_lista" id="pago_coord_5">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="">Ninguno</option>
                                                        <option value="Sí">Sí</option>
                                                        <option value="No">No</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha inicio coordinador 5:</label>
                                                    <input class="form-control" type="date" id="fecha_ini_coord_5">
                                                </div>
                                            </div> 
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha fin coordinador 5:</label>
                                                    <input class="form-control" type="date" id="fecha_fin_coord_5">
                                                </div>
                                            </div> 

                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Hora inicio coordinador 5:</label>
                                                    <input class="form-control" type="time" value="" id="hora_ini_coord_5" >
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;"> 
                                                <div class="form-group bottom20">
                                                    <label>Hora fin coordinador 5:</label>
                                                    <input class="form-control" type="time" value="" id="hora_fin_coord_5" >
                                                </div>
                                            </div>  
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Días a impartir:</label>
                                                    <input class="form-control" type="text" id="dias_coord_5">
                                                </div>
                                            </div>

                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20 mb-5">
                                                    <label> Observaciones coordinador 5:</label>
                                                    <textarea class="form-control" type="text" id="observaciones_coord_5"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    
<style>
/* Oculta los H4 internos para evitar títulos duplicados dentro del acordeón */
#modulos .accordion-body h4 { display: none !important; }
</style><div class="row" id="modulos"><div class="accordion" id="modulosAccordion"><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_1"><button aria-controls="collapse_secc_tema_1" aria-expanded="true" class="accordion-button" data-bs-target="#collapse_secc_tema_1" data-bs-toggle="collapse" type="button">Módulo #1</button></h2><div aria-labelledby="heading_secc_tema_1" class="accordion-collapse collapse show" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_1"><div class="accordion-body"><div class="row" id="secc_tema_1">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #1</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_1" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_1" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_1" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_1" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 1:</label>
<textarea class="form-control" id="observaciones_mod_1" type="text"></textarea>
</div>
<!--
                                            <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Número de expertos especialistas:</label>
                                                    <select class="text_lista" id="num_expertos_1">
                                                        <option selected="" disabled="" value="">Elige una opción</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            -->
<div class="row" id="secc_exp_especialista_1">
<div class="row" id="exp_mod_1_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_1_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_1_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_1_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_1_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_1_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_1_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_1_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_1_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_1_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_1_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_1_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_1_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_1_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_1_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_1_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_1_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_1_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_1_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_1_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_1_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_1_2"></textarea>
</div>
</div>
</div>
</div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_2"><button aria-controls="collapse_secc_tema_2" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_2" data-bs-toggle="collapse" type="button">Módulo #2</button></h2><div aria-labelledby="heading_secc_tema_2" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_2"><div class="accordion-body"><div class="row" id="secc_tema_2">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #2</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_2" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_2" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_2" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_2" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 2:</label>
<textarea class="form-control" id="observaciones_mod_2" type="text"></textarea>
</div>
<!--
                                                <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                    <div class="form-group bottom20">
                                                        <label>Número de expertos especialistas:</label>
                                                        <select class="text_lista" id="num_expertos_2">
                                                            <option selected="" disabled="" value="">Elige una opción</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                        </select> 
                                                    </div>
                                                </div>
                                                -->
<div class="row" id="secc_exp_especialista_2">
<div class="row" id="exp_mod_2_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_2_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_2_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_2_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_2_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_2_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_2_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_2_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_2_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_2_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_2_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_2_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_2_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_2_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_2_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_2_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_2_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_2_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_2_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_2_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_2_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_2_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_3"><button aria-controls="collapse_secc_tema_3" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_3" data-bs-toggle="collapse" type="button">Módulo #3</button></h2><div aria-labelledby="heading_secc_tema_3" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_3"><div class="accordion-body"><div class="row" id="secc_tema_3">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #3</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_3" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_3" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_3" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_3" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_3" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_3" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 3:</label>
<textarea class="form-control" id="observaciones_mod_3" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_3">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_3">
<div class="row" id="exp_mod_3_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_3_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_3_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_3_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_3_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_3_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_3_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_3_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_3_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_3_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_3_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_3_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_3_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_3_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_3_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_3_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_3_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_3_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_3_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_3_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_3_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_3_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_4"><button aria-controls="collapse_secc_tema_4" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_4" data-bs-toggle="collapse" type="button">Módulo #4</button></h2><div aria-labelledby="heading_secc_tema_4" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_4"><div class="accordion-body"><div class="row" id="secc_tema_4">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #4</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_4" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_4" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_4" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_4" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_4" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_4" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 4:</label>
<textarea class="form-control" id="observaciones_mod_4" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_4">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_4">
<div class="row" id="exp_mod_4_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_4_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_4_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_4_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_4_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_4_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_4_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_4_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_4_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_4_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_4_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_4_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_4_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_4_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_4_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_4_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_4_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_4_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_4_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_4_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_4_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_4_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_5"><button aria-controls="collapse_secc_tema_5" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_5" data-bs-toggle="collapse" type="button">Módulo #5</button></h2><div aria-labelledby="heading_secc_tema_5" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_5"><div class="accordion-body"><div class="row" id="secc_tema_5">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #5</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_5" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_5" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_5" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_5" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_5" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_5" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 5:</label>
<textarea class="form-control" id="observaciones_mod_5" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_5">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_5">
<div class="row" id="exp_mod_5_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_5_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_5_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_5_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_5_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_5_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_5_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_5_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_5_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_5_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_5_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_5_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_5_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_5_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_5_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_5_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_5_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_5_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_5_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_5_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_5_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_5_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_6"><button aria-controls="collapse_secc_tema_6" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_6" data-bs-toggle="collapse" type="button">Módulo #6</button></h2><div aria-labelledby="heading_secc_tema_6" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_6"><div class="accordion-body"><div class="row" id="secc_tema_6">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #6</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_6" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_6" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_6" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_6" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_6" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_6" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 6:</label>
<textarea class="form-control" id="observaciones_mod_6" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_6">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_6">
<div class="row" id="exp_mod_6_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_6_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_6_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_6_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_6_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_6_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_6_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_6_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_6_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_6_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_6_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_6_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_6_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_6_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_6_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_6_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_6_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_6_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_6_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_6_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_6_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_6_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_7"><button aria-controls="collapse_secc_tema_7" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_7" data-bs-toggle="collapse" type="button">Módulo #7</button></h2><div aria-labelledby="heading_secc_tema_7" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_7"><div class="accordion-body"><div class="row" id="secc_tema_7">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #7</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_7" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_7" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_7" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_7" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_7" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_7" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 7:</label>
<textarea class="form-control" id="observaciones_mod_7" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_7">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_7">
<div class="row" id="exp_mod_7_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_7_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_7_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_7_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_7_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_7_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_7_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_7_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_7_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_7_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_7_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_7_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_7_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_7_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_7_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_7_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_7_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_7_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_7_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_7_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_7_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_7_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_8"><button aria-controls="collapse_secc_tema_8" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_8" data-bs-toggle="collapse" type="button">Módulo #8</button></h2><div aria-labelledby="heading_secc_tema_8" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_8"><div class="accordion-body"><div class="row" id="secc_tema_8">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #8</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_8" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_8" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_8" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_8" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_8" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_8" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 8:</label>
<textarea class="form-control" id="observaciones_mod_8" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_8">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_8">
<div class="row" id="exp_mod_8_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_8_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_8_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_8_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_8_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_8_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_8_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_8_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_8_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_8_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_8_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_8_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_8_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_8_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_8_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_8_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_8_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_8_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_8_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_8_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_8_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_8_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_9"><button aria-controls="collapse_secc_tema_9" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_9" data-bs-toggle="collapse" type="button">Módulo #9</button></h2><div aria-labelledby="heading_secc_tema_9" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_9"><div class="accordion-body"><div class="row" id="secc_tema_9">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #9</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_9" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_9" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_9" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_9" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_9" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_9" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 9:</label>
<textarea class="form-control" id="observaciones_mod_9" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_9">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_9">
<div class="row" id="exp_mod_9_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_9_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_9_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_9_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_9_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_9_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_9_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_9_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_9_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_9_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_9_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_9_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_9_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_9_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_9_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_9_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_9_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_9_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_9_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_9_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_9_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_9_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_10"><button aria-controls="collapse_secc_tema_10" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_10" data-bs-toggle="collapse" type="button">Módulo #10</button></h2><div aria-labelledby="heading_secc_tema_10" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_10"><div class="accordion-body"><div class="row" id="secc_tema_10">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #10</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_10" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_10" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_10" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_10" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_10" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_10" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 10:</label>
<textarea class="form-control" id="observaciones_mod_10" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_10">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_10">
<div class="row" id="exp_mod_10_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_10_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_10_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_10_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_10_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_10_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_10_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_10_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_10_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_10_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_10_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_10_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_10_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_10_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_10_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_10_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_10_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_10_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_10_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_10_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_10_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_10_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_11"><button aria-controls="collapse_secc_tema_11" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_11" data-bs-toggle="collapse" type="button">Módulo #11</button></h2><div aria-labelledby="heading_secc_tema_11" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_11"><div class="accordion-body"><div class="row" id="secc_tema_11">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #11</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_11" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_11" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_11" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_11" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_11" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_11" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 11:</label>
<textarea class="form-control" id="observaciones_mod_11" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_11">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_11">
<div class="row" id="exp_mod_11_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_11_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_11_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_11_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_11_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_11_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_11_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_11_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_11_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_11_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_11_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_11_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_11_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_11_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_11_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_11_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_11_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_11_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_11_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_11_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_11_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_11_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_12"><button aria-controls="collapse_secc_tema_12" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_12" data-bs-toggle="collapse" type="button">Módulo #12</button></h2><div aria-labelledby="heading_secc_tema_12" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_12"><div class="accordion-body"><div class="row" id="secc_tema_12">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #12</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_12" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_12" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_12" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_12" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_12" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_12" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 12:</label>
<textarea class="form-control" id="observaciones_mod_12" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_12">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_12">
<div class="row" id="exp_mod_12_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_12_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_12_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_12_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_12_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_12_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_12_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_12_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_12_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_12_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_12_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_12_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_12_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_12_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_12_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_12_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_12_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_12_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_12_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_12_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_12_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_12_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_13"><button aria-controls="collapse_secc_tema_13" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_13" data-bs-toggle="collapse" type="button">Módulo #13</button></h2><div aria-labelledby="heading_secc_tema_13" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_13"><div class="accordion-body"><div class="row" id="secc_tema_13">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #13</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_13" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_13" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_13" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_13" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_13" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_13" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 13:</label>
<textarea class="form-control" id="observaciones_mod_13" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_13">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_13">
<div class="row" id="exp_mod_13_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_13_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_13_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_13_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_13_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_13_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_13_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_13_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_13_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_13_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_13_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_13_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_13_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_13_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_13_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_13_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_13_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_13_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_13_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_13_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_13_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_13_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_14"><button aria-controls="collapse_secc_tema_14" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_14" data-bs-toggle="collapse" type="button">Módulo #14</button></h2><div aria-labelledby="heading_secc_tema_14" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_14"><div class="accordion-body"><div class="row" id="secc_tema_14">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #14</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_14" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_14" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_14" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_14" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_14" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_14" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 14:</label>
<textarea class="form-control" id="observaciones_mod_14" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_14">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_14">
<div class="row" id="exp_mod_14_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_14_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_14_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_14_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_14_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_14_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_14_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_14_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_14_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_14_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_14_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_14_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_14_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_14_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_14_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_14_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_14_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_14_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_14_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_14_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_14_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_14_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_15"><button aria-controls="collapse_secc_tema_15" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_15" data-bs-toggle="collapse" type="button">Módulo #15</button></h2><div aria-labelledby="heading_secc_tema_15" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_15"><div class="accordion-body"><div class="row" id="secc_tema_15">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #15</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_15" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_15" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_15" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_15" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_15" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_15" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 15:</label>
<textarea class="form-control" id="observaciones_mod_15" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_15">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_15">
<div class="row" id="exp_mod_15_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_15_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_15_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_15_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_15_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_15_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_15_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_15_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_15_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_15_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_15_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_15_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_15_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_15_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_15_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_15_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_15_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_15_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_15_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_15_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_15_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_15_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_16"><button aria-controls="collapse_secc_tema_16" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_16" data-bs-toggle="collapse" type="button">Módulo #16</button></h2><div aria-labelledby="heading_secc_tema_16" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_16"><div class="accordion-body"><div class="row" id="secc_tema_16">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #16</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_16" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_16" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_16" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_16" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_16" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_16" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 16:</label>
<textarea class="form-control" id="observaciones_mod_16" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_16">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_16">
<div class="row" id="exp_mod_16_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_16_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_16_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_16_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_16_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_16_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_16_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_16_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_16_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_16_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_16_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_16_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_16_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_16_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_16_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_16_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_16_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_16_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_16_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_16_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_16_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_16_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_17"><button aria-controls="collapse_secc_tema_17" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_17" data-bs-toggle="collapse" type="button">Módulo #17</button></h2><div aria-labelledby="heading_secc_tema_17" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_17"><div class="accordion-body"><div class="row" id="secc_tema_17">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #17</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_17" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_17" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_17" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_17" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_17" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_17" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 17:</label>
<textarea class="form-control" id="observaciones_mod_17" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_17">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_17">
<div class="row" id="exp_mod_17_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_17_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_17_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_17_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_17_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_17_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_17_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_17_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_17_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_17_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_17_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_17_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_17_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_17_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_17_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_17_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_17_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_17_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_17_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_17_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_17_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_17_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_18"><button aria-controls="collapse_secc_tema_18" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_18" data-bs-toggle="collapse" type="button">Módulo #18</button></h2><div aria-labelledby="heading_secc_tema_18" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_18"><div class="accordion-body"><div class="row" id="secc_tema_18">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #18</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_18" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_18" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_18" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_18" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_18" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_18" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 18:</label>
<textarea class="form-control" id="observaciones_mod_18" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_18">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_18">
<div class="row" id="exp_mod_18_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_18_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_18_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_18_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_18_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_18_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_18_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_18_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_18_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_18_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_18_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_18_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_18_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_18_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_18_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_18_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_18_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_18_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_18_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_18_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_18_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_18_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_19"><button aria-controls="collapse_secc_tema_19" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_19" data-bs-toggle="collapse" type="button">Módulo #19</button></h2><div aria-labelledby="heading_secc_tema_19" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_19"><div class="accordion-body"><div class="row" id="secc_tema_19">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #19</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_19" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_19" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_19" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_19" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_19" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_19" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 19:</label>
<textarea class="form-control" id="observaciones_mod_19" type="text"></textarea>
</div>
<!--
                                                                    <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                        <div class="form-group bottom20">
                                                                            <label>Número de expertos especialistas:</label>
                                                                            <select class="text_lista" id="num_expertos_19">
                                                                                <option selected="" disabled="" value="">Elige una opción</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                            </select> 
                                                                        </div>
                                                                    </div>
                                                                    -->
<div class="row" id="secc_exp_especialista_19">
<div class="row" id="exp_mod_19_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_19_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_19_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_19_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_19_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_19_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_19_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_19_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_19_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_19_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_19_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_19_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_19_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_19_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_19_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_19_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_19_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_19_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_19_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_19_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_19_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_19_2"></textarea>
</div>
</div>
</div></div>
</div><hr style="border-top: 2px solid #004179; margin: 30px 0;"/>
</div></div></div><div class="accordion-item"><h2 class="accordion-header" id="heading_secc_tema_20"><button aria-controls="collapse_secc_tema_20" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapse_secc_tema_20" data-bs-toggle="collapse" type="button">Módulo #20</button></h2><div aria-labelledby="heading_secc_tema_20" class="accordion-collapse collapse" data-bs-parent="#modulosAccordion" id="collapse_secc_tema_20"><div class="accordion-body"><div class="row" id="secc_tema_20">
<div class="col-md-12 col-sm-12">
<div class="form-group bottom20 d-flex justify-content-center align-items-center">
<h4 style="padding-top: 2rem; color: #17a2d8;">Módulo #20</h4>
</div>
</div>
<div class="col-md-6 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Nombre:</label>
<input class="form-control" disabled="" id="nom_modulo_20" name="" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Duración:</label>
<input class="form-control" disabled="" id="duracion_modulo_20" type="text" value=""/>
</div>
</div>
<div class="col-md-3 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Folio:</label>
<input class="form-control" disabled="" id="folio_mod_20" type="text" value=""/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Cupo máximo:</label>
<input class="form-control" id="cupo_mod_20" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio:</label>
<input class="form-control" id="fecha_inicio_mod_20" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin:</label>
<input class="form-control" id="fecha_fin_mod_20" type="date"/>
</div>
</div>
<div class="form-group bottom20 mb-5">
<label>Observaciones módulo 20:</label>
<textarea class="form-control" id="observaciones_mod_20" type="text"></textarea>
</div>
<!--
                                                                <div class="col-md-3 col-sm-12" style="margin-top: -5px;">
                                                                    <div class="form-group bottom20">
                                                                        <label>Número de expertos especialistas:</label>
                                                                        <select class="text_lista" id="num_expertos_20">
                                                                            <option selected="" disabled="" value="">Elige una opción</option>
                                                                            <option value="1">1</option>
                                                                            <option value="2">2</option>
                                                                        </select> 
                                                                    </div>
                                                                </div>
                                                                -->
<div class="row" id="secc_exp_especialista_20">
<div class="row" id="exp_mod_20_1">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 1</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_20_1"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_20_1" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_20_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_20_1">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 1:</label>
<input class="form-control" id="fecha_ini_exp_20_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 1:</label>
<input class="form-control" id="fecha_fin_exp_20_1" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 1:</label>
<input class="form-control" id="hora_ini_exp_20_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 1:</label>
<input class="form-control" id="hora_fin_exp_20_1" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_20_1" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 1:</label>
<textarea class="form-control" id="observaciones_exp_20_1"></textarea>
</div>
</div>
</div>
<div class="row" id="exp_mod_20_2">
<div class="col-md-12 col-sm-12">
<h5 class="bottom20 mt-3" style="color: #2da84e;">Experto Especialista 2</h5>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Experto Especialista:</label>
<select class="text_lista" id="nombre_especialista_20_2"></select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Horas:</label>
<input class="form-control" id="horas_experto_20_2" type="number"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Tipo experto especialista:</label>
<select class="text_lista" id="tipo_experto_20_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Titular">Titular</option>
<option value="Ayudante">Ayudante</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group">
<label>Se le asigna pago:</label>
<select class="text_lista" id="pago_experto_20_2">
<option disabled="" selected="" value="">Elige una opción</option>
<option value="">Ninguno</option>
<option value="Sí">Sí</option>
<option value="No">No</option>
</select>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha inicio experto 2:</label>
<input class="form-control" id="fecha_ini_exp_20_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Fecha fin experto 2:</label>
<input class="form-control" id="fecha_fin_exp_20_2" type="date"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora inicio experto 2:</label>
<input class="form-control" id="hora_ini_exp_20_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Hora fin experto 2:</label>
<input class="form-control" id="hora_fin_exp_20_2" type="time"/>
</div>
</div>
<div class="col-md-4 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20">
<label>Días a impartir:</label>
<input class="form-control" id="dias_exp_20_2" type="text"/>
</div>
</div>
<div class="col-md-12 col-sm-12" style="margin-top: -5px;">
<div class="form-group bottom20 mb-5">
<label>Observaciones experto 2:</label>
<textarea class="form-control" id="observaciones_exp_20_2"></textarea>
</div>
</div>
</div></div>
</div></div></div></div></div></div>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var acc = document.getElementById('modulosAccordion');
  if (!acc || !window.bootstrap || !bootstrap.Collapse) return;
  acc.querySelectorAll('.accordion-button').forEach(function(btn){
    btn.addEventListener('click', function (e) {
      var targetSel = btn.getAttribute('data-bs-target');
      if (!targetSel) return;
      var target = document.querySelector(targetSel);
      if (!target) return;

      // Always take control of the toggle to ensure clicking the same header collapses it.
      e.preventDefault();
      e.stopPropagation();

      var instance = bootstrap.Collapse.getInstance ? bootstrap.Collapse.getInstance(target) : null;
      if (!instance) {
        try {
          instance = new bootstrap.Collapse(target, { toggle: false, parent: '#modulosAccordion' });
        } catch (err) {
          // If something goes wrong, just bail gracefully.
          return;
        }
      }

      if (target.classList.contains('show')) {
        instance.hide();
      } else {
        instance.show();
      }
    });
  });
});
</script>

        
                                <div class="row justify-content-center">
                                    <div class="col-md-4 col-sm-4 text-center mt-4">
                                        <button type="button" class="btn btn-success mw-50" id="btn_actualizar">Actualizar</button>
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
        <script type="text/javascript" src="../js/arranque/editar_arranque_diplomado.js"></script>    

    </body>
</html>