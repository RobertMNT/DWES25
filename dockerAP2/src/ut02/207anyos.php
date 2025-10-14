<?php
$anyoActual = date("Y");
$edad = $_GET['edad'];

$edadEn10 = $edad + 10;
$edadHace10 = $edad - 10;
$anyoEn10 = $anyoActual + 10;
$anyoHace10 = $anyoActual - 10;
$anyoJubilacion = $anyoActual + (67 - $edad);

echo "Edad actual: $edad años<br>";
echo "Dentro de 10 años: $edadEn10 años (año $anyoEn10)<br>";
echo "Hace 10 años: $edadHace10 años (año $anyoHace10)<br>";
echo "Jubilación a los 67 años: año $anyoJubilacion";
?>