# Sistema de Reservas de Espacios de Trabajo

Proyecto desarrollado en Laravel para el Hito 1 del curso Lenguaje de Programación III.

## Funcionalidades del Hito 1

- Registro, inicio y cierre de sesión mediante Laravel Starter Kit.
- Dos tipos de usuario: administrador y cliente.
- Redirección al panel correspondiente según el tipo de usuario.
- Rutas privadas protegidas con middleware.
- Acceso incorrecto entre roles bloqueado con respuesta 403.
- Panel y navegación diferenciados para administrador y cliente.
- Formularios Blade con `@csrf`, validación y mensajes de error.
- Tablas alimentadas por arreglos estáticos definidos en los controladores.
- No se utilizan consultas Eloquent ni `DB::` para los datos de las vistas del Hito 1.
- Paleta visual centralizada mediante variables CSS.

## Requisitos

- PHP 8.3 o superior.
- Composer.
- Node.js y npm.
- SQLite habilitado en PHP.

## Instalación desde GitHub

1. Clonar el repositorio.
2. Entrar a la carpeta del proyecto.
3. Instalar dependencias PHP:

```bash
composer install
```

4. Crear el archivo de entorno:

En Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

5. Generar la clave de Laravel:

```bash
php artisan key:generate
```

6. Crear el archivo SQLite si todavía no existe:

En Windows PowerShell:

```powershell
New-Item database/database.sqlite -ItemType File -Force
```

7. Ejecutar migraciones y seeders:

```bash
php artisan migrate --seed
```

8. Instalar y compilar recursos del Starter Kit:

```bash
npm install
npm run build
```

9. Iniciar Laravel:

```bash
php artisan serve
```

10. Abrir `http://127.0.0.1:8000`.

## Usuarios de prueba

| Tipo | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@test.com` | `12345678` |
| Cliente | `cliente@test.com` | `12345678` |

Las credenciales son únicamente de prueba.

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

La carpeta `docs/` contiene:

- `branding.md`: paleta y criterio visual.
- `matriz-navegacion.md`: accesos por tipo de usuario.
- `bitacora.md` y `bitacora.docx`: registro de actividades.
- `evidencias/README.md`: lista de capturas que deben incorporarse antes de la entrega final.

## Nota del Hito 1

Los formularios validan los datos recibidos, pero todavía no almacenan espacios ni reservas. Los datos mostrados en tablas son arreglos estáticos enviados desde los controladores, de acuerdo con el alcance de este hito.
