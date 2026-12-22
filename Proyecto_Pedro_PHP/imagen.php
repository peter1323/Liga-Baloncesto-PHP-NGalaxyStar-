<?php
    // Enseña el escudo de un equipo (imagen.php?equipo=1) o la foto de un jugador (imagen.php?jugador=1)
    require "sesion.php";
    require "conexion.php";

    // Los escudos los puede ver cualquiera, las fotos solo quien ha iniciado sesión
    if (isset($_GET['jugador'])){
        $id=isset($_SESSION['id']) ? (int)$_GET['jugador'] : 0;
        $consulta=$conection->prepare("SELECT foto FROM jugadores WHERE id=?");
    } else {
        $id=(int)($_GET['equipo'] ?? 0);
        $consulta=$conection->prepare("SELECT escudo FROM equipos WHERE id=?");
    }
    $consulta->bind_param("i",$id);
    $consulta->execute();
    $imagen=$consulta->get_result()->fetch_row()[0] ?? null;

    if (!$imagen){
        http_response_code(404);
        exit;
    }

    // nosniff: el navegador la trata siempre como imagen, aunque lleve otra cosa escondida
    header("Content-Type: ".getimagesizefromstring($imagen)['mime']);
    header("X-Content-Type-Options: nosniff");
    echo $imagen;
