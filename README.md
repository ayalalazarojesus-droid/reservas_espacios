# Sistema de Reservas de Espacios de Trabajo

Proyecto desarrollado en Laravel para el curso Lenguaje de Programación III. El estado actual corresponde al Hito 3 y presenta un 70% de avance funcional verificable.

## Funcionalidades implementadas

- Registro, inicio y cierre de sesión mediante Laravel Starter Kit.
- Roles `admin` y `cliente` con rutas protegidas por middleware.
- Redirección al panel correspondiente según el tipo de usuario.
- Bloqueo 403 cuando un usuario intenta ingresar al módulo de otro rol.
- Diseño común con menú desplegable y estilos del proyecto.
- Espacios y reservas almacenados en SQLite mediante Eloquent.
- Consulta y filtrado de espacios por tipo, ubicación y capacidad.
- Registro de reservas con validación de capacidad, fecha y horario del espacio.
- Historial de reservas del cliente autenticado.
- Panel del administrador con información obtenida de la base de datos.
- Registro de nuevos espacios desde el módulo administrador.
- Administración del estado y horario disponible de cada espacio.
- Consulta de reservas reales desde el módulo administrador.
- Actualización del estado de las reservas.
- Seeders para usuarios, espacios y reservas de prueba.
- Pruebas automáticas para los módulos cliente y administrador.

## Funciones del Hito final

- Consulta de ocupación por día y bloqueo de cruces para reservas pendientes y confirmadas.
- Cancelación de reservas futuras por su titular. Los pagos simulados se conservan como anulados.
- Pago simulado desde Mis reservas, con importe proporcional a los minutos y a la tarifa por hora fijada al reservar. Para reservas anteriores a la migración se usa la tarifa disponible al migrar.
- Confirmación administrativa manual o confirmación por pago simulado. El administrador no puede modificar una reserva pagada.
- Edición y baja lógica de espacios. Se protegen los horarios, el aforo y las reservas activas, incluyendo las que están en curso.
- Los horarios corresponden a America/Lima. Las pruebas automáticas utilizan SQLite en memoria.

## Avance del Hito 3

El avance se ha organizado sobre las funciones principales del proyecto. Las funciones completadas representan el 70% y el 30% restante se concentra en prevención de cruces de horario, cancelación de reservas, pagos y edición o eliminación completa de espacios.

## Requisitos

- PHP 8.4 con PDO SQLite (versión comprobada con las dependencias de desarrollo).
- Composer.
- Node.js y npm.
- SQLite habilitado en PHP.

## Instalación desde GitHub

```bash
composer install
```

En Windows PowerShell:

```powershell
if (!(Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
```

En un clon nuevo con base independiente, crear las tablas y cargar datos de demostración:

```bash
php artisan migrate --seed
```

Instalar y compilar recursos:

```bash
npm ci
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
- `/admin/espacios/{espacio}/disponibilidad`
- `/admin/reservas`

### Cliente

- `/cliente/dashboard`
- `/cliente/espacios`
- `/cliente/reservar`
- `/cliente/reservas`

## Documentación

- `docs/branding.md`: identidad visual del sistema.
- `docs/matriz-navegacion.md`: accesos por tipo de usuario.
- `docs/bitacora.md`: registro de desarrollo.
- `docs/hito2/`: evidencias correspondientes al Hito 2.
- `docs/hito3/avance.md`: cálculo del avance funcional.
- `docs/hito3/plan.md`: funciones que forman el 30% restante.

## Base de datos

El proyecto utiliza SQLite en el entorno de desarrollo. El archivo local de la base no se versiona. La estructura se reconstruye mediante migraciones y los datos de demostración se cargan mediante seeders. También se incluye `database/script.sql` como referencia.
