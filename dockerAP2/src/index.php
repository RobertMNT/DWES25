<?php
$patron  = '/\d+/';             // uno o más dígitos
$reemplazo = '#';               // sustituir números por #
$texto   = 'Tengo 12 perros y 4 gatos';

$nuevoTexto = preg_replace($patron, $reemplazo, $texto, -1, $count);

echo "Texto original: $texto<br>";
echo "Texto modificado: $nuevoTexto<br>";
echo "Reemplazos realizados: $count";
?>