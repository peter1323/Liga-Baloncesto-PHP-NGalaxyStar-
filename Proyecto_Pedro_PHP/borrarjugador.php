<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";

    $id=(int)($_POST['id'] ?? 0);
    $idequipo=(int)($_POST['idequipo'] ?? 0);
    buscarequipo($idequipo);

    $consulta=$conection->prepare("DELETE FROM jugadores WHERE id=? AND idequipo=?");
    $consulta->bind_param("ii",$id,$idequipo);
    $consulta->execute();

    header("location:jugadores.php?idequipo=$idequipo");
