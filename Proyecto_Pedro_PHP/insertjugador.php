<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";
    require "imagenes.php";

    //Para recoger los datos del formulario de los jugadores
    $id=(int)($_POST['id'] ?? 0);
    $idequipo=(int)($_POST['idequipo'] ?? 0);
    $nombre=trim($_POST['nombre'] ?? '');
    $dorsal=$_POST['dorsal'] ?? '';

    buscarequipo($idequipo);
    $volver="location:jugadores.php?idequipo=$idequipo";

    // ctype_digit solo deja pasar números: sin él, un dorsal vacío se guardaría como un 0
    if ($nombre=='' || mb_strlen($nombre)>255 || !ctype_digit($dorsal) || $dorsal>99){
        header("$volver&aviso=datos");
        exit;
    }

    $foto=leerimagen("foto");
    if ($foto===false){
        header("$volver&aviso=imagen");
        exit;
    }
    $quitar=isset($_POST['quitar']) ? 1 : 0;

    if ($id){
        // La foto se cambia si llega una nueva, se borra si se ha marcado quitar, y si no se queda la que había
        $consulta=$conection->prepare("UPDATE jugadores SET nombre=?,dorsal=?,foto=COALESCE(?,IF(?,NULL,foto)) WHERE id=? AND idequipo=?");
        $consulta->bind_param("sisiii",$nombre,$dorsal,$foto,$quitar,$id,$idequipo);
    } else {
        // Una plantilla tiene como mucho 15 jugadores
        $consulta=$conection->prepare("SELECT COUNT(*) FROM jugadores WHERE idequipo=?");
        $consulta->bind_param("i",$idequipo);
        $consulta->execute();
        if ($consulta->get_result()->fetch_row()[0]>=15){
            header("$volver&aviso=lleno");
            exit;
        }
        $consulta=$conection->prepare("INSERT INTO jugadores (nombre,dorsal,idequipo,foto) VALUES (?,?,?,?)");
        $consulta->bind_param("siis",$nombre,$dorsal,$idequipo,$foto);
    }

    try {
        $consulta->execute();
        header($volver);
    } catch (mysqli_sql_exception $e) {
        // 1062 es el error de dato repetido: ese dorsal ya está cogido
        if ($e->getCode()!=1062) throw $e;
        header("$volver&aviso=dorsal");
    }
