<?php

$resultado = 1;
$i = 0;

while ($i < $exponente) {
    $resultado *= $base;
    $i++;
}

echo "\n$base elevado a $exponente = $resultado\n";

?>