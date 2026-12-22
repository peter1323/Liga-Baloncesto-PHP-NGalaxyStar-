# Liga-Baloncesto-PHP-NGalaxyStar-
Liga Baloncesto PHP (NGalaxyStar) 

## Manual de cómo ejecutarlo
Necesitas [XAMPP](https://www.apachefriends.org/es/) con PHP 8.1 o superior.

1. Abre XAMPP y enciende **Apache** y **MySQL**.
2. Entra en http://localhost/phpmyadmin, pulsa **Importar** y elige el archivo `ngalaxystar.sql`. Eso crea la base de datos.
3. Copia la carpeta `Proyecto_Pedro_PHP` entera dentro de la carpeta `htdocs` de XAMPP.
4. Abre http://localhost/Proyecto_Pedro_PHP/login.php
5. Regístrate o usa el usuario del archivo `usuario y contraseña para prueba.txt`.

### Si ya tenías la base de datos de antes
No la vuelvas a importar. Haz una copia desde phpMyAdmin (**Exportar**) y ejecuta una vez, desde la carpeta del proyecto, este comando para ponerla al día:

```
C:\xampp\php\php.exe actualizar_basedatos.php
```

## Quién puede hacer qué
- **Presidente** (cualquiera que se registre): inscribe un equipo, el suyo, con sus entrenadores y hasta 15 jugadores, los partidos que juega en casa y las estadísticas de sus jugadores. Solo puede cambiar lo de su equipo.
- **Sin iniciar sesión**: se pueden ver la clasificación y los partidos, pero no los jugadores, sus fotos ni sus estadísticas.
- **Administrador**: puede tocar cualquier equipo o partido y elegir los presidentes. En **Gestionar usuarios** pone una contraseña nueva a quien la olvide y nombra a otros administradores. Al principio es Pedro.

## La clasificación
Se calcula sola con los partidos: 2 puntos por ganar y 1 por perder. Los empates se deciden por la diferencia de puntos. Un equipo que ya ha jugado no se puede borrar, porque cambiaría la clasificación de sus rivales.

La clasificación, los partidos y las estadísticas se pueden imprimir o guardar en PDF.

## Escudos y fotos
Cada equipo puede tener su escudo y cada jugador su foto. El navegador las reduce antes de enviarlas y se guardan en la base de datos, así van incluidas al exportarla.

## Cómo está organizado
| Archivo | Qué hace |
|---|---|
| `conexion.php` | La conexión con la base de datos |
| `sesion.php` y `comprobarsesion.php` | Abren la sesión y mandan al login a quien no ha entrado |
| `permisos.php` | Comprueba que el equipo es del usuario antes de tocarlo |
| `cabecera.php`, `menu.php` y `pie.php` | Lo que se repite en todas las páginas |
| `estilos.css` | El diseño |

Para comprobar que todo va bien, con la web en marcha:

```
C:\xampp\php\php.exe pruebas\prueba_seguridad.php http://localhost/Proyecto_Pedro_PHP
```

### Más información en el Documento: Proyectophp_PGV.docx

![](https://github.com/peter1323/Liga-Baloncesto-PHP-NGalaxyStar-/blob/main/Proyecto_Pedro_PHP/portada.jpg)
