<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";
    require "imagenes.php";

    //Para recoger los datos del formulario de los equipos
    $id=(int)($_POST['id'] ?? 0);
    $nombre=trim($_POST['nombreequipo'] ?? '');
    $ciudades=(int)($_POST['idciudad'] ?? 0);

    // Solo el administrador puede elegir el presidente
    $usuarioo=$_SESSION['admin'] ? (int)($_POST['idusuario'] ?? 0) : $_SESSION['id'];

    // Se comprueba aqui tambien porque los limites del formulario se pueden saltar
    if ($nombre=='' || mb_strlen($nombre)>255){
        header("location:errorinscri.php");
        exit;
    }

    $escudo=leerimagen("escudo");
    if ($escudo===false){
        header("location:inscripci%C3%B3n.php?aviso=imagen".($id ? "&id=$id" : ""));
        exit;
    }
    $quitar=isset($_POST['quitar']) ? 1 : 0;

    if ($id){
        //La consulta para cambiar los datos de un equipo que ya estaba
        // El escudo se cambia si llega uno nuevo, se borra si se ha marcado quitar, y si no se queda el que había
        buscarequipo($id);
        $consulta=$conection->prepare("UPDATE equipos SET equipo=?,idusuario=?,idciudad=?,escudo=COALESCE(?,IF(?,NULL,escudo)) WHERE id=?");
        $consulta->bind_param("siisii",$nombre,$usuarioo,$ciudades,$escudo,$quitar,$id);
    } else {
        //La consulta para insertar los datos en la tabla de la base de datos
        $consulta=$conection->prepare("INSERT INTO equipos (equipo,idusuario,idciudad,escudo)
        VALUES (?,?,?,?)");
        $consulta->bind_param("siis",$nombre,$usuarioo,$ciudades,$escudo);
    }

    //Segun si se registre o no bien la inscripción te pondra exito al inscribir o te mandara a una pagina de error al inscribir
    try {
        $consulta->execute();
    } catch (mysqli_sql_exception $e) {
        header("location:errorinscri.php");
        exit;
    }

    $titulo=$id ? "Equipo guardado con éxito" : "Inscripción de equipo con éxito";
    $fondo="13.jpg";
    require "cabecera.php";
    require "pie.php";
