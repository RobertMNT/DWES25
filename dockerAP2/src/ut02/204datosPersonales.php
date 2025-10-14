<!-- Ejercicio 204¶

204datosPersonales.php: Escribe un programa que almacene en variables tu nombre, primer apellido, segundo apellido, email, año de nacimiento y teléfono. Luego muéstralos por pantalla dentro de una tabla.-->

<?php

    $nombre = "Robert";
    $primerApellido = "Munteanu";
    $segundoApellido = "";
    $email = "robmun4@alu.edu.gva.es";
    $fechaNac = "12/02/2003";
    $telefono = "642365197";

?>

<style>
table, td {
  border:1px solid black;
}
</style>

    <table>
        <tr>
            <td>
                Nombre: 
            </td>
            <td>
                <?= $nombre ?>
            </td>
        </tr>

        <tr>
            <td>
                Primer apellido: 
            </td>
            <td>
                <?= $primerApellido ?>
            </td>
        </tr>

        <tr>
            <td>
                Segundo Apellido: 
            </td>
            <td>
                <?= $segundoApellido ?>
            </td>
        </tr>

        <tr>
            <td>
                Email: 
            </td>
            <td>
                <?= $email ?>
            </td>
        </tr>

        <tr>
            <td>
                Fecha Nacimiento: 
            </td>
            <td>
                <?= $fechaNac ?>
            </td>
        </tr>

        <tr>
            <td>
                Telefono: 
            </td>
            <td>
                <?= $telefono ?>
            </td>
        </tr>
    </table>