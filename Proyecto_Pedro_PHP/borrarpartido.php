<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";

    $id=(int)($_POST['id'] ?? 0);

    // Solo lo borra quien puede tocar el equipo que jugaba en casa
    $consulta=$conection->prepare("SELECT idlocal FROM partidos WHERE id=?");
    $consulta->bind_param("i",$id);
    $consulta->execute();
    buscarequipo($consulta->get_result()->fetch_assoc()['idlocal'] ?? 0);

    $consulta=$conection->prepare("DELETE FROM partidos WHERE id=?");
    $consulta->bind_param("i",$id);
    $consulta->execute();

    header("location:partidos.php");
