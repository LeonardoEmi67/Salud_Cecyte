<?php
/**
 * Página Recursos: herramientas y materiales de apoyo.
 *
 * Lee los recursos de la tabla recursos (ordenados por id) y muestra, por
 * cada uno, su miniatura (miniatura() en imagenes.php), título, descripción
 * y un botón Ver más que enlaza a tema.php?t=<slug>.
 * La imagen de la cabecera se cambia en la llamada a imagen().
 *
 * Variables: $pagina = "recursos" resalta el menú; $titulo es el título.
 * Incluye: header.php y footer.php.
 *
 * @package SaludMental
 * @author  Leonardo Emiliano Moreira Cruz Y OT.
 * @version 1.0
 */
?>
<?php $pagina = "recursos"; $titulo = "Recursos"; include "header.php"; ?>
<section class="hero">
    <div>
        <h1>Recursos</h1>
        <p>Herramientas y materiales que pueden ayudarte en tu día a día.</p>
    </div>
    <?= imagen("recursos.jpe") ?>
</section>
<section>
    <?php
    $r = $conexion->query("SELECT titulo, descripcion, imagen FROM recursos ORDER BY id");
    while ($x = $r->fetch_assoc()) {
        echo '<div class="recurso">' . imagen(miniatura($x["titulo"])) . '<div><h3>' . htmlspecialchars($x["titulo"]) .
             '</h3><p>' . htmlspecialchars($x["descripcion"]) . '</p><a class="boton" href="tema.php?t=' . slug($x["titulo"]) . '">Ver más</a></div></div>';
    }
    ?>
</section>
<?php include "footer.php"; ?>
