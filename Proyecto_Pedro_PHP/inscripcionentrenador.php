<?php
    require "comprobarsesion.php";
    require "conexion.php";

    $titulo="Inscribir entrenadores";
    $fondo="11.jpg";
    require "cabecera.php";
?>
    <!-- Formulario para inscribir a los entrenadores -->
    <form method="post" action="inscrientre.php">

        <label for="equipos">Elige el equipo</label>
        <select name="idequipo" id="equipos" required>
            <option value="">Seleccione equipo</option>
            <?php
                //Este trozo de php coge los datos de la tabla selecionada y te las enseña en foma de opción en un select
                $consulta=$conection->query("SELECT * FROM equipos");
                while($filas=$consulta->fetch_array()) {
                    echo "<option value='".$filas['id']."'>".htmlspecialchars($filas['equipo'])."</option>";
                }
            ?>
        </select>

        <label for="nombre1e">Nombre del primer entrenador</label>
        <input type="text" id="nombre1e" name="nombre1e" maxlength="255" required>

        <label for="nombre2e">Nombre del segundo entrenador</label>
        <input type="text" id="nombre2e" name="nombre2e" maxlength="255" required>

        <input type="submit" value="Inscribir">
    </form>

<?php require "pie.php"; ?>
