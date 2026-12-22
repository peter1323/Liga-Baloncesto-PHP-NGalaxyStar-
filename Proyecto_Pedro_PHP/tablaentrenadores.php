<?php
    require "comprobarsesion.php";
    require "conexion.php";

    $titulo="Tabla de entrenadores";
    $fondo="10.jpg";
    require "cabecera.php";

    //La consulta para sacar los datos de las tablas de la base de datos
    $consulta="SELECT e.entrenador1,e.entrenador2,eq.equipo FROM entrenadores e inner JOIN equipos eq on e.idequipo=eq.id";
    $sql=$conection->query($consulta);
?>
    <!-- La tabla hecha para ver los campos de la base de datos en modo tabla -->
    <div class="tabla">
        <table>
            <tr><th>Primer entrenador</th><th>Segundo entrenador</th><th>Equipo al que entrena</th></tr>
            <?php
                // htmlspecialchars hace que los datos salgan como texto y no se ejecuten como codigo
                while($fila=$sql->fetch_array()){
                    echo "<tr><td>".htmlspecialchars($fila['entrenador1'])."</td><td>".htmlspecialchars($fila['entrenador2'])."</td><td>".htmlspecialchars($fila['equipo'])."</td></tr>";
                }
            ?>
        </table>
    </div>

<?php require "pie.php"; ?>
