<?php

//esta función "limpia" un valor recibido por POST o GET
function limpiarDato($data){	
	$data = trim($data); //limpia espacio en blanco
    $data = stripcslashes($data);
	$data = htmlspecialchars($data); 
	return $data;
}

function conectardb(){
    $db_host = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "empresa_db";

    // variable para la conexion a la base de datos
$conexion = new mysqli ($db_host, $db_user, $db_pass, $db_name);

// verificar la conexion
if ($conexion->connect_error) {
    die("<div class = 'error-message'>error de coneccion: " . $conexion->connect_error . "</div>");

// establecer el conjunto de caracteres a utf8
$conexion->set_charset("utf8");
    return $conexion;
}
}
