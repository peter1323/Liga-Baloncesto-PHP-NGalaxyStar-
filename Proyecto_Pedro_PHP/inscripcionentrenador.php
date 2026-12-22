<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";

    // Con un equipo en la dirección se editan sus entrenadores, y sin él se inscriben unos nuevos
    $idequipo=(int)($_GET['idequipo'] ?? 0);
    $entrenador=['entrenador1'=>'','entrenador2'=>''];

    if ($idequipo){
        $equipos=[buscarequipo($idequipo)];
        $consulta=$conection->prepare("SELECT * FROM entrenadores WHERE idequipo=?");
        $consulta->bind_param("i",$idequipo);
        $consulta->execute();
        $entrenador=$consulta->get_result()->fetch_assoc() ?? $entrenador;
    } else {
        // Los equipos que el usuario puede tocar y que aún no tienen entrenadores
        $consulta=$conection->prepare("SELECT eq.id,eq.equipo FROM equipos eq left JOIN entrenadores e on e.idequipo=eq.id
        WHERE e.id IS NULL AND (eq.idusuario=? OR ?)");
        $consulta->bind_param("ii",$_SESSION['id'],$_SESSION['admin']);
        $consulta->execute();
        $equipos=$consulta->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    $titulo=$idequipo ? "Editar entrenadores" : "Inscribir entrenadores";
    $fondo="11.jpg";
    require "cabecera.php";

    if (!$equipos){
        echo "<p>Primero tiene que inscribir su equipo.<br>Si ya tiene entrenadores, cámbielos en <a href=\"tablaentrenadores.php\">Ver entrenadores</a></p>";
        require "pie.php";
        exit;
    }
?>
    <!-- Formulario para inscribir a los entrenadores -->
    <form method="post" action="inscrientre.php">

        <input type="hidden" name="editar" value="<?= $idequipo ? 1 : 0 ?>">

        <label for="equipos">Elige el equipo</label>
        <select name="idequipo" id="equipos" required>
            <?php
                //Este trozo de php te enseña los equipos en foma de opción en un select
                if (count($equipos)>1) echo "<option value=''>Seleccione equipo</option>";
                foreach($equipos as $filas) {
                    echo "<option value='".$filas['id']."'>".htmlspecialchars($filas['equipo'])."</option>";
                }
            ?>
        </select>

        <label for="nombre1e">Nombre del primer entrenador</label>
        <input type="text" id="nombre1e" name="nombre1e" maxlength="255" value="<?= htmlspecialchars($entrenador['entrenador1']) ?>" required>

        <label for="nombre2e">Nombre del segundo entrenador</label>
        <input type="text" id="nombre2e" name="nombre2e" maxlength="255" value="<?= htmlspecialchars($entrenador['entrenador2']) ?>" required>

        <input type="submit" value="<?= $idequipo ? "Guardar" : "Inscribir" ?>">
    </form>

<?php require "pie.php"; ?>
