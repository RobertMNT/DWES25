<?php
    $pregunta = $_GET['pregunta'];
    
    $respuestas = array(
        "Sí",
        "No",
        "Quizás",
        "Claro que sí",
        "Por supuesto que no",
        "No lo tengo claro",
        "Seguro",
        "Yo diría que sí",
        "Ni de coña",
        "Es muy probable",
        "No cuentes con ello",
        "Sin duda",
        "Mejor no decírtelo ahora",
        "Concéntrate y vuelve a preguntar",
        "Las perspectivas no son buenas",
        "Definitivamente sí",
        "Mis fuentes dicen que no",
        "Puedes confiar en ello"
    );
    
    $indice = rand(0, count($respuestas) - 1);
    $respuesta = $respuestas[$indice];
    
    echo "<h2>Tu pregunta:</h2>";
    echo "<p><strong>$pregunta</strong></p>";
    
    echo "<h2>La Bola 8 responde:</h2>";
    echo "<p><em>$respuesta</em></p>";
    ?>

    