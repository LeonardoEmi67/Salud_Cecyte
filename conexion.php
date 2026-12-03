<?php
/**
 * Conexión a la base de datos y funciones auxiliares del sitio.
 *
 * Abre la conexión MySQL de XAMPP a la base salud_mental con el usuario
 * root, sin contraseña, por el puerto 3306 (si MySQL usa otro puerto se
 * cambia en el constructor de mysqli). Si falla, detiene la página con
 * un mensaje. Usa utf8mb4 para acentos y emojis.
 *
 * Deja disponible la variable $conexion y define las funciones imagen(),
 * slug() y miniatura().
 *
 * @package SaludMental
 * @author  Leonardo Emiliano Moreira Cruz Y OT.
 * @version 1.0
 */
$conexion = new mysqli("fdb1029.awardspace.net", "4795123_pruebadb", "plantel000001110", "4795123_pruebadb", 3306);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");

/**
 * Muestra una imagen de la carpeta img/ o un recuadro gris si no existe.
 *
 * @param string $archivo Nombre del archivo con extensión.
 * @return string Etiqueta <img> o <div class="ph"> como respaldo.
 */
function imagen($archivo) {
    if ($archivo && file_exists(__DIR__ . "/img/" . $archivo)) {
        return '<img src="img/' . htmlspecialchars($archivo) . '" alt="">';
    }
    return '<div class="ph"></div>';
}

/**
 * Convierte un título en texto para enlaces: minúsculas, sin acentos
 * y con guiones ("Estrés escolar" pasa a "estres-escolar").
 *
 * @param string $t Título original.
 * @return string Título en formato slug.
 */
function slug($t) {
    $t = mb_strtolower($t, 'UTF-8');
    $t = strtr($t, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','ü'=>'u']);
    return trim(preg_replace('/[^a-z0-9]+/', '-', $t), '-');
}

/**
 * Obtiene el nombre de la miniatura de un tema o recurso desde
 * imagenes.php. Guarda el arreglo en memoria para leer el archivo
 * una sola vez.
 *
 * @param string $titulo Título del tema o recurso.
 * @return string Nombre del archivo o cadena vacía si no existe.
 */
function miniatura($titulo) {
    static $mapa = null;
    if ($mapa === null) { $mapa = require __DIR__ . "/imagenes.php"; }
    return $mapa[slug($titulo)] ?? "";
}
