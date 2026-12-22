<?php

    // Lee la imagen que llega de un formulario. Devuelve null si no se ha elegido ninguna y false si no vale
    function leerimagen($campo){
        $archivo=$_FILES[$campo] ?? null;
        if (!$archivo || $archivo['error']==UPLOAD_ERR_NO_FILE) return null;
        if ($archivo['error']!=UPLOAD_ERR_OK || $archivo['size']>500*1024) return false;

        // Se mira el contenido y no el nombre, que se puede cambiar
        $tipo=@getimagesize($archivo['tmp_name'])['mime'] ?? '';
        if (!in_array($tipo,['image/png','image/jpeg','image/gif','image/webp'])) return false;
        return file_get_contents($archivo['tmp_name']);
    }

    // Escribe la imagen de un equipo o de un jugador, o nada si no tiene. $de es 'equipo' o 'jugador'
    function verimagen($de,$id,$tiene){
        return $tiene ? "<img src=\"imagen.php?$de=$id\" alt=\"\">" : "";
    }

    // Las casillas de los formularios para elegir la imagen o quitar la que hay
    function camposimagen($campo,$texto,$de,$id,$tiene){
        echo "<label for=\"$campo\">$texto (opcional)</label>";
        echo verimagen($de,$id,$tiene);
        echo "<input type=\"file\" id=\"$campo\" name=\"$campo\" accept=\"image/*\">";
        if ($tiene) echo "<label class=\"quitar\"><input type=\"checkbox\" name=\"quitar\" value=\"1\"> Quitar la imagen</label>";
        echo "<script src=\"imagen.js\"></script>";
    }
