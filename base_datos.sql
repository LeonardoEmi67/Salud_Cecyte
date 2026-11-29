/**
 * Estructura y datos iniciales de la base salud_mental.
 *
 * Tablas:
 * temas: temas de Aprende (titulo, descripcion, icono, destacado).
 *        destacado = 1 los muestra en Inicio.
 * recursos: elementos de Recursos (titulo, descripcion).
 * contactos: formas de contacto de la página Ayuda.
 * solicitudes_ayuda: mensajes enviados desde el formulario de Ayuda
 *        (nombre opcional, mensaje y fecha automática).
 *
 * La columna imagen de temas y recursos ya no se usa: las imágenes se
 * configuran en imagenes.php. Para instalarla se ejecuta este script en
 * MySQL Workbench o se importa en phpMyAdmin.
 *
 * @package SaludMental
 * @author  Leonardo Emiliano Moreira Cruz Y OT.
 * @version 1.0
 */
CREATE DATABASE IF NOT EXISTS salud_mental CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE salud_mental;

CREATE TABLE IF NOT EXISTS temas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(100) NOT NULL,
  descripcion VARCHAR(255) NOT NULL,
  icono VARCHAR(10) NOT NULL,
  imagen VARCHAR(100) NULL,
  destacado TINYINT(1) NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS recursos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(100) NOT NULL,
  descripcion VARCHAR(255) NOT NULL,
  imagen VARCHAR(100) NULL
);

CREATE TABLE IF NOT EXISTS contactos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(100) NOT NULL,
  detalle VARCHAR(255) NOT NULL,
  icono VARCHAR(10) NOT NULL
);

CREATE TABLE IF NOT EXISTS solicitudes_ayuda (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NULL,
  mensaje TEXT NOT NULL,
  fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO temas (titulo, descripcion, icono, imagen, destacado) VALUES
('Ansiedad', 'Más información', '🌬️', 'ansiedad.jpg', 1),
('Estrés escolar', 'Más información', '🎒', 'estres.jpg', 1),
('Depresión', 'Más información', '☹️', 'depresion.jpg', 1),
('Sueño y hábitos', 'Más información', '🌙', 'sueno.jpg', 1),
('Bullying', 'Más información', '❗', 'bullying.jpg', 0),
('Adicciones', 'Más información', '💊', 'adicciones.jpg', 0);

INSERT INTO recursos (titulo, descripcion, imagen) VALUES
('Respiración guiada', 'Ejercicios para calmar tu mente y reducir el estrés.', 'respiracion.jpg'),
('Relajación', 'Técnicas para liberar la tensión y sentirte mejor.', 'relajacion.jpg'),
('Videos', 'Contenido útil sobre salud mental y bienestar.', 'videos.jpg'),
('Recomendaciones', 'Consejos y hábitos para tu bienestar diario.', 'recomendaciones.jpg');

INSERT INTO contactos (titulo, detalle, icono) VALUES
('Correo electrónico', 'ayuda@lindamexico.gob.mx', '✉️'),
('Centros de atención', 'Consulta el más cercano', '📌'),
('Redes sociales', 'Síguenos y mantente informado', '👤');
