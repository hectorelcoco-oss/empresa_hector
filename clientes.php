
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
$conexion = new mysqli("localhost", "root", "", "empresa_db");
require_once("mis_funciones.php");
require_once("mis_arreglos.php");


// preparar consulta SQL
$sql = "SELECT nombre, apellido, empresa, domicilio, ciudad, pais, telefono, email FROM clientes";
$resultado = $conexion->query($sql);
// verificar si hay resultados
if ($resultado->num_rows > 0) {
    echo "<table>";
     //cabecera de la tabla
     echo "<thead><tr>";
        foreach ($arr_basedatos as $columna) {
            echo "<th>" . htmlspecialchars($columna) . "</th>";
        }
        echo "</tr></thead>";
        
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
