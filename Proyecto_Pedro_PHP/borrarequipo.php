<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";

    $id=(int)($_POST['id'] ?? 0);
    buscarequipo($id);

    // Primero sus entrenadores y jugadores, porque la base de datos no deja borrar un equipo que los tenga.
    // Con la transacción se borra todo o no se borra nada
    $conection->begin_transaction();
    try {
        foreach (["DELETE FROM entrenadores WHERE idequipo=?","DELETE FROM jugadores WHERE idequipo=?","DELETE FROM equipos WHERE id=?"] as $sql) {
            $consulta=$conection->prepare($sql);
            $consulta->bind_param("i",$id);
            $consulta->execute();
        }
        $conection->commit();
    } catch (mysqli_sql_exception $e) {
        // 1451: tiene partidos, y borrarlos cambiaría la clasificación de sus rivales
        if ($e->getCode()!=1451) throw $e;
        $conection->rollback();
        header("location:tablaequipos.php?aviso=partidos");
        exit;
    }

    header("location:tablaequipos.php");
