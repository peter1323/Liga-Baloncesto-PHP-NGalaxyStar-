<?php if (isset($_SESSION['id'])) { ?>
<!-- Aqui se encuentran los enlaces a las distintas páginas del proyecto -->
<nav>
    <a class="inicio" href="panel.php">Panel</a>
    <a href="inscripci%C3%B3n.php">Inscribir equipo</a>
    <a href="inscripcionentrenador.php">Inscribir entrenadores</a>
    <a href="tablaequipos.php">Ver equipos</a>
    <a href="tablaentrenadores.php">Ver entrenadores</a>
    <a href="jugadores.php">Jugadores</a>
    <a href="partidos.php">Partidos</a>
    <a href="clasificacion.php">Clasificación</a>
    <a href="estadisticas.php">Estadísticas</a>
    <?php if ($_SESSION['admin']) echo "<a href=\"gestionarusuarios.php\">Gestionar usuarios</a>"; ?>
    <a href="cambiarcontrasena.php">Cambiar contraseña</a>
    <a href="cerrar.php">Cerrar sesión</a>
</nav>
<?php } else { ?>
<!-- El menú de quien mira la liga sin haber iniciado sesión -->
<nav class="publico">
    <a href="clasificacion.php">Clasificación</a>
    <a href="partidos.php">Partidos</a>
    <a href="login.php">Iniciar sesión</a>
</nav>
<?php } ?>
