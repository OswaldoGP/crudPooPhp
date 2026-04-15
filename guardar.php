<?php
    include "crud.php";
    $nombre = $_POST["nombre"];

    $crud = new Crud();
    if($crud->guardar($nombre)){
        header("Location:index.php");
    } else {
        echo "no se guardo";
    }
?>