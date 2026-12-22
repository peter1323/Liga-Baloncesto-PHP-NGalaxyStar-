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
No la vuelvas a importar. Haz una copia desde phpMyAdmin (**Exportar**) y ejecuta una vez, desde la carpeta del proyecto, este comando para cifrar las contraseñas:

```
C:\xampp\php\php.exe cifrar_contrasenas.php
```

## Cómo está organizado
| Archivo | Qué hace |
|---|---|
| `conexion.php` | La conexión con la base de datos |
| `sesion.php` y `comprobarsesion.php` | Abren la sesión y mandan al login a quien no ha entrado |
| `cabecera.php`, `menu.php` y `pie.php` | Lo que se repite en todas las páginas |
| `estilos.css` | El diseño |

Para comprobar que todo va bien, con la web en marcha:

```
C:\xampp\php\php.exe pruebas\prueba_seguridad.php http://localhost/Proyecto_Pedro_PHP
```

### Más información en el Documento: Proyectophp_PGV.docx

![](https://github.com/peter1323/Liga-Baloncesto-PHP-NGalaxyStar-/blob/main/Proyecto_Pedro_PHP/portada.jpg)
