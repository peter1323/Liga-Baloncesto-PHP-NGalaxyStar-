<?php

    //recoge los datos del formulario de registro
    $nombre=trim($_POST['presidente'] ?? '');
    $contraseña=$_POST['password'] ?? '';

    // El nombre no puede estar vacio ni pasar de lo que cabe en la base de datos
    if ($nombre=='' || $contraseña=='' || mb_strlen($nombre)>255){
        header("location:registro.php?error=datos");
        exit;
    }

    //Para conectarse a la base de datos
    $conection=mysqli_connect("localhost","root","","ngalaxystar");

    // La contraseña se guarda cifrada con BCrypt
    $cifrada=password_hash($contraseña,PASSWORD_BCRYPT);

    //La consulta para insertar en la tabla usuarios los datos del registro
    $consulta=$conection->prepare("INSERT INTO usuarios (usuario,contraseña) VALUES (?,?)");
    $consulta->bind_param("ss",$nombre,$cifrada);

    try {
        $consulta->execute();
        //Lo que pasa si se registra con exito
        header("location:login.php");
    } catch (mysqli_sql_exception $e) {
        // 1062 es el error de dato repetido: ya hay un usuario con ese nombre
        if ($e->getCode()!=1062) throw $e;
        header("location:registro.php?error=repetido");
    }
