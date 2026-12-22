<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";

    $id=(int)($_POST['id'] ?? 0);
    buscarequipo($id);

    // Primero sus entrenadores, porque la base de datos no deja borrar un equipo que los tenga.
    // Con la transacción se borra todo o no se borra nada
    $conection->begin_transaction();
    foreach (["DELETE FROM entrenadores WHERE idequipo=?","DELETE FROM equipos WHERE id=?"] as $sql) {
        $consulta=$conection->prepare($sql);
        $consulta->bind_param("i",$id);
        $consulta->execute();
    }
    $conection->commit();

    header("location:tablaequipos.php");
