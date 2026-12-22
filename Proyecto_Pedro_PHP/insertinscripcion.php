<?php
    require "comprobarsesion.php";
    require "conexion.php";

    //Para recoger los datos del formulario de los equipos
    $nombre=trim($_POST['nombreequipo'] ?? '');
    $numerop=(int)($_POST['numero'] ?? 0);
    $usuarioo=(int)($_POST['idusuario'] ?? 0);
    $ciudades=(int)($_POST['idciudad'] ?? 0);

    // Se comprueba aqui tambien porque los limites del formulario se pueden saltar
    if ($nombre=='' || mb_strlen($nombre)>255 || $numerop<10 || $numerop>15){
        header("location:errorinscri.php");
        exit;
    }

    //La consulta para insertar los datos en la tabla de la base de datos
    $consulta=$conection->prepare("INSERT INTO equipos (equipo,jugadoresplantilla,idusuario,idciudad)
    VALUES (?,?,?,?)");
    $consulta->bind_param("siii",$nombre,$numerop,$usuarioo,$ciudades);

    //Segun si se registre o no bien la inscripción te pondra exito al inscribir o te mandara a una pagina de error al inscribir
    try {
        $consulta->execute();
    } catch (mysqli_sql_exception $e) {
        header("location:errorinscri.php");
        exit;
    }

    $titulo="Inscripción de equipo con éxito";
    $fondo="13.jpg";
    require "cabecera.php";
    require "pie.php";
