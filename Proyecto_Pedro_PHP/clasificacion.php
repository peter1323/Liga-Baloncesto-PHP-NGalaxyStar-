<?php
    // Esta página se puede ver sin iniciar sesión
    require "sesion.php";
    require "conexion.php";
    require "imagenes.php";

    $titulo="Clasificación";
    $fondo="13.jpg";
    require "cabecera.php";

    // Cada partido cuenta dos veces, una para cada equipo: por eso se unen los de casa con los de fuera.
    // Ganar da 2 puntos y perder 1, que es lo mismo que sumar los jugados y los ganados.
    // shortcut: los empates se deciden por diferencia de puntos, cambiarlo si se quiere mirar antes el resultado entre ellos
    $sql=$conection->query("SELECT e.id,e.equipo,e.escudo IS NOT NULL AS tiene,COUNT(p.favor) AS jugados,COALESCE(SUM(p.favor>p.contra),0) AS ganados,
    COALESCE(SUM(p.favor<p.contra),0) AS perdidos,COALESCE(SUM(p.favor),0) AS favor,COALESCE(SUM(p.contra),0) AS contra,
    COALESCE(SUM(p.favor-p.contra),0) AS diferencia,COUNT(p.favor)+COALESCE(SUM(p.favor>p.contra),0) AS puntos
    FROM equipos e left JOIN (
        SELECT idlocal AS idequipo,puntoslocal AS favor,puntosvisitante AS contra FROM partidos WHERE puntoslocal IS NOT NULL
        UNION ALL
        SELECT idvisitante,puntosvisitante,puntoslocal FROM partidos WHERE puntoslocal IS NOT NULL
    ) p on p.idequipo=e.id
    GROUP BY e.id ORDER BY puntos DESC,diferencia DESC,favor DESC,e.equipo");
?>
    <div class="tabla">
        <table>
            <tr><th></th><th>Equipo</th><th>Puntos</th><th>Jugados</th><th>Ganados</th><th>Perdidos</th><th>A favor</th><th>En contra</th><th>Diferencia</th></tr>
            <?php
                foreach ($sql as $i=>$fila) {
                    echo "<tr><td>".($i+1)."</td><td>".verimagen("equipo",$fila['id'],$fila['tiene']).htmlspecialchars($fila['equipo'])."</td><td><b>".$fila['puntos']."</b></td><td>".$fila['jugados']."</td>
                    <td>".$fila['ganados']."</td><td>".$fila['perdidos']."</td><td>".$fila['favor']."</td><td>".$fila['contra']."</td><td>".$fila['diferencia']."</td></tr>";
                }
            ?>
        </table>
    </div>
    <p>Ganar da 2 puntos y perder 1. Los empates se deciden por la diferencia de puntos.</p>
    <button class="noimprimir" onclick="print()">Imprimir o guardar en PDF</button>

<?php require "pie.php"; ?>
