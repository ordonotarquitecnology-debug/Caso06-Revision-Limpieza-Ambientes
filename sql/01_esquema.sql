-- crea la base desde cero, se puede ejecutar varias veces
DROP DATABASE IF EXISTS limpieza_caso06;
CREATE DATABASE limpieza_caso06 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE limpieza_caso06;

-- cuentas del sistema, el rol decide los permisos
CREATE TABLE usuarios (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nombre     VARCHAR(80)  NOT NULL,
    usuario    VARCHAR(40)  NOT NULL UNIQUE,
    clave_hash VARCHAR(255) NOT NULL,
    rol        ENUM('auxiliar','supervision') NOT NULL
) ENGINE=InnoDB;

CREATE TABLE ambientes (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(10) NOT NULL UNIQUE,
    nombre VARCHAR(80) NOT NULL
) ENGINE=InnoDB;

-- cada tarea es de un ambiente y de un auxiliar
CREATE TABLE tareas (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    codigo      VARCHAR(10)  NOT NULL UNIQUE,
    descripcion VARCHAR(150) NOT NULL,
    ambiente_id INT NOT NULL,
    auxiliar_id INT NOT NULL,
    estado      ENUM('asignada','pendiente','conforme','observada') NOT NULL DEFAULT 'asignada',
    FOREIGN KEY (ambiente_id) REFERENCES ambientes(id),
    FOREIGN KEY (auxiliar_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- historial de decisiones de supervision
CREATE TABLE revisiones (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    tarea_id      INT NOT NULL,
    supervisor_id INT NOT NULL,
    resultado     ENUM('conforme','observada') NOT NULL,
    motivo        VARCHAR(255) NULL,
    creada_en     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tarea_id)      REFERENCES tareas(id),
    FOREIGN KEY (supervisor_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;
