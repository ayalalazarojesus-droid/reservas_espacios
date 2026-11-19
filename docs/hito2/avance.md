# Tabla de avance del módulo cliente - Hito 2

| Funcionalidad del módulo | Estado | Referencia Git | Observaciones |
|---|---|---|---|
| Inicio de sesión y acceso exclusivo del cliente | Completada | `feature/modulo-cliente` | Se mantiene la autenticación y protección por rol implementadas desde el Hito 1. |
| Consultar espacios desde la base de datos | Completada | `feature/modulo-cliente` | El listado se obtiene mediante el modelo `Espacio`. |
| Seleccionar un espacio disponible | Completada | `feature/modulo-cliente` | El botón Reservar traslada el espacio seleccionado al formulario. |
| Registrar una reserva | Completada | `feature/modulo-cliente` | La información se valida y se almacena mediante el modelo `Reserva`. |
| Consultar mis reservas | Completada | `feature/modulo-cliente` | El historial muestra únicamente las reservas del usuario autenticado. |
| Validaciones y mensajes | Completada | `feature/modulo-cliente` | El formulario muestra errores por campos obligatorios y confirmación después del registro. |

## Estado general

El módulo principal del cliente cumple las funcionalidades mínimas solicitadas de extremo a extremo: consulta información real almacenada en la base de datos y registra nuevas reservas que permanecen disponibles en el historial del usuario.
