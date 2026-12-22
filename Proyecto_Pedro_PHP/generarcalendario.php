<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";
    require "fechas.php";
    require "jornadas.php";
    soloadmin();

    if (isset($_POST['borrar'])){
        $conection->query("DELETE FROM partidos WHERE puntoslocal IS NULL");
        header("location:calendario.php");
        exit;
    }

    $dia=leerfecha($_POST['fecha'] ?? '');
    if (!$dia){
        header("location:calendario.php?aviso=fecha");
        exit;
    }

    // Los partidos que ya hay, para no repetirlos. La primera jornada nueva va detrás de la última jugada
    $hechos=[];
    $numero=1;
    foreach ($conection->query("SELECT idlocal,idvisitante,puntoslocal,jornada FROM partidos") as $fila) {
        if ($fila['puntoslocal']===null){
            header("location:calendario.php?aviso=pendientes");
            exit;
        }
        $hechos[$fila['idlocal']."-".$fila['idvisitante']]=true;
        $numero=max($numero,$fila['jornada']+1);
    }

    $equipos=array_column($conection->query("SELECT id FROM equipos")->fetch_all(MYSQLI_ASSOC),'id');
    shuffle($equipos);

    $creados=0;
    $consulta=$conection->prepare("INSERT INTO partidos (idlocal,idvisitante,fecha,jornada) VALUES (?,?,?,?)");

    // Con la transacción se crea el calendario entero o no se crea nada
    $conection->begin_transaction();
    foreach (hacerjornadas($equipos) as $partidos) {
        $faltan=array_filter($partidos,fn($partido)=>!isset($hechos[$partido[0]."-".$partido[1]]));
        if (!$faltan) continue;

        $fecha=$dia->format('Y-m-d');
        foreach ($faltan as [$local,$visitante]) {
            $consulta->bind_param("iisi",$local,$visitante,$fecha,$numero);
            $consulta->execute();
            $creados++;
        }
        $numero++;
        $dia->modify('+1 week');
    }
    $conection->commit();

    header("location:".($creados ? "partidos.php" : "calendario.php?aviso=nada"));
