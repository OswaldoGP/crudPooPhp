<?php

    include "crud.php";
    $nombre = $_POST["nombreEdit"];
    $id = $_POST['id'];

    $crud = new crud();
    if($crud->editar($id, $nombre)){
        header("Location:index.php");
    } else {
        echo "actualizado";
    }
    
?>