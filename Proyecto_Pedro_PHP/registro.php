<?php
    $titulo="Regístrese";
    $fondo="portada.jpg";
    $clase="entrada";
    require "cabecera.php";

    // Si el registro ha fallado se explica el motivo
    $error=$_GET['error'] ?? '';
?>
    <!-- Formulario para registrarse -->
    <form method="post" action="registrovalidar.php">

        <label for="presidente">Introduzca nombre de Presidente</label>
        <input type="text" placeholder="Su nombre" id="presidente" name="presidente" maxlength="255" autocomplete="username" required>

        <label for="password">Ingrese la contraseña que quiere usar</label>
        <input type="password" placeholder="Contraseña" id="password" name="password" autocomplete="new-password" required>

        <input type="submit" value="Registrar">
    </form>

    <?php
        if ($error=='repetido') echo "<p class=\"error\">Ese nombre de Presidente ya está registrado</p>";
        if ($error=='datos') echo "<p class=\"error\">Rellene el nombre y la contraseña</p>";
    ?>

    <a href="login.php">Volver a iniciar sesión</a>

<?php require "pie.php"; ?>
