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
        <title>Editar grupo Curso</title>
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
                        <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">Editar grupo Curso</span>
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
                                <div class="row">
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group d-none">
                                            <label> <b class="color_rojo">*</b> Selecciona un curso:</label>
                                            <select class="text_lista" id="cursos_base">
                                      
                                            </select>  
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row" id="datos_form"> 
                                    <div class="col-md-12 col-sm-12">
                                        <h3 class="bottom20 text-center mt-3">Datos grupo Curso</h3>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Nombre:</label>
                                            <input class="form-control" type="text" id="nombre" disabled>
                                        </div>
                                    </div> 
                                     
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Clave curso:</label>
                                            <input class="form-control" type="number" id="clave" disabled> 
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20"> 
                                            <label> <b class="color_rojo">*</b> Cuota:</label>
                                            <input class="form-control" id="cuota" disabled>
                                        </div> 
                                    </div>

                                    <div class="col-md-6 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group">
                                            <label> <b class="color_rojo">*</b> Temario:</label>
                                            <input class="form-control" id="temario" disabled>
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
                                            <label> <b class="color_rojo">*</b> Duración:</label>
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
                                            <input class="form-control" type="number" id="cupo"></input>
                                        </div>
                                    </div> 
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Fecha inicio curso:</label>
                                            <input class="form-control" type="date" id="fecha_inicio"></input>
                                        </div>
                                    </div>  
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;"> 
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Fecha fin curso:</label>
                                            <input class="form-control" type="date" id="fecha_fin"></input>
                                        </div>
                                    </div> 
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Hora inicio:</label>
                                            <input class="form-control" type="time" value="" id="hora_inicio" ></input>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Hora fin:</label>
                                            <input class="form-control" type="time" value="" id="hora_fin" ></input>
                                        </div>
                                    </div>  
                                    <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label> <b class="color_rojo">*</b> Días a impartir:</label>
                                            <input class="form-control" type="text" value="" id="dias_impartir"></input>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12" id="institucionDiv" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label>Institución:</label>
                                            <select class="text_lista" id="institucionSelect">
                                                <option value="1">Institución 1</option>
                                                <option value="2">Institución 2</option>
                                                <option value="3">Institución 3</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                        <div class="form-group bottom20 mb-5">
                                            <label> Observaciones curso:</label>
                                            <textarea class="form-control" type="text" id="observaciones"></textarea>
                                        </div>
                                    </div>
                                    



                                    <div class="col-md-4 col-sm-12 d-none" style="margin-top: -5px;">
                                        <div class="form-group bottom20">
                                            <label>Número de expertos especialistas:</label>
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

                                    <div class="row" id="secc_exp_especialista">
                                        <div class="row">
                                            <div class="col-md-12 col-sm-12">
                                                <h5 class="bottom20 mt-3" style="color:#7651ce;">Expertos Especialistas</h5>
                                                <select name="select_experto_especialista" id="select_experto_especialista" class="text_lista">
                                                    <option id="select_exp_1" value="1" selected="selected">1</option>
                                                    <option id="select_exp_2" value="2">2</option>
                                                    <option id="select_exp_3" value="3">3</option>
                                                    <option id="select_exp_4" value="4">4</option>
                                                    <option id="select_exp_5" value="5">5</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row" id="section_experto_1"> 
                                            <div class="col-md-12 col-sm-12">
                                                <h5 class="bottom20 mt-3">Experto Especialista 1</h5>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Experto Especialista:</label>
                                                    <select class="text_lista" id="exp_especialista_1">
                                            
                                                    </select>  
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Horas:</label>
                                                    <input class="form-control" type="number" id="horas_1">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Tipo experto especialista:</label>
                                                    <select class="text_lista" id="tipo_experto_1">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="Titular">Titular</option>
                                                        <option value="Ayudante">Ayudante</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Se le asigna pago:</label>
                                                    <select class="text_lista" id="pago_exp_1">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="Sí">Sí</option>
                                                        <option value="No">No</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha inicio experto 1:</label>
                                                    <input class="form-control" type="date" id="fecha_inicio_exp_1">
                                                </div>
                                            </div> 
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha fin experto 1:</label>
                                                    <input class="form-control" type="date" id="fecha_fin_exp_1">
                                                </div>
                                            </div> 

                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Hora inicio experto 1:</label>
                                                    <input class="form-control" type="time" value="" id="hora_inicio_exp_1" >
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Hora fin experto 1:</label>
                                                    <input class="form-control" type="time" value="" id="hora_fin_exp_1" >
                                                </div>
                                            </div>  
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Días a impartir:</label>
                                                    <input class="form-control" type="text" id="dias_impartir_exp_1"></input>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20 mb-5">
                                                    <label>Observaciones experto 1:</label>
                                                    <textarea class="form-control" type="text" id="observaciones_exp_1"></textarea>
                                                </div>
                                            </div>
                                            
                                        </div>

                                        <div class="row" id="section_experto_2"> 
                                            <div class="col-md-12 col-sm-12">
                                                <h5 class="bottom20 mt-3">Experto Especialista 2</h5>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Experto Especialista:</label>
                                                    <select class="text_lista" id="exp_especialista_2">
                                            
                                                    </select>  
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Horas:</label>
                                                    <input class="form-control" type="number" id="horas_2">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Tipo experto especialista:</label>
                                                    <select class="text_lista" id="tipo_experto_2">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="Titular">Titular</option>
                                                        <option value="Ayudante">Ayudante</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Se le asigna pago:</label>
                                                    <select class="text_lista" id="pago_exp_2">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="Sí">Sí</option>
                                                        <option value="No">No</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha inicio experto 2:</label>
                                                    <input class="form-control" type="date" id="fecha_inicio_exp_2">
                                                </div>
                                            </div> 
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha fin experto 2:</label>
                                                    <input class="form-control" type="date" id="fecha_fin_exp_2">
                                                </div>
                                            </div> 

                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Hora inicio experto 2:</label>
                                                    <input class="form-control" type="time" value="" id="hora_inicio_exp_2" >
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Hora fin experto 2:</label>
                                                    <input class="form-control" type="time" value="" id="hora_fin_exp_2" >
                                                </div>
                                            </div>  
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Días a impartir:</label>
                                                    <input class="form-control" type="text" id="dias_impartir_exp_2"></input>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20 mb-5">
                                                    <label>Observaciones experto 2:</label>
                                                    <textarea class="form-control" type="text" id="observaciones_exp_2"></textarea>
                                                </div>
                                            </div>
                                            
                                        </div>

                                        <div class="row" id="section_experto_3"> 
                                            <div class="col-md-12 col-sm-12">
                                                <h5 class="bottom20 mt-3">Experto Especialista 3</h5>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Experto Especialista:</label>
                                                    <select class="text_lista" id="exp_especialista_3">
                                            
                                                    </select>  
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Horas:</label>
                                                    <input class="form-control" type="number" id="horas_3">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Tipo experto especialista:</label>
                                                    <select class="text_lista" id="tipo_experto_3">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="Titular">Titular</option>
                                                        <option value="Ayudante">Ayudante</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Se le asigna pago:</label>
                                                    <select class="text_lista" id="pago_exp_3">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="Sí">Sí</option>
                                                        <option value="No">No</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha inicio experto 3:</label>
                                                    <input class="form-control" type="date" id="fecha_inicio_exp_3">
                                                </div>
                                            </div> 
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha fin experto 3:</label>
                                                    <input class="form-control" type="date" id="fecha_fin_exp_3">
                                                </div>
                                            </div> 

                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Hora inicio experto 3:</label>
                                                    <input class="form-control" type="time" value="" id="hora_inicio_exp_3" >
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Hora fin experto 3:</label>
                                                    <input class="form-control" type="time" value="" id="hora_fin_exp_3" >
                                                </div>
                                            </div>  
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Días a impartir:</label>
                                                    <input class="form-control" type="text" id="dias_impartir_exp_3"></input>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20 mb-5">
                                                    <label>Observaciones experto 3:</label>
                                                    <textarea class="form-control" type="text" id="observaciones_exp_3"></textarea>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row" id="section_experto_4"> 
                                            <div class="col-md-12 col-sm-12">
                                                <h5 class="bottom20 mt-3">Experto Especialista 4</h5>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Experto Especialista:</label>
                                                    <select class="text_lista" id="exp_especialista_4">
                                            
                                                    </select>  
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Horas:</label>
                                                    <input class="form-control" type="number" id="horas_4">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Tipo experto especialista:</label>
                                                    <select class="text_lista" id="tipo_experto_4">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="Titular">Titular</option>
                                                        <option value="Ayudante">Ayudante</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Se le asigna pago:</label>
                                                    <select class="text_lista" id="pago_exp_4">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="Sí">Sí</option>
                                                        <option value="No">No</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha inicio experto 4:</label>
                                                    <input class="form-control" type="date" id="fecha_inicio_exp_4">
                                                </div>
                                            </div> 
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha fin experto 4:</label>
                                                    <input class="form-control" type="date" id="fecha_fin_exp_4">
                                                </div>
                                            </div> 

                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Hora inicio experto 4:</label>
                                                    <input class="form-control" type="time" value="" id="hora_inicio_exp_4" >
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Hora fin experto 4:</label>
                                                    <input class="form-control" type="time" value="" id="hora_fin_exp_4" >
                                                </div>
                                            </div>  
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Días a impartir:</label>
                                                    <input class="form-control" type="text" id="dias_impartir_exp_4"></input>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20 mb-5">
                                                    <label>Observaciones experto 4:</label>
                                                    <textarea class="form-control" type="text" id="observaciones_exp_4"></textarea>
                                                </div>
                                            </div>
                                            
                                        </div>


                                        <div class="row" id="section_experto_5"> 
                                            <div class="col-md-12 col-sm-12">
                                                <h5 class="bottom20 mt-3">Experto Especialista 5</h5>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Experto Especialista:</label>
                                                    <select class="text_lista" id="exp_especialista_5">
                                            
                                                    </select>  
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Horas:</label>
                                                    <input class="form-control" type="number" id="horas_5">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Tipo experto especialista:</label>
                                                    <select class="text_lista" id="tipo_experto_5">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="Titular">Titular</option>
                                                        <option value="Ayudante">Ayudante</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group">
                                                    <label>Se le asigna pago:</label>
                                                    <select class="text_lista" id="pago_exp_5">
                                                        <option selected="" disabled="" value=""> Elige una opción</option>
                                                        <option value="Sí">Sí</option>
                                                        <option value="No">No</option>
                                                    </select> 
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha inicio experto 5:</label>
                                                    <input class="form-control" type="date" id="fecha_inicio_exp_5">
                                                </div>
                                            </div> 
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Fecha fin experto 5:</label>
                                                    <input class="form-control" type="date" id="fecha_fin_exp_5">
                                                </div>
                                            </div> 

                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Hora inicio experto 5:</label>
                                                    <input class="form-control" type="time" value="" id="hora_inicio_exp_5" >
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Hora fin experto 5:</label>
                                                    <input class="form-control" type="time" value="" id="hora_fin_exp_5" >
                                                </div>
                                            </div>  
                                            <div class="col-md-4 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20">
                                                    <label>Días a impartir:</label>
                                                    <input class="form-control" type="text" id="dias_impartir_exp_5"></input>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-12 col-sm-12" style="margin-top: -5px;">
                                                <div class="form-group bottom20 mb-5">
                                                    <label>Observaciones experto 5:</label>
                                                    <textarea class="form-control" type="text" id="observaciones_exp_5"></textarea>
                                                </div>
                                            </div>
                                            
                                        </div>

                                    </div>

                                    

                                </div>

        

                                <div class="row justify-content-center">
                                    <div class="col-md-4 col-sm-4 text-center">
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
        <script type="text/javascript" src="../js/arranque/editar_arranque_curso.js"></script>      


        
    </body>
</html>