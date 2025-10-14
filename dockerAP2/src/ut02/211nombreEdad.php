<?php

if ($edad < 3) {
    echo "Es un bebé.\n";
} elseif ($edad >= 3 && $edad <= 12) {
    echo "Es un niño.\n";
} elseif ($edad >= 13 && $edad <= 17) {
    echo "Es un adolescente.\n";
} elseif ($edad >= 18 && $edad <= 66) {
    echo "Es un adulto.\n";
} else {
    echo "Es un jubilado.\n";
}

?>