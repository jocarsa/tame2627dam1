<?php
    date_default_timezone_set('Europe/Madrid');
    $dias = [];
    if (is_file(__DIR__.'/meteorologia.db')) {
        $db = new SQLite3(__DIR__.'/meteorologia.db', SQLITE3_OPEN_READONLY);
        $resultado = $db->query("SELECT * FROM temperaturas WHERE fecha >= date('now','localtime') ORDER BY fecha LIMIT 7");
        while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
            $dias[] = $fila;
        }
        $db->close();
    }
    $nombres = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
    $inferior = $dias ? min(array_column($dias,'minima')) - 2 : 0;
    $superior = $dias ? max(array_column($dias,'maxima')) + 2 : 25;
    $rango = max(1, $superior - $inferior);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>El tiempo en Mislata</title>
<style>
*{box-sizing:border-box}
body{margin:0;min-height:100vh;padding:40px 24px;font-family:system-ui,sans-serif;color:white;background:linear-gradient(145deg,#12305b,#2879b8 60%,#8cc5e4)}
main{max-width:1100px;margin:auto}
header{text-align:center;margin:35px 0 45px}
h1{font-size:clamp(32px,6vw,56px);margin:10px 0;font-weight:500}
header p{color:#e1efff}
.etiqueta{text-transform:uppercase;letter-spacing:3px;font-size:12px}
.panel{padding:24px;border:1px solid #ffffff40;border-radius:24px;background:#ffffff18;backdrop-filter:blur(12px)}
h2{font-size:18px;font-weight:500;margin:0 0 24px}
.semana{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:12px}
.dia{text-align:center;background:#ffffff15;border-radius:18px;padding:18px 8px;transition:background .2s,transform .2s}
.dia:hover{background:#ffffff30;transform:translateY(-4px)}
.fecha{font-size:13px;opacity:.75;margin:6px 0 20px}
.maxima{font-size:28px;color:#ffe1a0;font-weight:600}
.minima{font-size:24px;color:#bcecff}
.grafico{height:160px;width:14px;background:#ffffff20;border-radius:20px;position:relative;margin:14px auto}
.barra{position:absolute;width:100%;border-radius:20px;background:linear-gradient(to top,#75d6ff,#ffd17a)}
footer{text-align:center;font-size:13px;margin:28px 0;color:#e1efff}footer a{color:inherit}
@media(max-width:800px){.semana{grid-template-columns:repeat(4,minmax(0,1fr))}}
@media(max-width:480px){.semana{grid-template-columns:repeat(2,minmax(0,1fr))}.panel{padding:14px}}
</style>
</head>
<body>
<main>
<header><div class="etiqueta">Predicción meteorológica</div><h1>Mislata</h1><p>Valencia · Próximos siete días</p></header>
<section class="panel">
<h2>Temperaturas máximas y mínimas</h2>
<?php if (!$dias): ?>
<p>No hay predicciones disponibles. Ejecuta importar.py para actualizar los datos.</p>
<?php endif; ?>
<div class="semana">
<?php foreach ($dias as $dia):
    $fecha = strtotime($dia['fecha']);
    $abajo = 100 * ($dia['minima'] - $inferior) / $rango;
    $altura = 100 * ($dia['maxima'] - $dia['minima']) / $rango;
?>
<article class="dia">
    <strong><?= $nombres[date('w',$fecha)] ?></strong>
    <div class="fecha"><?= date('d/m',$fecha) ?></div>
    <div class="maxima"><?= (int)$dia['maxima'] ?>°</div>
    <div class="grafico"><div class="barra" style="bottom:<?= $abajo ?>%;height:<?= $altura ?>%"></div></div>
    <div class="minima"><?= (int)$dia['minima'] ?>°</div>
</article>
<?php endforeach; ?>
</div>
</section>
<footer>Fuente: <a href="https://www.aemet.es">AEMET</a> · Agencia Estatal de Meteorología</footer>
</main>
</body>
</html>
