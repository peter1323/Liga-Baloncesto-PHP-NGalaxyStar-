<?php

    // Cifra con BCrypt las contraseñas de una base de datos ngalaxystar que ya existía.
    // Si la base de datos se crea de cero con ngalaxystar.sql no hace falta: ya viene cifrada.
    //
    // Haga antes una copia de seguridad desde phpMyAdmin (Exportar): el cifrado no se puede deshacer.
    // Se ejecuta una vez desde la terminal, y no pasa nada si se repite:
    //     C:\xampp\php\php.exe cifrar_contrasenas.php

    // Desde el navegador no se puede ejecutar
    if (PHP_SAPI!='cli') exit;

    $conection=mysqli_connect("localhost","root","","ngalaxystar");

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
