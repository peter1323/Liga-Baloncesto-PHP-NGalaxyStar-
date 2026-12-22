<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "imagenes.php";

    $titulo="Tabla de equipos";
    $fondo="14.jpg";
    require "cabecera.php";

    $buscar=trim($_GET['buscar'] ?? '');
    require "buscador.php";

    //La consulta para sacar los datos de las tablas. LIKE mira si lo buscado está en alguno de ellos
    $consulta=$conection->prepare("SELECT e.id,e.idusuario,usu.usuario,e.equipo,ciu.ciudad,e.escudo IS NOT NULL AS tiene,
    (SELECT COUNT(*) FROM jugadores j WHERE j.idequipo=e.id) AS jugadores FROM equipos e
    inner JOIN ciudades ciu on e.idciudad=ciu.id inner JOIN usuarios usu on e.idusuario=usu.id
    WHERE CONCAT_WS(' ',usu.usuario,e.equipo,ciu.ciudad) LIKE CONCAT('%',?,'%')");
    $consulta->bind_param("s",$buscar);
    $consulta->execute();
    $sql=$consulta->get_result();
?>
    <!-- La tabla hecha para ver los campos de la base de datos en modo tabla -->
    <div class="tabla">
        <table>
            <tr><th>Presidentes</th><th>Equipos</th><th>Jugadores</th><th>Ciudad</th><th>Acciones</th></tr>
            <?php
                // htmlspecialchars hace que los datos salgan como texto y no se ejecuten como codigo
                while($fila=$sql->fetch_array()){
                    echo "<tr><td>".htmlspecialchars($fila['usuario'])."</td><td>".verimagen("equipo",$fila['id'],$fila['tiene']).htmlspecialchars($fila['equipo'])."</td><td><a href=\"jugadores.php?idequipo=".$fila['id']."\">".$fila['jugadores']."</a></td><td>".htmlspecialchars($fila['ciudad'])."</td><td>";

                    // Los botones solo le salen a quien puede tocar el equipo
                    if ($_SESSION['admin'] || $fila['idusuario']==$_SESSION['id']){
            ?>
                        <div class="acciones">
                            <a href="inscripci%C3%B3n.php?id=<?= $fila['id'] ?>">Editar</a>
                            <form method="post" action="borrarequipo.php" onsubmit="return confirm('¿Borrar este equipo, sus jugadores y sus entrenadores?')">
                                <button name="id" value="<?= $fila['id'] ?>">Borrar</button>
                            </form>
                        </div>
            <?php
                    }
                    echo "</td></tr>";
                }
            ?>
        </table>
    </div>

    <?php if (isset($_GET['aviso'])) echo "<p class=\"error\">No se puede borrar un equipo que tiene partidos, jugados o en el calendario</p>"; ?>
    <?php if ($sql->num_rows==0) echo "<p>No se ha encontrado nada</p>"; ?>

<?php require "pie.php"; ?>
