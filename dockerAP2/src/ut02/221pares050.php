<?php

echo "<!DOCTYPE html>\n";
echo "<html lang='es'>\n";
echo "<head>\n";
echo "    <meta charset='UTF-8'>\n";
echo "    <title>Números Pares 0-50</title>\n";
echo "</head>\n";
echo "<body>\n";
echo "    <h1>Números pares del 0 al 50</h1>\n";
echo "    <ul>\n";

for ($i = 0; $i <= 50; $i++) {
    if ($i % 2 == 0) {
        echo "        <li>$i</li>\n";
    }
}

echo "    </ul>\n";
echo "</body>\n";
echo "</html>\n";
?>