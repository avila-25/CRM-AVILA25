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
$id_folio = $_POST["id_folio"]; 
$apellido_paterno = $_POST["apellido_paterno"]; 
$apellido_materno = $_POST["apellido_materno"];
$nombres = $_POST["nombres"];   
$email = $_POST["email"];
$curp = $_POST["curp"];
$rfc = $_POST["rfc"]; 
$telefono_movil = $_POST["telefono_movil"];
$telefono_particular = $_POST["telefono_particular"];
$tipo_descuento = $_POST["tipo_descuento"];
$medio_difusion = $_POST["medio_difusion"];
$forma_pago = $_POST["forma_pago"];
$factura = $_POST["factura"];
$beca = $_POST["beca"]; 
$pago = $_POST["pago"]; 

$nom_tmp_file_descuento = $_FILES['file_descuento']['tmp_name'];                            //Obteniendo nombre temporal del archivo
$nom_tmp_file_constancia_fisica = $_FILES['file_constancia_fiscal']['tmp_name'];           
$nom_tmp_file_beca = $_FILES['file_beca']['tmp_name'];      

//$resp["estatus"] = false;
//$resp["mensaje"] = "NOMBRE TEMPORAL ARCHIVO -> ".$nom_tmp_file_descuento. " ES VACIO -> ".empty($nom_tmp_file_descuento);


