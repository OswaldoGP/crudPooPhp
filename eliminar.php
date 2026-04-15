<?php

    include "crud.php";
    $id = $_GET['id']; // get asociativo 

    $crud = new crud();
    if($crud->eliminar($id)){
        header("Location:index.php");
    } else {
        echo "no se pudo eliminar";
    }

?>


