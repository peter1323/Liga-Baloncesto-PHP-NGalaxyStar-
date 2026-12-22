# 🏀 NGALAXYSTAR — Liga de baloncesto en PHP

Web para llevar una liga de baloncesto: equipos, jugadores, entrenadores, calendario, resultados, clasificación y estadísticas.

Autor: **Pedro García Vicente**

![Pantalla de inicio](capturas/login.jpg)

- [Instalación](#-instalación)
- [Cómo se usa](#-cómo-se-usa)
- [Si algo no funciona](#-si-algo-no-funciona)
- [Para desarrolladores](#-para-desarrolladores)

---

## 📥 Instalación

Está explicada para Windows. No hace falta saber programar, solo seguir los pasos en orden.

### 1. Instala XAMPP

XAMPP es un programa gratuito que trae lo que necesita la web: **Apache**, que la enseña en el navegador, y **MySQL**, donde se guardan los datos.

1. Entra en [apachefriends.org](https://www.apachefriends.org/es/download.html) y descarga XAMPP para Windows. Vale cualquier versión con **PHP 8.1 o superior**; está probada con la 8.2.
2. Abre el instalador. Si sale un aviso sobre el control de cuentas de usuario (UAC), pulsa **OK**.
3. Deja marcados al menos **Apache**, **MySQL**, **PHP** y **phpMyAdmin**, y la carpeta `C:\xampp`.
4. Pulsa **Next** hasta el final. Si Windows pregunta por el cortafuegos, basta con permitir las redes privadas.
5. Abre el **XAMPP Control Panel** y pulsa **Start** en **Apache** y en **MySQL**. Cuando se ponen en verde, están funcionando.

### 2. Descarga el proyecto

En esta página, pulsa el botón verde **Code** y después **Download ZIP**. Descomprímelo donde quieras.

### 3. Crea la base de datos

1. Con MySQL encendido, abre http://localhost/phpmyadmin en el navegador.
2. Pulsa **Importar**, arriba.
3. Elige el archivo `ngalaxystar.sql` del proyecto y pulsa el botón de importar, al final de la página.

A la izquierda aparecerá la base de datos `ngalaxystar`.

### 4. Copia la web

Copia la carpeta `Proyecto_Pedro_PHP` entera dentro de `C:\xampp\htdocs`.

### 5. Entra

Abre **http://localhost/Proyecto_Pedro_PHP/login.php**

| Para probar como | Usuario | Contraseña |
|---|---|---|
| Administrador | `admin` | `admin` |
| Presidente | `prueba` | `prueba123` |

> ⚠️ **Antes de usarla de verdad**, entra como `admin` y ponle otra contraseña en **Cambiar contraseña**: cualquiera puede leer aquí la que trae. Haz lo mismo con Pedro, el otro administrador, en **Gestionar usuarios**.

Los demás días solo tienes que abrir XAMPP, encender Apache y MySQL, y entrar en esa dirección.

---

## 🏆 Cómo se usa

### Si eres presidente de un equipo

1. Pulsa **Registrarse**, escribe tu nombre y una contraseña, y entra.
2. En **Inscribir equipo**, pon el nombre, la ciudad y, si quieres, el escudo.
3. En **Inscribir entrenadores**, escribe los dos.
4. En **Jugadores**, añade a cada uno con su dorsal y, si quieres, su foto. Caben 15.
5. Cuando juegues en casa, entra en **Partidos**, busca el partido y pulsa **Poner resultado**.
6. En ese mismo partido, pulsa **Anotar** para poner los puntos, rebotes y asistencias de tus jugadores.

![Equipos de la liga](capturas/equipos.jpg)

### Si eres el administrador

1. Espera a que estén inscritos todos los equipos.
2. En **Partidos**, pulsa **Generar el calendario de la liga** y elige el día de la primera jornada. Se crean todos los partidos de ida y vuelta, una jornada por semana.
3. Si un resultado está mal, pulsa **Corregir** en ese partido.
4. Si alguien olvida su contraseña, ponle una nueva en **Gestionar usuarios**. Ahí también puedes nombrar a otro administrador.

Si entra un equipo a mitad de liga, vuelve al calendario, borra los partidos pendientes y genéralo otra vez. Los que ya se han jugado se respetan.

![Partidos y resultados](capturas/partidos.jpg)

### Clasificación y estadísticas

La **clasificación** se calcula sola: 2 puntos por ganar y 1 por perder. Los empates se deciden por la diferencia de puntos. Las **estadísticas** ponen arriba al máximo anotador.

Las dos, y también los partidos, se pueden **imprimir o guardar en PDF**.

![Clasificación](capturas/clasificacion.jpg)

### Quién puede hacer qué

| | Sin iniciar sesión | Presidente | Administrador |
|---|:---:|:---:|:---:|
| Ver la clasificación y los partidos | ✅ | ✅ | ✅ |
| Ver jugadores, fotos y estadísticas | | ✅ | ✅ |
| Cambiar su equipo, sus jugadores y sus resultados en casa | | ✅ | ✅ |
| Cambiar los de cualquier equipo | | | ✅ |
| Generar el calendario y gestionar usuarios | | | ✅ |

Un equipo con partidos no se puede borrar, porque cambiaría la clasificación de sus rivales.

### En el móvil

La web se adapta a la pantalla del móvil. Para abrirla desde otro aparato de tu misma red, cambia `localhost` por la dirección IP del ordenador donde está XAMPP.

<img src="capturas/movil2.jpg" alt="Panel de control en el móvil" width="260">

---

## 🔧 Si algo no funciona

| Qué pasa | Qué hacer |
|---|---|
| Apache no se pone en verde | Otro programa usa su puerto, el 80. Ciérralo, o cambia el puerto en **Config > httpd.conf**, donde pone `Listen 80` |
| "No se puede conectar con la base de datos" | MySQL está apagado, o falta importar `ngalaxystar.sql` (paso 3) |
| La página se ve sin diseño | Pulsa **Ctrl+F5** |
| Venías de una versión anterior | Mira [Actualizar](#actualizar-desde-una-versión-anterior) |

**Copia de seguridad:** en phpMyAdmin, elige `ngalaxystar` y pulsa **Exportar**. Los escudos y las fotos van incluidos.

---

## 💻 Para desarrolladores

Hecha con **PHP** y **MySQL/MariaDB**, sin librerías: no hay que instalar nada más.

### Actualizar desde una versión anterior

No vuelvas a importar el `.sql`. Haz una copia desde phpMyAdmin, copia la carpeta nueva y ejecuta una vez, desde la carpeta del proyecto:

```
C:\xampp\php\php.exe actualizar_basedatos.php
```

Conserva los datos: cifra las contraseñas y añade lo que falte. Se puede repetir sin problema.

### Cómo está organizado

| Archivo | Qué hace |
|---|---|
| `conexion.php` | La conexión con la base de datos |
| `sesion.php` y `comprobarsesion.php` | Abren la sesión y mandan al login a quien no ha entrado |
| `permisos.php` | Comprueba que el equipo es del usuario antes de tocarlo |
| `jornadas.php` | Reparte los equipos en jornadas para el calendario |
| `imagenes.php`, `imagen.php` e `imagen.js` | Reducen, guardan y enseñan los escudos y las fotos |
| `cabecera.php`, `menu.php` y `pie.php` | Lo que se repite en todas las páginas |
| `estilos.css` | El diseño |

```
usuarios (1) ──── (1) equipos (N) ──── (1) ciudades
                       │
                       ├── (1) entrenadores
                       ├── (N) jugadores
                       └── (N) partidos (en casa o fuera)

partidos (1) ── (N) estadisticas (N) ── (1) jugadores
```

### Pruebas

Con la web en marcha y los usuarios de prueba sin cambiar:

```
C:\xampp\php\php.exe pruebas\prueba_seguridad.php http://localhost/Proyecto_Pedro_PHP
C:\xampp\php\php.exe pruebas\prueba_calendario.php
```

No guardan nada en la base de datos.

### Antes de ponerla en internet

Está pensada para un ordenador propio o una red de confianza. Para publicarla habría que ponerle contraseña a MySQL, usar HTTPS y limitar los intentos de entrar.

---

📄 Más información, con capturas de todas las pantallas, en [Proyectophp_PGV.docx](Proyectophp_PGV.docx). La primera versión del proyecto está en [Proyectophp_PGV_old.docx](Proyectophp_PGV_old.docx).
