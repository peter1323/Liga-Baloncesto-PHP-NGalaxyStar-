<?php

    session_start();

    // Se recogen los datos del formulario de login
    $usuario=$_POST['usuario'] ?? '';
    $contraseña=$_POST['contraseña'] ?? '';

    //Se conecta con la base de datos en mi caso NGALAXYSTAR
    $conection=mysqli_connect("localhost","root","","ngalaxystar");

    //Se busca al usuario. El ? evita que lo que escriba se ejecute como codigo SQL
    $consulta=$conection->prepare("SELECT usuario,contraseña FROM usuarios WHERE usuario=?");
    $consulta->bind_param("s",$usuario);
    $consulta->execute();
    $fila=$consulta->get_result()->fetch_assoc();

    mysqli_close($conection);

    //Este if compara la contraseña con la cifrada: si coincide te manda al panel de control y sino a la pagina de error
    if($fila && password_verify($contraseña,$fila['contraseña'])){
        // Se cambia el identificador de la sesión para que nadie pueda reutilizar uno anterior
        session_regenerate_id(true);
        $_SESSION['usuario']=$fila['usuario'];
        header("location:panel.php");

    }else{

        header("location:errorlogin.php");

    }
