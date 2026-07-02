<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
 
//Desactiva todos las notificaciones de error de PHP
//error_reporting(0);

require '../../class/conexion.php';
require '../../class/funciones.php'; 
require '../../class/var_sesion.php';

global $id_user; 
global $nom_user;   
global $rol_user;
global $mysqli; 

//Tipos de roll de usuario -> 1 = Administrador, 2 = Control Esc, 3 = Informes, 4 = participantes, 5 = Exp Especialistas, 6 = Coordinación, 7 = Dirección, 8 = Responsable Catalogo
if($id_user == null || $id_user == '' || $nom_user == null || $nom_user == '' || $rol_user == null || $rol_user == '' || $rol_user == 2 || $rol_user == 4 || $rol_user == 5 || $rol_user == 6 || $rol_user == 7 || $rol_user == 8){  //Validacion de sesion si es null o vacio
    header("Location: ../index.php");                     //Direccionando a index
    die(); 
}  

$id = $_REQUEST["id"]; 

$filas = '<thead> 
                <tr>
                    <th>Nombre</th>
                    <th>Apellido Paterno</th>
                    <th>Apellido Materno</th>
                    <th>Correo Electrónico</th>
                    <th>Teléfono Móvil</th>
                    <th>Monto a Pagar</th>
                    <th>Pagado</th>
                    <th>Formato de Inscripción</th>
                    <th>Editar</th>
                </tr>
          </thead>
        <tbody> ';

if($result_inscritos = $mysqli->query("SELECT PA.nombre, PA.apellido_paterno, PA.apellido_materno, PA.correo, PA.celular, AD.porcentaje_cuota_particular, ID.tipo_pago, ID.pagado, ID.id_inscripciones_diplomados, ID.beca, ID.recursador, ID.costo_recursador
                                        FROM inscripciones_diplomados AS ID 
                                        INNER JOIN participantes AS PA ON PA.id_participante = ID.fk_id_participante 
                                        INNER JOIN arranque_diplomado AS AD ON AD.folio = ID.folio OR ID.folio = AD.folio_modulo_1
                                                                                                    OR ID.folio = AD.folio_modulo_2
                                                                                                    OR ID.folio = AD.folio_modulo_3
                                                                                                    OR ID.folio = AD.folio_modulo_4
                                                                                                    OR ID.folio = AD.folio_modulo_5
                                                                                                    OR ID.folio = AD.folio_modulo_6
                                                                                                    OR ID.folio = AD.folio_modulo_7
                                                                                                    OR ID.folio = AD.folio_modulo_8
                                                                                                    OR ID.folio = AD.folio_modulo_9
                                                                                                    OR ID.folio = AD.folio_modulo_10
                                                                                                    OR ID.folio = AD.folio_modulo_11
                                                                                                    OR ID.folio = AD.folio_modulo_12
                                                                                                    OR ID.folio = AD.folio_modulo_13
                                                                                                    OR ID.folio = AD.folio_modulo_14
                                                                                                    OR ID.folio = AD.folio_modulo_15
                                                                                                    OR ID.folio = AD.folio_modulo_16
                                                                                                    OR ID.folio = AD.folio_modulo_17
                                                                                                    OR ID.folio = AD.folio_modulo_18
                                                                                                    OR ID.folio = AD.folio_modulo_19
                                                                                                    OR ID.folio = AD.folio_modulo_20
                                        WHERE ID.folio = ".$id.";")){
                                     
    while($fila = $result_inscritos->fetch_assoc()){

        
        //Si tiene beca no se le cobra
        if(!empty($fila["beca"]) && $fila["beca"] != "No"){     //Si tiene beca     
            $monto = '$0.00';
        }else{         //No tiene beca 
            //Si tiene descuento (tipo_pago), se realiza descuento del 20%
            if(!empty($fila["tipo_pago"]) && $fila["tipo_pago"] != "Particular"){        //Si tiene descuento
                $descuento =  $fila["porcentaje_cuota_particular"] * 0.20;
                $monto = $fila["porcentaje_cuota_particular"] - $descuento;
            }else{ 
                $monto = $fila["porcentaje_cuota_particular"];
            }
            $monto = '$' . number_format($monto, 2);
        }

        //Es recursador, entonces se muestra su costo asignado
        if($fila["recursador"] === "Si"){     
            $monto = '$' . number_format($fila["costo_recursador"], 2);
        }

        if($fila["pagado"] == "Si"){
            $pagado = '<td><span class="badge badge-no" style="background-color: #28a745;">Sí</span>';
        }else{
            $pagado = '<td><span class="badge badge-no">No</span>';
        }
        
        $filas = $filas.'<tr>
                         <td>'.$fila["nombre"].'</td>
                         <td>'.$fila["apellido_paterno"].'</td>
                         <td>'.$fila["apellido_materno"].'</td>
                         <td>'.$fila["correo"].'</td>
                         <td>'.$fila["celular"].'</td>
                         <td>'.$monto.'</td>'
                         .$pagado.'
                         <td><button class="btn-descargar">Descargar</button></td>
                         <td><button class="btn-editar" data-toggle="modal" data-target="#editarParticipante" value="'.$fila["id_inscripciones_diplomados"].'" id="btnEditar">Editar</button></td>
                         <tr>';
    }

}else{        //Si la consulta a la BD falla devuelve cero
    $filas = $filas;
}

echo json_encode($filas); 

?>