<?php

if ($a >= $b && $a >= $c) {
    $mayor = $a;
} elseif ($b >= $a && $b >= $c) {
    $mayor = $b;
} else {
    $mayor = $c;
}

echo "\nEl mayor de los tres números es: $mayor\n";

?>