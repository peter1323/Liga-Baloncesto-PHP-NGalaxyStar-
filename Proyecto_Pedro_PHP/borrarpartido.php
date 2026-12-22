<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";

    $id=(int)($_POST['id'] ?? 0);

    // Solo lo borra quien puede tocar el equipo que jugaba en casa, y los del calendario solo el administrador
    $consulta=$conection->prepare("SELECT idlocal,jornada FROM partidos WHERE id=?");
    $consulta->bind_param("i",$id);
    $consulta->execute();
    $partido=$consulta->get_result()->fetch_assoc();
    buscarequipo($partido['idlocal'] ?? 0);
    if ($partido['jornada']!==null) soloadmin();

    $consulta=$conection->prepare("DELETE FROM partidos WHERE id=?");
    $consulta->bind_param("i",$id);
    $consulta->execute();

    header("location:partidos.php");
