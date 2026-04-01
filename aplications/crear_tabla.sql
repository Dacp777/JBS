-- ============================================================
--  Ejecuta esto en phpMyAdmin (cPanel) una sola vez
--  Crea la base de datos si no la tienes, luego ejecuta:
-- ============================================================

CREATE TABLE IF NOT EXISTS respuestas_encuesta (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nombre        VARCHAR(150)  NOT NULL,
    cedula        VARCHAR(20)   NOT NULL,
    calificacion  TINYINT       NOT NULL CHECK (calificacion BETWEEN 1 AND 5),
    fecha         DATETIME      DEFAULT CURRENT_TIMESTAMP
);
