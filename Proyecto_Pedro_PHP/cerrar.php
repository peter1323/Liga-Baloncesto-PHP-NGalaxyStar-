<?php
    require "comprobarsesion.php";

    // Se vacía y se destruye la sesión, y se carga la página de login aquí mismo sin redirigir
    $_SESSION=[];
    session_destroy();
    require "login.php";
