<?php

    // La conexión con la base de datos, la misma para todas las páginas
    try {
        $conection=mysqli_connect("localhost","root","","ngalaxystar");
        $conection->set_charset("utf8mb4");
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        exit("No se puede conectar con la base de datos. Compruebe que MySQL está encendido en XAMPP y que ha importado ngalaxystar.sql.");
    }
