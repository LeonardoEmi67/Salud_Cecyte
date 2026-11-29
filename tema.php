<?php
/**
 * Plantilla de las páginas de cada tema y recurso.
 *
 * Recibe por GET el parámetro t con la clave del tema (por ejemplo
 * tema.php?t=ansiedad) y busca esa clave en el arreglo de contenido.php.
 * Si la clave no existe responde con código 404 y un enlace para volver.
 *
 * La página muestra el título, la introducción y la imagen img1, las
 * secciones informativas, los consejos junto a la imagen img2 y el aviso
 * con la Línea de la Vida.
 *
 * Variables: $contenido: arreglo con todos los temas.
 * $c: datos del tema pedido.
 * $esRecurso: true si es Respiración guiada, Relajación, Videos o
 * Recomendaciones; define el menú activo y el enlace de regreso.
 * Incluye: header.php, footer.php y contenido.php.
 *
 * @package SaludMental
 * @author  Leonardo Emiliano Moreira Cruz Y OT.
 * @version 1.0
 */
$contenido = require __DIR__ . "/contenido.php";
$t = $_GET["t"] ?? "";

if (!isset($contenido[$t])) {
    http_response_code(404);
    $pagina = ""; $titulo = "No encontrado";
    include "header.php";
    echo '<h1>Página no encontrada</h1><a class="boton" href="aprender.php">Volver a Aprende</a>';
    include "footer.php";
    exit;
}

$c = $contenido[$t];
$esRecurso = in_array($t, ["respiracion-guiada", "relajacion", "videos", "recomendaciones"]);
$pagina = $esRecurso ? "recursos" : "aprende";
$titulo = $c["titulo"];
include "header.php";
?>
<section class="hero">
    <div>
        <h1><?= htmlspecialchars($c["titulo"]) ?></h1>
        <p><?= htmlspecialchars($c["intro"]) ?></p>
    </div>
    <?= imagen($c["img1"] ?? "") ?>
</section>

<section class="articulo">
    <?php foreach ($c["secciones"] as $sec): ?>
        <h2><?= htmlspecialchars($sec[0]) ?></h2>
        <?php if (is_array($sec[1])): ?>
            <ul><?php foreach ($sec[1] as $item) echo "<li>" . htmlspecialchars($item) . "</li>"; ?></ul>
        <?php else: ?>
            <p><?= htmlspecialchars($sec[1]) ?></p>
        <?php endif; ?>
    <?php endforeach; ?>
</section>

<section class="dos articulo">
    <div>
        <h2><?= htmlspecialchars($c["tituloConsejos"] ?? "Qué puedes hacer") ?></h2>
        <ul><?php foreach ($c["consejos"] as $item) echo "<li>" . htmlspecialchars($item) . "</li>"; ?></ul>
    </div>
    <?= imagen($c["img2"] ?? "") ?>
</section>

<div class="aviso">
    <b>¿Necesitas hablar con alguien?</b><br>
    Línea de la Vida: <b>800 911 2000</b> (24 horas, todos los días). También puedes acercarte a un docente, orientador o adulto de confianza.
</div>
<a class="volver" href="<?= $esRecurso ? 'recursos.php' : 'aprender.php' ?>">← Volver a <?= $esRecurso ? 'Recursos' : 'Aprende' ?></a>
<?php include "footer.php"; ?>
