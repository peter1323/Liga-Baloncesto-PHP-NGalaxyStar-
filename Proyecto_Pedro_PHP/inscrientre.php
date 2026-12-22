<html>
<head>
    <style>
         body{
                background-image: url('13.jpg');
                background-repeat: no-repeat;
                background-size: 100% 100%;
                color: whitesmoke;
                text-align: center;
                width: 90%;
                margin-top: 200px; 
                font-size: 25px;
            } 

            .color{
                color: whitesmoke;
                text-shadow: 2px 2px 2px black;
                text-decoration: none;
                font-size: 25px;
            }
        </style>
</head>
<body>

    <?php

            // Este if sirve para que nadie pueda entrar sin registrarse
            session_start();

            if (isset($_SESSION['usuario'])==false){ 
                header("location:login.php");
                exit;
            }

            // para conectar con la base de datos
            $conection=mysqli_connect("localhost","root","","ngalaxystar");

            //Para recoger los datos del formulario de los equipos
            $nombre=trim($_POST['nombre1e'] ?? '');
            $nombree=trim($_POST['nombre2e'] ?? '');
            $nequipo=(int)($_POST['idequipo'] ?? 0);

            // Los nombres no pueden estar vacios ni pasar de lo que cabe en la base de datos
            if ($nombre=='' || $nombree=='' || mb_strlen($nombre)>255 || mb_strlen($nombree)>255){
                header("location:errorinscri.php");
                exit;
            }

            //La consulta para insertar los datos en la tabla de la base de datos
            $consulta=$conection->prepare("INSERT INTO entrenadores (entrenador1,entrenador2,idequipo)
            VALUES (?,?,?)");
            $consulta->bind_param("ssi",$nombre,$nombree,$nequipo);

            //Segun si se registre o no bien la inscripción te pondra exito al inscribir o te mandara a una pagina de error al inscribir
            try {
                $consulta->execute();
            } catch (mysqli_sql_exception $e) {
                header("location:errorinscri.php");
                exit;
            }

            echo "Inscripción de entrenadores con exito";

            mysqli_close($conection);
    ?>

    <p></p>
    <!-- Enlace para volver al panel de control -->
    <a class="color" href="panel.php">Click para volver al panel de control</a>

</body>
</html>