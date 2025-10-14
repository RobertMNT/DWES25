<?php
echo "Introduce el número de inicio: ";
$inicio = intval(trim(fgets(STDIN)));

echo "Introduce el número de fin: ";
$fin = intval(trim(fgets(STDIN)));

echo "\n<!DOCTYPE html>\n";
echo "<html lang='es'>\n";
echo "<head>\n";
echo "    <meta charset='UTF-8'>\n";
echo "    <title>Números Pares $inicio-$fin</title>\n";
echo "</head>\n";
echo "<body>\n";
echo "    <h1>Números pares del $inicio al $fin</h1>\n";
echo "    <ul>\n";

for ($i = $inicio; $i <= $fin; $i++) {
    if ($i % 2 == 0) {
        echo "        <li>$i</li>\n";
    }
}

echo "    </ul>\n";
echo "</body>\n";
echo "</html>\n";
?>