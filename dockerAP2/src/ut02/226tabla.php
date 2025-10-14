<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla Generada</title>
</head>
<body>
    <h1>Tabla Generada</h1>
    
    <?php
    $filas = $_POST['filas'];
    $columnas = $_POST['columnas'];
    
    echo "<table border='1'>";
    
    for ($i = 1; $i <= $filas; $i++) {
        echo "<tr>";
        for ($j = 1; $j <= $columnas; $j++) {
            echo "<td>($i, $j)</td>";
        }
        echo "</tr>";
    }
    
    echo "</table>";
    ?>
    
    <br>
    <a href="226formulario.html">Volver</a>
</body>
</html>