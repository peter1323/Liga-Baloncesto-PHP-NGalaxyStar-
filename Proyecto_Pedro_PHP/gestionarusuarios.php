<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";
    soloadmin();

    $titulo="Gestionar usuarios";
    $fondo="16.jpg";
    require "cabecera.php";

    $aviso=$_GET['aviso'] ?? '';
?>
    <!-- Para poner una contraseña nueva a quien la ha olvidado o nombrar a otro administrador -->
    <form method="post" action="validarusuarios.php">

        <label for="usuario">Usuario</label>
        <select name="idusuario" id="usuario" required>
            <option value="">Seleccione usuario</option>
            <?php
                // El propio administrador no sale: su contraseña se cambia sabiendo la actual
                $consulta=$conection->prepare("SELECT id,usuario,admin FROM usuarios WHERE id<>?");
                $consulta->bind_param("i",$_SESSION['id']);
                $consulta->execute();
                foreach($consulta->get_result() as $filas) {
                    echo "<option value='".$filas['id']."'>".htmlspecialchars($filas['usuario']).($filas['admin'] ? " (administrador)" : "")."</option>";
                }
            ?>
        </select>

        <label for="nueva">Contraseña nueva</label>
        <input type="password" id="nueva" name="nueva" autocomplete="new-password" required>

        <label for="repetida">Repita la contraseña nueva</label>
        <input type="password" id="repetida" name="repetida" autocomplete="new-password" required>

        <input type="submit" value="Cambiar contraseña">

        <!-- formnovalidate: para nombrar administrador no hace falta rellenar la contraseña -->
        <button name="haceradmin" value="1" formnovalidate
            onclick="return confirm('¿Hacer administrador al usuario elegido? Podrá tocar cualquier equipo y cambiar contraseñas, también la de usted')">Hacer administrador</button>
    </form>

    <?php
        if ($aviso=='usuario') echo "<p class=\"error\">Seleccione un usuario</p>";
        if ($aviso=='repetida') echo "<p class=\"error\">Las dos contraseñas nuevas tienen que ser iguales</p>";
        if ($aviso=='yaes') echo "<p class=\"error\">Ese usuario ya es administrador</p>";
        if ($aviso=='cambiada') echo "<p>Contraseña cambiada. Dígasela al usuario para que la cambie al entrar</p>";
        if ($aviso=='admin') echo "<p>Ya es administrador. Si tenía la sesión abierta, tiene que volver a entrar</p>";
    ?>

<?php require "pie.php"; ?>
