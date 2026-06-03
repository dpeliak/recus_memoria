<?php

session_start();

$codigo = $_GET["codigo"];

foreach($_SESSION["productos"] as $producto){

    if($producto["codigo"] == $codigo){

        echo "Codigo: ".$producto["codigo"]."<br>";

        echo "Nombre: ".$producto["nombre"]."<br>";

        echo "Distribuidor: ".$producto["distribuidor"]."<br>";

        echo "Precio: ".$producto["precio"]."<br>";

        echo "Stock: ".$producto["stock"]."<br>";

        echo "Categoria: ".$producto["categoria"]."<br>";

    }

}

?>

<br><br>

<a href="index.php">
Volver
</a>
