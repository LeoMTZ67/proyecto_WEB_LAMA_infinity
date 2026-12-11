<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Registrar cuándo cargó el formulario para evitar envíos instantáneos de bots
$_SESSION['form_loaded_at'] = time();

$preguntas = [
    1  => "¿Has visto que algún compañero sea víctima de bullying?",
    2  => "¿Alguna vez te han insultado o puesto apodos ofensivos?",
    3  => "¿Alguna vez te han excluido intencionalmente de un grupo?",
    4  => "¿Has presenciado burlas hacia algún compañero?",
    5  => "¿Alguna vez se han burlado de tu apariencia?",
    6  => "¿Has recibido mensajes ofensivos por redes sociales?",
    7  => "¿Has visto casos de bullying en tu escuela?",
    8  => "¿Alguna vez han difundido rumores sobre ti?",
    9  => "¿Crees que los maestros toman en serio los casos de bullying?",
    10 => "¿Crees que las redes sociales pueden aumentar el bullying?",
    11 => "¿Consideras importante hablar sobre el bullying en la escuela?",
    12 => "¿Crees que es posible reducir el bullying en la escuela?"
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta anónima — Prevención del bullying</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

    <header class="site-header">
        <div class="wrap">
            <span class="eyebrow">Encuesta anónima · CBTis 49</span>
            <h1>Encuesta sobre el bullying</h1>
            <p class="lead">Responde con honestidad. No se solicita ni almacena tu nombre, matrícula, correo ni dirección IP.</p>
        </div>
    </header>

    <main class="wrap">
        <form action="guardar.php" method="post" class="survey">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

            <!-- Campo trampa (Honeypot) invisible para humanos; los bots suelen llenarlo -->
            <div style="position: absolute; left: -9999px;" aria-hidden="true">
                <label for="website">No llenar este campo</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <?php foreach ($preguntas as $num => $texto): ?>
                <fieldset class="q-item" style="border-left: 0; border-right: 0; border-top: 0;">
                    <legend class="q-title">
                        <span style="color: var(--muted); font-size: 0.85rem; margin-right: 0.35rem;"><?php echo $num; ?>/12</span>
                        <?php echo htmlspecialchars($texto, ENT_QUOTES, 'UTF-8'); ?>
                    </legend>
                    <div class="options">
                        <div class="opt">
                            <input type="radio" id="q<?php echo $num; ?>s" name="pregunta<?php echo $num; ?>" value="Si" required>
                            <label for="q<?php echo $num; ?>s">Sí</label>
                        </div>
                        <div class="opt">
                            <input type="radio" id="q<?php echo $num; ?>n" name="pregunta<?php echo $num; ?>" value="No" required>
                            <label for="q<?php echo $num; ?>n">No</label>
                        </div>
                    </div>
                </fieldset>
            <?php endforeach; ?>

            <div class="actions" style="margin-top: 1.75rem;">
                <button type="submit" class="btn btn-solid">Enviar respuestas</button>
                <a href="index.html" class="btn btn-ghost">Volver al inicio</a>
            </div>
        </form>
    </main>

    <footer class="site-footer">
        <div class="wrap">
            <p>Participación 100% anónima · Proyecto Web LAMA</p>
        </div>
    </footer>

</body>
</html>