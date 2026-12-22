<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";

    $idequipo=(int)($_POST['idequipo'] ?? 0);
    buscarequipo($idequipo);

    $consulta=$conection->prepare("DELETE FROM entrenadores WHERE idequipo=?");
    $consulta->bind_param("i",$idequipo);
    $consulta->execute();

    header("location:tablaentrenadores.php");
