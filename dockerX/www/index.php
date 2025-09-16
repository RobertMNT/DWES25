<html>
    <head>
        <title>Welcome to LAMP Infrastructure</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css"> 
        <script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    </head>
    <body>
        <div class="container-fluid">
            <?php
                echo "<h1>¡Hola, el profe te da la bienvenida al curso DWES!</h1>";
                echo "<div>ejemplo página web css: <a href='https://www.free-css.com/' target='_blank'>freecss</a></div>";

                $conn = mysqli_connect('db', 'root', 'dwes', "pruDB");

                $query = 'select * from users';
                $result = mysqli_query($conn, $query);

                echo $query;

                echo '<table class="table table-striped">';
                echo '<thead><tr><th></th><th>id</th><th>nombre</th><th>rol</th></tr></thead>';
                while($value = $result->fetch_array(MYSQLI_ASSOC)){
                    echo '<tr>';
                    echo '<td><a href="#"><span class="glyphicon glyphicon-search"></span></a></td>';
                    foreach($value as $element){
                        echo '<td>' . $element . '</td>';
                    }

                    echo '</tr>';
                }
                echo '</table>';

                $result->close();
                mysqli_close($conn);
            ?>
        </div>
    </body>
</html>
