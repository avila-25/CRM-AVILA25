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

// Datos de la petición 
$id = $_REQUEST["id_usuario"];
$nombre = $_REQUEST["nombre"]; 
$apellido_pat = $_REQUEST["ape_paterno"]; 
$apellido_mat = $_REQUEST["ape_materno"];
$curp = $_REQUEST["curp"]; 
$correo = $_REQUEST["email"]; 
$activo = $_REQUEST["activo"];              //Puede ser 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
$usuario = $_REQUEST["user"];

// Revisamos si el CURP existe en la BD
$stmt = $mysqli->prepare("SELECT u.curp, u.id_usuario FROM usuarios u WHERE u.curp = ?");
$stmt->bind_param("s", $curp);
$stmt->execute();
$stmt->store_result();
$num = $stmt->num_rows;
$stmt->bind_result($curp_result, $id_usuario_result);
$stmt->fetch();


/*
if($num == 0){                  //VErificando si el CURP no existe en BD
    if(!correoExisteBD($correo)){
        if(!usuarioExisteBD($usuario)){

                $mysqli->begin_transaction(); 
                try {
                    // Actualiza en tabla usuarios 
                    $stmt_4 = $mysqli->prepare("UPDATE usuarios  
                                                SET nombre = ?, ape_paterno = ?, ape_materno = ?, curp = ?, correo = ?, usuario = ?, activo = ?
                                                WHERE id_usuario  = ?");
                    $stmt_4->bind_param('sssssssi', $nombre, $apellido_pat, $apellido_mat, $curp, $correo, $usuario, $activo, $id);

                    if (!$stmt_4->execute()) {
                        throw new Exception("Error al actualizar el usuario.");
                    }
                    $stmt_4->close();

                    // Si no hay errores se agrega el usuario
                    $mysqli->commit();
                    $resp["estatus"] = true;
                    $resp["mensaje"] = "Usuario actualizado exitosamente";
                } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
                    $mysqli->rollback();
                    $resp["estatus"] = false;
                    $resp["mensaje"] = "error: " . $e->getMessage();
                }

        } else {
            $resp["estatus"] = false;
            $resp["mensaje"] = "usuario_existe";
        }
    } else {
        $resp["estatus"] = false;
        $resp["mensaje"] = "correo_existe";
    }
} else {

    if($id_usuario_result == $id){               //El curp del usuario es el midmo que aparece en la BD
        $stmt->close();
        if(!correoExisteBD($correo)){
            if(!usuarioExisteBD($usuario)){

                $mysqli->begin_transaction(); 
                try {
                    // Actualiza en tabla usuarios 
                    $stmt_4 = $mysqli->prepare("UPDATE usuarios  
                                                SET nombre = ?, ape_paterno = ?, ape_materno = ?, curp = ?, correo = ?, usuario = ?, activo = ?
                                                WHERE id_usuario  = ?");
                    $stmt_4->bind_param('sssssssi', $nombre, $apellido_pat, $apellido_mat, $curp, $correo, $usuario, $activo, $id);

                    if (!$stmt_4->execute()) {
                        throw new Exception("Error al actualizar el usuario.");
                    }
                    $stmt_4->close();

                    // Si no hay errores se agrega el usuario
                    $mysqli->commit();
                    $resp["estatus"] = true;
                    $resp["mensaje"] = "Usuario actualizado exitosamente";
                } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
                    $mysqli->rollback();
                    $resp["estatus"] = false;
                    $resp["mensaje"] = "error: " . $e->getMessage();
                }

            } else {
                $resp["estatus"] = false;
                $resp["mensaje"] = "usuario_existe";
            }
        } else {
            $resp["estatus"] = false;
            $resp["mensaje"] = "correo_existe";
        }

    }else{
        $resp["estatus"] = false;
        $resp["mensaje"] = "curp_existe";
    }
            

}
*/






$existeCorreo = correoExisteBD($correo);
$existeUsuario = usuarioExisteBD($usuario);

