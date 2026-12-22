<?php

    // Pone al día una base de datos ngalaxystar que ya existía: cifra las contraseñas y crea el administrador.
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
