<?php
    require "comprobarsesion.php";
    require "conexion.php";

    //Para recoger los datos del formulario de los entrenadores
    $nombre=trim($_POST['nombre1e'] ?? '');
    $nombree=trim($_POST['nombre2e'] ?? '');
    $nequipo=(int)($_POST['idequipo'] ?? 0);

    // Los nombres no pueden estar vacios ni pasar de lo que cabe en la base de datos
    if ($nombre=='' || $nombree=='' || mb_strlen($nombre)>255 || mb_strlen($nombree)>255){
        header("location:errorinscri.php");
        exit;
    }

    //La consulta para insertar los datos en la tabla de la base de datos
    $consulta=$conection->prepare("INSERT INTO entrenadores (entrenador1,entrenador2,idequipo)
    VALUES (?,?,?)");
    $consulta->bind_param("ssi",$nombre,$nombree,$nequipo);

    //Segun si se registre o no bien la inscripción te pondra exito al inscribir o te mandara a una pagina de error al inscribir
    try {
        $consulta->execute();
    } catch (mysqli_sql_exception $e) {
        header("location:errorinscri.php");
        exit;
    }

    $titulo="Inscripción de entrenadores con éxito";
    $fondo="13.jpg";
    require "cabecera.php";
    require "pie.php";
