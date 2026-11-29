<?php
/**
 * Miniaturas de los temas destacados (Inicio) y de los recursos.
 *
 * Devuelve un arreglo [slug => archivo]. El slug es el título en
 * minúsculas, sin acentos y con guiones, y el archivo debe estar en img/.
 * La función miniatura() de conexion.php lee este arreglo.
 *
 * Primer grupo: temas destacados de Inicio (ansiedad, estres-escolar,
 * depresion y sueno-y-habitos).
 * Segundo grupo: recursos (respiracion-guiada, relajacion, videos y
 * recomendaciones).
 *
 * @package SaludMental
 * @author  Leonardo Emiliano Moreira Cruz Y OT.
 * @version 1.0
 */

return [
    "ansiedad"       => "inicio2.webp",
    "estres-escolar" => "inicio3.jpg",
    "depresion"      => "inicio4.webp",
    "sueno-y-habitos" => "inicio5.png",

    "respiracion-guiada" => "resp1.jpe",
    "relajacion"         => "relaj1.jpe",
    "videos"             => "logvid.webp",
    "recomendaciones"    => "recomlog.avif",
];
