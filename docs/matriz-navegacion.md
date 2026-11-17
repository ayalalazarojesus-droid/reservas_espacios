# Matriz de navegación

| Vista o ruta | Invitado | Cliente | Administrador |
|---|:---:|:---:|:---:|
| Página de bienvenida `/` | Sí | Sí | Sí |
| Registro | Sí | No requerido | No requerido |
| Inicio de sesión | Sí | No requerido | No requerido |
| `/cliente/dashboard` | Redirige a login | Sí | 403 |
| `/cliente/espacios` | Redirige a login | Sí | 403 |
| `/cliente/reservar` | Redirige a login | Sí | 403 |
| `/cliente/reservas` | Redirige a login | Sí | 403 |
| `/admin/dashboard` | Redirige a login | 403 | Sí |
| `/admin/espacios` | Redirige a login | 403 | Sí |
| `/admin/espacios/crear` | Redirige a login | 403 | Sí |
| `/admin/reservas` | Redirige a login | 403 | Sí |

## Menús por usuario

### Invitado

La página de bienvenida presenta las opciones de iniciar sesión y registrarse.

### Cliente

El menú desplegable presenta Inicio, Espacios, Reservar y Mis reservas.

### Administrador

El menú desplegable presenta Inicio, Espacios, Nuevo espacio y Reservas.
