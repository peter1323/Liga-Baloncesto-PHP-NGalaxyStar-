<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";
    require "imagenes.php";

    // Sin equipo en la dirección se enseña el del usuario, y si no tiene se le manda a inscribirlo
    $idequipo=(int)($_GET['idequipo'] ?? miequipo()['id'] ?? 0);

    $consulta=$conection->prepare("SELECT id,equipo,idusuario FROM equipos WHERE id=?");
    $consulta->bind_param("i",$idequipo);
    $consulta->execute();
    $equipo=$consulta->get_result()->fetch_assoc();
    if (!$equipo){
        header("location:inscripci%C3%B3n.php");
        exit;
    }

    // Todos pueden ver los jugadores, pero solo los cambia el presidente del equipo o el administrador
    $puede=$_SESSION['admin'] || $equipo['idusuario']==$_SESSION['id'];

    $consulta=$conection->prepare("SELECT id,nombre,dorsal,foto IS NOT NULL AS tiene FROM jugadores WHERE idequipo=? ORDER BY dorsal");
    $consulta->bind_param("i",$idequipo);
    $consulta->execute();
    $jugadores=$consulta->get_result()->fetch_all(MYSQLI_ASSOC);

    // Al pulsar Editar se rellena el formulario con los datos de ese jugador
    $jugador=['id'=>0,'nombre'=>'','dorsal'=>'','tiene'=>0];
    foreach ($jugadores as $fila) {
        if ($fila['id']==($_GET['editar'] ?? 0)) $jugador=$fila;
    }

    $titulo="Jugadores de ".htmlspecialchars($equipo['equipo']);
    $fondo="10.jpg";
    require "cabecera.php";

    $aviso=$_GET['aviso'] ?? '';
    if ($aviso=='datos') echo "<p class=\"error\">Escriba el nombre y un dorsal del 0 al 99</p>";
    if ($aviso=='dorsal') echo "<p class=\"error\">Ya hay un jugador con ese dorsal en el equipo</p>";
    if ($aviso=='imagen') echo "<p class=\"error\">La foto no vale: tiene que ser una imagen de menos de 500 KB</p>";
    if ($aviso=='lleno') echo "<p class=\"error\">El equipo ya tiene el máximo de 15 jugadores</p>";

    if ($puede){
?>
    <!-- Formulario para inscribir o editar un jugador -->
    <form method="post" action="insertjugador.php" enctype="multipart/form-data">

        <input type="hidden" name="idequipo" value="<?= $idequipo ?>">
        <input type="hidden" name="id" value="<?= $jugador['id'] ?>">

        <label for="nombre">Nombre del jugador</label>
        <input type="text" id="nombre" name="nombre" maxlength="255" value="<?= htmlspecialchars($jugador['nombre']) ?>" required>

        <label for="dorsal">Dorsal</label>
        <input type="number" id="dorsal" name="dorsal" min="0" max="99" value="<?= $jugador['dorsal'] ?>" required>

        <?php camposimagen("foto","Foto","jugador",$jugador['id'],$jugador['tiene']); ?>

        <input type="submit" value="<?= $jugador['id'] ? "Guardar" : "Inscribir jugador" ?>">
    </form>
<?php
    }
    if (!$jugadores) echo "<p>Este equipo aún no tiene jugadores</p>";
    else {
?>
    <div class="tabla">
        <table>
            <tr><th>Dorsal</th><th>Jugador</th><?php if ($puede) echo "<th>Acciones</th>"; ?></tr>
            <?php
                foreach ($jugadores as $fila) {
                    echo "<tr><td>".$fila['dorsal']."</td><td>".verimagen("jugador",$fila['id'],$fila['tiene']).htmlspecialchars($fila['nombre'])."</td>";
                    if ($puede){
            ?>
                    <td>
                        <div class="acciones">
                            <a href="jugadores.php?idequipo=<?= $idequipo ?>&editar=<?= $fila['id'] ?>">Editar</a>
                            <form method="post" action="borrarjugador.php" onsubmit="return confirm('¿Borrar este jugador y sus estadísticas?')">
                                <input type="hidden" name="idequipo" value="<?= $idequipo ?>">
                                <button name="id" value="<?= $fila['id'] ?>">Borrar</button>
                            </form>
                        </div>
                    </td>
            <?php
                    }
                    echo "</tr>";
                }
            ?>
        </table>
    </div>
<?php
    }
    require "pie.php";
