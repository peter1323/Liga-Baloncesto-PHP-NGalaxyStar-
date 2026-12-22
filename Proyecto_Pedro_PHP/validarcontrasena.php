<?php
    require "comprobarsesion.php";
    require "conexion.php";

    // Se recogen los datos del formulario
    $actual=$_POST['actual'] ?? '';
    $nueva=$_POST['nueva'] ?? '';

    if ($nueva=='' || $nueva!==($_POST['repetida'] ?? '')){
        header("location:cambiarcontrasena.php?aviso=repetida");
        exit;
    }

    // Hay que saber la contraseña actual, por si alguien se deja la sesión abierta
    $consulta=$conection->prepare("SELECT contraseña FROM usuarios WHERE id=?");
    $consulta->bind_param("i",$_SESSION['id']);
    $consulta->execute();
    $fila=$consulta->get_result()->fetch_assoc();

    if (!$fila || !password_verify($actual,$fila['contraseña'])){
        header("location:cambiarcontrasena.php?aviso=actual");
        exit;
    }

    // La contraseña se guarda cifrada con BCrypt
    $cifrada=password_hash($nueva,PASSWORD_BCRYPT);
    $consulta=$conection->prepare("UPDATE usuarios SET contraseña=? WHERE id=?");
    $consulta->bind_param("si",$cifrada,$_SESSION['id']);
    $consulta->execute();

    header("location:cambiarcontrasena.php?aviso=cambiada");
