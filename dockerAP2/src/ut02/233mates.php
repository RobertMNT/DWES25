<?php
$numeros = array();

for ($i = 0; $i < 33; $i++) {
    $numeros[] = rand(0, 100);
}

echo "<h2>Números generados:</h2>";
echo "<ul>";
foreach ($numeros as $num) {
    echo "<li>$num</li>";
}
echo "</ul>";

$mayor = max($numeros);
$menor = min($numeros);
$suma = array_sum($numeros);
$media = $suma / count($numeros);

echo "<h2>Resultados:</h2>";
echo "<p><strong>El mayor:</strong> $mayor</p>";
echo "<p><strong>El menor:</strong> $menor</p>";
echo "<p><strong>La media:</strong> " . number_format($media, 2) . "</p>";
?>