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
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 3 || $rol_user == 4 || $rol_user == 6 || $rol_user == 7 || $rol_user == 9){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}
?>


<!doctype html>
<html class="no-js" lang="es">
    <head>
        <title>Calificaciones del Módulo</title>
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
        <!-- DataTables -->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
        <style>
            .dataTables_wrapper {
                overflow-x: auto;
            }
            .btn-guardar {
                background-color: #28a745;
                color: white;
                border: none;
                padding: 5px 10px;
                border-radius: 4px;
                cursor: pointer;
            }
            .btn-guardar:hover {
                background-color: #218838;
            }
            .curso-info {
                background-color: #f8f9fa;
                padding: 15px;
                border-radius: 5px;
                margin-bottom: 20px;
            }
            .calificacion-input {
                width: 60px;
                padding: 5px;
                border: 1px solid #ced4da;
                border-radius: 4px;
                text-align: center;
            }
            .btn-guardar-todos {
                background-color: #007bff;
                color: white;
                border: none;
                padding: 10px 20px;
                border-radius: 4px;
                cursor: pointer;
                margin-top: 20px;
                font-weight: bold;
            }
            .btn-guardar-todos:hover {
                background-color: #0069d9;
            }
            /* Estilos para el buscador de folio */
            .input-group-append {
                margin-left: 10px;
            }
            .input-group-append .form-control {
                border-top-right-radius: 0;
                border-bottom-right-radius: 0;
            }
            .input-group-append .btn {
                border-top-left-radius: 0;
                border-bottom-left-radius: 0;
            }
            .input-group {
                display: flex;
            }
            .buscar-folio-container {
                display: flex;
                width: 100%;
            }
            .buscar-folio-input {
                flex: 1;
                border-top-right-radius: 0;
                border-bottom-right-radius: 0;
            }
            .buscar-folio-btn {
                border-top-left-radius: 0;
                border-bottom-left-radius: 0;
            }
        </style>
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

        <!-- Tabla de Calificaciones -->
        <section id="ourfaq" class="position-relative padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12 text-center animate__animated animate__fadeInDown position-relative mb-5">
                        <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">Calificaciones y Asistencias Curso</span>
                            <span class="divider-center"></span>
                        </h2>
                        <div class="col-md-8 offset-md-2 heading_space">
                            <p></p>
                        </div>
                        <a href="inicio.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
                    </div>

                    <div class="col-lg-12 col-md-12 col-sm-12 pr-lg-0 whitebox animate__animated animate__fadeInUp">
                        <div class="widget logincontainer">
                            <!-- Filtros -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="form-group bottom20">
                                        <label class="required">Buscar folio:</label>
                                        <div class="buscar-folio-container">
                                            <input type="text" class="form-control buscar-folio-input" placeholder="Ingrese el folio a buscar">
                                            <button class="btn btn-primary buscar-folio-btn" type="button">Buscar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Información del curso -->
                            <div class="curso-info">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4><strong></strong></h4>
                                    </div>
                                </div>
                            </div>

                            <!-- Tabla de alumnos -->
                            <div class="table-responsive">
                                <table id="tablaAlumnos" class="display nowrap" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Alumno</th>
                                            <th>Calificación (0-10)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Datos de ejemplo -->
                                        <tr>
                                            <td>Eduardo López Molina</td>
                                            <td>
                                                <input type="number" class="calificacion-input" min="0" max="10" step="0.1" value="10">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>María Fernanda García Sánchez</td>
                                            <td>
                                                <input type="number" class="calificacion-input" min="0" max="10" step="0.1" value="8">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Carlos Antonio Martínez Ruiz</td>
                                            <td>
                                                <input type="number" class="calificacion-input" min="0" max="10" step="0.1" value="7">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Ana Patricia Rodríguez Vargas</td>
                                            <td>
                                                <input type="number" class="calificacion-input" min="0" max="10" step="0.1" value="9">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Jorge Luis Hernández Pérez</td>
                                            <td>
                                                <input type="number" class="calificacion-input" min="0" max="10" step="0.1" value="6">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Laura Isabel Díaz Mendoza</td>
                                            <td>
                                                <input type="number" class="calificacion-input" min="0" max="10" step="0.1" value="10">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Roberto Carlos Sánchez Gómez</td>
                                            <td>
                                                <input type="number" class="calificacion-input" min="0" max="10" step="0.1" value="8">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Sofía Alejandra Ramírez Cruz</td>
                                            <td>
                                                <input type="number" class="calificacion-input" min="0" max="10" step="0.1" value="7">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Miguel Ángel Torres Flores</td>
                                            <td>
                                                <input type="number" class="calificacion-input" min="0" max="10" step="0.1" value="9">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Daniela Guadalupe Mendoza Ortiz</td>
                                            <td>
                                                <input type="number" class="calificacion-input" min="0" max="10" step="0.1" value="6">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Botón Guardar Todos -->
                            <div class="text-center">
                                <button id="btnGuardarTodos" class="btn-guardar-todos">Guardar Todos los Cambios</button>
                            </div>
                        </div>
                    </div>
                </div>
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
        <!-- javascript -->
        <script type="text/javascript" src="../js/jquery.min.js"></script>
        <script type="text/javascript" src="../js/theme-vendors.min.js"></script>
        <script type="text/javascript" src="../js/main.js"></script>
        <!-- Bootstrap JS -->
        <script src="../libs/bootstrap5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
        <script>
            $(document).ready(function() {
                $('#tablaAlumnos').DataTable({
                    responsive: true,
                    scrollX: true,
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/es-MX.json'
                    }
                });

                // Validar que las calificaciones estén entre 0 y 10
                $('.calificacion-input').on('change', function() {
                    let value = parseFloat($(this).val());
                    if (isNaN(value) || value < 0) {
                        $(this).val(0);
                    } else if (value > 10) {
                        $(this).val(10);
                    }
                });

                // Botón Guardar Todos
                $('#btnGuardarTodos').click(function() {
                    Swal.fire({
                        title: '¿Guardar todos los cambios?',
                        text: "Se actualizarán todas las calificaciones",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Sí, guardar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire(
                                '¡Guardado!',
                                'Los cambios han sido guardados.',
                                'success'
                            );
                        }
                    });
                });

                // Manejar el botón de búsqueda por folio
                $('.buscar-folio-btn').click(function() {
                    let folio = $(this).siblings('.buscar-folio-input').val().trim();
                    if (folio) {
                        Swal.fire({
                            title: 'Buscando folio',
                            text: 'Realizando búsqueda del folio: ' + folio,
                            icon: 'info',
                            showConfirmButton: false,
                            timer: 1500
                        });
                        // Aquí puedes agregar la lógica AJAX para buscar por folio
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: 'Por favor ingrese un folio válido',
                            icon: 'error'
                        });
                    }
                });

                // Permitir buscar al presionar Enter en el input de folio
                $('.buscar-folio-input').keypress(function(e) {
                    if (e.which === 13) {
                        $('.buscar-folio-btn').click();
                    }
                });
            });
        </script>
    </body>
</html>