<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";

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

    if ($id){
        //La consulta para cambiar los datos de un equipo que ya estaba
        buscarequipo($id);
        $consulta=$conection->prepare("UPDATE equipos SET equipo=?,idusuario=?,idciudad=? WHERE id=?");
        $consulta->bind_param("siii",$nombre,$usuarioo,$ciudades,$id);
    } else {
        //La consulta para insertar los datos en la tabla de la base de datos
        $consulta=$conection->prepare("INSERT INTO equipos (equipo,idusuario,idciudad)
        VALUES (?,?,?)");
        $consulta->bind_param("sii",$nombre,$usuarioo,$ciudades);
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
