<?php
/**
 * Encabezado común de todas las páginas.
 *
 * Incluye conexion.php, abre el documento HTML, carga style.css y dibuja
 * la barra superior con la Línea de la Vida, el logo y el menú.
 * Deja abierta la etiqueta <main>, que cierra footer.php.
 *
 * Variables que cada página define antes de incluirlo:
 * $pagina: clave del menú activo (inicio, aprende, recursos o ayuda).
 * $titulo: texto que se agrega al título de la pestaña.
 * El logo se cambia en la etiqueta <img class="logo">.
 *
 * @package SaludMental
 * @author  Leonardo Emiliano Moreira Cruz Y OT.
 * @version 1.0
 */
?>
<?php require_once __DIR__ . "/conexion.php"; $pagina = $pagina ?? ""; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu Bienestar - <?= htmlspecialchars($titulo ?? "Salud mental") ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="topbar">Línea de la Vida 800 911 2000 · Necesito ayuda ahora</div>
<header class="cabecera">
    <div class="marca">
        <img src="img/logocecy.webp" alt="Logo Tu Bienestar" class="logo">
        <div><strong>Tu Bienestar</strong><br>La salud mental también importa</div>
    </div>
    <nav>
        <?php
        $menu = ["inicio" => ["index.php", "Inicio"], "aprende" => ["aprender.php", "Aprende"],
                 "recursos" => ["recursos.php", "Recursos"], "ayuda" => ["ayuda.php", "Ayuda"]];
        foreach ($menu as $clave => $m) {
            $activo = ($pagina === $clave) ? ' class="activo"' : '';
            echo "<a href=\"{$m[0]}\"$activo>{$m[1]}</a>";
        }
        ?>
    </nav>
</header>
<main>
