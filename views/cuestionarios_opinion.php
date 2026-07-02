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
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 9){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die();
}
?>


<!doctype html>
<html class="no-js" lang="es">
    <head>
        <title>Asignación de Evaluadores</title>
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
            .btn-asignar {
                background-color: #004179;
                color: white;
                border: none;
                padding: 5px 10px;
                border-radius: 4px;
                cursor: pointer;
            }
            .btn-asignar:hover {
                background-color: #00305a;
            }
            .curso-info {
                background-color: #f8f9fa;
                padding: 15px;
                border-radius: 5px;
                margin-bottom: 20px;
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

        <!-- Tabla de Asignación de Evaluadores -->
        <section id="ourfaq" class="position-relative padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12 text-center animate__animated animate__fadeInDown position-relative mb-5">
                        <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">Asignación de Evaluadores</span>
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
                                <div class="col-md-6">
                                    <div class="form-group bottom20">
                                        <label class="required">Año:</label>
                                        <select class="form-control" id="anio">
                                            <option value="" selected disabled hidden>Seleccione el año</option>
                                            <option value="2024">2024</option>
                                            <option value="2025">2025</option>
                                            <option value="2026">2026</option>
                                            <option value="2027">2027</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group bottom20">
                                        <label class="required">Código del curso:</label>
                                        <select class="form-control" id="codigo_curso">
                                            <option value="" selected disabled hidden>Seleccione el código</option>
                                            <option value="101100-01">101100-01</option>
                                            <option value="101100-02">101100-02</option>
                                            <option value="101100-03">101100-03</option>
                                            <option value="101100-04">101100-04</option>
                                            <option value="101100-05">101100-05</option>
                                            <option value="101100-06">101100-06</option>
                                            <option value="101100-07">101100-07</option>
                                            <option value="101100-08">101100-08</option>
                                            <option value="101100-09">101100-09</option>
                                            <option value="101100-10">101100-10</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Información del curso -->
                            <div class="curso-info">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4>Nombre del curso: <strong>Probabilidad y Estadística para Ciencia de Datos</strong></h4>
                                    </div>
                                </div>
                            </div>

                            <!-- Selectores de experto y evaluación -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group bottom20">
                                        <label class="required">Experto:</label>
                                        <select class="form-control" id="experto">
                                            <option value="" selected disabled hidden>Seleccione un experto</option>
                                            <option value="1">Dr. Alejandro Méndez Rodríguez</option>
                                            <option value="2">Dra. Beatriz Sánchez López</option>
                                            <option value="3">Mtro. Carlos Eduardo Fuentes García</option>
                                            <option value="4">Dra. Diana Patricia Ramírez Vargas</option>
                                            <option value="5">Dr. Ernesto Javier Hernández Pérez</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group bottom20">
                                        <label class="required">Tipo de evaluación:</label>
                                        <select class="form-control" id="tipo_evaluacion">
                                            <option value="" selected disabled hidden>Seleccione el tipo</option>
                                            <option value="intermedia">Intermedia</option>
                                            <option value="unica">Única</option>
                                            <option value="final">Final</option>
                                        </select>
                                    </div>
                                </div>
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
        <!-- Bootstrap-->
        <script src="../libs/bootstrap5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
        <script src="../libs/bootstrap5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>

        <!-- JQuery--> 
        <script type="text/javascript" src="../js/jquery.min.js"></script>

        <!-- javascript-->
        <script type="text/javascript" src="../js/theme-vendors.min.js"></script>
        <script type="text/javascript" src="../js/main.js"></script>
        
        <!-- DataTables Script -->
        <script>
            $(document).ready(function() {
                // Inicializar DataTable
                var table = $('#tablaAsignaciones').DataTable({
                    "scrollX": true,
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/es-MX.json"
                    }
                });
                
                // Evento para los combos de filtrado
                $('#anio, #codigo_curso').change(function() {
                    // Aquí iría la lógica para filtrar los datos
                    Swal.fire({
                        title: 'Filtrando datos',
                        text: 'Año: ' + $('#anio').val() + ' - Curso: ' + $('#codigo_curso').val(),
                        icon: 'info',
                        timer: 1500,
                        showConfirmButton: false
                    });
                });
                
                // Evento para los botones Asignar
                $('#tablaAsignaciones').on('click', '.btn-asignar', function() {
                    var row = $(this).closest('tr');
                    var experto = row.find('td:eq(0)').text();
                    var evaluacion = row.find('td:eq(1)').text();
                    var curso = row.find('td:eq(2)').text();
                    var anio = row.find('td:eq(3)').text();
                    
                    Swal.fire({
                        title: '¿Confirmar asignación?',
                        html: `<strong>Experto:</strong> ${experto}<br>
                               <strong>Tipo de evaluación:</strong> ${evaluacion}<br>
                               <strong>Curso:</strong> ${curso}<br>
                               <strong>Año:</strong> ${anio}`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#004179',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Sí, asignar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire(
                                '¡Asignado!',
                                'El evaluador ha sido asignado correctamente.',
                                'success'
                            );
                        }
                    });
                });
                
                // Evento para asignar nuevo evaluador
                $('#btnAsignarNuevo').click(function() {
                    var experto = $('#experto option:selected').text();
                    var evaluacion = $('#tipo_evaluacion').val();
                    var curso = $('#codigo_curso').val();
                    var anio = $('#anio').val();
                    
                    if(!experto || !evaluacion || !curso || !anio) {
                        Swal.fire(
                            'Error',
                            'Por favor complete todos los campos',
                            'error'
                        );
                        return;
                    }
                    
                    // Agregar nueva fila a la tabla
                    table.row.add([
                        experto,
                        evaluacion.charAt(0).toUpperCase() + evaluacion.slice(1),
                        curso,
                        anio,
                        '<button class="btn-asignar">Asignar</button>'
                    ]).draw();
                    
                    Swal.fire(
                        '¡Asignado!',
                        'El nuevo evaluador ha sido asignado correctamente.',
                        'success'
                    );
                });
            });
        </script>
    </body>
</html>






