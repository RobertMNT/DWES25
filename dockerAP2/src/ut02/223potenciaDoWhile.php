<?php

$resultado = 1;
$i = 0;

if ($exponente > 0) {
    do {
        $resultado *= $base;
        $i++;
    } while ($i < $exponente);
}

echo "\n$base elevado a $exponente = $resultado\n";

?>