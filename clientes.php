
<!DOCTYPE html>
<html lang="es-AR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empresa</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="contenedor">
    
<h1>Lista de Clientes</h1>


<?php

$db_host = "localhost"; //conexion a la base de datos
$db_user =  "root"; //usuario de la base de datos
$db_pass = ""; //contraseña de la base de datos 
$db_name = "empresa_db"; //nombre de la base de datos


// variable para la conexion a la base de datos
$conexion = new mysqli ($db_host, $db_user, $db_pass, $db_name);

// verificar la conexion
if ($conexion->connect_error) {
    die("<div class = 'error-message'>error de coneccion: " . $conexion->connect_error . "</div>");
}

// establecer el conjunto de caracteres a utf8
$conexion->set_charset("utf8");
// preparar consulta SQL
$sql = "SELECT nombre, apellido, empresa, domicilio, ciudad, pais, telefono, email FROM clientes";
$resultado = $conexion->query($sql);
// verificar si hay resultados
if ($resultado->num_rows > 0) {
    echo "<table>";
     //cabecera de la tabla
        echo "<thead>";
            "<tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Empresa</th>
                <th>Domicilio</th>
                <th>Ciudad</th>
                <th>Pais</th>
                <th>Telefono</th>
                <th>Email</th>
            </tr>";
            "</thead>";
    // cuerpo de la tabla
    echo "<tbody>";
    while($fila = $resultado->fetch_assoc()) {
        echo   "<tr>";
        echo   "<td>" . htmlspecialchars($fila["nombre"]) . "</td>";
        echo   "<td>" . htmlspecialchars($fila["apellido"]) . "</td>";
        echo   "<td>" . htmlspecialchars($fila["empresa"]) . "</td>";
        echo   "<td>" . htmlspecialchars($fila["domicilio"]) . "</td>";
        echo   "<td>" . htmlspecialchars($fila["ciudad"]) . "</td>";
        echo   "<td>" . htmlspecialchars($fila["pais"]) . "</td>";
        echo   "<td>" . htmlspecialchars($fila["telefono"]) . "</td>";
        echo   "<td>" . htmlspecialchars($fila["email"]) . "</td>";
        echo   "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
} else {
    echo "<div class = 'error-message'>No se encontraron registros en la tabla clientes.</div>";
}

$conexion->close();
$resultado->free();
?>
</div>
</body>
</html>
