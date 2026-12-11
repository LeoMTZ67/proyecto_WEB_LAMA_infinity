<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulario.php');
    exit;
}

// Validar token CSRF
if (
    empty($_POST['csrf_token']) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    http_response_code(403);
    exit("Solicitud no válida. Recarga el formulario e inténtalo de nuevo.");
}

// Validar honeypot (debe venir vacío)
$honeypot = isset($_POST['website']) && is_string($_POST['website']) ? trim($_POST['website']) : '';
if ($honeypot !== '') {
    http_response_code(400);
    exit("Solicitud rechazada.");
}

// Evitar envíos instantáneos sospechosos (menos de 2 segundos)
$cargado_en = $_SESSION['form_loaded_at'] ?? 0;
if ($cargado_en > 0 && (time() - $cargado_en) < 2) {
    http_response_code(429);
    exit("Por favor, responde con calma antes de enviar la encuesta.");
}

$permitidos = ['Si', 'No'];
$respuestas = [];

for ($i = 1; $i <= 12; $i++) {
    $campo = 'pregunta' . $i;
    $valor = isset($_POST[$campo]) && is_string($_POST[$campo]) ? trim($_POST[$campo]) : '';

    if (!in_array($valor, $permitidos, true)) {
        http_response_code(400);
        exit("Respuesta inválida en la pregunta " . $i . ".");
    }

    $respuestas[$i] = $valor;
}

require_once __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$guardado = false;

try {
    $conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conexion->set_charset("utf8mb4");

    $sql = "INSERT INTO respuestas (
                pregunta1, pregunta2, pregunta3, pregunta4,
                pregunta5, pregunta6, pregunta7, pregunta8,
                pregunta9, pregunta10, pregunta11, pregunta12
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param(
        "ssssssssssss",
        $respuestas[1], $respuestas[2], $respuestas[3], $respuestas[4],
        $respuestas[5], $respuestas[6], $respuestas[7], $respuestas[8],
        $respuestas[9], $respuestas[10], $respuestas[11], $respuestas[12]
    );

    $stmt->execute();
    $guardado = true;

    unset($_SESSION['csrf_token'], $_SESSION['form_loaded_at']);

    $stmt->close();
    $conexion->close();
} catch (Throwable $e) {
    error_log("Error al guardar encuesta: " . $e->getMessage());
    $guardado = false;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estado de envío — Encuesta</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <main class="wrap">
        <div class="status-box">
            <?php if ($guardado): ?>
                <h2>Respuestas registradas</h2>
                <p>Gracias por participar. Tu respuesta se guardó de forma anónima.</p>
                <div class="actions">
                    <a href="index.html" class="btn btn-solid">Volver a la página principal</a>
                </div>
            <?php else: ?>
                <h2>No se pudo guardar</h2>
                <p>Ocurrió un problema al registrar la encuesta. Inténtalo de nuevo más tarde.</p>
                <div class="actions">
                    <a href="formulario.php" class="btn btn-ghost">Volver a la encuesta</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>