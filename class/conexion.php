<?php
	require __DIR__ . '/../confg/config.php';
	//$mysqli=new mysqli("localhost","root","","4_crm_dgtic");       //Conexion equipo local Lalo
	//$mysqli=new mysqli("localhost","root","root","crm_dgtic");       //Conexion equipo local JL
	//$mysqli=new mysqli("localhost","crm","DgT1cRM","crm_dgtic_2");       //Conexion equipo local
	$mysqli=new mysqli(env('DB_HOST'), env('DB_USER'), env('DB_PASS'), env('DB_NAME'));  //Conexion servidor
	if(mysqli_connect_errno()){
		echo 'Conexion Fallid: ', mysqli_connect_error();
		exit();
	}  	

	if (isset($_COOKIE[session_name()])) {
		setcookie(session_name(), $_COOKIE[session_name()], time() + 86400, "/");
	}
?>        