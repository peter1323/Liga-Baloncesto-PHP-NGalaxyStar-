<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";
    require "imagenes.php";

    // Con un id en la dirección se edita ese equipo, y sin él se inscribe uno nuevo
    $id=(int)($_GET['id'] ?? 0);

    // Un presidente solo puede tener un equipo: si ya lo tiene, se le abre para editarlo
    if ($id==0 && !$_SESSION['admin']){
        $id=miequipo()['id'] ?? 0;
    }

    $equipo=$id ? buscarequipo($id) : ['equipo'=>'','idciudad'=>0,'idusuario'=>0,'tiene'=>0];

    $titulo=$id ? "Editar equipo" : "Inscribir equipo";
    $fondo="11.jpg";
    require "cabecera.php";

    if (isset($_GET['aviso'])) echo "<p class=\"error\">El escudo no vale: tiene que ser una imagen de menos de 500 KB</p>";
?>
    <!-- Este formulario recoge los datos para inscribir a los equipos en la liga NGALAXYSTAR -->
    <form method="post" action="insertinscripcion.php" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $id ?>">

        <label for="nombreequipo">Ingrese nombre del equipo</label>
        <input type="text" id="nombreequipo" name="nombreequipo" maxlength="255" value="<?= htmlspecialchars($equipo['equipo']) ?>" required>

        <label for="ciudad">Elige la ciudad</label>
        <select name="idciudad" id="ciudad" required>
            <option value="">Seleccione ciudad</option>
            <?php
                //Este trozo de php coge los datos de la tabla selecionada y te las enseña en foma de opción en un select
                $consulta=$conection->query("SELECT * FROM ciudades");
                while($filas=$consulta->fetch_array()) {
                    $elegida=$filas['id']==$equipo['idciudad'] ? "selected" : "";
                    echo "<option value='".$filas['id']."' $elegida>".htmlspecialchars($filas['ciudad'])."</option>";
                }
            ?>
        </select>

        <?php if ($_SESSION['admin']) { // Solo el administrador elige el presidente, los demás inscriben su propio equipo ?>
        <label for="usuario">Elige el presidente del equipo</label>
        <select name="idusuario" id="usuario" required>
            <option value="">Seleccione Presidente</option>
            <?php
                $consulta=$conection->query("SELECT id,usuario FROM usuarios");
                while($filas=$consulta->fetch_array()) {
                    $elegido=$filas['id']==$equipo['idusuario'] ? "selected" : "";
                    echo "<option value='".$filas['id']."' $elegido>".htmlspecialchars($filas['usuario'])."</option>";
                }
            ?>
        </select>
        <?php } ?>

        <?php camposimagen("escudo","Escudo","equipo",$id,$equipo['tiene']); ?>

        <input type="submit" value="<?= $id ? "Guardar" : "Inscribir" ?>">
    </form>

<?php require "pie.php"; ?>
