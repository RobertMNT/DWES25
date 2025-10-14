<table border="1">
        <thead>
            <tr>
                <th></th>
                <?php
                for ($i = 1; $i <= 10; $i++) {
                    echo "<th>$i</th>";
                }
                ?>
            </tr>
        </thead>
        <tbody>
            <?php
            for ($i = 1; $i <= 10; $i++) {
                echo "<tr>";
                echo "<th>$i</th>";
                for ($j = 1; $j <= 10; $j++) {
                    $resultado = $i * $j;
                    echo "<td>$resultado</td>";
                }
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>