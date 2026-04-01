-- Ejecuta esto en phpMyAdmin una sola vez
CREATE TABLE IF NOT EXISTS participantes_test (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    nombre   VARCHAR(150) NOT NULL,
    cedula   VARCHAR(20)  NOT NULL,
    edad     TINYINT      NOT NULL,
    fecha    DATETIME     DEFAULT CURRENT_TIMESTAMP
);
