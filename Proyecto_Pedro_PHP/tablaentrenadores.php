<?php
    require "comprobarsesion.php";
    require "conexion.php";

    $titulo="Tabla de entrenadores";
    $fondo="10.jpg";
    require "cabecera.php";

    $buscar=trim($_GET['buscar'] ?? '');
    require "buscador.php";

    //La consulta para sacar los datos de las tablas. LIKE mira si lo buscado está en alguno de ellos
    $consulta=$conection->prepare("SELECT eq.id,eq.idusuario,e.entrenador1,e.entrenador2,eq.equipo FROM entrenadores e
    inner JOIN equipos eq on e.idequipo=eq.id
    WHERE CONCAT_WS(' ',e.entrenador1,e.entrenador2,eq.equipo) LIKE CONCAT('%',?,'%')");
    $consulta->bind_param("s",$buscar);
    $consulta->execute();
    $sql=$consulta->get_result();
?>
    <!-- La tabla hecha para ver los campos de la base de datos en modo tabla -->
    <div class="tabla">
        <table>
            <tr><th>Primer entrenador</th><th>Segundo entrenador</th><th>Equipo al que entrena</th><th>Acciones</th></tr>
            <?php
                // htmlspecialchars hace que los datos salgan como texto y no se ejecuten como codigo
                while($fila=$sql->fetch_array()){
                    echo "<tr><td>".htmlspecialchars($fila['entrenador1'])."</td><td>".htmlspecialchars($fila['entrenador2'])."</td><td>".htmlspecialchars($fila['equipo'])."</td><td>";

                    // Los botones solo le salen a quien puede tocar el equipo
                    if ($_SESSION['admin'] || $fila['idusuario']==$_SESSION['id']){
            ?>
                        <div class="acciones">
                            <a href="inscripcionentrenador.php?idequipo=<?= $fila['id'] ?>">Editar</a>
                            <form method="post" action="borrarentrenador.php" onsubmit="return confirm('¿Borrar los entrenadores de este equipo?')">
                                <button name="idequipo" value="<?= $fila['id'] ?>">Borrar</button>
                            </form>
                        </div>
            <?php
                    }
                    echo "</td></tr>";
                }
            ?>
        </table>
    </div>

    <?php if ($sql->num_rows==0) echo "<p>No se ha encontrado nada</p>"; ?>

<?php require "pie.php"; ?>
