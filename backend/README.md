# Backend para XAMPP

Este proyecto queda listo con PHP + MySQL para ejecutarse con XAMPP.

## 1. Importar la base de datos

1. Abre XAMPP y enciende `Apache` y `MySQL`.
2. Entra a `http://localhost/phpmyadmin` o `http://localhost:8080/phpmyadmin` si Apache usa el puerto 8080.
3. Importa el archivo `backend/database/escuela_futbol_rsm.sql`.
4. Usa `utf-8` como conjunto de caracteres del archivo.

## 2. Ubicacion del proyecto

Pon la carpeta en:

`C:\xampp\htdocs\Proyecto-Git`

Luego abre:

`http://localhost/Proyecto-Git/index.html`

o, si tu Apache corre en 8080:

`http://localhost:8080/Proyecto-Git/index.html`

## 3. Credenciales del administrador

- Correo: `admin@rsm.com`
- Contrasena: `Admin123*`

## 4. Rutas principales

- `index.html`
- `Inscripcionn.html`
- `categorias.html`
- `Horarios.html`
- `gestion.html`
- `admin.html`

## 5. Que puedes probar

1. Registrar un jugador desde `Inscripcionn.html`.
2. Verlo aparecer en `categorias.html`.
3. Confirmar el ingreso en `gestion.html`.
4. Entrar a `admin.html` para editar o eliminar la inscripcion.

## 6. Configuracion de MySQL

Si tu usuario o clave de MySQL es diferente, cambia estos valores en `backend/config/database.php`:

- `$username`
- `$password`
- `$dbName`
