<?php
    require "comprobarsesion.php";
    require "conexion.php";

    $titulo="Inscribir equipo";
    $fondo="11.jpg";
    require "cabecera.php";
?>
    <!-- Este formulario recoge los datos para inscribir a los equipos en la liga NGALAXYSTAR -->
    <form method="post" action="insertinscripcion.php">

        <label for="nombreequipo">Ingrese nombre del equipo</label>
        <input type="text" id="nombreequipo" name="nombreequipo" maxlength="255" required>

        <label for="numero">Ingrese el número de jugadores que forman la plantilla</label>
        <input type="number" min="10" max="15" placeholder="10-15" id="numero" name="numero" required>

        <label for="ciudad">Elige la ciudad</label>
        <select name="idciudad" id="ciudad" required>
            <option value="">Seleccione ciudad</option>
            <?php
                //Este trozo de php coge los datos de la tabla selecionada y te las enseña en foma de opción en un select
                $consulta=$conection->query("SELECT * FROM ciudades");
                while($filas=$consulta->fetch_array()) {
                    echo "<option value='".$filas['id']."'>".htmlspecialchars($filas['ciudad'])."</option>";
                }
            ?>
        </select>

        <label for="usuario">Elige el presidente de su equipo</label>
        <select name="idusuario" id="usuario" required>
            <option value="">Seleccione Presidente</option>
            <?php
                $consulta=$conection->query("SELECT id,usuario FROM usuarios");
                while($filas=$consulta->fetch_array()) {
                    echo "<option value='".$filas['id']."'>".htmlspecialchars($filas['usuario'])."</option>";
                }
            ?>
        </select>

        <input type="submit" value="Inscribir">
    </form>

<?php require "pie.php"; ?>