if($num == 0){                  //VErificando si el CURP no existe en BD
    if ($existeCorreo) {
            $idCorreoEncontrado = getIdUsuarioPorCorreo($correo);
            if ($idCorreoEncontrado !== null && (int)$idCorreoEncontrado !== (int)$id) {
                // El correo existe y pertenece a otro usuario distinto del que quieres actualizar
                $resp["estatus"] = false;
                $resp["mensaje"] = "correo_existe";
            }else if ($existeUsuario) {
                $idUsuarioEncontrado = getIdUsuarioPorUsuario($usuario);
                if ($idUsuarioEncontrado !== null && (int)$idUsuarioEncontrado !== (int)$id) {
                    // El usuario existe y pertenece a otro usuario distinto del que quieres actualizar
                    $resp["estatus"] = false;
                    $resp["mensaje"] = "usuario_existe";
                    echo json_encode($resp);
                    exit;
                }else{      // Se actualiza el usuario en BD
                    $mysqli->begin_transaction(); 
                    try {
                        // Actualiza en tabla usuarios 
                        $stmt_4 = $mysqli->prepare("UPDATE usuarios SET nombre = ?, ape_paterno = ?, ape_materno = ?, curp = ?, usuario = ?, correo = ?, activo = ?
                                                    WHERE id_usuario  = ?");
                        $stmt_4->bind_param('sssssssi', $nombre, $apellido_pat, $apellido_mat, $curp, $usuario, $correo, $activo, $id);

                        if (!$stmt_4->execute()) {
                            throw new Exception("Error al actualizar el usuario.");
                        }
                        $stmt_4->close();

                        // Si no hay errores se agrega el usuario
                        $mysqli->commit();
                        $resp["estatus"] = true;
                        $resp["mensaje"] = "Usuario actualizado exitosamente";
                    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
                        $mysqli->rollback();
                        $resp["estatus"] = false;
                        $resp["mensaje"] = "error: " . $e->getMessage();
                    }
                }
            }else{
                $mysqli->begin_transaction(); 
                try {
                    // Actualiza en tabla usuarios 
                    $stmt_4 = $mysqli->prepare("UPDATE usuarios SET nombre = ?, ape_paterno = ?, ape_materno = ?, curp = ?, usuario = ?, correo = ?, activo = ?
                                                WHERE id_usuario  = ?");
                    $stmt_4->bind_param('sssssssi', $nombre, $apellido_pat, $apellido_mat, $curp, $usuario, $correo, $activo, $id);

                    if (!$stmt_4->execute()) {
                        throw new Exception("Error al actualizar el usuario.");
                    }
                    $stmt_4->close();

                    // Si no hay errores se agrega el usuario
                    $mysqli->commit();
                    $resp["estatus"] = true;
                    $resp["mensaje"] = "Usuario actualizado exitosamente";
                } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
                    $mysqli->rollback();
                    $resp["estatus"] = false;
                    $resp["mensaje"] = "error: " . $e->getMessage();
                }
            }
        }else if ($existeUsuario) {
            $idUsuarioEncontrado = getIdUsuarioPorUsuario($usuario);
            if ($idUsuarioEncontrado !== null && (int)$idUsuarioEncontrado !== (int)$id) {
                // El usuario existe y pertenece a otro usuario distinto del que quieres actualizar
                $resp["estatus"] = false;
                $resp["mensaje"] = "usuario_existe 4";
                echo json_encode($resp);
                exit;
            }else{      // Se actualiza el usuario en BD
                $mysqli->begin_transaction(); 
                try {
                    // Actualiza en tabla usuarios 
                    $stmt_4 = $mysqli->prepare("UPDATE usuarios SET nombre = ?, ape_paterno = ?, ape_materno = ?, curp = ?, usuario = ?, correo = ?, activo = ?
                                                WHERE id_usuario  = ?");
                    $stmt_4->bind_param('sssssssi', $nombre, $apellido_pat, $apellido_mat, $curp, $usuario, $correo, $activo, $id);

                    if (!$stmt_4->execute()) {
                        throw new Exception("Error al actualizar el usuario.");
                    }
                    $stmt_4->close();

                    // Si no hay errores se agrega el usuario
                    $mysqli->commit();
                    $resp["estatus"] = true;
                    $resp["mensaje"] = "Usuario actualizado exitosamente";
                } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
                    $mysqli->rollback();
                    $resp["estatus"] = false;
                    $resp["mensaje"] = "error: " . $e->getMessage();
                }
            }
        } else {
            $mysqli->begin_transaction(); 
            try {
                // Actualiza en tabla usuarios 
                $stmt_4 = $mysqli->prepare("UPDATE usuarios SET nombre = ?, ape_paterno = ?, ape_materno = ?, curp = ?, usuario = ?, correo = ?, activo = ?
                                            WHERE id_usuario  = ?");
                $stmt_4->bind_param('sssssssi', $nombre, $apellido_pat, $apellido_mat, $curp, $usuario, $correo, $activo, $id);

                if (!$stmt_4->execute()) {
                    throw new Exception("Error al actualizar el usuario.");
                }
                $stmt_4->close();

                // Si no hay errores se agrega el usuario
                $mysqli->commit();
                $resp["estatus"] = true;
                $resp["mensaje"] = "Usuario actualizado exitosamente";
            } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
                $mysqli->rollback();
                $resp["estatus"] = false;
                $resp["mensaje"] = "error: " . $e->getMessage();
            }
        }

} else {

    if($id_usuario_result == $id){               //El curp del usuario es el mismo que aparece en la BD
        $stmt->close();

        if ($existeCorreo) {
            $idCorreoEncontrado = getIdUsuarioPorCorreo($correo);
            if ($idCorreoEncontrado !== null && (int)$idCorreoEncontrado !== (int)$id) {
                // El correo existe y pertenece a otro usuario distinto del que quieres actualizar
                $resp["estatus"] = false;
                $resp["mensaje"] = "correo_existe";
            }else if ($existeUsuario) {
                $idUsuarioEncontrado = getIdUsuarioPorUsuario($usuario);
                if ($idUsuarioEncontrado !== null && (int)$idUsuarioEncontrado !== (int)$id) {
                    // El usuario existe y pertenece a otro usuario distinto del que quieres actualizar
                    $resp["estatus"] = false;
                    $resp["mensaje"] = "usuario_existe";
                    echo json_encode($resp);
                    exit;
                }else{      // Se actualiza el usuario en BD
                    $mysqli->begin_transaction(); 
                    try {
                        // Actualiza en tabla usuarios 
                        $stmt_4 = $mysqli->prepare("UPDATE usuarios SET nombre = ?, ape_paterno = ?, ape_materno = ?, curp = ?, usuario = ?, correo = ?, activo = ?
                                                    WHERE id_usuario  = ?");
                        $stmt_4->bind_param('sssssssi', $nombre, $apellido_pat, $apellido_mat, $curp, $usuario, $correo, $activo, $id);

                        if (!$stmt_4->execute()) {
                            throw new Exception("Error al actualizar el usuario.");
                        }
                        $stmt_4->close();

                        // Si no hay errores se agrega el usuario
                        $mysqli->commit();
                        $resp["estatus"] = true;
                        $resp["mensaje"] = "Usuario actualizado exitosamente";
                    } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
                        $mysqli->rollback();
                        $resp["estatus"] = false;
                        $resp["mensaje"] = "error: " . $e->getMessage();
                    }
                }
            }else{
                $mysqli->begin_transaction(); 
                try {
                    // Actualiza en tabla usuarios 
                    $stmt_4 = $mysqli->prepare("UPDATE usuarios SET nombre = ?, ape_paterno = ?, ape_materno = ?, curp = ?, usuario = ?, correo = ?, activo = ?
                                                WHERE id_usuario  = ?");
                    $stmt_4->bind_param('sssssssi', $nombre, $apellido_pat, $apellido_mat, $curp, $usuario, $correo, $activo, $id);

                    if (!$stmt_4->execute()) {
                        throw new Exception("Error al actualizar el usuario.");
                    }
                    $stmt_4->close();

                    // Si no hay errores se agrega el usuario
                    $mysqli->commit();
                    $resp["estatus"] = true;
                    $resp["mensaje"] = "Usuario actualizado exitosamente";
                } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
                    $mysqli->rollback();
                    $resp["estatus"] = false;
                    $resp["mensaje"] = "error: " . $e->getMessage();
                }
            }
        }else if ($existeUsuario) {
            $idUsuarioEncontrado = getIdUsuarioPorUsuario($usuario);
            if ($idUsuarioEncontrado !== null && (int)$idUsuarioEncontrado !== (int)$id) {
                // El usuario existe y pertenece a otro usuario distinto del que quieres actualizar
                $resp["estatus"] = false;
                $resp["mensaje"] = "usuario_existe 4";
                echo json_encode($resp);
                exit;
            }else{      // Se actualiza el usuario en BD
                $mysqli->begin_transaction(); 
                try {
                    // Actualiza en tabla usuarios 
                    $stmt_4 = $mysqli->prepare("UPDATE usuarios SET nombre = ?, ape_paterno = ?, ape_materno = ?, curp = ?, usuario = ?, correo = ?, activo = ?
                                                WHERE id_usuario  = ?");
                    $stmt_4->bind_param('sssssssi', $nombre, $apellido_pat, $apellido_mat, $curp, $usuario, $correo, $activo, $id);

                    if (!$stmt_4->execute()) {
                        throw new Exception("Error al actualizar el usuario.");
                    }
                    $stmt_4->close();

                    // Si no hay errores se agrega el usuario
                    $mysqli->commit();
                    $resp["estatus"] = true;
                    $resp["mensaje"] = "Usuario actualizado exitosamente";
                } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
                    $mysqli->rollback();
                    $resp["estatus"] = false;
                    $resp["mensaje"] = "error: " . $e->getMessage();
                }
            }
        } else {
            $mysqli->begin_transaction(); 
            try {
                // Actualiza en tabla usuarios 
                $stmt_4 = $mysqli->prepare("UPDATE usuarios SET nombre = ?, ape_paterno = ?, ape_materno = ?, curp = ?, usuario = ?, correo = ?, activo = ?
                                            WHERE id_usuario  = ?");
                $stmt_4->bind_param('sssssssi', $nombre, $apellido_pat, $apellido_mat, $curp, $usuario, $correo, $activo, $id);

                if (!$stmt_4->execute()) {
                    throw new Exception("Error al actualizar el usuario.");
                }
                $stmt_4->close();

                // Si no hay errores se agrega el usuario
                $mysqli->commit();
                $resp["estatus"] = true;
                $resp["mensaje"] = "Usuario actualizado exitosamente";
            } catch (Exception $e) { // Si hay algún error se realiza un rollback en la transacción
                $mysqli->rollback();
                $resp["estatus"] = false;
                $resp["mensaje"] = "error: " . $e->getMessage();
            }
        }
    }else{
        $resp["estatus"] = false;
        $resp["mensaje"] = "curp_existe";
    }
}







function getIdUsuarioPorCorreo($correo) {
    global $mysqli;
    $stmt = $mysqli->prepare("SELECT id_usuario FROM usuarios WHERE correo = ? LIMIT 1");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $stmt->bind_result($id_usuario);
    if ($stmt->fetch()) {
        $stmt->close();
        return $id_usuario;
    } else {
        $stmt->close();
        return null;
    }
}

function getIdUsuarioPorUsuario($usuario) {
    global $mysqli;
    $stmt = $mysqli->prepare("SELECT id_usuario FROM usuarios WHERE usuario = ? LIMIT 1");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->bind_result($id_usuario);
    if ($stmt->fetch()) {
        $stmt->close();
        return $id_usuario;
    } else {
        $stmt->close();
        return null;
    }
}






function usuarioExisteBD($usuario){
    global $mysqli;
    $stmt_2 = $mysqli->prepare("SELECT id_usuario FROM usuarios WHERE usuario = ? LIMIT 1");
    $stmt_2->bind_param("s", $usuario);
    $stmt_2->execute();
    $stmt_2->store_result();
    $num = $stmt_2->num_rows;
    $stmt_2->close();
    return $num > 0;
}

function correoExisteBD($correo){
    global $mysqli;
    $stmt_2 = $mysqli->prepare("SELECT id_usuario FROM usuarios WHERE correo = ? LIMIT 1");
    $stmt_2->bind_param("s", $correo);
    $stmt_2->execute();
    $stmt_2->store_result();
    $value = $stmt_2->num_rows;
    $stmt_2->close();
    return $value > 0;
}


echo json_encode($resp);


?>