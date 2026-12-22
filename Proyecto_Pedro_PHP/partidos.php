<?php
    // Esta página se puede ver sin iniciar sesión, pero solo para mirar
    require "sesion.php";
    require "conexion.php";
    require "permisos.php";
    require "imagenes.php";

    $dentro=isset($_SESSION['id']);
    $yo=$_SESSION['id'] ?? 0;
    $admin=$_SESSION['admin'] ?? 0;

    // El presidente inscribe los partidos que su equipo juega en casa, y el administrador los de cualquiera
    $equipos=$conection->query("SELECT id,equipo FROM equipos ORDER BY equipo")->fetch_all(MYSQLI_ASSOC);
    $mio=$dentro ? miequipo() : null;
    $locales=$admin ? $equipos : ($mio ? [$mio] : []);

    $titulo="Partidos";
    $fondo="14.jpg";
    require "cabecera.php";

    $aviso=$_GET['aviso'] ?? '';
    if ($aviso=='equipos') echo "<p class=\"error\">Elija dos equipos distintos</p>";
    if ($aviso=='fecha') echo "<p class=\"error\">La fecha no es válida o es futura</p>";
    if ($aviso=='puntos') echo "<p class=\"error\">Los puntos tienen que ser de 0 a 300</p>";
    if ($aviso=='empate') echo "<p class=\"error\">En baloncesto no hay empates, escriba el resultado después de la prórroga</p>";
    if ($aviso=='repetido') echo "<p class=\"error\">Ese partido ya está inscrito</p>";

    if ($dentro && !$locales) echo "<p>Para inscribir partidos, antes tiene que <a href=\"inscripci%C3%B3n.php\">inscribir su equipo</a></p>";
    elseif ($dentro && count($equipos)<2) echo "<p>Hacen falta dos equipos para inscribir un partido</p>";
    elseif ($dentro){
?>
    <!-- Formulario para inscribir un partido ya jugado -->
    <form method="post" action="insertpartido.php">

        <label for="local">Equipo de casa</label>
        <select name="idlocal" id="local" required>
            <?php
                if (count($locales)>1) echo "<option value=''>Seleccione equipo</option>";
                foreach ($locales as $filas) {
                    echo "<option value='".$filas['id']."'>".htmlspecialchars($filas['equipo'])."</option>";
                }
            ?>
        </select>

        <label for="visitante">Equipo visitante</label>
        <select name="idvisitante" id="visitante" required>
            <option value="">Seleccione rival</option>
            <?php
                foreach ($equipos as $filas) {
                    // Si solo hay un equipo de casa posible, no puede ser también el rival
                    if (count($locales)==1 && $filas['id']==$locales[0]['id']) continue;
                    echo "<option value='".$filas['id']."'>".htmlspecialchars($filas['equipo'])."</option>";
                }
            ?>
        </select>

        <label for="fecha">Fecha</label>
        <input type="date" id="fecha" name="fecha" max="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>

        <label for="puntoslocal">Puntos del equipo de casa</label>
        <input type="number" id="puntoslocal" name="puntoslocal" min="0" max="300" required>

        <label for="puntosvisitante">Puntos del visitante</label>
        <input type="number" id="puntosvisitante" name="puntosvisitante" min="0" max="300" required>

        <input type="submit" value="Inscribir partido">
    </form>
<?php
    }

    $partidos=$conection->query("SELECT p.*,l.equipo AS local,v.equipo AS visitante,l.idusuario,v.idusuario AS idusuariov,
    l.escudo IS NOT NULL AS tienel,v.escudo IS NOT NULL AS tienev FROM partidos p
    inner JOIN equipos l on p.idlocal=l.id inner JOIN equipos v on p.idvisitante=v.id ORDER BY p.fecha DESC,p.id DESC");

    if ($partidos->num_rows==0) echo "<p>Aún no hay partidos</p>";
    else {
?>
    <div class="tabla">
        <table>
            <tr><th>Fecha</th><th>Casa</th><th>Resultado</th><th>Visitante</th><?php if ($dentro) echo "<th class=\"noimprimir\">Acciones</th>"; ?></tr>
            <?php
                foreach ($partidos as $fila) {
                    echo "<tr><td>".date('d/m/Y',strtotime($fila['fecha']))."</td><td>".verimagen("equipo",$fila['idlocal'],$fila['tienel']).htmlspecialchars($fila['local'])."</td>
                    <td class=\"resultado\">".$fila['puntoslocal']." - ".$fila['puntosvisitante']."</td><td>".verimagen("equipo",$fila['idvisitante'],$fila['tienev']).htmlspecialchars($fila['visitante'])."</td>";

                    if ($dentro){
                        echo "<td class=\"noimprimir\"><div class=\"acciones\">";

                        // Cada presidente anota las estadísticas de su equipo, y el administrador las de los dos
                        $enlace="anotarestadisticas.php?idpartido=".$fila['id']."&idequipo=";
                        if ($admin || $fila['idusuario']==$yo) echo "<a href=\"$enlace".$fila['idlocal']."\">Anotar ".htmlspecialchars($fila['local'])."</a>";
                        if ($admin || $fila['idusuariov']==$yo) echo "<a href=\"$enlace".$fila['idvisitante']."\">Anotar ".htmlspecialchars($fila['visitante'])."</a>";
                    }

                    // Lo puede borrar quien lo puede inscribir: el equipo de casa o el administrador
                    if ($admin || ($dentro && $fila['idusuario']==$yo)){
            ?>
                        <form method="post" action="borrarpartido.php" onsubmit="return confirm('¿Borrar este partido y sus estadísticas? Cambiará la clasificación')">
                            <button name="id" value="<?= $fila['id'] ?>">Borrar</button>
                        </form>
            <?php
                    }
                    if ($dentro) echo "</div></td>";
                    echo "</tr>";
                }
            ?>
        </table>
    </div>
    <button class="noimprimir" onclick="print()">Imprimir o guardar en PDF</button>
<?php
    }
    require "pie.php";
