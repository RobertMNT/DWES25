<!-- Ejercicio 205¶

205datosPersonales.html y 205datosPersonales.php: Es el mismo ejercicio que el anterior, pero separando la lógica. En el primer archivo crearemos el formulario para introducir los datos, y luego recogemos los datos y generamos la tabla en el segundo archivo. -->

<?php
    $nombre = $_GET["nombre"];
    $primerApellido = $_GET["primer_apellido"];
    $segundoApellido = $_GET["segundo_apellido"];
    $email = $_GET["email"];
    $fechaNac = $_GET["anyo_nac"];
    $telefono = $_GET["telefono"];
    $num = $_GET["numero"]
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
    