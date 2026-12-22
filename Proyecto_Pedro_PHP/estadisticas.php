<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "imagenes.php";

    $titulo="Estadísticas";
    $fondo="13.jpg";
    require "cabecera.php";

    // Lo que suma cada jugador entre todos sus partidos, primero el máximo anotador
    $sql=$conection->query("SELECT j.id,j.nombre,j.foto IS NOT NULL AS tiene,eq.equipo,COUNT(*) AS partidos,SUM(e.puntos) AS puntos,AVG(e.puntos) AS media,
    SUM(e.rebotes) AS rebotes,SUM(e.asistencias) AS asistencias
    FROM estadisticas e inner JOIN jugadores j on e.idjugador=j.id inner JOIN equipos eq on j.idequipo=eq.id
    GROUP BY j.id ORDER BY puntos DESC,media DESC,j.nombre");

    if ($sql->num_rows==0) echo "<p>Aún no hay estadísticas</p>";
    else {
?>
    <div class="tabla">
        <table>
            <tr><th></th><th>Jugador</th><th>Equipo</th><th>Puntos</th><th>Partidos</th><th>Media</th><th>Rebotes</th><th>Asistencias</th></tr>
            <?php
                foreach ($sql as $i=>$fila) {
                    echo "<tr><td>".($i+1)."</td><td>".verimagen("jugador",$fila['id'],$fila['tiene']).htmlspecialchars($fila['nombre'])."</td><td>".htmlspecialchars($fila['equipo'])."</td><td><b>".$fila['puntos']."</b></td>
                    <td>".$fila['partidos']."</td><td>".number_format($fila['media'],1,',','')."</td><td>".$fila['rebotes']."</td><td>".$fila['asistencias']."</td></tr>";
                }
            ?>
        </table>
    </div>
    <button class="noimprimir" onclick="print()">Imprimir o guardar en PDF</button>
<?php } ?>
    <p class="noimprimir">Se anotan desde <a href="partidos.php">Partidos</a></p>

<?php require "pie.php"; ?>
