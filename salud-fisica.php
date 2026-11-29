<?php
/**
 * Página Salud Física: calculadora de IMC y recomendaciones.
 *
 * Contiene una calculadora del índice de masa corporal (en JavaScript,
 * sin consultar la base de datos), una lista de hábitos saludables y una
 * banda con imagen. Se accede desde la tarjeta de Inicio.
 *
 * Variables: $pagina = "inicio" (esta página no tiene opción propia en el
 * menú); $titulo es el título.
 * Incluye: header.php y footer.php.
 *
 * @package SaludMental
 * @author  Leonardo Emiliano Moreira Cruz Y OT.
 * @version 1.0
 */
?>
<?php $pagina = "inicio"; $titulo = "Salud Física"; include "header.php"; ?>
<section class="hero">
    <div>
        <h1>Salud Física</h1>
        <p>Tu bienestar físico también influye en tu salud mental. Infórmate y cuida de ti.</p>
    </div>
    <?= imagen("salud-fisica.jpg") ?>
</section>
<section class="dos">
    <div>
        <h2>¿Qué es el IMC?</h2>
        <p>El índice de masa corporal (IMC) te ayuda a conocer si tu peso está en un rango saludable.</p>
        <label>Peso (kg) <input type="number" id="peso" min="1" step="0.1"></label>
        <label>Estatura (m) <input type="number" id="estatura" min="0.5" max="2.5" step="0.01"></label>
        <button class="boton" type="button" onclick="calcularIMC()">Calcular IMC</button>
        <p id="resultado" class="resultado"></p>
    </div>
    <div>
        <h2>Información y recomendaciones</h2>
        <label class="check"><input type="checkbox"> Alimentación balanceada</label>
        <label class="check"><input type="checkbox"> Actividad física</label>
        <label class="check"><input type="checkbox"> Hidratación</label>
        <label class="check"><input type="checkbox"> Descanso adecuado</label>
    </div>
</section>
<section class="banda">
    <b>👤 Un cuerpo sano también cuida tu mente</b>
    <?= imagen("cuerpo-sano.jpg") ?>
</section>
<script>
/**
 * Calcula el IMC con el peso (kg) y la estatura (m) capturados y
 * muestra el resultado en el párrafo #resultado.
 *
 * Categorías: menor de 18.5 bajo peso, menor de 25 peso normal,
 * menor de 30 sobrepeso y 30 o más obesidad. Si algún dato no es
 * válido muestra un aviso y no calcula.
 *
 * @return {void}
 */
function calcularIMC() {
    var p = parseFloat(document.getElementById("peso").value);
    var e = parseFloat(document.getElementById("estatura").value);
    var out = document.getElementById("resultado");
    if (!(p > 0) || !(e > 0)) { out.textContent = "Ingresa valores válidos."; return; }
    var imc = p / (e * e), cat;
    if (imc < 18.5) cat = "Bajo peso"; else if (imc < 25) cat = "Peso normal";
    else if (imc < 30) cat = "Sobrepeso"; else cat = "Obesidad";
    out.textContent = "Tu IMC es " + imc.toFixed(1) + " (" + cat + "). Es solo una referencia; consulta a un profesional de salud.";
}
</script>
<?php include "footer.php"; ?>
