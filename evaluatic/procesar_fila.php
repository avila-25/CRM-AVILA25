<?php
header('Content-Type: application/json');
$datos = json_decode(file_get_contents('php://input'), true);
$urlbaselimeS = '';
$apiUrl = 'https://evalua.tic.unam.mx/index.php/admin/remotecontrol';
$username = 'mngcuest';
$password = 'M4ngcu3st';

/* 
accion	"crear"
botonId	"btnCrearCuest_2"
experto	"Mtro. Nidia Cendejas Cervnates"
fechaFin	"2025-12-01"
fechaInicio	"2025-11-27"
idUsuario	"23"
modalidad	"videoconferencia"
posicionExperto	"5"
textoOpcion	"Videoconferencia único"
tipoCuest	"365885"
 */
		
$accion = $datos['accion'];
$respuesta = [];
$horaFija = '00:00:00';


//función que abre conexión con Limesurvey
function callLimeSurvey($method, $params = []) {
    global $apiUrl;
    $request = json_encode([
        'method' => $method,
        'params' => $params,
        'id' => 1
    ]);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $request);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    // Ignora errores de certificado solo si es entorno de desarrollo
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);

    if ($response === false) {
        die("❌ Error CURL: " . curl_error($ch));
		
    }
	//echo "<pre>📦 Respuesta cruda:\n" . htmlspecialchars($response) . "</pre>";

    curl_close($ch);
    return json_decode($response, true);
}

