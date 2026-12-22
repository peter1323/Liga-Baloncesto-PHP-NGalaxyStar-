<?php
    $titulo="Inicie sesión";
    $fondo=$fondo ?? "portada.jpg";
    $clase="entrada";
    require "cabecera.php";
?>
    <!-- fomulario para hacer login -->
    <form method="post" action="validar.php">

        <label for="usuario">Introduzca Usuario</label>
        <input type="text" placeholder="Su nombre" id="usuario" name="usuario" autocomplete="username" required>

        <label for="contraseña">Introduzca contraseña</label>
        <input type="password" placeholder="Contraseña" id="contraseña" name="contraseña" autocomplete="current-password" required>

        <input type="submit" value="Entrar">
    </form>

    <?php if (isset($error)) echo "<p class=\"error\">$error</p>"; ?>

    <a href="registro.php">Registrarse</a>
    <p>Ver sin entrar: <a href="clasificacion.php">Clasificación</a> · <a href="partidos.php">Partidos</a></p>

<?php require "pie.php"; ?>
