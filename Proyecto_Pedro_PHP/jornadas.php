<?php

    // Reparte los equipos en jornadas de ida y vuelta: todos juegan contra todos, una vez en casa y otra fuera,
    // y nadie juega dos veces en la misma jornada. Devuelve las jornadas, cada una con sus parejas [local, visitante].
    // Se ponen los equipos en dos filas, juegan los que quedan enfrente, y en cada jornada giran todos menos el primero
    function hacerjornadas($equipos){

        // Si son impares se añade un hueco: descansa el que quede enfrente de él
        if (count($equipos)%2) $equipos[]=null;
        $total=count($equipos);
        $ida=[];

        for ($jornada=0; $jornada<$total-1; $jornada++) {
            $partidos=[];
            for ($i=0; $i<$total/2; $i++) {
                $uno=$equipos[$i];
                $otro=$equipos[$total-1-$i];
                if ($uno===null || $otro===null) continue;

                // Se va cambiando quién juega en casa, para que nadie esté muchas jornadas seguidas fuera
                $cambiar=$i==0 ? $jornada%2 : $i%2;
                $partidos[]=$cambiar ? [$otro,$uno] : [$uno,$otro];
            }
            $ida[]=$partidos;
            array_splice($equipos,1,0,[array_pop($equipos)]);
        }

        // La vuelta es igual que la ida, pero cambiando quién juega en casa
        $vuelta=[];
        foreach ($ida as $partidos) $vuelta[]=array_map('array_reverse',$partidos);
        return array_merge($ida,$vuelta);
    }
