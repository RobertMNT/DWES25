

<?php
$dinero = $_GET['dinero'];

$billetes500 = intdiv($dinero, 500);
$dinero = $dinero % 500;

$billetes200 = intdiv($dinero, 200);
$dinero = $dinero % 200;

$billetes100 = intdiv($dinero, 100);
$dinero = $dinero % 100;

$billetes50 = intdiv($dinero, 50);
$dinero = $dinero % 50;

$billetes20 = intdiv($dinero, 20);
$dinero = $dinero % 20;

$billetes10 = intdiv($dinero, 10);
$dinero = $dinero % 10;

$billetes5 = intdiv($dinero, 5);
$dinero = $dinero % 5;

$monedas2 = intdiv($dinero, 2);
$dinero = $dinero % 2;

$monedas1 = $dinero;

echo "$billetes500 billete de 500<br>";
echo "$billetes200 billete de 200<br>";
echo "$billetes100 billete de 100<br>";
echo "$billetes50 billete de 50<br>";
echo "$billetes20 billete de 20<br>";
echo "$billetes10 billete de 10<br>";
echo "$billetes5 billete de 5<br>";
echo "$monedas2 moneda de 2<br>";
echo "$monedas1 moneda de 1<br>";
?>