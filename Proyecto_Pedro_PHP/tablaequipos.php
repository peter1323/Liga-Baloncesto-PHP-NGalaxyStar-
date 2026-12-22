<?php
    require "comprobarsesion.php";
    require "conexion.php";

    $titulo="Tabla de equipos";
    $fondo="14.jpg";
    require "cabecera.php";

    //La consulta para sacar los datos de las tablas de la base de datos
    $consulta="SELECT usu.usuario,e.equipo,e.jugadoresplantilla,ciu.ciudad FROM equipos e inner JOIN ciudades ciu on e.idciudad=ciu.id inner JOIN usuarios usu on e.idusuario=usu.id";
    $sql=$conection->query($consulta);
?>
    <!-- La tabla hecha para ver los campos de la base de datos en modo tabla -->
    <div class="tabla">
        <table>
            <tr><th>Presidentes</th><th>Equipos</th><th>Nº de jugadores en la plantilla</th><th>Ciudad</th></tr>
            <?php
                // htmlspecialchars hace que los datos salgan como texto y no se ejecuten como codigo
                while($fila=$sql->fetch_array()){
                    echo "<tr><td>".htmlspecialchars($fila['usuario'])."</td><td>".htmlspecialchars($fila['equipo'])."</td><td>".$fila['jugadoresplantilla']."</td><td>".htmlspecialchars($fila['ciudad'])."</td></tr>";
                }
            ?>
        </table>
    </div>

<?php require "pie.php"; ?>
