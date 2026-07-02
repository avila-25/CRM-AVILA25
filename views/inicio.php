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
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == ''){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}

function isSectionVisible($userRoles, $excludedRoles) {
    // admin = 1, puede ser todas las secciones
    if (in_array(1, $userRoles)) {
        return true;
    }
    
    // revisa si el usuario tiene algún rol que no está en la lista de excluídos
    foreach ($userRoles as $role) {
        if (!in_array($role, $excludedRoles)) {
            return true;
        }
    }

    return false;
}

$sectionExcludedRoles =[
'Administrador' => [2, 3, 4, 5, 6, 7, 8, 9],
'Temarios' => [2, 3, 4, 5, 6, 7, 9],
'Revisores' => [2, 3, 4, 5, 6, 7, 8],
'Control' => [3, 4, 5, 6, 7, 8, 9],
'Informes' => [2, 4, 5, 6, 7, 8, 9],
'Participantes' => [2, 3, 5, 6, 7, 8, 9],
'Expertos' => [2, 3, 4, 6, 7, 8, 9],
'Coordinacion' => [2, 3, 4, 5, 7, 8, 9],
'Direccion' => [2, 3, 4, 5, 6, 8, 9]
];

?>
<!doctype html>
<html class="no-js" lang="es">
    <head>
        <title>Inicio Administrador</title>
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

        <!-- section -->
   
        <section id="ourfaq" class="position-relative" style="padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12 text-center animate__animated animate__fadeInDown" >
                        <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">INICIO</span>
                            <span class="divider-center"></span>
                        </h2>    
                    </div>
                </diV>
            </div>
        </section> 
    
        <!-- Section Temarios --> 
        <section id="temarios" class="bg-white wow animate__fadeIn section_short <?php if(!isSectionVisible($rol_user, $sectionExcludedRoles['Temarios'])) echo "d-none" ?>">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb-2 left-2">
                        <h4 class="alt-font font-weight-500 text-extra-dark-gray w-90">Temarios</h4>
                    </div> 
                </div>
                <!--<div class="row row-cols-1 row-cols-lg-4 row-cols-sm-4">-->
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 row-cols-lg-4"> 

                     <!-- start feature box item --> 
                     <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_temarios.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-file-alt icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Temarios</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div> 
                    <!-- end feature box item -->

                    <!-- start feature box item -->
