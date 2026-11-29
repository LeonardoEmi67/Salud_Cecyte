<?php
/**
 * Página Aprende: lista de temas de salud mental.
 *
 * Lee todos los temas de la tabla temas (ordenados por id) y muestra una
 * tarjeta con icono, título y descripción. Cada tarjeta enlaza a
 * tema.php?t=<slug>, donde <slug> se genera con slug().
 * La imagen de la cabecera se cambia en la llamada a imagen().
 *
 * Variables: $pagina = "aprende" resalta el menú; $titulo es el título.
 * Incluye: header.php y footer.php.
 *
 * @package SaludMental
 * @author  Leonardo Emiliano Moreira Cruz Y OT.
 * @version 1.0
 */
?>
<?php $pagina = "aprende"; $titulo = "Aprende"; include "header.php"; ?>
<section class="hero">
    <div>
        <h1>Aprende</h1>
        <p>Infórmate y aprende sobre temas importantes para tu bienestar mental.</p>
    </div>
    <?= imagen("aprende.jpe") ?>
</section>
<section class="grid3">
    <?php
    $r = $conexion->query("SELECT titulo, descripcion, icono FROM temas ORDER BY id");
    while ($t = $r->fetch_assoc()) {
        echo '<a class="tarjeta" href="tema.php?t=' . slug($t["titulo"]) . '"><span class="icono">' . $t["icono"] .
             '</span><b>' . htmlspecialchars($t["titulo"]) . '</b>' . htmlspecialchars($t["descripcion"]) . ' →</a>';
    }
    ?>
</section>
<?php include "footer.php"; ?>
