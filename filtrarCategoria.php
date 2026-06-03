<?php

session_start();

$categoria = $_POST["categoria"];

echo "<h1>Productos filtrados</h1>";

foreach($_SESSION["productos"] as $producto){

    if($producto["categoria"] == $categoria){

        echo "Nombre: ".$producto["nombre"]."<br>";

        echo "Precio: ".$producto["precio"]."<br>";

        echo "Categoria: ".$producto["categoria"]."<br>";

        echo "<hr>";

    }

}

?>

<a href="index.php">
Volver
</a>
