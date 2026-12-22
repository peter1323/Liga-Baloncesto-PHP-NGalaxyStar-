<?php

    // Pone al día una base de datos ngalaxystar que ya existía: cifra las contraseñas y crea
    // el administrador y las tablas de jugadores, partidos y estadísticas.
    // Si la base de datos se crea de cero con ngalaxystar.sql no hace falta: ya viene al día.
    //
    // Haga antes una copia de seguridad desde phpMyAdmin (Exportar): el cifrado no se puede deshacer.
    // Se ejecuta una vez desde la terminal, y no pasa nada si se repite:
    //     C:\xampp\php\php.exe actualizar_basedatos.php

    // Desde el navegador no se puede ejecutar
    if (PHP_SAPI!='cli') exit;

    require __DIR__."/Proyecto_Pedro_PHP/conexion.php";

    // La contraseña cifrada ocupa 60 letras y antes solo cabían 16.
    // También se quita la norma de que dos usuarios no podían tener la misma
    $conection->query("ALTER TABLE usuarios MODIFY contraseña varchar(255) NOT NULL, DROP INDEX IF EXISTS contraseña");

    $consulta=$conection->prepare("UPDATE usuarios SET contraseña=? WHERE id=?");
    $total=0;

    foreach ($conection->query("SELECT id,contraseña FROM usuarios")->fetch_all(MYSQLI_ASSOC) as $fila) {

        // Las que ya están cifradas se dejan como están
        if (password_get_info($fila['contraseña'])['algo']) continue;

        $cifrada=password_hash($fila['contraseña'],PASSWORD_BCRYPT);
        $consulta->bind_param("si",$cifrada,$fila['id']);
        $consulta->execute();
        $total++;
    }

    echo "Contraseñas cifradas: $total\n";

    // El administrador puede tocar cualquier equipo. Si no hay ninguno, lo es el primer usuario
    $conection->query("ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS admin tinyint(1) NOT NULL DEFAULT 0");
    if ($conection->query("SELECT id FROM usuarios WHERE admin=1")->num_rows==0){
        $conection->query("UPDATE usuarios SET admin=1 ORDER BY id LIMIT 1");
    }
    echo "Administrador: ".$conection->query("SELECT usuario FROM usuarios WHERE admin=1")->fetch_row()[0]."\n";

    $conection->query("CREATE TABLE IF NOT EXISTS `jugadores` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `nombre` varchar(255) NOT NULL,
      `dorsal` int(11) NOT NULL,
      `idequipo` int(11) NOT NULL,
      PRIMARY KEY (`id`),
      UNIQUE KEY `dorsal` (`idequipo`,`dorsal`),
      CONSTRAINT `jugadores_ibfk_1` FOREIGN KEY (`idequipo`) REFERENCES `equipos` (`id`) ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    $conection->query("CREATE TABLE IF NOT EXISTS `partidos` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `idlocal` int(11) NOT NULL,
      `idvisitante` int(11) NOT NULL,
      `fecha` date NOT NULL,
      `puntoslocal` int(11) NOT NULL,
      `puntosvisitante` int(11) NOT NULL,
      PRIMARY KEY (`id`),
      UNIQUE KEY `partido` (`idlocal`,`idvisitante`,`fecha`),
      KEY `idvisitante` (`idvisitante`),
      CONSTRAINT `partidos_ibfk_1` FOREIGN KEY (`idlocal`) REFERENCES `equipos` (`id`) ON UPDATE CASCADE,
      CONSTRAINT `partidos_ibfk_2` FOREIGN KEY (`idvisitante`) REFERENCES `equipos` (`id`) ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    // Al borrar un partido o un jugador se borran solas sus estadísticas
    $conection->query("CREATE TABLE IF NOT EXISTS `estadisticas` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `idpartido` int(11) NOT NULL,
      `idjugador` int(11) NOT NULL,
      `puntos` int(11) NOT NULL,
      `rebotes` int(11) NOT NULL,
      `asistencias` int(11) NOT NULL,
      PRIMARY KEY (`id`),
      UNIQUE KEY `jugadorpartido` (`idpartido`,`idjugador`),
      KEY `idjugador` (`idjugador`),
      CONSTRAINT `estadisticas_ibfk_1` FOREIGN KEY (`idpartido`) REFERENCES `partidos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
      CONSTRAINT `estadisticas_ibfk_2` FOREIGN KEY (`idjugador`) REFERENCES `jugadores` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    // El número de jugadores ya no se escribe a mano: se cuentan los inscritos
    $conection->query("ALTER TABLE equipos DROP COLUMN IF EXISTS jugadoresplantilla");
    echo "Tablas de jugadores, partidos y estadísticas listas\n";

    // Las imágenes se guardan en la base de datos, así van incluidas al exportarla
    $conection->query("ALTER TABLE equipos ADD COLUMN IF NOT EXISTS escudo mediumblob DEFAULT NULL");
    $conection->query("ALTER TABLE jugadores ADD COLUMN IF NOT EXISTS foto mediumblob DEFAULT NULL");
    echo "Escudos y fotos listos\n";

    // Los partidos del calendario no tienen puntos hasta que se juegan
    $conection->query("ALTER TABLE partidos MODIFY puntoslocal int(11) DEFAULT NULL, MODIFY puntosvisitante int(11) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS jornada int(11) DEFAULT NULL");
    echo "Calendario listo\n";
