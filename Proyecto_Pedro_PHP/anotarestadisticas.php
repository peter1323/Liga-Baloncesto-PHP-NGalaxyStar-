<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";

    $idpartido=(int)($_GET['idpartido'] ?? 0);
    $idequipo=(int)($_GET['idequipo'] ?? 0);
    $equipo=buscarequipo($idequipo);

    // El partido tiene que ser uno de los que ya ha jugado ese equipo
    $consulta=$conection->prepare("SELECT p.*,l.equipo AS local,v.equipo AS visitante FROM partidos p
    inner JOIN equipos l on p.idlocal=l.id inner JOIN equipos v on p.idvisitante=v.id
    WHERE p.id=? AND ? IN (p.idlocal,p.idvisitante) AND p.puntoslocal IS NOT NULL");
    $consulta->bind_param("ii",$idpartido,$idequipo);
    $consulta->execute();
    $partido=$consulta->get_result()->fetch_assoc();
    if (!$partido){
        header("location:errorinscri.php");
        exit;
    }
    $puntosequipo=$partido['idlocal']==$idequipo ? $partido['puntoslocal'] : $partido['puntosvisitante'];

    // Los jugadores del equipo, con lo que ya se haya anotado de cada uno en este partido
    $consulta=$conection->prepare("SELECT j.id,j.nombre,j.dorsal,e.puntos,e.rebotes,e.asistencias FROM jugadores j
    left JOIN estadisticas e on e.idjugador=j.id AND e.idpartido=? WHERE j.idequipo=? ORDER BY j.dorsal");
    $consulta->bind_param("ii",$idpartido,$idequipo);
    $consulta->execute();
    $jugadores=$consulta->get_result()->fetch_all(MYSQLI_ASSOC);

    $datos=['puntos','rebotes','asistencias'];
    $error='';

    // Se guarda desde esta misma página para que, si algo está mal, no se pierda todo lo escrito
    if ($_SERVER['REQUEST_METHOD']=='POST'){
        $total=0;
        $lista=[];

        foreach ($jugadores as $i=>$fila) {
            foreach ($datos as $dato) $jugadores[$i][$dato]=trim($_POST[$dato][$fila['id']] ?? '');
            $fila=$jugadores[$i];

            // Si está todo en blanco es que no ha jugado. Si solo falta alguna casilla, cuenta como 0
            if ($fila['puntos'].$fila['rebotes'].$fila['asistencias']=='') continue;
            foreach ($datos as $dato) {
                if ($fila[$dato]=='') $fila[$dato]='0';
                if (!ctype_digit($fila[$dato]) || $fila[$dato]>300) $error="Escriba solo números de 0 a 300";
            }
            $lista[]=$fila;
            $total+=(int)$fila['puntos'];
        }
        if ($error=='' && $total>$puntosequipo) $error="Los jugadores suman $total puntos, pero el equipo metió $puntosequipo";

        if ($error==''){
            // Lo nuevo sustituye a lo que hubiera. Con la transacción se guarda todo o no se guarda nada
            $conection->begin_transaction();
            $consulta=$conection->prepare("DELETE FROM estadisticas WHERE idpartido=? AND idjugador IN (SELECT id FROM jugadores WHERE idequipo=?)");
            $consulta->bind_param("ii",$idpartido,$idequipo);
            $consulta->execute();

            $consulta=$conection->prepare("INSERT INTO estadisticas (idpartido,idjugador,puntos,rebotes,asistencias) VALUES (?,?,?,?,?)");
            foreach ($lista as $fila) {
                $consulta->bind_param("iiiii",$idpartido,$fila['id'],$fila['puntos'],$fila['rebotes'],$fila['asistencias']);
                $consulta->execute();
            }
            $conection->commit();
            header("location:estadisticas.php");
            exit;
        }
    }

    $titulo="Anotar estadísticas";
    $fondo="11.jpg";
    require "cabecera.php";

    echo "<p>".htmlspecialchars($partido['local'])." <span class=\"resultado\">".$partido['puntoslocal']." - ".$partido['puntosvisitante']."</span> ".htmlspecialchars($partido['visitante'])."</p>";
    if ($error) echo "<p class=\"error\">$error</p>";

    if (!$jugadores) echo "<p>".htmlspecialchars($equipo['equipo'])." no tiene jugadores. <a href=\"jugadores.php?idequipo=$idequipo\">Inscribir jugadores</a></p>";
    else {
?>
    <p>Jugadores de <?= htmlspecialchars($equipo['equipo']) ?>. Deje en blanco a los que no jugaron.</p>
    <form class="ancho" method="post">
        <div class="tabla">
            <table>
                <tr><th>Dorsal</th><th>Jugador</th><th>Puntos</th><th>Rebotes</th><th>Asistencias</th></tr>
                <?php
                    foreach ($jugadores as $fila) {
                        $nombre=htmlspecialchars($fila['nombre']);
                        echo "<tr><td>".$fila['dorsal']."</td><td>$nombre</td>";
                        foreach ($datos as $dato) {
                            echo "<td><input type=\"number\" min=\"0\" max=\"300\" name=\"{$dato}[".$fila['id']."]\" value=\"".htmlspecialchars($fila[$dato] ?? '')."\" aria-label=\"$dato de $nombre\"></td>";
                        }
                        echo "</tr>";
                    }
                ?>
            </table>
        </div>
        <input type="submit" value="Guardar">
    </form>
<?php
    }
    require "pie.php";
