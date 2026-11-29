<?php
/**
 * Contenido de las páginas de tema y recurso.
 *
 * Devuelve un arreglo donde cada clave (slug) corresponde a una página
 * abierta con tema.php?t=<clave>. Cada tema tiene estos campos:
 * titulo: nombre que se muestra en la página.
 * img1, img2: archivos de la carpeta img/ (con su extensión).
 * intro: texto de presentación bajo el título.
 * secciones: lista de [encabezado, texto o lista de puntos].
 * tituloConsejos: encabezado del bloque de consejos (opcional).
 * consejos: lista de recomendaciones.
 *
 * Para editar un texto o cambiar una imagen basta con modificar este
 * archivo; no requiere cambios en la base de datos.
 *
 * @package SaludMental
 * @author  Leonardo Emiliano Moreira Cruz Y OT.
 * @version 1.0
 */
return [

"ansiedad" => [
  "titulo" => "Ansiedad",
  "img1" => "ansiedad1.jpe",
  "img2" => "ansiedad2.webp",
  "intro" => "Sentir nervios antes de un examen es normal. Cuando la preocupación es constante y difícil de controlar, conviene atenderla.",
  "secciones" => [
    ["¿Qué es la ansiedad?", "Es una respuesta natural del cuerpo ante situaciones de peligro o presión. Se vuelve un problema cuando aparece con mucha frecuencia, es muy intensa o interfiere con los estudios, el sueño o las relaciones."],
    ["Señales frecuentes", ["Preocupación excesiva por cosas que aún no suceden", "Corazón acelerado, sudor o falta de aire", "Dificultad para concentrarse o dormir", "Tensión muscular, dolor de estómago o de cabeza", "Evitar situaciones por miedo"]],
  ],
  "consejos" => ["Practica respiración lenta: inhala por la nariz y exhala despacio", "Reduce el consumo de cafeína y bebidas energéticas", "Organiza tus pendientes en pequeñas tareas", "Haz actividad física con regularidad", "Habla con alguien de confianza o con tu orientador"],
],

"estres-escolar" => [
  "titulo" => "Estrés escolar",
  "img1" => "estresescolar1.jpeg",
  "img2" => "estresescolar2.png",
  "intro" => "Tareas, exámenes y presión por las calificaciones pueden agotarte. Aprender a manejarlo te ayuda a rendir mejor y sentirte bien.",
  "secciones" => [
    ["¿Qué es el estrés escolar?", "Es la tensión que sentimos cuando las exigencias de la escuela parecen mayores que nuestros recursos para enfrentarlas. En dosis pequeñas motiva, pero si dura mucho tiempo desgasta el cuerpo y la mente."],
    ["Señales frecuentes", ["Cansancio constante y falta de energía", "Irritabilidad o cambios de humor", "Dolores de cabeza o de estómago", "Dificultad para concentrarte o recordar", "Sensación de no poder con todo"]],
  ],
  "consejos" => ["Haz un horario realista con tiempos de estudio y descanso", "Divide los trabajos grandes en partes pequeñas", "Duerme entre 8 y 10 horas", "Pide ayuda a tus docentes si no entiendes un tema", "Dedica tiempo a actividades que disfrutes"],
],

"depresion" => [
  "titulo" => "Depresión",
  "img1" => "depresion1.jpe",
  "img2" => "depresion2.jpe",
  "intro" => "La depresión es más que sentirse triste unos días. Es una condición de salud que se puede tratar, y pedir ayuda es el primer paso.",
  "secciones" => [
    ["¿Qué es la depresión?", "Es un trastorno del estado de ánimo que provoca tristeza profunda o pérdida de interés durante semanas. No es debilidad ni falta de ganas: puede afectar a cualquier persona y mejora con apoyo y atención profesional."],
    ["Señales frecuentes", ["Tristeza o vacío que no se va", "Pérdida de interés en lo que antes disfrutabas", "Cambios en el sueño o el apetito", "Cansancio, falta de energía y dificultad para concentrarse", "Sentimientos de culpa o de no valer", "Pensamientos de hacerse daño (busca ayuda de inmediato)"]],
  ],
  "tituloConsejos" => "Cómo buscar apoyo",
  "consejos" => ["Cuéntale a un familiar, docente u orientador cómo te sientes", "Acude con un profesional de salud mental para una valoración", "Mantén rutinas básicas: dormir, comer y moverte", "Evita aislarte; busca compañía aunque cueste", "Si piensas en hacerte daño, llama de inmediato a la Línea de la Vida"],
],

"sueno-y-habitos" => [
  "titulo" => "Sueño y hábitos",
  "img1" => "sueño1.jpg",
  "img2" => "sueño2.jpeg",
  "intro" => "Dormir bien y mantener hábitos saludables influye directamente en tu estado de ánimo, tu memoria y tu rendimiento.",
  "secciones" => [
    ["¿Por qué importa el sueño?", "Durante el descanso el cerebro ordena lo aprendido y el cuerpo se recupera. Las personas adolescentes necesitan en promedio de 8 a 10 horas de sueño, y dormir poco aumenta el estrés, la irritabilidad y la falta de atención."],
    ["Hábitos que afectan tu descanso", ["Usar el celular o pantallas hasta altas horas de la noche", "Dormir y despertar a horarios muy distintos", "Tomar café, refrescos o bebidas energéticas por la tarde", "Estudiar o trabajar en la cama", "Saltarse comidas o comer muy tarde"]],
  ],
  "tituloConsejos" => "Rutina para dormir mejor",
  "consejos" => ["Acuéstate y levántate a la misma hora", "Deja el celular al menos 30 minutos antes de dormir", "Mantén tu cuarto oscuro, fresco y tranquilo", "Haz actividad física durante el día", "Si no puedes dormir, prueba respirar lento o leer algo ligero"],
],

"bullying" => [
  "titulo" => "Bullying",
  "img1" => "bullying1.jpe",
  "img2" => "bullying2.jpg",
  "intro" => "Nadie merece ser maltratado. El bullying o acoso escolar se puede detener, y hablar de ello es la mejor forma de empezar.",
  "secciones" => [
    ["¿Qué es el bullying?", "Es una conducta agresiva y repetida de una persona o grupo hacia otra que tiene dificultad para defenderse. Puede ser físico, verbal (burlas, apodos), social (excluir, hacer rumores) o digital (ciberacoso)."],
    ["Señales de que alguien lo vive", ["No quiere ir a la escuela o inventa malestares", "Cambios bruscos de ánimo, tristeza o aislamiento", "Pérdida de objetos o material sin explicación", "Bajan sus calificaciones", "Se muestra nervioso al revisar el celular"]],
  ],
  "tituloConsejos" => "Si te pasa o lo ves",
  "consejos" => ["No es tu culpa; nadie merece ese trato", "Cuéntalo a un docente, orientador, tutor o familiar", "Guarda capturas o evidencia si es por redes sociales", "Si eres testigo, no te rías ni lo compartas: apoya a la persona afectada", "Respeta las diferencias de los demás"],
],

"adicciones" => [
  "titulo" => "Adicciones",
  "img1" => "adiccion1.webp",
  "img2" => "adiccion2.png",
  "intro" => "Las adicciones afectan la salud, los estudios y las relaciones. Conocer los riesgos ayuda a prevenirlas y a pedir ayuda a tiempo.",
  "secciones" => [
    ["¿Qué es una adicción?", "Es la necesidad de consumir una sustancia (tabaco, alcohol, vapeadores, drogas) o de repetir una conducta (videojuegos, apuestas, redes sociales) aunque cause daño. Con el tiempo se pierde el control sobre ese consumo."],
    ["Señales de alerta", ["Pensar todo el tiempo en consumir o conectarse", "Necesitar cada vez más para sentir lo mismo", "Descuidar la escuela, la familia o las amistades", "Mentir u ocultar el consumo", "Sentir malestar o irritabilidad cuando no se consume"]],
  ],
  "tituloConsejos" => "Prevención y apoyo",
  "consejos" => ["Aprende a decir no sin sentirte mal por ello", "Busca actividades que te gusten: deporte, música, arte", "Habla con alguien de confianza si sientes presión de tu grupo", "Si tú o alguien cercano necesita ayuda, acude a un centro de atención o a un orientador", "Llama a la Línea de la Vida para recibir orientación"],
],

"respiracion-guiada" => [
  "titulo" => "Respiración guiada",
  "img1" => "resp2.jpe",
  "img2" => "resp3.jpe",
  "intro" => "Respirar de forma lenta y consciente calma el cuerpo en pocos minutos. Puedes practicarlo en cualquier lugar.",
  "secciones" => [
    ["¿Por qué funciona?", "Cuando exhalas despacio, el cuerpo recibe la señal de que no hay peligro y baja el ritmo del corazón. Por eso la respiración ayuda con los nervios, el estrés y el insomnio."],
    ["Ejercicio 1: respiración cuadrada (4 minutos)", ["Siéntate con la espalda recta y los pies en el piso", "Inhala por la nariz contando 4 segundos", "Mantén el aire contando 4", "Exhala por la boca contando 4", "Espera 4 segundos antes de volver a inhalar y repite varias veces"]],
    ["Ejercicio 2: respiración abdominal", ["Coloca una mano en el pecho y otra en el abdomen", "Inhala profundo por la nariz y siente cómo se infla el abdomen", "Exhala lento por la boca, más largo que la inhalación", "Repite 10 veces con los ojos cerrados"]],
  ],
  "tituloConsejos" => "Cuándo practicarlo",
  "consejos" => ["Antes de un examen o una exposición", "Cuando sientas nervios o el corazón acelerado", "Antes de dormir", "Si te sientes enojado, para calmarte antes de responder", "Practica todos los días para que sea más fácil en momentos difíciles"],
],

"relajacion" => [
  "titulo" => "Relajación",
  "img1" => "relaj2.jpe",
  "img2" => "relaj3.jpg",
  "intro" => "Aprender a soltar la tensión del cuerpo te ayuda a descansar mejor y a pensar con más claridad.",
  "secciones" => [
    ["Relajación muscular progresiva", ["Busca un lugar tranquilo y siéntate o recuéstate", "Aprieta un grupo de músculos (puños, hombros, piernas) por 5 segundos", "Suelta de golpe y siente la diferencia durante 10 segundos", "Avanza por todo el cuerpo, de los pies a la cabeza"]],
    ["Atención al presente (5-4-3-2-1)", ["Nombra 5 cosas que puedas ver", "4 que puedas tocar", "3 que puedas escuchar", "2 que puedas oler", "1 que puedas saborear"]],
  ],
  "tituloConsejos" => "Otras formas de relajarte",
  "consejos" => ["Escuchar música tranquila", "Caminar al aire libre unos minutos", "Estirarte suavemente", "Dibujar, escribir o hacer una actividad creativa", "Tomarte pausas cortas entre una tarea y otra"],
],

"videos" => [
  "titulo" => "Videos",
  "img1" => "vid.jpg",
  "img2" => "vidi.jpe",
  "intro" => "Los videos pueden ser una buena forma de aprender y relajarte, siempre que provengan de fuentes confiables.",
  "secciones" => [
    ["Qué tipo de videos pueden ayudarte", ["Ejercicios de respiración y meditación guiada", "Estiramientos y pausas activas para estudiantes", "Explicaciones breves sobre emociones, estrés y ansiedad", "Música instrumental para estudiar o descansar"]],
    ["Cómo elegir contenido confiable", ["Prefiere canales de instituciones de salud, universidades o psicólogos con cédula", "Desconfía de quien promete curas rápidas o milagrosas", "Un video no sustituye la atención de un profesional", "Si el contenido te hace sentir peor, deja de verlo"]],
  ],
  "tituloConsejos" => "Ideas para buscar",
  "consejos" => ["Meditación guiada de 5 minutos", "Respiración para calmar la ansiedad", "Pausas activas para estudiantes", "Técnicas de estudio y manejo del tiempo", "Música relajante para dormir"],
],

"recomendaciones" => [
  "titulo" => "Recomendaciones",
  "img1" => "recom.jpe",
  "img2" => "recom1.avif",
  "intro" => "Pequeños hábitos diarios pueden hacer una gran diferencia en cómo te sientes.",
  "secciones" => [
    ["Cuida tu cuerpo", ["Duerme entre 8 y 10 horas", "Come a tus horas y toma suficiente agua", "Muévete al menos 30 minutos al día", "Pasa tiempo al aire libre"]],
    ["Cuida tu mente", ["Reconoce y nombra lo que sientes", "Haz pausas entre tareas", "Limita el tiempo en redes sociales", "Dedica un rato diario a algo que disfrutes"]],
  ],
  "tituloConsejos" => "Cuida tus relaciones",
  "consejos" => ["Convive con familiares y amistades", "Habla de lo que te preocupa", "Pide ayuda sin pena cuando la necesites", "Apoya a quien lo esté pasando mal", "Recuerda que no estás solo/a"],
],

];
