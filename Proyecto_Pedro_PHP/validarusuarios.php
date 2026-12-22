<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";
    soloadmin();

    // Se recogen los datos del formulario
    $id=(int)($_POST['idusuario'] ?? 0);
    $nueva=$_POST['nueva'] ?? '';

    // Hay que elegir a otro: para cambiar la suya hay que saber la actual
    if ($id==0 || $id==$_SESSION['id']){
        header("location:gestionarusuarios.php?aviso=usuario");
        exit;
    }

    if (isset($_POST['haceradmin'])){
        $consulta=$conection->prepare("UPDATE usuarios SET admin=1 WHERE id=?");
        $consulta->bind_param("i",$id);
        $consulta->execute();
        header("location:gestionarusuarios.php?aviso=".($conection->affected_rows ? "admin" : "yaes"));
        exit;
    }

    if ($nueva=='' || $nueva!==($_POST['repetida'] ?? '')){
        header("location:gestionarusuarios.php?aviso=repetida");
        exit;
    }

    // La contraseña se guarda cifrada con BCrypt
    $cifrada=password_hash($nueva,PASSWORD_BCRYPT);
    $consulta=$conection->prepare("UPDATE usuarios SET contraseña=? WHERE id=?");
    $consulta->bind_param("si",$cifrada,$id);
    $consulta->execute();

    header("location:gestionarusuarios.php?aviso=".($conection->affected_rows ? "cambiada" : "usuario"));
