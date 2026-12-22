<?php
    require "comprobarsesion.php";

    $titulo="Cambiar contraseña";
    $fondo="12.jpg";
    require "cabecera.php";

    $aviso=$_GET['aviso'] ?? '';
?>
    <!-- Formulario para cambiar la contraseña -->
    <form method="post" action="validarcontrasena.php">

        <label for="actual">Contraseña actual</label>
        <input type="password" id="actual" name="actual" autocomplete="current-password" required>

        <label for="nueva">Contraseña nueva</label>
        <input type="password" id="nueva" name="nueva" autocomplete="new-password" required>

        <label for="repetida">Repita la contraseña nueva</label>
        <input type="password" id="repetida" name="repetida" autocomplete="new-password" required>

        <input type="submit" value="Cambiar">
    </form>

    <?php
        if ($aviso=='actual') echo "<p class=\"error\">La contraseña actual no es correcta</p>";
        if ($aviso=='repetida') echo "<p class=\"error\">Las dos contraseñas nuevas tienen que ser iguales</p>";
        if ($aviso=='cambiada') echo "<p>Contraseña cambiada con éxito</p>";
    ?>

<?php require "pie.php"; ?>
