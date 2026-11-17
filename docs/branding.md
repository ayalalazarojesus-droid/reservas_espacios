# Identidad visual del sistema

## Paleta de colores

La interfaz utiliza una paleta sencilla para mantener uniformidad sin agregar complejidad innecesaria.

| Elemento | Color | HEX |
|---|---|---|
| Primario | Azul oscuro | `#1E3A8A` |
| Secundario | Azul | `#2563EB` |
| Acento | Verde | `#16A34A` |
| Fondo | Gris claro | `#F3F4F6` |
| Texto | Gris muy oscuro | `#111827` |

## Aplicación

Los colores principales se encuentran declarados como variables CSS en `public/css/hito.css`. Las vistas utilizan clases compartidas y no repiten colores directamente en cada archivo Blade.

El menú principal se mantiene oculto y se despliega desde un botón azul ubicado en la esquina superior izquierda. Los paneles, formularios y tablas utilizan bordes rectos con un radio pequeño para conservar una apariencia sencilla y apropiada para un proyecto académico.

Los estados de disponibilidad y reserva utilizan colores auxiliares únicamente para facilitar su lectura.
