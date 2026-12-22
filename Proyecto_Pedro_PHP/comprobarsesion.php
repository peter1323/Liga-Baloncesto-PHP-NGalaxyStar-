<?php

    // Este if sirve para que nadie pueda entrar sin registrarse
    require "sesion.php";

    if (isset($_SESSION['usuario'])==false){
        header("location:login.php");
        exit;
    }
