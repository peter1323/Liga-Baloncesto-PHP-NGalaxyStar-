<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";

    //Para recoger los datos del formulario de los partidos
    $local=(int)($_POST['idlocal'] ?? 0);
    $visitante=(int)($_POST['idvisitante'] ?? 0);
    $fecha=$_POST['fecha'] ?? '';
    $puntosl=$_POST['puntoslocal'] ?? '';
    $puntosv=$_POST['puntosvisitante'] ?? '';

    buscarequipo($local);

    // Se busca el primer motivo por el que el partido no vale.
    // La fecha se vuelve a escribir y se compara porque PHP convierte un 31/02 en un 03/03
    $dia=DateTime::createFromFormat('!Y-m-d',$fecha);
    $aviso='';
    if ($visitante==0 || $visitante==$local) $aviso='equipos';
    elseif (!$dia || $dia->format('Y-m-d')!=$fecha || $dia>new DateTime()) $aviso='fecha';
    elseif (!ctype_digit($puntosl) || !ctype_digit($puntosv) || $puntosl>300 || $puntosv>300) $aviso='puntos';
    elseif ((int)$puntosl==(int)$puntosv) $aviso='empate';

    if ($aviso==''){
        try {
            $consulta=$conection->prepare("INSERT INTO partidos (idlocal,idvisitante,fecha,puntoslocal,puntosvisitante) VALUES (?,?,?,?,?)");
            $consulta->bind_param("iisii",$local,$visitante,$fecha,$puntosl,$puntosv);
            $consulta->execute();
        } catch (mysqli_sql_exception $e) {
            // 1062: ya está inscrito. 1452: el rival no existe
            $avisos=[1062=>'repetido',1452=>'equipos'];
            if (!isset($avisos[$e->getCode()])) throw $e;
            $aviso=$avisos[$e->getCode()];
        }
    }

    header("location:partidos.php".($aviso ? "?aviso=$aviso" : ""));
