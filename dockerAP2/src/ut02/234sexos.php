<?php
$sexos = array();

for ($i = 0; $i < 100; $i++) {
    $sexos[] = rand(0, 1) == 0 ? 'M' : 'F';
}

echo "<h2>Array de sexos generado:</h2>";
echo "<p>" . implode(", ", $sexos) . "</p>";

$conteo = array();

foreach ($sexos as $sexo) {
    if (!isset($conteo[$sexo])) {
        $conteo[$sexo] = 0;
    }
    $conteo[$sexo]++;
}

echo "<h2>Resultado del conteo:</h2>";
echo "<p>M: " . $conteo['M'] . "</p>";
echo "<p>F: " . $conteo['F'] . "</p>";
?>