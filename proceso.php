<?php
    require_once "cn.php";

    
    $codigo = $_POST["codigo"];
    $nombre = $_POST["nombre"];
    $precio = $_POST["precio"];
    $cantidad = $_POST["cantidad"];
    $categoria = $_POST["categoria"];
    $descripcion = $_POST["descripcion"];
    
    
    $total = $precio * $cantidad;

    
    $sql = "INSERT INTO productos(codigo, nombre, precio, cantidad, categoria, descripcion, total) 
            VALUES('$codigo', '$nombre', '$precio', '$cantidad', '$categoria', '$descripcion', '$total')";

    
    mysqli_query($cn, $sql);

    
    mysqli_close($cn);

    
    echo "¡Producto registrado con éxito! <br>";
    echo "<a href='index.html'>Regresar</a>";
?>