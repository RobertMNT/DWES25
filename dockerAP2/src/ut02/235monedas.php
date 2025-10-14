<?php
$cantidad = $_GET['cantidad'];

$monedas = array(500, 200, 100, 50, 20, 10, 5, 2, 1);
$resultado = array();

foreach ($monedas as $moneda) {
    $resultado[$moneda] = intdiv($cantidad, $moneda);
    $cantidad = $cantidad % $moneda;
}

echo "<h2>Desglose de monedas:</h2>";
echo "<ul>";
foreach ($resultado as $moneda => $num) {
    if ($num > 0) {
        echo "<li>$num moneda(s) de $moneda céntimos</li>";
    }
}
echo "</ul>";
?>