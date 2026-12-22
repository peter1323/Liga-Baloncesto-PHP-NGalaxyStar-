<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";
    require "fechas.php";

    //Para recoger los datos del formulario de los partidos
    $id=(int)($_POST['id'] ?? 0);
    $local=(int)($_POST['idlocal'] ?? 0);
    $visitante=(int)($_POST['idvisitante'] ?? 0);
    $fecha=$_POST['fecha'] ?? '';
    $puntosl=$_POST['puntoslocal'] ?? '';
    $puntosv=$_POST['puntosvisitante'] ?? '';

    // Si el partido ya existía solo se cambia el resultado: los equipos son los que tenía
    if ($id){
        $consulta=$conection->prepare("SELECT idlocal,idvisitante FROM partidos WHERE id=?");
        $consulta->bind_param("i",$id);
        $consulta->execute();
        [$local,$visitante]=$consulta->get_result()->fetch_row() ?? [0,0];
    }

    buscarequipo($local);

    // Se busca el primer motivo por el que el partido no vale
    $dia=leerfecha($fecha);
    $aviso='';
    if ($visitante==0 || $visitante==$local) $aviso='equipos';
    elseif (!$dia || $dia>new DateTime()) $aviso='fecha';
    elseif (!ctype_digit($puntosl) || !ctype_digit($puntosv) || $puntosl>300 || $puntosv>300) $aviso='puntos';
    elseif ((int)$puntosl==(int)$puntosv) $aviso='empate';
    elseif ($id){
        // Al corregir, el equipo no puede quedarse con menos puntos de los que tienen anotados sus jugadores
        $consulta=$conection->prepare("SELECT j.idequipo,SUM(e.puntos) AS puntos FROM estadisticas e inner JOIN jugadores j on e.idjugador=j.id
        WHERE e.idpartido=? GROUP BY j.idequipo");
        $consulta->bind_param("i",$id);
        $consulta->execute();
        foreach ($consulta->get_result() as $fila) {
            if ($fila['puntos']>($fila['idequipo']==$local ? $puntosl : $puntosv)) $aviso='estadisticas';
        }
    } else {
        // Si está en el calendario hay que poner allí el resultado, para que no salga dos veces
        $consulta=$conection->prepare("SELECT id FROM partidos WHERE idlocal=? AND idvisitante=? AND puntoslocal IS NULL");
        $consulta->bind_param("ii",$local,$visitante);
        $consulta->execute();
        if ($consulta->get_result()->num_rows) $aviso='pendiente';
    }

    if ($aviso==''){
        try {
            if ($id){
                $consulta=$conection->prepare("UPDATE partidos SET fecha=?,puntoslocal=?,puntosvisitante=? WHERE id=?");
                $consulta->bind_param("siii",$fecha,$puntosl,$puntosv,$id);
            } else {
                $consulta=$conection->prepare("INSERT INTO partidos (idlocal,idvisitante,fecha,puntoslocal,puntosvisitante) VALUES (?,?,?,?,?)");
                $consulta->bind_param("iisii",$local,$visitante,$fecha,$puntosl,$puntosv);
            }
            $consulta->execute();
        } catch (mysqli_sql_exception $e) {
            // 1062: ya está inscrito. 1452: el rival no existe
            $avisos=[1062=>'repetido',1452=>'equipos'];
            if (!isset($avisos[$e->getCode()])) throw $e;
            $aviso=$avisos[$e->getCode()];
        }
    }

    header("location:partidos.php".($aviso ? "?aviso=$aviso".($id ? "&editar=$id" : "") : ""));
