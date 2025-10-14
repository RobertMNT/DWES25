<?php
    $filas = $_GET['filas'];
    $columnas = $_GET['columnas'];
    
    echo "<table border='1'>";
    
    for ($i = 1; $i <= $filas; $i++) {
        echo "<tr>";
        for ($j = 1; $j <= $columnas; $j++) {
            if ($i == $j || $i + $j == $filas + 1) {
                echo "<td>($i, $j)</td>";
            } else {
                echo "<td>&nbsp;</td>";
            }
        }
        echo "</tr>";
    }
    
    echo "</table>";