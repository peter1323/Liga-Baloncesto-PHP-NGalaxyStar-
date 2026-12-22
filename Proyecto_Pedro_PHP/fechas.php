<?php

    // Lee la fecha de un formulario, o devuelve null si no es válida.
    // Se vuelve a escribir y se compara porque PHP convierte un 31/02 en un 03/03
    function leerfecha($texto){
        $dia=DateTime::createFromFormat('!Y-m-d',$texto);
        return $dia && $dia->format('Y-m-d')==$texto ? $dia : null;
    }
