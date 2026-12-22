<?php

    // Comprueba la seguridad de la web en marcha. No guarda nada en la base de datos.
    //     C:\xampp\php\php.exe pruebas\prueba_seguridad.php http://localhost/proyecto_Pedro

    $web=$argv[1] ?? "http://localhost/proyecto_Pedro";
    $fallos=0;

    // Pide una página y devuelve a donde redirige, lo que enseña y la cookie de la sesión
    function pedir($pagina,$datos=null,$cookie=''){
        global $web;
        $curl=curl_init("$web/$pagina");
        curl_setopt_array($curl,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_HEADER=>true,CURLOPT_COOKIE=>$cookie]);
        if ($datos!==null) curl_setopt($curl,CURLOPT_POSTFIELDS,http_build_query($datos));
        $texto=curl_exec($curl);
        if ($texto===false) exit("No se puede abrir $web: ".curl_error($curl)."\n");
        preg_match('/^location: *(\S+)/mi',$texto,$destino);
        preg_match_all('/^set-cookie: *([^;\s]+)/mi',$texto,$cookies);
        return ['destino'=>$destino[1] ?? '','texto'=>$texto,'cookie'=>end($cookies[1]) ?: $cookie];
    }

    function comprobar($que,$bien){
        global $fallos;
        echo ($bien ? "BIEN   " : "FALLO  ").$que."\n";
        if (!$bien) $fallos++;
    }

    // Sin iniciar sesión todas mandan al login y no siguen ejecutándose (no llegan a cerrar el html)
    $paginas=['panel.php','inscripci%C3%B3n.php','inscripcionentrenador.php','insertinscripcion.php','inscrientre.php',
        'tablaequipos.php','tablaentrenadores.php','errorinscri.php','cerrar.php',
        'borrarequipo.php','borrarentrenador.php','cambiarcontrasena.php','validarcontrasena.php',
        'gestionarusuarios.php','validarusuarios.php','jugadores.php','insertjugador.php','borrarjugador.php',
        'insertpartido.php','borrarpartido.php','estadisticas.php','anotarestadisticas.php',
        'calendario.php','generarcalendario.php'];
    foreach ($paginas as $pagina) {
        $r=pedir($pagina);
        comprobar("$pagina pide iniciar sesión",$r['destino']=='login.php' && !str_contains($r['texto'],'</html>'));
    }

    // Estas se pueden ver sin iniciar sesión, pero sin formularios ni botones para cambiar nada
    foreach (['partidos.php','clasificacion.php'] as $pagina) {
        $texto=pedir($pagina)['texto'];
        comprobar("$pagina se ve sin iniciar sesión, solo para mirar",str_contains($texto,'</html>') && !str_contains($texto,'<form') && !preg_match('/<b>(Warning|Notice|Fatal error|Deprecated)/',$texto));
    }

    comprobar("Las fotos de los jugadores no se ven sin iniciar sesión",!str_contains(pedir('imagen.php?jugador=1')['texto'],'image/'));

    $mal=pedir('validar.php',['usuario'=>'prueba','contraseña'=>'esta no es']);
    comprobar("Una contraseña mala manda al error",$mal['destino']=='errorlogin.php');
    comprobar("Una contraseña mala no deja abrir el panel",pedir('panel.php',null,$mal['cookie'])['destino']=='login.php');

    $sql=pedir('validar.php',['usuario'=>"x' or 1=1 -- ",'contraseña'=>'x']);
    comprobar("No se entra con código SQL",$sql['destino']=='errorlogin.php');

    // El usuario de prueba que viene en ngalaxystar.sql
    $bien=pedir('validar.php',['usuario'=>'prueba','contraseña'=>'prueba123']);
    comprobar("El usuario de prueba entra",$bien['destino']=='panel.php');
    comprobar("El usuario de prueba abre el panel",str_contains(pedir('panel.php',null,$bien['cookie'])['texto'],'</html>'));

    comprobar("La sesión no se puede usar desde otras webs",str_contains($bien['texto'],'SameSite=Lax'));

    foreach (['panel.php','inscripci%C3%B3n.php','inscripcionentrenador.php','tablaequipos.php','tablaentrenadores.php','cambiarcontrasena.php',
        'jugadores.php?idequipo=1','partidos.php','clasificacion.php','estadisticas.php'] as $pagina) {
        $texto=pedir($pagina,null,$bien['cookie'])['texto'];
        comprobar("$pagina se ve entera y con menú",str_contains($texto,'</html>') && str_contains($texto,'<nav>') && !preg_match('/<b>(Warning|Notice|Fatal error|Deprecated)/',$texto));
    }

    // Las páginas del administrador mandan al panel a los demás
    foreach (['gestionarusuarios.php','validarusuarios.php','calendario.php','generarcalendario.php'] as $pagina) {
        comprobar("$pagina es solo para el administrador",pedir($pagina,null,$bien['cookie'])['destino']=='panel.php');
    }

    // El equipo 1 es el Real Madrid, de Pedro
    comprobar("No se edita el equipo de otro",pedir('inscripci%C3%B3n.php?id=1',null,$bien['cookie'])['destino']=='errorinscri.php');
    comprobar("No se editan los entrenadores de otro",pedir('inscripcionentrenador.php?idequipo=1',null,$bien['cookie'])['destino']=='errorinscri.php');

    // Los datos de estas van mal a propósito, para que no se guarde nada ni aunque falle la comprobación
    $jugador=pedir('insertjugador.php',['idequipo'=>1,'nombre'=>'Prueba','dorsal'=>100],$bien['cookie']);
    comprobar("No se inscriben jugadores en el equipo de otro",$jugador['destino']=='errorinscri.php');
    $partido=pedir('insertpartido.php',['idlocal'=>1,'idvisitante'=>1],$bien['cookie']);
    comprobar("No se inscriben partidos en casa de otro",$partido['destino']=='errorinscri.php');
    $equipo=pedir('insertinscripcion.php',['nombreequipo'=>' ','idciudad'=>1],$bien['cookie']);
    comprobar("No se inscribe un equipo sin nombre",$equipo['destino']=='errorinscri.php');

    echo $fallos ? "\nHan fallado $fallos\n" : "\nTodo bien\n";
    exit($fallos ? 1 : 0);
