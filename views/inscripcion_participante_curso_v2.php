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

if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 9){
    header("Location: ../index.php");
    die();
}
?>

<!doctype html>
<html class="no-js" lang="es">
<head>
    <title>Formulario de Inscripción</title>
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
    <style>
        .form-section-title { 
            font-size: 1.1rem; 
            font-weight: 600; 
            color: #004179; 
            margin-top: 20px; 
            margin-bottom: 15px; 
            padding-bottom: 8px; 
            border-bottom: 1px solid #dee2e6; 
        }
        .btn-adjuntar { 
            margin-top: 5px; 
            font-size: 0.85rem; 
        }
        .required:after {
            content: " *";
            color: red;
        }
        .terminos-link {
            color: #004179;
            text-decoration: underline;
            cursor: pointer;
        }
        .terminos-link:hover {
            color: #002752;
        }
        .modal-terminos .modal-content {
            border-radius: 10px;
        }
        .modal-terminos .modal-header {
            background-color: #004179;
            color: white;
            border-bottom: none;
        }
        .modal-terminos .modal-body {
            max-height: 70vh;
            overflow-y: auto;
        }
        .curso-nombre {
            font-size: 1.2rem;
            font-weight: 600;
            color: #004179;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        .hidden-field {
            display: none;
        }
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
                    <h2 class="heading bottom40 darkcolor font-light2"><span class="font-normal">Formulario de Inscripción</span>
                        <span class="divider-center"></span>
                    </h2>
                    <a href="menu_inscripciones.php" class="btn btn-link position-absolute url_hiden" style="right: 0; top: 50%; transform: translateY(-50%); color: #004179">Regresar</a>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 pr-lg-0 whitebox animate__animated animate__fadeInUp">
                    <div class="widget logincontainer">
                        <!-- Filtros -->
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <div class="form-group bottom20">
                                    <label class="required">Buscar folio:</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="buscar_folio" placeholder="Ingrese el folio a buscar">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button" id="btn_buscar">Buscar</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="curso-nombre">Curso: Excel básico</div>
                            </div>
                        </div>

                        <!-- Formulario de inscripción -->
                        <form id="formInscripcion">
                            <!-- Datos personales -->
                            <h5 class="form-section-title">Datos personales</h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Apellido paterno</label>
                                        <input type="text" class="form-control" name="apellido_paterno" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Apellido materno</label>
                                        <input type="text" class="form-control" name="apellido_materno">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Nombre(s)</label>
                                        <input type="text" class="form-control" name="nombres" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Correo electrónico</label>
                                        <input type="email" class="form-control" name="email" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>CURP</label>
                                        <input type="text" class="form-control" name="curp" placeholder="Ingrese CURP">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>RFC</label>
                                        <input type="text" class="form-control" name="rfc" placeholder="Ingrese RFC">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Teléfono móvil</label>
                                        <input type="tel" class="form-control" name="telefono_movil" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Teléfono particular</label>
                                        <input type="tel" class="form-control" name="telefono_particular" placeholder="Ingrese teléfono">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Procedencia y descuentos -->
                            <h5 class="form-section-title">Procedencia y descuentos</h5>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>Tipo de pago/descuento</label>
                                        <select class="form-control" name="tipo_descuento" id="tipo_descuento">
                                            <option value="" selected disabled hidden>Seleccione opción</option>
                                            <option value="particular">Particular</option>
                                            <option value="unam20">Comunidad UNAM 20%</option>
                                            <option value="instituciones20">Otra institución educativa de incorporación UNAM e instituciones educativas con reconocimiento oficial de la SEP 20%</option>
                                            <option value="exalumno20">Exalumno o egresado UNAM 20%</option>
                                            <option value="mayores20">Adultos mayores y jubilados 20%</option>
                                            <option value="institucion20">Personal de una misma Institución 20%</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4" id="comprobante-descuento-container">
                                    <div class="form-group">
                                        <label>Comprobante de descuento</label>
                                        <button type="button" class="btn btn-secondary btn-block btn-adjuntar">
                                            <i class="fas fa-paperclip"></i> Adjuntar archivo
                                        </button>
                                        <input type="file" id="comprobante_descuento" style="display: none;">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Cómo se enteró -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>¿Cómo se enteró del curso?</label>
                                        <select class="form-control" name="como_se_entero">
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
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Forma de pago</label>
                                        <select class="form-control" name="forma_pago">
                                            <option value="" selected disabled hidden>Seleccione forma de pago</option>
                                            <option value="linea">Pago en línea con tarjeta de crédito o débito (excepto American Express). Se enviará correo electrónico con la liga para realizar su pago.</option>
                                            <option value="bbva">App o sitio Web del Banco BBVA, mediante opción "Pago de Servicios" Sólo cuentahabientes de Banco BBVA. Se enviará vía correo electrónico una ficha referenciada.</option>
                                            <option value="deposito">Depósito bancario en efectivo en BBVA. Se enviará una ficha referenciada</option>
                                            <option value="sede">Pago en Sede Ciudad Universitaria con tarjeta de crédito o débito (excepto American Express). Acudir de lunes a viernes de 09:00 a 18:30 hrs.</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Factura -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>¿Requiere factura?</label>
                                        <select class="form-control" name="requiere_factura" id="requiere_factura">
                                            <option value="" selected disabled hidden>Seleccione opción</option>
                                            <option value="si">Sí</option>
                                            <option value="no">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6" id="constancia-fiscal-container">
                                    <div class="form-group">
                                        <label>Constancia de situación fiscal</label>
                                        <button type="button" class="btn btn-secondary btn-block btn-adjuntar">
                                            <i class="fas fa-paperclip"></i> Adjuntar archivo
                                        </button>
                                        <input type="file" id="constancia_fiscal" style="display: none;">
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
                                            <option value="no">NO APLICA</option>
                                            <option value="stunam">STUNAM</option>
                                            <option value="aapaunam">AAPAUNAM</option>
                                            <option value="interna">Interna</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6" id="formato-beca-container">
                                    <div class="form-group">
                                        <label>Formato de beca</label>
                                        <button type="button" class="btn btn-secondary btn-block btn-adjuntar">
                                            <i class="fas fa-paperclip"></i> Adjuntar archivo
                                        </button>
                                        <input type="file" id="formato_beca" style="display: none;">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Botones de acción -->
                            <div class="row mt-4">
                                <div class="col-md-12 text-right">
                                    <button type="reset" class="btn btn-secondary">Limpiar</button>
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="space">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-sm-12 text-center">
                    <p class="mb-0">© 2024 DGTIC - UNAM. Todos los derechos reservados.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="../libs/bootstrap5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/jquery.min.js"></script>
    <script src="../js/theme-vendors.min.js"></script>
    <script src="../js/main.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
        $(document).ready(function() {
            // Función para manejar la visibilidad del comprobante de descuento
            function handleDescuentoVisibility() {
                const tipoDescuento = $('#tipo_descuento').val();
                const comprobanteContainer = $('#comprobante-descuento-container');
                
                if (tipoDescuento === 'particular') {
                    comprobanteContainer.addClass('hidden-field');
                } else {
                    comprobanteContainer.removeClass('hidden-field');
                }
            }

            // Función para manejar la visibilidad de la constancia fiscal
            function handleFacturaVisibility() {
                const requiereFactura = $('#requiere_factura').val();
                const facturaContainer = $('#constancia-fiscal-container');
                
                if (requiereFactura === 'si') {
                    facturaContainer.removeClass('hidden-field');
                } else {
                    facturaContainer.addClass('hidden-field');
                }
            }

            // Función para manejar la visibilidad del formato de beca - CORREGIDA
            function handleBecaVisibility() {
                const solicitarBeca = $('#solicitar_beca').val();
                const becaContainer = $('#formato-beca-container');
                
                // Ocultar solo cuando sea "NO APLICA" o no haya selección
                if (solicitarBeca === 'no' || !solicitarBeca) {
                    becaContainer.addClass('hidden-field');
                } else {
                    becaContainer.removeClass('hidden-field');
                }
            }

            // Eventos para los selectores
            $('#tipo_descuento').on('change', handleDescuentoVisibility);
            $('#requiere_factura').on('change', handleFacturaVisibility);
            $('#solicitar_beca').on('change', handleBecaVisibility);

            // Inicializar visibilidad al cargar la página
            handleDescuentoVisibility();
            handleFacturaVisibility();
            handleBecaVisibility();

            // Manejar clic en botones de adjuntar archivo
            $('.btn-adjuntar').click(function() {
                var inputId = $(this).closest('.form-group').find('input[type="file"]').attr('id');
                $('#' + inputId).click();
            });
            
            // Manejar cambio en inputs de archivo
            $('input[type="file"]').change(function() {
                var fileName = $(this).val().split('\\').pop();
                if(fileName) {
                    $(this).prev('.btn-adjuntar').html('<i class="fas fa-paperclip"></i> ' + fileName);
                }
            });
            
            // Validar formulario antes de enviar
            $('#formInscripcion').submit(function(e) {
                e.preventDefault();
                
                // Validar campos requeridos
                var isValid = true;
                $(this).find('[required]').each(function() {
                    if($(this).val() === '') {
                        $(this).addClass('is-invalid');
                        isValid = false;
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });
                
                if(isValid) {
                    // Aquí puedes agregar el código para enviar el formulario
                    alert('Formulario válido, listo para enviar');
                    // this.submit();
                } else {
                    alert('Por favor complete todos los campos requeridos');
                }
            });
            
            // Manejar búsqueda de folio
            $('#btn_buscar').click(function() {
                var folio = $('#buscar_folio').val();
                if(folio) {
                    // Aquí puedes agregar la lógica para buscar el folio
                    alert('Buscando folio: ' + folio);
                } else {
                    alert('Por favor ingrese un folio para buscar');
                }
            });
        });
    </script>
</body>
</html>