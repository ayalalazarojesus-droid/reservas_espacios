-- Estructura principal actualizada para el Hito 3.
-- La fuente oficial de la estructura son las migraciones de Laravel.

CREATE TABLE espacios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre VARCHAR(255) NOT NULL,
    tipo VARCHAR(255) NOT NULL,
    capacidad INTEGER NOT NULL,
    ubicacion VARCHAR(255) NOT NULL,
    tarifa DECIMAL(8,2) NOT NULL DEFAULT 0,
    estado VARCHAR(255) NOT NULL DEFAULT 'Disponible',
    hora_apertura TIME NOT NULL DEFAULT '08:00',
    hora_cierre TIME NOT NULL DEFAULT '20:00',
    created_at DATETIME NULL,
    updated_at DATETIME NULL
);

CREATE TABLE reservas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    espacio_id INTEGER NOT NULL,
    fecha DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    personas INTEGER NOT NULL,
    observacion VARCHAR(250) NULL,
    estado VARCHAR(255) NOT NULL DEFAULT 'Pendiente',
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (espacio_id) REFERENCES espacios(id)
);
