<?php
/**
 * Página Ayuda: líneas de apoyo, contacto y formulario de mensajes.
 *
 * Muestra la Línea de la Vida, las formas de contacto (tabla contactos) y
 * un formulario para dejar un mensaje.
 *
 * Al enviar el formulario (método POST) se guarda el nombre (opcional) y
 * el mensaje en la tabla solicitudes_ayuda con una consulta preparada, y
 * la variable $enviado indica si el guardado fue exitoso.
 *
 * Variables: $pagina = "ayuda" resalta el menú; $titulo es el título.
 * Incluye: header.php y footer.php.
 *
 * @package SaludMental
 * @author  Leonardo Emiliano Moreira Cruz Y OT.
 * @version 1.0
 */
$pagina = "ayuda"; $titulo = "Ayuda"; $enviado = false;
include "header.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $mensaje = trim($_POST["mensaje"] ?? "");
    if ($mensaje !== "") {
        $s = $conexion->prepare("INSERT INTO solicitudes_ayuda (nombre, mensaje) VALUES (?, ?)");
        $s->bind_param("ss", $nombre, $mensaje);
        $enviado = $s->execute();
    }
}
?>
<section class="hero">
    <div>
        <h1>Ayuda</h1>
        <p>No estás solo/a. Aquí encontrarás líneas de emergencia y formas de contacto.</p>
    </div>
    <?= imagen("ayuda.avif") ?>
</section>
<section class="dos">
    <div>
        <b>Línea de la Vida</b>
        <p class="telefono">📞 800 911 2000</p>
        <p>Atención las 24 horas, los 365 días del año.</p>
    </div>
    <div>
        <b>Necesito ayuda ahora</b>
        <p>Habla con un especialista.</p>
        <a class="boton rojo" href="#formulario">Dar clic</a>
    </div>
</section>
<h2>Otras formas de contacto</h2>
<section class="grid3">
    <?php
    $r = $conexion->query("SELECT titulo, detalle, icono FROM contactos ORDER BY id");
    while ($c = $r->fetch_assoc()) {
        echo '<div class="tarjeta"><span class="icono">' . $c["icono"] . '</span><b>' .
             htmlspecialchars($c["titulo"]) . '</b>' . htmlspecialchars($c["detalle"]) . '</div>';
    }
    ?>
</section>
<section id="formulario">
    <h2>Déjanos un mensaje</h2>
    <?php if ($enviado) echo '<p class="resultado">Gracias, recibimos tu mensaje.</p>'; ?>
    <form method="post" class="form">
        <input type="text" name="nombre" placeholder="Tu nombre (opcional)">
        <textarea name="mensaje" rows="4" placeholder="¿En qué podemos ayudarte?" required></textarea>
        <button class="boton" type="submit">Enviar</button>
    </form>
</section>
<?php include "footer.php"; ?>
