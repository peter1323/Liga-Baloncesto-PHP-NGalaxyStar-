<?php

    // Comprueba que el calendario reparte bien los partidos, con ligas de 0 a 21 equipos.
    //     C:\xampp\php\php.exe pruebas\prueba_calendario.php

    require __DIR__."/../Proyecto_Pedro_PHP/jornadas.php";

    for ($total=0; $total<=21; $total++) {
        $vistos=[];
        foreach (hacerjornadas($total ? range(1,$total) : []) as $jornada=>$partidos) {
            $juegan=array_merge(...$partidos);
            if (count($juegan)!=count(array_unique($juegan))) exit("FALLO: con $total equipos, alguno juega dos veces en la jornada $jornada\n");
            foreach ($partidos as [$local,$visitante]) $vistos[]="$local-$visitante";
        }
        // Cada equipo recibe una vez a todos los demás
        if (count($vistos)!=$total*max(0,$total-1) || count($vistos)!=count(array_unique($vistos))) exit("FALLO: con $total equipos falta o se repite algún partido\n");
    }
    echo "Todo bien\n";
