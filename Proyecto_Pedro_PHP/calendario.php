<?php
    require "comprobarsesion.php";
    require "conexion.php";
    require "permisos.php";
    soloadmin();

    $pendientes=$conection->query("SELECT COUNT(*) FROM partidos WHERE puntoslocal IS NULL")->fetch_row()[0];

    $titulo="Calendario";
    $fondo="14.jpg";
    require "cabecera.php";

    $aviso=$_GET['aviso'] ?? '';
    if ($aviso=='fecha') echo "<p class=\"error\">La fecha no es válida</p>";
    if ($aviso=='pendientes') echo "<p class=\"error\">Ya hay un calendario. Borre antes los partidos pendientes</p>";
    if ($aviso=='nada') echo "<p class=\"error\">No hay partidos que crear: hacen falta dos equipos que no hayan jugado ya entre ellos la ida y la vuelta</p>";

    if ($pendientes==0){
?>
    <p>Se crean los partidos de todos contra todos, ida y vuelta, con una jornada por semana.<br>
    Los que ya se han jugado se respetan y no se repiten.</p>

    <form method="post" action="generarcalendario.php">
        <label for="fecha">Día de la primera jornada</label>
        <input type="date" id="fecha" name="fecha" value="<?= date('Y-m-d',strtotime('next saturday')) ?>" required>
        <input type="submit" value="Generar calendario">
    </form>
<?php } else { ?>
    <p>Hay <?= $pendientes ?> partidos pendientes. Si ha entrado un equipo nuevo, bórrelos y vuelva a generar el calendario.<br>
    Los partidos ya jugados no se tocan.</p>

    <form method="post" action="generarcalendario.php" onsubmit="return confirm('¿Borrar todos los partidos pendientes?')">
        <button name="borrar" value="1">Borrar los partidos pendientes</button>
    </form>
<?php } ?>
    <a href="partidos.php">Volver a los partidos</a>

<?php require "pie.php"; ?>
