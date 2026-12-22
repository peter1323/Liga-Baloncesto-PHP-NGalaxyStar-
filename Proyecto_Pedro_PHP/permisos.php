<?php

    // Para las páginas del administrador: a los demás los manda al panel
    function soloadmin(){
        if (!$_SESSION['admin']){
            header("location:panel.php");
            exit;
        }
    }

    // El equipo del usuario, o null si no tiene
    function miequipo(){
        global $conection;
        $consulta=$conection->prepare("SELECT id,equipo,idusuario,idciudad,escudo IS NOT NULL AS tiene FROM equipos WHERE idusuario=?");
        $consulta->bind_param("i",$_SESSION['id']);
        $consulta->execute();
        return $consulta->get_result()->fetch_assoc();
    }

    // Busca un equipo que el usuario pueda tocar: el presidente solo el suyo y el administrador cualquiera.
    // Si no puede tocarlo se le manda a la página de error
    function buscarequipo($id){
        global $conection;
        $consulta=$conection->prepare("SELECT id,equipo,idusuario,idciudad,escudo IS NOT NULL AS tiene FROM equipos WHERE id=? AND (idusuario=? OR ?)");
        $consulta->bind_param("iii",$id,$_SESSION['id'],$_SESSION['admin']);
        $consulta->execute();
        $equipo=$consulta->get_result()->fetch_assoc();

        if (!$equipo){
            header("location:errorinscri.php");
            exit;
        }
        return $equipo;
    }
