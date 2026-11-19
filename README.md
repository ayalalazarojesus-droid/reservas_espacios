# Sistema de Reservas de Espacios de Trabajo

Proyecto desarrollado en Laravel para el curso Lenguaje de Programación III. El estado actual incorpora la base del Hito 1 y el módulo principal del cliente correspondiente al Hito 2.

## Funcionalidades implementadas

- Registro, inicio y cierre de sesión mediante Laravel Starter Kit.
- Roles `admin` y `cliente` con rutas protegidas por middleware.
- Redirección al panel correspondiente según el tipo de usuario.
- Bloqueo 403 cuando un usuario intenta ingresar al módulo de otro rol.
- Diseño común con branding y menú desplegable.
- Modelo `Espacio` con datos almacenados en la base de datos.
- Modelo `Reserva` relacionado con usuario y espacio.
- Listado de espacios obtenido mediante Eloquent.
- Formulario de reserva con validación de datos.
- Registro real de reservas en la tabla `reservas`.
- Historial de reservas filtrado por el usuario autenticado.
- Dashboard del cliente con conteos reales.
- Seeders para usuarios, espacios y reservas de prueba.
- Pruebas automáticas del módulo principal del cliente.

## Requisitos

- PHP 8.3 o superior.
- Composer.
- Node.js y npm.
- SQLite habilitado en PHP.

## Instalación desde GitHub

```bash
composer install
```

En Windows PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
New-Item database/database.sqlite -ItemType File -Force
```

Crear la base y cargar datos de prueba:

```bash
php artisan migrate:fresh --seed
```

Instalar y compilar recursos:

```bash
npm install
npm run build
```

Iniciar Laravel:

```bash
php artisan serve
```

Abrir `http://127.0.0.1:8000`.

## Usuarios de prueba

| Tipo | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@test.com` | `12345678` |
| Cliente | `cliente@test.com` | `12345678` |

Las credenciales se utilizan únicamente para pruebas académicas.

## Rutas principales

### Administrador

- `/admin/dashboard`
- `/admin/espacios`
- `/admin/espacios/crear`
- `/admin/reservas`

### Cliente

- `/cliente/dashboard`
- `/cliente/espacios`
- `/cliente/reservar`
- `/cliente/reservas`

## Documentación

- `docs/branding.md`: identidad visual del sistema.
- `docs/matriz-navegacion.md`: accesos por tipo de usuario.
- `docs/bitacora.md` y `docs/bitacora.docx`: registro de desarrollo.
- `docs/hito2/avance.md` y `avance.docx`: estado del módulo cliente.
- `docs/hito2/pruebas.md` y `pruebas.docx`: pruebas manuales realizadas.
- `docs/hito2/capturas/`: evidencias visuales del Hito 2.
- `docs/hito2/video.md`: enlace al video de demostración alojado en Google Drive.
- `docs/hito2/informe-evidencias-hito2.docx`: informe de evidencias.

## Base de datos

El proyecto utiliza SQLite en el entorno de desarrollo. El archivo de base local no se versiona; las tablas se reconstruyen mediante migraciones y los datos de demostración mediante seeders. También se incluye `database/script.sql` como referencia de la estructura utilizada.