<!-- 
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_revisor.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-user-check icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Revisor</span>
                                    
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div> 
-->
                    <!-- end feature box item -->
 
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="validar_temarios.php" class="text-decoration-none" data-table-type="revisar">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-eye icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Validar Temarios</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div> 
                    <!-- end feature box item -->

                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="validar_temarios.php" class="text-decoration-none" data-table-type='validar'>
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-clipboard-check icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Temarios Autorizados</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div> 
                    <!-- end feature box item -->

                </div>
            </div>
        </section>
        <!-- End Section temarios -->

        <!-- Section Reviewer -->
        <section id="revisores" class="bg-white wow animate__fadeIn section_short <?php if(!isSectionVisible($rol_user, $sectionExcludedRoles['Revisores'])) echo "d-none" ?>">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb-2 left-2">
                        <h4 class="alt-font font-weight-500 text-extra-dark-gray w-90">Revisor</h4>
                    </div> 
                </div>
                <!--<div class="row row-cols-1 row-cols-lg-4 row-cols-sm-4">-->
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 row-cols-lg-4">   
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="validar_temarios.php" class="text-decoration-none" data-table-type="borrador">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-eye icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Revisar Temarios</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div> 
                    <!-- end feature box item -->
                </div>
            </div>
        </section>
        <!-- End Section reviewer -->

        <!-- Section Control Escolar-->
        <section id="control_escolar" class="bg-white wow animate__fadeIn section_short <?php if(!isSectionVisible($rol_user, $sectionExcludedRoles['Control'])) echo "d-none" ?>">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb-2 left-2">
                        <h4 class="alt-font font-weight-500 text-extra-dark-gray w-90">Control Escolar</h4>
                    </div>

                </div>
                <!--<div class="row row-cols-1 row-cols-lg-4 row-cols-sm-4">-->
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 row-cols-lg-4"> 

                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_arranque.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-flag icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin"> 
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Crear Grupo</span>
                                    <!--<p>La plataforma cuenta con cursos especializados sistemas, programas, dispositivos y en temas TIC.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>  
                    </div>
                    <!-- end feature box item -->
                    
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_calificacion_asistencia.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-tasks icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom " ></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM text-gradient-orange-pink-hover d-block margin-5px-bottom font-weight-500">Calificaciones</span>
                                    <!--<p>Capacítate a tu ritmo y a tus tiempos, no requieres asesor ni clases sincrónicas.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                    <!-- start feature box item --> 
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_cuestionarios.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-question icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom " ></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM text-gradient-orange-pink-hover d-block margin-5px-bottom font-weight-500">Cuestionarios de Opinión</span>
                                    <!--<p>Capacítate a tu ritmo y a tus tiempos, no requieres asesor ni clases sincrónicas.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                     <!-- start feature box item -->
                    <div class="col wow animate__fadeIn d-none" data-wow-delay="0.6s">
                        <a href="envia_correos.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-envelope icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom " style="background-color: #d2d2d2;"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM text-gradient-orange-pink-hover d-block margin-5px-bottom font-weight-500" style="color: #d2d2d2;">Correos</span>
                                    <!--<p>Capacítate a tu ritmo y a tus tiempos, no requieres asesor ni clases sincrónicas.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>

                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn d-none" data-wow-delay="0.6s">
                        <a href="#" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-award icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom "  style="background-color: #d2d2d2;"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM text-gradient-orange-pink-hover d-block margin-5px-bottom font-weight-500"   style="color: #d2d2d2;">Constancias</span>
                                    <!--<p>Capacítate a tu ritmo y a tus tiempos, no requieres asesor ni clases sincrónicas.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                     <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="expertos_especialistas.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-users icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Expertos Especialistas</span>
                                    <!--<p>Y cuenta con otras áreas del conocimiento exclusivas a tu formación profesional.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                      <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_contratos.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-file-signature icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom " ></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM text-gradient-orange-pink-hover d-block margin-5px-bottom font-weight-500">Contratos</span>
                                    <!--<p>Capacítate a tu ritmo y a tus tiempos, no requieres asesor ni clases sincrónicas.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item --> 
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="#" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-file-contract icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom " ></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM text-gradient-orange-pink-hover d-block margin-5px-bottom font-weight-500">Reportes</span>
                                    <!--<p>Capacítate a tu ritmo y a tus tiempos, no requieres asesor ni clases sincrónicas.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                     <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="validar_temarios.php" class="text-decoration-none" data-table-type='validar'>
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-clipboard-check icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Temarios Autorizados</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div> 
                    <!-- end feature box item -->
                    
                </div>
            </div>
        </section>
        <!-- End Section Control Escolar -->

        <!-- Section Informes -->
        <section id="informes" class="bg-white wow animate__fadeIn section_short <?php if(!isSectionVisible($rol_user, $sectionExcludedRoles['Informes'])) echo "d-none" ?>">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb-2 left-2">
                        <h4 class="alt-font font-weight-500 text-extra-dark-gray w-90">Informes</h4>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 row-cols-lg-4"> 
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_inscripciones.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-user-graduate icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Inscripciones</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div> 
                    <!-- end feature box item -->
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_monitoreo_pago.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-hand-holding-usd icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Monitoreo de Pago</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_contactos.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-hand-holding-usd icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Contactos</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_grupos_por_abrir.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-hand-holding-usd icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Grupos por abrir</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="#" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-file-contract icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Reportes</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a> 
                    </div>
                    <!-- end feature box item -->
                     <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="validar_temarios.php" class="text-decoration-none" data-table-type='validar'>
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-clipboard-check icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Temarios Autorizados</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div> 
                    <!-- end feature box item -->
                </div>
            </div>
        </section>
        <!-- End Section Informes -->
    
        <!-- Section Participante -->
        <section id="participante" class="bg-white wow animate__fadeIn section_short <?php if(!isSectionVisible($rol_user, $sectionExcludedRoles['Participantes'])) echo "d-none" ?>" style="display:none;">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb-2 left-2">
                        <h4 class="alt-font font-weight-500 text-extra-dark-gray w-90">Participantes</h4>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 row-cols-lg-4"> 
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="#" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-book-open icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Oferta Académica</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->

                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="calificaciones_participantes.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-tasks icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Calificaciones</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->

                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="#" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-dollar-sign icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Pago</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->

                     <!-- start feature box item -->
                     <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="#" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-user-shield icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Perfil</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                </div>
            </div>
        </section>
        <!-- End Section participante -->

        <!-- Section Experto Especialista  -->
        <section id="experto_especialista" class="bg-white wow animate__fadeIn section_short <?php if(!isSectionVisible($rol_user, $sectionExcludedRoles['Expertos'])) echo "d-none" ?>">
            <div class="container">
                <div class="row"> 
                    <div class="col-12 mb-2 left-2">
                        <h4 class="alt-font font-weight-500 text-extra-dark-gray w-90">Experto Especialista</h4>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 row-cols-lg-4"> 
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn d-none" data-wow-delay="0.6s">
                        <a href="#" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-tasks icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom" style="background-color: #d2d2d2;"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500" style="color: #d2d2d2;">Calificaciones</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->

                     <!-- start feature box item -->
                     <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="actualizar_perfil_experto_especialista.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-user-shield icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Perfil</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                </div>
            </div>
        </section>
        <!-- End Section Experto Especialista -->


        <!-- Section Coordinación  -->
        <section id="coordinacion" class="bg-white wow animate__fadeIn section_short <?php if(!isSectionVisible($rol_user, $sectionExcludedRoles['Coordinacion'])) echo "d-none" ?>" style="display:none;">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb-2 left-2">
                        <h4 class="alt-font font-weight-500 text-extra-dark-gray w-90">Coordinación</h4>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 row-cols-lg-4"> 
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="#" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-bookmark icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Diplomados</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->

                     <!-- start feature box item -->
                     <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="#" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-book icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Curso</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                </div>
            </div>
        </section>
        <!-- End Section Coordinación -->

 
        <!-- Section Dirección  -->
        <section id="direccion" class="bg-white wow animate__fadeIn section_short <?php if(!isSectionVisible($rol_user, $sectionExcludedRoles['Direccion'])) echo "d-none" ?>" style="display: none;">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb-2 left-2">
                        <h4 class="alt-font font-weight-500 text-extra-dark-gray w-90">Dirección</h4>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 row-cols-lg-4"> 
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="#" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-bookmark icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Diplomados</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->

                     <!-- start feature box item -->
                     <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="#" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-book icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Curso</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                </div>
            </div> 
        </section>
        <!-- End Section Dirección --> 

        <!-- Section Historico -->
        <section id="historico" class="bg-white wow animate__fadeIn section_short <?php if(in_array(2, $rol_user) || in_array(3, $rol_user)  || in_array(4, $rol_user)  || in_array(5, $rol_user)  || in_array(6, $rol_user) || in_array(7, $rol_user) || in_array(8, $rol_user) || in_array(9, $rol_user) ) echo "d-none" ?>" style="display: none;">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb-2 left-2">
                        <h4 class="alt-font font-weight-500 text-extra-dark-gray w-90">Historico</h4>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 row-cols-lg-4"> 
                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="#" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-user-plus icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">SAEC</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->

                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="#" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-user-plus icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">SID</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->

                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="#" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-user-plus icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">SACOC</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                </div>
            </div>
        </section>
        <!-- End Section historico -->
        
        <!-- Section Sistema Admin -->
        <section id="sistema" class="bg-white wow animate__fadeIn section_short <?php if(in_array(2, $rol_user) || in_array(3, $rol_user)  || in_array(4, $rol_user)  || in_array(5, $rol_user)  || in_array(6, $rol_user) || in_array(7, $rol_user) || in_array(8, $rol_user)  || in_array(9, $rol_user) ) echo "d-none" ?>">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb-2 left-2">
                        <h4 class="alt-font font-weight-500 text-extra-dark-gray w-90">Administrador</h4>
                    </div> 
                </div>
 
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 row-cols-lg-4"> 

                    <!-- start feature box item -->
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_usuarios.php" class="text-decoration-none"> 
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-user-plus icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Usuarios</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                    <!-- start feature box item --> 
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_evento_academico.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-book icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>&nbsp;<i class="fas fa-bookmark icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Evento Académico</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                    <!-- start feature box item --> 
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_cuotas_evento_academico.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-dollar-sign icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Cuota Curso -  Diplomado</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                    <!-- start feature box item --> 
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_honorarios_instructores.php" class="text-decoration-none"> 
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-dollar-sign icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom" style="font-size: 32px;"></i>&nbsp;<i class="fas fa-users icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Honorarios Instructores</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->

                    <!-- start feature box item --> 
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_consejo.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-user-tag icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Crear Consejo</span>
                                    <!--<p>Para los trabajadores y colaboradores de la UNAM.</p>-->
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->
                    <!-- start feature box item --> 
                    <div class="col wow animate__fadeIn" data-wow-delay="0.6s">
                        <a href="menu_institucion.php" class="text-decoration-none">
                            <div class="feature-box feature-box-shadow padding-twenty-tb padding-twelve-lr xs-padding-fifteen-tb xs-padding-eight-lr border-radius-20px bord-ligth mt-2 mb-2">
                                <div class="feature-box-icon">
                                    <i class="fas fa-book icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>&nbsp;<i class="fas fa-bookmark icon-medium text-gradient-light-purple-light-dorado margin-40px-bottom md-margin-20px-bottom"></i>
                                </div>
                                <div class="feature-box-content last-paragraph-no-margin">
                                    <span class="text-extra-medium alt-font color-AM d-block margin-5px-bottom font-weight-500">Crear Institucion</span>
                                </div>
                                <div class="feature-box-overlay bg-white border-radius-5px"></div>
                            </div>
                        </a>
                    </div>
                    <!-- end feature box item -->

                </div>
            </div>
        </section>
        <!-- End Section sistema -->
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
        <script type="text/javascript" src="../js/validate/js_editar_temarios.js"></script>

        <section id="reportes" class="position-relative padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12 text-center animate__animated animate__fadeInDown position-relative mb-5">
                <h2 class="heading bottom40 darkcolor font-light2">
                    <span class="font-normal">Generar Reporte SIGECO</span>
                    <span class="divider-center"></span>
                </h2>
                <a href="menu_calificacion_asistencia.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
            </div>

            <div class="col-lg-6 col-md-8 col-sm-12 pr-lg-0 whitebox animate__animated animate__fadeInUp">
                <div class="widget logincontainer" style="background-color: #f8f9fa; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                    <form id="form_reporte_sigeco" action="exportar_reporte_sigeco.php" method="POST" target="_blank">
                        <div class="form-group bottom20 text-left">
                            <label class="required font-weight-bold" style="color: #004179;">Ingresa el Folio del Curso:</label>
                            <input type="text" class="form-control mt-2" name="folio" id="folio_reporte" placeholder="Ej. 12345" required>
                        </div>
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary font-weight-bold" style="background-color: #004179; border-color: #004179;">
                                <i class="fas fa-file-excel"></i> Descargar Reporte
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script type="text/javascript" src="../js/reportes_sigeco_config.js"></script>
        
    </body>
</html>