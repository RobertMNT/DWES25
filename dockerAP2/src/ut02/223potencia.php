<?php

$resultado = 1;

for ($i = 0; $i < $exponente; $i++) {
    $resultado *= $base;
}

echo "\n$base elevado a $exponente = $resultado\n";

?>