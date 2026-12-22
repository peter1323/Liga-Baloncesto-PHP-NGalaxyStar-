<?php
    // Esta página se puede ver sin iniciar sesión, pero solo para mirar
    require "sesion.php";
    require "conexion.php";
    require "permisos.php";
    require "imagenes.php";

    $dentro=isset($_SESSION['id']);
    $yo=$_SESSION['id'] ?? 0;
    $admin=$_SESSION['admin'] ?? 0;

    $partidos=$conection->query("SELECT p.*,l.equipo AS local,v.equipo AS visitante,l.idusuario,v.idusuario AS idusuariov,
    l.escudo IS NOT NULL AS tienel,v.escudo IS NOT NULL AS tienev FROM partidos p
    inner JOIN equipos l on p.idlocal=l.id inner JOIN equipos v on p.idvisitante=v.id ORDER BY p.fecha,p.id")->fetch_all(MYSQLI_ASSOC);

    // Los que no tienen puntos están sin jugar. Los resultados salen al revés, primero el último
    $proximos=array_filter($partidos,fn($fila)=>$fila['puntoslocal']===null);
    $jugados=array_reverse(array_filter($partidos,fn($fila)=>$fila['puntoslocal']!==null));

    // El presidente inscribe los partidos que su equipo juega en casa, y el administrador los de cualquiera
    $equipos=$conection->query("SELECT id,equipo FROM equipos ORDER BY equipo")->fetch_all(MYSQLI_ASSOC);
    $mio=$dentro ? miequipo() : null;
    $locales=$admin ? $equipos : ($mio ? [$mio] : []);

    // Al pulsar Poner resultado o Corregir se rellena el formulario con ese partido, sin poder cambiar los equipos
    $editado=['id'=>0,'fecha'=>date('Y-m-d'),'puntoslocal'=>'','puntosvisitante'=>''];
    foreach ($partidos as $fila) {
        if ($dentro && $fila['id']==($_GET['editar'] ?? 0) && ($admin || $fila['idusuario']==$yo)) $editado=$fila;
    }

    $titulo="Partidos";
    $fondo="14.jpg";
    require "cabecera.php";

    $aviso=$_GET['aviso'] ?? '';
    if ($aviso=='equipos') echo "<p class=\"error\">Elija dos equipos distintos</p>";
    if ($aviso=='fecha') echo "<p class=\"error\">La fecha no es válida o es futura</p>";
    if ($aviso=='puntos') echo "<p class=\"error\">Los puntos tienen que ser de 0 a 300</p>";
    if ($aviso=='empate') echo "<p class=\"error\">En baloncesto no hay empates, escriba el resultado después de la prórroga</p>";
    if ($aviso=='repetido') echo "<p class=\"error\">Ese partido ya está inscrito</p>";
    if ($aviso=='pendiente') echo "<p class=\"error\">Ese partido está en el calendario: búsquelo en Próximos partidos y ponga allí el resultado</p>";
    if ($aviso=='estadisticas') echo "<p class=\"error\">Los jugadores tienen anotados más puntos que ese resultado. Corrija antes las estadísticas</p>";

    if ($admin) echo "<p class=\"noimprimir\"><a href=\"calendario.php\">Generar el calendario de la liga</a></p>";

    if ($dentro && !$locales) echo "<p>Para inscribir partidos, antes tiene que <a href=\"inscripci%C3%B3n.php\">inscribir su equipo</a></p>";
    elseif ($dentro && count($equipos)<2) echo "<p>Hacen falta dos equipos para inscribir un partido</p>";
    elseif ($dentro){
?>
    <!-- Formulario para inscribir un partido ya jugado o poner el resultado de uno del calendario -->
    <form method="post" action="insertpartido.php">

        <input type="hidden" name="id" value="<?= $editado['id'] ?>">

        <?php if ($editado['id']) echo "<b>".htmlspecialchars($editado['local']." - ".$editado['visitante'])."</b>"; else { ?>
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
        <?php } ?>

        <label for="fecha">Fecha</label>
        <input type="date" id="fecha" name="fecha" max="<?= date('Y-m-d') ?>" value="<?= min($editado['fecha'],date('Y-m-d')) ?>" required>

        <label for="puntoslocal">Puntos del equipo de casa</label>
        <input type="number" id="puntoslocal" name="puntoslocal" min="0" max="300" value="<?= $editado['puntoslocal'] ?>" required>

        <label for="puntosvisitante">Puntos del visitante</label>
        <input type="number" id="puntosvisitante" name="puntosvisitante" min="0" max="300" value="<?= $editado['puntosvisitante'] ?>" required>

        <input type="submit" value="<?= $editado['id'] ? "Guardar resultado" : "Inscribir partido" ?>">
    </form>
<?php
    }

    if (!$partidos) echo "<p>Aún no hay partidos</p>";

    foreach (['Próximos partidos'=>$proximos,'Resultados'=>$jugados] as $nombre=>$lista) {
        if (!$lista) continue;
?>
    <h2><?= $nombre ?></h2>
    <div class="tabla">
        <table>
            <tr><th>Jornada</th><th>Fecha</th><th>Casa</th><?php if ($lista===$jugados) echo "<th>Resultado</th>"; ?><th>Visitante</th><?php if ($dentro) echo "<th class=\"noimprimir\">Acciones</th>"; ?></tr>
            <?php
                foreach ($lista as $fila) {
                    $jugado=$fila['puntoslocal']!==null;
                    $decasa=$admin || ($dentro && $fila['idusuario']==$yo);

                    echo "<tr><td>".$fila['jornada']."</td><td>".date('d/m/Y',strtotime($fila['fecha']))."</td>
                    <td>".verimagen("equipo",$fila['idlocal'],$fila['tienel']).htmlspecialchars($fila['local'])."</td>
                    ".($jugado ? "<td class=\"resultado\">".$fila['puntoslocal']." - ".$fila['puntosvisitante']."</td>" : "")."
                    <td>".verimagen("equipo",$fila['idvisitante'],$fila['tienev']).htmlspecialchars($fila['visitante'])."</td>";

                    if ($dentro){
                        echo "<td class=\"noimprimir\"><div class=\"acciones\">";

                        // El resultado lo pone el equipo de casa o el administrador
                        if ($decasa) echo "<a href=\"partidos.php?editar=".$fila['id']."\">".($jugado ? "Corregir" : "Poner resultado")."</a>";

                        // Cada presidente anota las estadísticas de su equipo, y el administrador las de los dos
                        $enlace="anotarestadisticas.php?idpartido=".$fila['id']."&idequipo=";
                        if ($jugado && $decasa) echo "<a href=\"$enlace".$fila['idlocal']."\">Anotar ".htmlspecialchars($fila['local'])."</a>";
                        if ($jugado && ($admin || $fila['idusuariov']==$yo)) echo "<a href=\"$enlace".$fila['idvisitante']."\">Anotar ".htmlspecialchars($fila['visitante'])."</a>";
                    }

                    // Los del calendario solo los borra el administrador
                    if ($admin || ($decasa && $fila['jornada']===null)){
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
<?php
    }
    if ($partidos) echo "<button class=\"noimprimir\" onclick=\"print()\">Imprimir o guardar en PDF</button>";
    require "pie.php";
