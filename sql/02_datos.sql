-- datos ficticios, ejecutar despues del esquema
SET NAMES utf8mb4;
USE limpieza_caso06;

-- todas las cuentas usan la clave: clave123 (guardada como hash)
INSERT INTO usuarios (id, nombre, usuario, clave_hash, rol) VALUES
(1, 'Irene',  'irene',  '$2y$10$vs5cH1iAvgffKleDe2rf6OdgV.C9ME7gfdUV5jBK4UaMeu1ngDPeq', 'supervision'),
(2, 'Carlos', 'carlos', '$2y$10$vs5cH1iAvgffKleDe2rf6OdgV.C9ME7gfdUV5jBK4UaMeu1ngDPeq', 'auxiliar'),
(3, 'Marta',  'marta',  '$2y$10$vs5cH1iAvgffKleDe2rf6OdgV.C9ME7gfdUV5jBK4UaMeu1ngDPeq', 'auxiliar');

INSERT INTO ambientes (id, codigo, nombre) VALUES
(1, 'A-01', 'Sala de profesores'),
(2, 'A-02', 'Aula 201'),
(3, 'A-03', 'Laboratorio de cómputo');

-- t-170 y t-171 son las del caso, las otras sirven para probar rf2
INSERT INTO tareas (codigo, descripcion, ambiente_id, auxiliar_id, estado) VALUES
('T-170', 'Limpieza de mesas y piso', 2, 2, 'pendiente'),
('T-171', 'Limpieza general del laboratorio', 3, 3, 'pendiente'),
('T-172', 'Limpieza de ventanas', 1, 2, 'asignada'),
('T-173', 'Vaciado de tachos', 2, 3, 'asignada');
