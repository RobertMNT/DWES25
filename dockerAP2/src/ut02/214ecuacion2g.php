<?php

$discriminante = ($b * $b) - (4 * $a * $c);

echo "Discriminante (b² - 4ac) = $discriminante\n\n";

if ($discriminante > 0) {
    $x1 = (-$b + sqrt($discriminante)) / (2 * $a);
    $x2 = (-$b - sqrt($discriminante)) / (2 * $a);
    
    echo "La ecuación tiene 2 soluciones reales:\n";
    echo "x₁ = $x1\n";
    echo "x₂ = $x2\n";
    
} elseif ($discriminante == 0) {
    $x = -$b / (2 * $a);
    
    echo "La ecuación tiene 1 solución real doble:\n";
    echo "x = $x\n";
    
} else {
    echo "La ecuación no tiene soluciones reales (discriminante negativo).\n";
    echo "Las soluciones serían números complejos.\n";
}

?>