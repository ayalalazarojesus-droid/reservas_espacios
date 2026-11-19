# Casos de prueba manuales - Hito 2

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
|---|---|---|---|---|
| 1 | Consultar espacios | Iniciar sesión como cliente y abrir Espacios | Se muestran los espacios almacenados en la base de datos, con capacidad, ubicación, tarifa y estado. | Aprobado |
| 2 | Registrar una reserva válida | Seleccionar un espacio disponible, ingresar fecha, horario y número de personas y guardar | La reserva se almacena, aparece el mensaje de éxito y el historial incrementa su cantidad de registros. | Aprobado |
| 3 | Validar campos obligatorios | Abrir Reservar y enviar el formulario vacío | Se muestra el aviso general y los mensajes de validación debajo de cada campo obligatorio. | Aprobado |
| 4 | Consultar mis reservas | Registrar una reserva y abrir Mis reservas | La nueva reserva aparece en el historial del cliente con su horario, cantidad de personas y estado. | Aprobado |
| 5 | Comprobar persistencia en SQLite | Registrar una reserva y abrir `database.sqlite` con SQLite Viewer | El nuevo registro se observa en la tabla `reservas` con los datos almacenados. | Aprobado |
