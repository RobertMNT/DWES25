<h1>Tabla de Multiplicar</h1>
    
    <?php
    $numero = $_GET['numero'];
    ?>
    
    <table border="1">
        <thead>
            <tr>
                <th>a</th>
                <th>*</th>
                <th>b</th>
                <th>=</th>
                <th>a*b</th>
            </tr>
        </thead>
        <tbody>
            <?php
            for ($i = 1; $i <= 10; $i++) {
                $resultado = $numero * $i;
                echo "<tr>";
                echo "<td>$numero</td>";
                echo "<td>*</td>";
                echo "<td>$i</td>";
                echo "<td>=</td>";
                echo "<td>$resultado</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>