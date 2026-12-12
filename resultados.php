<?php
require_once __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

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

$total_mes = 0;
$conteos = [];
$error_bd = false;

try {
    $conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conexion->set_charset("utf8mb4");

    // Consultar solo las respuestas de los últimos 30 días
    $campos_sql = ["COUNT(*) AS total"];
    for ($i = 1; $i <= 12; $i++) {
        $campos_sql[] = "SUM(CASE WHEN pregunta{$i} = 'Si' THEN 1 ELSE 0 END) AS si_{$i}";
        $campos_sql[] = "SUM(CASE WHEN pregunta{$i} = 'No' THEN 1 ELSE 0 END) AS no_{$i}";
    }

    $sql = "SELECT " . implode(", ", $campos_sql) . " 
            FROM respuestas 
            WHERE fecha >= DATE_SUB(NOW(), INTERVAL 30 DAY)";

    $resultado = $conexion->query($sql);
    $fila = $resultado->fetch_assoc();

    $total_mes = (int) ($fila['total'] ?? 0);

    for ($i = 1; $i <= 12; $i++) {
        $si = (int) ($fila["si_{$i}"] ?? 0);
        $no = (int) ($fila["no_{$i}"] ?? 0);
        $porc_si = $total_mes > 0 ? round(($si / $total_mes) * 100) : 0;
        $porc_no = $total_mes > 0 ? (100 - $porc_si) : 0;

        $conteos[$i] = [
            'si' => $si,
            'no' => $no,
            'porc_si' => $porc_si,
            'porc_no' => $porc_no
        ];
    }

    $conexion->close();
}  catch (Throwable $e) {
    $error_detalle = $e->getMessage();
    $error_bd = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados del último mes — Prevención del bullying</title>
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        .resumen-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            padding: 1.25rem;
            margin-bottom: 1.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .resumen-num {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.1;
        }
        .chart-item {
            padding: 1.1rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .chart-header {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 0.55rem;
            font-weight: 600;
        }
        .bar-track {
            width: 100%;
            height: 22px;
            background: #2b3440;
            border-radius: 6px;
            overflow: hidden;
            display: flex;
        }
        .bar-si {
            background: #3b82f6;
            height: 100%;
            transition: width 0.4s ease;
        }
        .bar-no {
            background: #64748b;
            height: 100%;
            transition: width 0.4s ease;
        }
        .chart-legend {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            margin-top: 0.4rem;
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <header class="site-header">
        <div class="wrap">
            <span class="eyebrow">Estadísticas anónimas · Últimos 30 días</span>
            <h1>Resultados de la encuesta</h1>
            <p class="lead">Resumen gráfico acumulado del último mes. No se muestra información individual ni datos personales.</p>
        </div>
    </header>

    <main class="wrap">
        <?php if ($error_bd): ?>
            <div class="status-box">
                <h2>No se pudieron cargar los resultados</h2>
                <p>Ocurrió un problema al consultar la base de datos. Inténtalo de nuevo más tarde.</p>
            </div>
        <?php elseif ($total_mes === 0): ?>
            <div class="status-box">
                <h2>Sin respuestas en los últimos 30 días</h2>
                <p>Aún no hay encuestas registradas en este periodo. ¡Sé el primero en participar!</p>
                <div class="actions">
                    <a href="formulario.php" class="btn btn-solid">Responder encuesta</a>
                </div>
            </div>
        <?php else: ?>
            <div class="resumen-card">
                <div>
                    <div style="font-size: 0.85rem; opacity: 0.8;">Participaciones en los últimos 30 días</div>
                    <div class="resumen-num"><?php echo $total_mes; ?></div>
                </div>
                <div style="font-size: 0.9rem;">
                    <span style="display:inline-block; width:12px; height:12px; background:#3b82f6; border-radius:3px; margin-right:4px;"></span> Sí
                      
                    <span style="display:inline-block; width:12px; height:12px; background:#64748b; border-radius:3px; margin-right:4px;"></span> No
                </div>
            </div>

            <?php foreach ($preguntas as $num => $texto): ?>
                <?php $datos = $conteos[$num]; ?>
                <div class="chart-item">
                    <div class="chart-header">
                        <span><?php echo $num; ?>. <?php echo htmlspecialchars($texto, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    <div class="bar-track" role="img" aria-label="Sí: <?php echo $datos['porc_si']; ?>%, No: <?php echo $datos['porc_no']; ?>%">
                        <div class="bar-si" style="width: <?php echo $datos['porc_si']; ?>%;"></div>
                        <div class="bar-no" style="width: <?php echo $datos['porc_no']; ?>%;"></div>
                    </div>
                    <div class="chart-legend">
                        <span>Sí: <strong><?php echo $datos['si']; ?></strong> (<?php echo $datos['porc_si']; ?>%)</span>
                        <span>No: <strong><?php echo $datos['no']; ?></strong> (<?php echo $datos['porc_no']; ?>%)</span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="actions" style="margin-top: 2rem;">
            <a href="formulario.php" class="btn btn-solid">Responder encuesta</a>
            <a href="index.html" class="btn btn-ghost">Volver al inicio</a>
        </div>
    </main>

    <footer class="site-footer">
        <div class="wrap">
            <p>Datos agregados y 100% anónimos · Proyecto Web LAMA</p>
        </div>
    </footer>

</body>
</html>