<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../class/conexion.php';
require '../class/funciones.php';
require '../class/var_sesion.php';

global $id_user;
global $nom_user;
global $rol_user;

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 9){
    header("Location: ../index.php");
    die();
}
?>

<!doctype html>
<html class="no-js" lang="es"> 
<head>
    <title>Monitoreo Diplomado</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="author" content="ThemeZaa">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1" />
    <link rel="shortcut icon" href="../img/favicon_0.ico" type="image/vnd.microsoft.icon" />
    <link rel="stylesheet" type="text/css" href="../css/font-icons.min.css">
    <link rel="stylesheet" type="text/css" href="../css/theme-vendors.min.css">
    <link rel="stylesheet" type="text/css" href="../css/style.css" />
    <link rel="stylesheet" type="text/css" href="../css/responsive.css" />
    <script src="../libs/jquery/jquery_3-6-0.js"></script>
    <link href="../libs/bootstrap5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../libs/animate/animate.min.css"/>
    <script src="../libs/sweetalert/sweetalert2-v11_12_3.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .dataTables_wrapper { overflow-x: auto; }
        .btn-descargar { background-color: #28a745; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
        .btn-editar { background-color: #ffc107; color: #212529; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-descargar:hover { background-color: #218838; }
        .btn-editar:hover { background-color: #e0a800; color: #212529; }
        .curso-info { background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .badge-no { background-color: #dc3545; font-weight: bold; padding: 5px 10px; border-radius: 4px; }
        .resumen-montos { margin-top: 20px; padding: 15px; background-color: #f8f9fa; border-radius: 5px; }
        .resumen-montos label { font-weight: bold; margin-right: 10px; }
        .resumen-montos span { margin-right: 30px; }
        #tablaParticipantes { border-collapse: collapse; width: 100%; font-size: 0.85rem; }
        #tablaParticipantes th, #tablaParticipantes td { border: 1px solid #ddd; padding: 8px; }
        #tablaParticipantes th { background-color: #f2f2f2; }
        .modal-content { border-radius: 10px; }
        .modal-header { background-color: #004179; color: white; border-bottom: none; }
        .modal-footer { border-top: none; }
        .modal-section-title { font-size: 1.1rem; font-weight: 600; color: #004179; margin-top: 20px; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 1px solid #dee2e6; }
        .btn-adjuntar { margin-top: 5px; font-size: 0.85rem; }
        .form-group { margin-bottom: 1rem; }
    </style>
</head>
<body data-mobile-nav-style="classic">
    <!-- Header y navegación -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark legales fixed-top header-reverse-scroll">
            <div class="container-lg nav-header-container">
                <div class="col-auto col-sm-6 col-lg-2 mr-auto pl-lg-0">
                    <a class="navbar-brand" href="../index.php">
                        <img src="../img/DGTIC_blanco.png" alt="">
                    </a>
                </div>
                <div class="col-auto menu-order px-lg-0 ml-auto">
                    <button class="navbar-toggler float-right" type="button" data-toggle="collapse" data-target="#navbarNav">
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

    <!-- Sección principal -->
    <section id="ourfaq" class="position-relative padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12 text-center animate__animated animate__fadeInDown position-relative mb-5">
                    <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">Monitoreo Inscripción Diplomado</span>
                        <span class="divider-center"></span>
                    </h2>
                    <a href="menu_monitoreo_pago.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 pr-lg-0 whitebox animate__animated animate__fadeInUp">
                    <div class="widget logincontainer">
                        <!-- Filtros -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="form-group bottom20">
                                    <label class="required">Buscar folio:</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="buscar_folio" placeholder="Ingrese folio">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button" id="btn_buscar">Buscar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div><h5 id="curso-nombre" value="" style="margin-top: 2.4rem !important; color: #004179;" name=""></h5></div>
                            </div>
                            <div class="col-md-12">
                               <a href="../views/inscripcion_participante_diplomado.php" target="_blank"><button class="btn btn-primary" type="button" >  Inscribir a diplomado </button></a>
                            </div>
                        </div>

                        <div class="row mt-2 text-center">
                            <div class="col-md-12">
                                <h5 id="estatus_curso" value="" style="margin-top: 0.3rem;" name=""></h5>
                            </div>
                        </div>



                        <!-- Tabla -->
                        <div class="table-responsive">
                            <table id="tablaParticipantes" class="display nowrap" style="width:100%">
                            </table>
                        </div>

                        <!-- Resumen de montos -->
                        <div class="resumen-montos">
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Monto mínimo:</label>
                                    <span style="color: #004179; font-weight: bold;">$0,00</span>
                                    <label>Monto recibido:</label>
                                    <span style="color: #28a745; font-weight: bold;">$0,00</span>
                                    <label>Monto faltante:</label>
                                    <span style="color: #dc3545; font-weight: bold;">$0,00</span>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <label>Cuota particular:</label>
                                    <span style="color: #6f42c1; font-weight: bold;">$0,00</span>
                                    <label>Cuota con descuento:</label>
                                    <span style="color: #fd7e14; font-weight: bold;">$0,00</span>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3 text-center">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-primary d-none" id="btn_abrir" value="">Abrir Diplomado / Módulo</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal -->
    <div class="modal fade" id="editarParticipante" tabindex="-1" aria-labelledby="editarModalParticipante">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-center">Editar Participante:</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="formInscripcion" enctype="multipart/form-data" method="post">
                        <h5 class="form-section-title">Datos personales</h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label><b class="color_rojo">*</b> Apellido paterno</label>
                                        <input type="text" class="form-control" id="apellido_paterno" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label><b class="color_rojo">*</b> Apellido materno</label>
                                        <input type="text" class="form-control" id="apellido_materno">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group"> 
                                        <label><b class="color_rojo">*</b> Nombre(s)</label>
                                        <input type="text" class="form-control" id="nombres" name="" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><b class="color_rojo">*</b> Correo electrónico</label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><b class="color_rojo">*</b> CURP</label>
                                        <input type="text" class="form-control" id="curp" placeholder="Ingrese CURP" disabled>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>RFC</label>
                                        <input type="text" class="form-control" id="rfc" placeholder="Ingrese RFC">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Teléfono móvil</label>
                                        <input type="tel" class="form-control" id="telefono_movil">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Teléfono particular</label>
                                        <input type="tel" class="form-control" id="telefono_particular" placeholder="Ingrese teléfono">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Procedencia y descuentos -->
                            <h5 class="form-section-title">Procedencia y descuentos</h5>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>Tipo de pago/descuento</label>
                                        <select class="form-control" id="tipo_descuento">
                                            <option value="" selected disabled hidden>Seleccione opción</option>
                                            <option value="Particular">Particular</option>
                                            <option value="UNAM 20">Comunidad UNAM 20%</option>
                                            <option value="Instituciones 20">Otra institución educativa de incorporación UNAM e instituciones educativas con reconocimiento oficial de la SEP 20%</option>
                                            <option value="Exalumnos 20">Exalumno o egresado UNAM 20%</option>
                                            <option value="Mayores 20">Adultos mayores y jubilados 20%</option>
                                            <option value="Institucion 20">Personal de una misma Institución 20%</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4" id="comprobante-descuento-container">
                                    <div class="form-group">
                                        <label>Adjuntar o cambiar comprobante de descuento (Peso Max 2 MB)</label>
                                        <!--
                                        <button type="button" class="btn btn-secondary btn-block btn-adjuntar">
                                            <i class="fas fa-paperclip"></i> Adjuntar archivo
                                        </button>
                                        -->
                                        <input type="file" accept=".pdf" id="comprobante_descuento" name="file_descuento">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>¿Cómo se enteró del curso?</label>
                                        <select class="form-control" id="medio_difusion">
                                            <option value="" selected disabled hidden>Seleccione opción</option>
                                            <option value="facebook">Facebook</option>
                                            <option value="instagram">Instagram</option>
                                            <option value="google">Google</option>
                                            <option value="impreso">Material impreso</option>
                                            <option value="recomendacion">Recomendación</option>
                                            <option value="otro">Otro</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Forma de pago -->
                             <!-- ====== NUEVA SECCIÓN: PAGOS DIPLOMADO (PARCIALIDADES) ====== -->
                              <div class="pago_container">
<h5 class="form-section-title">Pagos del diplomado</h5>

<div class="row">
  <div class="col-md-4">
    <div class="form-group">
      <label>Total del diplomado</label>
      <input type="number"  class="form-control" id="dip_total" value="$0.00" disabled>
    </div>
  </div>

  <div class="col-md-4">
    <div class="form-group">
      <label>Pagado total</label>
      <input type="text" class="form-control" id="dip_pagado_total" value="No" disabled>
    </div>
  </div>

  <div class="col-md-4">
    <div class="form-group">
      <label>Saldo</label>
      <input type="text" class="form-control" id="dip_saldo" value="$0.00" disabled>
    </div>
  </div>
</div>

<!-- Parcialidades -->
<div class="table-responsive">
  <table class="table table-sm table-bordered" id="tablaParcialidades">
    <thead>
      <tr>
        <th>Parcialidad</th>
        <th>Monto</th>
        <th>Pagado</th>
        <th>Acción</th>
      </tr>
    </thead>
    <tbody>
      <tr data-parcialidad="1">
        <td>1</td>
        <td>
          <input type="number" step="0.01" min="0" class="form-control dip-parcialidad-monto" id="dip_p1_monto" placeholder="0.00">
        </td>
        <td>
          <span class="badge badge-no" id="dip_p1_pagado">No</span>
        </td>
        <td>
          <div class="d-flex gap-2 flex-wrap">
                <select class="form-control form-control-sm dip-tipo" id="dip_p1_tipo" style="max-width:100px;">
                <option value="linea">Pago en línea con tarjeta de crédito o débito (excepto American Express). Se enviará correo electrónico con la liga para realizar su pago.</option>
                <option value="ficha">Depósito bancario en efectivo en BBVA. Se enviará una ficha referenciada</option>
                </select>

                <button type="button"
                        class="btn btn-primary btn-sm btnGenerarPagoDiplomado"
                        data-parcialidad="1">
                Generar
                </button>

                <button type="button"
                        class="btn btn-outline-secondary btn-sm btnComprobarPagoDiplomado"
                        data-parcialidad="1">
                Comprobar
                </button>
            </div>
        </td>
      </tr>

      <tr data-parcialidad="2">
        <td>2</td>
        <td>
          <input type="number" step="0.01" min="0" class="form-control dip-parcialidad-monto" id="dip_p2_monto" placeholder="0.00">
        </td>
        <td>
          <span class="badge badge-no" id="dip_p2_pagado">No</span>
        </td>
        <td>
          <div class="d-flex gap-2 flex-wrap">
                <select class="form-control form-control-sm dip-tipo" id="dip_p2_tipo" style="max-width:100px;">
                <option value="linea">Pago en línea con tarjeta de crédito o débito (excepto American Express). Se enviará correo electrónico con la liga para realizar su pago.</option>
                <option value="ficha">Depósito bancario en efectivo en BBVA. Se enviará una ficha referenciada</option>
                </select>

                <button type="button"
                        class="btn btn-primary btn-sm btnGenerarPagoDiplomado"
                        data-parcialidad="2">
                Generar
                </button>

                <button type="button"
                        class="btn btn-outline-secondary btn-sm btnComprobarPagoDiplomado"
                        data-parcialidad="2">
                Comprobar
                </button>
            </div>
        </td>
      </tr>

      <tr data-parcialidad="3">
        <td>3</td>
        <td>
          <input type="number" step="0.01" min="0" class="form-control dip-parcialidad-monto" id="dip_p3_monto" placeholder="0.00">
        </td>
        <td>
          <span class="badge badge-no" id="dip_p3_pagado">No</span>
        </td>
        <td>
          <div class="d-flex gap-2 flex-wrap">
                <select class="form-control form-control-sm dip-tipo" id="dip_p3_tipo" style="max-width:100px;">
                <option value="linea">Pago en línea con tarjeta de crédito o débito (excepto American Express). Se enviará correo electrónico con la liga para realizar su pago.</option>
                <option value="ficha">Depósito bancario en efectivo en BBVA. Se enviará una ficha referenciada</option>
                </select>

                <button type="button"
                        class="btn btn-primary btn-sm btnGenerarPagoDiplomado"
                        data-parcialidad="3">
                Generar
                </button>

                <button type="button"
                        class="btn btn-outline-secondary btn-sm btnComprobarPagoDiplomado"
                        data-parcialidad="3">
                Comprobar
                </button>
            </div>
        </td>
      </tr>
    </tbody>
  </table>
</div>
<!-- ====== FIN SECCIÓN PARCIALIDADES ====== -->

                            <!-- <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Forma de pago</label>
                                        <select class="form-control" id="forma_pago">
                                            <option value="" selected disabled hidden>Seleccione forma de pago</option>
                                            <option value="Línea">Pago en línea con tarjeta de crédito o débito (excepto American Express). Se enviará correo electrónico con la liga para realizar su pago.</option>
                                            <option value="BBVA">App o sitio Web del Banco BBVA, mediante opción "Pago de Servicios" Sólo cuentahabientes de Banco BBVA. Se enviará vía correo electrónico una ficha referenciada.</option>
                                            <option value="Deposito">Depósito bancario en efectivo en BBVA. Se enviará una ficha referenciada</option>
                                            <option value="Sede">Pago en Sede Ciudad Universitaria con tarjeta de crédito o débito (excepto American Express). Acudir de lunes a viernes de 09:00 a 18:30 hrs.</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-primary btn-block btn-adjuntar" id="btn_generar_ficha">
                                            <i class="fas fa-file-invoice-dollar"></i> Ver ticket
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-primary btn-block btn-adjuntar" id="btn_generar_ficha">
                                            <i class="fas fa-file-invoice-dollar"></i> Ver factura
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-primary btn-block btn-adjuntar" id="btn_generar_ficha">
                                            <i class="fas fa-file-invoice-dollar"></i> Generar pago
                                    </div>
                                </div>
                            </div> -->
                            </div>
                            
                            <!-- Factura -->
                            <div class="row">
                                <div class="col-md-6 ">
                                    <div class="form-group">
                                        <label>¿Requiere factura?</label>
                                        <select class="form-control" name="requiere_factura" id="requiere_factura">
                                            <option value="" selected disabled hidden>Seleccione opción</option>
                                            <option value="Si">Sí</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6" id="constancia-fiscal-container">
                                    <div class="form-group"> 
                                        <label>Adjuntar o cambiar constancia de situación fiscal (Peso Max 2 MB)</label>
                                        <!--
                                        <button type="button" class="btn btn-secondary btn-block btn-adjuntar">
                                            <i class="fas fa-paperclip"></i> Adjuntar archivo
                                        </button>
                                        -->
                                        <input type="file" accept=".pdf"  id="constancia_fiscal" name="file_constancia_fiscal">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Beca -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>¿Está considerando solicitar beca?</label>
                                        <select class="form-control" name="solicitar_beca" id="solicitar_beca">
                                            <option value="" selected disabled hidden>Seleccione opción</option>
                                            <option value="No">NO APLICA</option>
                                            <option value="STUNAM">STUNAM</option>
                                            <option value="AAPAUNAM">AAPAUNAM</option>
                                            <option value="Interna">Interna</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6" id="formato-beca-container">
                                    <div class="form-group">
                                        <label>Adjuntar o cambiar formato de beca (Peso Max 2 MB)</label>
                                        <!--
                                        <button type="button" class="btn btn-secondary btn-block btn-adjuntar">
                                            <i class="fas fa-paperclip"></i> Adjuntar archivo
                                        </button>
                                        -->
                                        <input type="file" accept=".pdf"  id="formato_beca" name="file_beca">
                                    </div>
                                </div>
                            </div>
                            <!-- Pagado y recurso -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>¿Realizó el pago?</label>
                                        <select class="form-control" name="pago" id="pago">
                                            <option value="" selected disabled hidden>Seleccione opción</option>
                                            <option value="Si">Sí</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>¿Es recursador?</label>
                                        <select class="form-control" name="recursador" id="recursador">
                                            <option value="" selected disabled hidden>Seleccione opción</option>
                                            <option value="Si">Sí</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- costo recurso -->
                            <div class="row d-none" id="secc_costo_recurso">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Costo por recursar:</label>
                                        <input class="form-control" type="number" step="0.01" min="0" placeholder="0.00" id="costo_recursar">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Observaciones:</label>
                                        <textarea class="form-control" type="text" id="observaciones"></textarea> 
                                    </div>
                                </div>
                            </div>
                            <!-- costo recurso -->
                            <div class="row" id="secc_temporal">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Baja temporal</label>
                                        <select class="form-control" name="bajaTemporal" id="bajaTemporal">
                                            <option value="" selected disabled hidden>Seleccione opción</option>
                                            <option value="ninguno">ninguno</option>
                                            <option value="alta">alta</option>
                                            <option value="baja">baja</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Contacto:</label>
                                        <select class="form-control text_lista" name="contacto" id="contactosSelect" style="appearance: auto;">
                                            
                                        </select>
                                    </div>
                                </div>
                            </div>

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btn_guardar" value="">Guardar Cambios</button>
                </div>

            </div>
        </div>
    </div>

       <footer class="space">
            <div class="container-fluid pb-0 mt-1 foot">
                <div class="container">
                    <br><br><center>Dirección de Docencia en Tecnologías de Información y Comunicación. <br>Derechos reservados 2025  ©</center><br><br>
                    </div>
                </div>
           
        </footer>

    <!-- Scripts -->
    <script src="../libs/bootstrap5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/jquery.min.js"></script>
    <script type="text/javascript" src="../js/jquery.min.js"></script>
    <script src="../js/theme-vendors.min.js"></script>
    <script src="../js/main.js"></script> 
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script type="text/javascript" src="../js/inscripcion/inscripcion_monitoreo_diplomado.js"></script>
    <script>
        $(document).ready(function() {
            $('#tablaParticipantes').DataTable({
                "scrollX": true,
                "language": { "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/es-MX.json" },
                dom: 'Bfrtip',
                buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', { extend: 'pdfHtml5', orientation: 'landscape', pageSize: 'LEGAL' }]
            });
            
        }); 
    </script> 
</body>
</html>