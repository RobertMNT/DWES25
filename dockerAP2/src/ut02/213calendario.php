<?php

$diasPorMes = [
    1 => 31,
    2 => 28,
    3 => 31,
    4 => 30,
    5 => 31,
    6 => 30,
    7 => 31,
    8 => 31,
    9 => 30,
    10 => 31,
    11 => 30,
    12 => 31 
];

$diaSiguiente = $dia + 1;
$mesSiguiente = $mes;
$anyoSiguiente = $anyo;

if ($diaSiguiente > $diasPorMes[$mes]) {
    $diaSiguiente = 1;
    $mesSiguiente = $mes + 1;
    
    if ($mesSiguiente > 12) {
        $mesSiguiente = 1;
        $anyoSiguiente = $anyo + 1;
    }
}

echo "\nFecha actual: $dia/$mes/$anyo\n";
echo "Fecha siguiente: $diaSiguiente/$mesSiguiente/$anyoSiguiente\n";

?>