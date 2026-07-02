<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
 
require '../conexion.php';
require '../funciones.php';
require '../var_sesion.php';

global $id_user, $nom_user, $rol_user; 
 
//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 3 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){
    header("Location: ../../index.php");
    die();
}

global $mysqli; 
$resp = [];

// Datos de la solicitud 
$id_inscripcion = $_POST["id_inscripcion"];
$id_participante = $_POST["id_participante"]; 
$apellido_paterno = $_POST["apellido_paterno"]; 
$apellido_materno = $_POST["apellido_materno"];
$nombres = $_POST["nombres"];   
$email = $_POST["email"];
//$curp = $_POST["curp"];
$rfc = $_POST["rfc"]; 
$telefono_movil = $_POST["telefono_movil"];
$telefono_particular = $_POST["telefono_particular"];

$tipo_descuento = $_POST["tipo_descuento"];
$medio_difusion = $_POST["medio_difusion"];
$forma_pago = $_POST["forma_pago"];
$factura = $_POST["factura"];
$beca = $_POST["beca"]; 
$pago = $_POST["pago"]; 
$recursador = $_POST["recursador"]; 
$costo_recursar = $_POST["costo_recursar"]; 
$temporal = $_POST["temporal"];
$contacto = $_POST["contacto"];
$contacto = ($contacto == 0) ? null : $contacto;  //Si es 0 (ninguno) se guarda como null en BD
if(empty($costo_recursar)){
    $costo_recursar = 0;
}
$observaciones = $_POST["observaciones"]; 

$nom_tmp_file_descuento = $_FILES['file_descuento']['tmp_name'];                            //Obteniendo nombre temporal del archivo
$nom_tmp_file_constancia_fisica = $_FILES['file_constancia_fiscal']['tmp_name'];           
$nom_tmp_file_beca = $_FILES['file_beca']['tmp_name'];  

$mysqli->begin_transaction(); 

/*
    //Query para buscar participante y obtener nombre completo antes de realizar la modidicacion 
    $stmt = $mysqli->prepare("SELECT nombre, apellido_paterno, apellido_materno
                                FROM participantes 
                                WHERE id_participante = ?"); 
    $stmt->bind_param("s", $id_participante);
    $stmt->execute(); 
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close(); 

    $nombre_anterior = $row["nombre"];   
    $apellido_pat_anterior = $row["apellido_paterno"]; 
    $apellido_mat_anterior = $row["apellido_materno"]; 
*/

    try {
        // Actualizar en tabla participantes 
        $stmt_1 = $mysqli->prepare("UPDATE participantes
                                    SET nombre = ?, apellido_paterno = ?, apellido_materno = ?, correo = ?, rfc = ?, celular = ?, particular = ?
                                    WHERE id_participante  = ?");
        $stmt_1->bind_param('sssssssi', $nombres, $apellido_paterno, $apellido_materno, $email, $rfc, $telefono_movil, $telefono_particular, $id_participante);

        if (!$stmt_1->execute()) {
            throw new Exception("Error al actualizar al participante -> ".$stmt_1->error);
        }else{
            $stmt_1->close();

            
            // Actualizar inscripcion_curso en BD
            $stmt_2 = $mysqli->prepare("UPDATE inscripciones_diplomados
                                        SET tipo_pago = ?, enterado = ?, forma_pago = ?, factura = ?, beca = ?, pagado = ?, recursador = ?, costo_recursador = ?, observaciones = ?, temporal = ?, contacto_id = ?
                                        WHERE id_inscripciones_diplomados  = ?");
            $stmt_2->bind_param('ssssssssssii', $tipo_descuento, $medio_difusion, $forma_pago, $factura, $beca, $pago, $recursador, $costo_recursar, $observaciones, $temporal, $contacto, $id_inscripcion);

            if (!$stmt_2->execute()) {
                throw new Exception("Error al actualizar la información de inscripcion, favor de notificar al administrador");
            }

            $stmt_2->close();            
            $mysqli->commit();

                //Validando archivo de descuento
                if($tipo_descuento === "Particular"){                   //Si no tiene archivo de descuento
                    $targetPath_descuento = '../../documentos/inscripciones/descuentos_diplomados/'.$id_inscripcion.'_descuento.pdf';         //Generando ruta de archivo
                   
                    if (file_exists($targetPath_descuento)) {        // Verificar que el archivo exista antes de eliminarlo
                        if (!unlink($targetPath_descuento)) {        //Eliminando archivo
                            $resp["estatus"] = false;
                            $resp["mensaje"] = "Error al intentar registrar el archivo de descuento, favor de intentarlo de nuevo.";
                            die("Error: No se pudo eliminar el archivo de descuento");
                        }
                    } 
                }else{    //Eligio descuento
                    $targetPath_descuento = '../../documentos/inscripciones/descuentos_diplomados/'.$id_inscripcion.'_descuento.pdf';                                //Generando ruta y nombre del archivo donde se guardará el archivo
                    move_uploaded_file($nom_tmp_file_descuento, $targetPath_descuento);                                                                   //Moviendo archivo temporal a directorio de Servidor
                }

    
                //Validando archivo de constancia_fiscal
                if($factura === "No"){
                    $targetPath_constancia = '../../documentos/inscripciones/constancia_fiscal_doplomados/'.$id_inscripcion.'_rfc.pdf';     
                    
                    if (file_exists($targetPath_constancia)) {       // Verificar que el archivo exista antes de eliminarlo
                        if (!unlink($targetPath_constancia)) {
                            $resp["estatus"] = false;
                            $resp["mensaje"] = "Error al intentar registrar el archivo de constancia fiscal, favor de intentarlo de nuevo.";
                            die("Error: No se pudo eliminar el archivo de constancia fiscal");
                        }
                    } else { //no existe el archivo
                        move_uploaded_file($nom_tmp_file_descuento, $targetPath_constancia);                                                                                        //Moviendo archivo temporal a directorio de Servidor
                    }
                }else{    
                    $targetPath_constancia = '../../documentos/inscripciones/constancia_fiscal_diplomados/'.$id_inscripcion.'_rfc.pdf';       
                    move_uploaded_file($nom_tmp_file_constancia_fisica, $targetPath_constancia);   
                }

                //Validando archivo de becas
                if($factura === "No"){
                    $targetPath_becas = '../../documentos/inscripciones/becas_diplomados/'.$id_inscripcion.'_beca.pdf';   
                    
                    if (file_exists($targetPath_becas)) {       // Verificar que el archivo exista antes de eliminarlo
                        if (!unlink($targetPath_becas)) {
                            $resp["estatus"] = false;
                            $resp["mensaje"] = "Error al intentar registrar el archivo de constancia fiscal, favor de intentarlo de nuevo.";
                            die("Error: No se pudo eliminar el archivo de constancia fiscal");
                        }
                    } else { //no existe el archivo
                        move_uploaded_file($nom_tmp_file_beca, $targetPath_becas);                                                                                     //Moviendo archivo temporal a directorio de Servidor
                    }
                }else{    
                    $targetPath_becas = '../../documentos/inscripciones/becas_diplomados/'.$id_inscripcion.'_beca.pdf';       
                    move_uploaded_file($nom_tmp_file_beca, $targetPath_becas);  
                }

            $resp["estatus"] = true;
            $resp["mensaje"] = "Datos actualizados exitosamente";
            
        }

    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
    }

echo json_encode($resp);
?>