$respuesta['mensaje'] = "hola";
$folio = $datos['folio'];
switch ($accion) {
		case 'crear':
            $fechaInicio = $datos['fechaInicio'].' 00:00:00';
            $fechaFin = $datos['fechaFin'].' 00:00:00';
            $originalSurveyId = $datos['tipoCuest']; 
            
            
            /// 1. Obtener session key
            $session = callLimeSurvey('get_session_key', [
                'username' => $username,
                'password' => $password
            ]);
			
			//$respuesta['mensaje'] = '<scripct>alert ("salidos de crear encuesta1".json_encode($session).'json_encode($session).');</script>';

            if (!isset($session['result'])) {
                $respuesta['mensaje'] = "❌ Error al obtener la session key: ". json_encode($session);
                $respuesta['estado'] = false;
                
            }else{

                $sessionKey = $session['result'];
                
                // 2. Obtener título de la encuesta original y desactivar encuesta
                $surveys = callLimeSurvey('list_surveys', [$sessionKey]);
                $tituloOriginal = null;
                
                foreach ($surveys['result'] as $survey) {
                    if ($survey['sid'] == $originalSurveyId) {
                        $tituloOriginal = $survey['surveyls_title'];
                        $estado = $survey['active'];
                        break;
                    }
                }


                if (!$tituloOriginal || $estado==NULL) {
                    $respuesta['mensaje'] = "❌ No se pudo obtener el título o el estado de la encuesta desde list_surveys". $tituloOriginal;
                    $respuesta['estado'] = false;
                    
                }else{
					// 3. Crear nuevo título con fecha
                    $fecha = date('Y-m-d');
                    $nuevoNombre = "Clon{$tituloOriginal}{$fecha}-F{$folio}";
					$respuesta['mensaje'] = $nuevoNombre;
					
					// 4. Copiar encuesta usando copy_survey
                    $copy = callLimeSurvey('copy_survey', [
                        $sessionKey,
                        $originalSurveyId,
                        $nuevoNombre,
                        $nuevoNombre,
                        '',
                        '',
                        '',
                        false,
                        false
                    ]);
					
					 if (!isset($copy['result']['newsid'])) {
                        $respuesta['mensaje'] = "sesionkey:".$sessionKey." encuesta:".$originalSurveyId." ❌ Error al clonar con copy_survey:\n" . json_encode($copy, JSON_PRETTY_PRINT);
                        $respuesta['estado'] = false;
                    } else{
						
							$newSurveyId = $copy['result']['newsid'];
							// 6. Generar URL de la nueva encuesta
                            $surveyURL = $urlbaselimeS.$newSurveyId;
                            $respuesta['surveyURL']=$surveyURL;
                            $respuesta['newSurveyId']=$newSurveyId;
                            $respuesta['nuevoNombre']=$nuevoNombre;
							
							//7.Actualizar fechas
                            $groupId=11; //CuestionariosOpinionCursos
                            $actualizarResult = callLimeSurvey('set_survey_properties', [
                                $sessionKey,
                                $newSurveyId,
                                [                         // aSurveyData (array asociativo con propiedades)
                                    'startdate' => $fechaInicio ,
                                    'expires' => $fechaFin,
                                    'gsid' => $groupId
                                ]  
                            ]);
                            
  						
							$activate = callLimeSurvey('activate_survey', [
								'sSessionKey' => $sessionKey,
								'iSurveyID' => $newSurveyId
							]);
                            
                            // 8. Cerrar sesión
                            callLimeSurvey('release_session_key', [$sessionKey]); 

                            $logout = callLimeSurvey('release_session_key', [
                                $sessionKey
                            ]);
                            $respuesta['estado'] = true;
						
							$respuesta['mensaje'] = $surveyURL;
							//$respuesta['mensaje'] =  "🗑️ Encuesta actualizada con fecha:".$fechaInicio." y feca fin:".$fechaFin;
							                          
						
					}// fin del else que permitió copiar encuesta(!isset($copy['result']['newsid']))
					
				}// fin de obtener el título de la encuesta !isset($session['result'])  punto 
						
			}// fin del else !isset($session['result']) que logró entrar a sesion

		//$respuesta['mensaje'] =  "🗑️ Encuesta actualizada con fecha:".$fechaInicio." y feca fin:".$fechaFin;
		break;// fin de crear
		
		case 'guardar':
		$cuestionarioid= (int) $datos['folio'];
		$fechaInicio = $datos['fechaInicio'].' 00:00:00';
        $fechaFin = $datos['fechaFin'].' 00:00:00';
		
		// 1. Obtener session key
            $session = callLimeSurvey('get_session_key', [
                'username' => $username,
                'password' => $password
            ]);
            
            //$respuesta['mensaje'] = '<scripct>alert ("salidos de crear encuesta1".json_encode($session).'json_encode($session).');</script>';

            if (!isset($session['result'])) {
                $respuesta['mensaje'] = "❌ Error al obtener la session key: ". json_encode($session);
                $respuesta['estado'] = false;
                
            }else{
				 $sessionKey = $session['result'];
            
            // 2. Obtener título de la encuesta original y desactivar encuesta
                $surveys = callLimeSurvey('list_surveys', [$sessionKey]);
                $tituloOriginal = null;
                
				foreach ($surveys['result'] as $survey) {
                    if ($survey['sid'] == $cuestionarioid) {
                        $tituloOriginal = $survey['surveyls_title'];
                        $estado = $survey['active'];
                        break;
                    }
                }


                if (!$tituloOriginal || $estado==NULL) {
                    $respuesta['mensaje'] = "❌ No se pudo obtener el título o el estado de la encuesta desde list_surveys";
                    $respuesta['estado'] = false;
                    
                }else{
					
					//3.Actualizar fechas
                            $actualizarResult = callLimeSurvey('set_survey_properties', [
                                $sessionKey,
                                $cuestionarioid,
                                [                         // aSurveyData (array asociativo con propiedades)
                                    'startdate' => $fechaInicio ,
                                    'expires' => $fechaFin
                                ]  
                            ]);
                            
							 $activate = callLimeSurvey('activate_survey', [
                                'sSessionKey' => $sessionKey,
                                'iSurveyID' => $cuestionarioid
                            ]);
                        
                            
                            // 8. Cerrar sesión
                            callLimeSurvey('release_session_key', [$sessionKey]); 

                            $logout = callLimeSurvey('release_session_key', [
                                $sessionKey
                            ]);
                            $respuesta['estado'] = true;
                            $respuesta['mensaje'] =  "Encuesta actualizada:".$cuestionarioid." con fecha:".$fechaInicio." y fecha fin:".$fechaFin;
                            
                          
                                                      
                        
                    }// fin del else que permitió copiar encuesta(!isset($copy['result']['newsid']))
         
                        
            }// fin del else !isset($session['result']) que logró entrar a sesion
		

		break;//fin de guardar
		
		case 'borrar':
		$cuestionarioid= (int) $datos['folio'];

			// 1. Obtener session key
            $session = callLimeSurvey('get_session_key', [
                'username' => $username,
                'password' => $password
            ]);
			
			//$respuesta['mensaje'] = '<scripct>alert ("salidos de crear encuesta1".json_encode($session).'json_encode($session).');</script>';

            if (!isset($session['result'])) {
                $respuesta['mensaje'] = "❌ Error al obtener la session key: ". json_encode($session);
                $respuesta['estado'] = false;
                
            }else{
			$sessionKey = $session['result'];	
			
			// 2. Obtener título de la encuesta original y desactivar encuesta
                $surveys = callLimeSurvey('list_surveys', [$sessionKey]);
                $tituloOriginal = null;
                
                foreach ($surveys['result'] as $survey) {
                    if ($survey['sid'] == $cuestionarioid) {
                        $tituloOriginal = $survey['surveyls_title'];
                        $estado = $survey['active'];
                        break;
                    }
                }


                if (!$tituloOriginal || $estado==NULL) {
                    $respuesta['mensaje'] = "❌ No se pudo obtener el título o el estado de la encuesta desde list_surveys";
                    $respuesta['estado'] = false;
                    
                }else{
					
					$respuesta['mensaje'] = "borrar cuestionario1:".$sessionKey  ;
					$deleteResult = callLimeSurvey('delete_survey', [
						'sSessionKey' => $sessionKey,
						'iSurveyID' => $cuestionarioid
					]);
					
					if ($deleteResult['result']['status']=='OK') {
                        $respuesta['mensaje'] ="🗑️ Encuesta con ID $cuestionarioid eliminada correctamente.";
                        $respuesta['estado'] = true;
                    } else {
                        $respuesta['mensaje'] = "❌ Error al eliminar la encuesta" ;
                        $respuesta['estado'] = false;
                    } 
					
					//$respuesta['mensaje'] = "borrado cuestionario:".$tituloOriginal  ;
					
					
                            
                    // 7. Cerrar sesión
                    callLimeSurvey('release_session_key', [$sessionKey]); 
				


				}//fin del else2
                        
            }// fin del else 1


		//$respuesta['mensaje'] =  "🗑️ Encuesta actualizada con fecha:".$fechaInicio." y fecha fin:".$fechaFin;
		//$respuesta['mensaje'] = "hola";
		break;//fin de guardar
		
		default:
        $respuesta['mensaje'] = 'No es correcto.';
}



echo json_encode($respuesta);

?>