//Query para buscar particpante de alumno
$stmt_1 = $mysqli->prepare("SELECT id_participante 
                            FROM participantes 
                            WHERE curp = ?"); 
$stmt_1->bind_param("s", $curp);
$stmt_1->execute(); 
$result = $stmt_1->get_result();
$stmt_1->close(); 

if($result->num_rows > 0) {   //Si existe el participante en BD    
        $row = $result->fetch_assoc();
        $id_participante = $row["id_participante"];   

        $mysqli->begin_transaction();
            try {  
                
                //$targetPath = '../crm/documentos/cursos_extracurricular/'.$id_user.'_'.$row["id_curso_extracurricular"].'_curso_extra_'.$nom_user.'.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
                //move_uploaded_file($file_nom_tmp, $targetPath);                     //Moviendo archivo temporal a directorio de Servidor

                //Query para buscar inscripcion en BD 
                /*
                $stmt_2 = $mysqli->prepare("SELECT folio
                                            FROM inscripciones_diplomados 
                                            WHERE fk_id_participante = ? AND folio = ?"); 
                $stmt_2->bind_param("ii", $id_participante, $id_folio);
                */


                $stmt_2 = $mysqli->prepare("SELECT folio
                                            FROM inscripciones_diplomados
                                            WHERE fk_id_participante = ? AND folio = ?"); 
                $stmt_2->bind_param("ii", $id_participante, $id_folio);
                $stmt_2->execute();
                $result_2 = $stmt_2->get_result(); 
                $stmt_2->close();
 
                if($result_2->num_rows > 0) {   //Si existe el inscripcion en BD  
                            $resp["estatus"] = false;
                            $resp["mensaje"] = "El participante ya fue registrado previamente a este diplomado o módulo de folio ".$id_folio.", favor de verificarlo.";
                }else{
                    // Inserta inscripcion_curso en BD
                    $stmt_3 = $mysqli->prepare("INSERT INTO inscripciones_diplomados (folio, fk_id_participante, tipo_pago, enterado, forma_pago, factura, beca, pagado) VALUES(?,?,?,?,?,?,?,?)");
                    $stmt_3->bind_param('ssssssss', $id_folio, $id_participante, $tipo_descuento, $medio_difusion, $forma_pago, $factura, $beca, $pago);

                    if (!$stmt_3->execute()) {
                        throw new Exception("Error al insertar la información de inscripcíón, favor de notificar al administrador");
                    }

                    
                    $id_registro = $mysqli->insert_id;
                    $stmt_3->close();            
                    $mysqli->commit();

                        $targetPath_descuento = '../../documentos/inscripciones/descuentos_diplomados/'.$id_registro.'_descuento.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
                        $resultado = move_uploaded_file($nom_tmp_file_descuento, $targetPath_descuento);                                                                                        //Moviendo archivo temporal a directorio de Servidor

                        $resultado = $targetPath_constancia = '../../documentos/inscripciones/constancia_fiscal_diplomados/'.$id_registro.'_rfc.pdf';       
                        move_uploaded_file($nom_tmp_file_constancia_fisica, $targetPath_constancia);

                        $resultado = $targetPath_becas = '../../documentos/inscripciones/becas_diplomados/'.$id_registro.'_beca.pdf';       
                        move_uploaded_file($nom_tmp_file_beca, $targetPath_becas);

                    $resp["estatus"] = true;
                    $resp["mensaje"] = "Participante inscrito exitosamente al diplomado folio ".$id_folio;
                }

                 
            } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
                $mysqli->rollback();
                $resp["estatus"] = false;
                $resp["mensaje"] = "error: " . $e->getMessage();
            } 

}else{             //No existe particpaonte en BD
 
    try {  
        // Insert participante en BD
        $stmt_4 = $mysqli->prepare("INSERT INTO participantes (nombre, apellido_paterno, apellido_materno, correo, curp, rfc, celular, particular) VALUES(?,?,?,?,?,?,?,?)");
        $stmt_4->bind_param('ssssssss', $nombres, $apellido_paterno, $apellido_materno, $email, $curp, $rfc, $telefono_movil, $telefono_particular);

        if (!$stmt_4->execute()) {
            throw new Exception("Error al insertar la información del participante, favor de notificar al administrador");
        }

        $id_participante = $mysqli->insert_id;
        $stmt_4->close();            
        $mysqli->commit();

            // Insert inscripcion_curso en BD
            $stmt_5 = $mysqli->prepare("INSERT INTO inscripciones_diplomados (folio, fk_id_participante, tipo_pago, enterado, forma_pago, factura, beca, pagado) VALUES(?,?,?,?,?,?,?,?)");
            $stmt_5->bind_param('ssssssss', $id_folio, $id_participante, $tipo_descuento, $medio_difusion, $forma_pago, $factura, $beca, $pago);

            if (!$stmt_5->execute()) {
                throw new Exception("Error al insertar la información de inscripcíón, favor de notificar al administrador");
            }

            $id_registro = $mysqli->insert_id;
            $stmt_5->close();            
            $mysqli->commit();

                if(!empty($nom_tmp_file_descuento)){    //Cargaron archivo
                    $targetPath_descuento = '../../documentos/inscripciones/descuentos_diplomados/'.$id_registro.'_descuento.pdf';         //Generando ruta y nombre del archivo donde se guardará el archivo
                    $resultado = move_uploaded_file($nom_tmp_file_descuento, $targetPath_descuento);     
                }

                if(!empty($nom_tmp_file_constancia_fisica)){    //Cargaron archivo
                    $resultado = $targetPath_constancia = '../../documentos/inscripciones/constancia_fiscal_diplomados/'.$id_registro.'_rfc.pdf';       
                    move_uploaded_file($nom_tmp_file_constancia_fisica, $targetPath_constancia);  
                }

                if(!empty($nom_tmp_file_beca)){    //Cargaron archivo
                    $resultado = $targetPath_becas = '../../documentos/inscripciones/becas_diplomados/'.$id_registro.'_beca.pdf';       
                    move_uploaded_file($nom_tmp_file_beca, $targetPath_becas);
                }

            $resp["estatus"] = true;
            $resp["mensaje"] = "Participante inscrito exitosamente al diplomado o módulo de folio ".$id_folio;
            

    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
        $mysqli->rollback();
        $resp["estatus"] = false;
        $resp["mensaje"] = "error: " . $e->getMessage();
    } 
}
 
echo json_encode($resp);
?>