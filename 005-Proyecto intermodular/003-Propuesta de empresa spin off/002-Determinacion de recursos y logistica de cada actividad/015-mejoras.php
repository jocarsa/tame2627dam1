
<?php

date_default_timezone_set("Europe/Madrid");

// ==================================================
// CONFIGURACIÓN
// ==================================================

$inicio = new DateTime("2026-09-01");
$final = new DateTime("2027-04-30");

$hoy = date("Y-m-d");
$totalDias = $inicio->diff($final)->days + 1;

$archivoDB = __DIR__."/gantt.db";

function escapar($texto) {
    return htmlspecialchars(
        (string)$texto,
        ENT_QUOTES,
        "UTF-8"
    );
}

function fechaValida($fecha) {
    if (!is_string($fecha)) {
        return false;
    }

    $objeto = DateTime::createFromFormat("!Y-m-d", $fecha);

    return $objeto && $objeto->format("Y-m-d") === $fecha;
}

// ==================================================
// API JSON
// ==================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    header("Content-Type: application/json; charset=utf-8");

    try {

        $datos = json_decode(
            file_get_contents("php://input"),
            true
        );

        if (!is_array($datos)) {
            throw new Exception("JSON incorrecto");
        }

        if (($datos["accion"] ?? "") !== "actualizar") {
            throw new Exception("Acción desconocida");
        }

        $id = (int)($datos["id"] ?? 0);
        $nuevoInicio = $datos["inicio"] ?? "";
        $nuevoFinal = $datos["final"] ?? "";

        if (
            $id <= 0 ||
            !fechaValida($nuevoInicio) ||
            !fechaValida($nuevoFinal)
        ) {
            throw new Exception("Datos incorrectos");
        }

        if ($nuevoInicio > $nuevoFinal) {
            throw new Exception("El inicio no puede superar al final");
        }

        $db = new SQLite3($archivoDB);
        $db->enableExceptions(true);
        $db->busyTimeout(5000);

        $consulta = $db->prepare("
            SELECT id FROM tareas WHERE id = :id
        ");

        $consulta->bindValue(":id", $id, SQLITE3_INTEGER);

        if (!$consulta->execute()->fetchArray(SQLITE3_ASSOC)) {
            throw new Exception("La actividad no existe");
        }

        $stmt = $db->prepare("
            UPDATE tareas
            SET inicio = :inicio,
                final = :final
            WHERE id = :id
        ");

        $stmt->bindValue(":inicio", $nuevoInicio, SQLITE3_TEXT);
        $stmt->bindValue(":final", $nuevoFinal, SQLITE3_TEXT);
        $stmt->bindValue(":id", $id, SQLITE3_INTEGER);

        $stmt->execute();

        $db->close();

        echo json_encode([
            "ok" => true,
            "id" => $id,
            "inicio" => $nuevoInicio,
            "final" => $nuevoFinal
        ]);

    } catch (Throwable $e) {

        http_response_code(400);

        echo json_encode([
            "ok" => false,
            "error" => $e->getMessage()
        ]);

    }

    exit;
}

// ==================================================
// CARGA DE ACTIVIDADES
// ==================================================

$db = new SQLite3($archivoDB);
$db->busyTimeout(5000);

$resultado = $db->query("
    SELECT *
    FROM tareas
    ORDER BY id
");

$grupos = [];

$colores = [
    "#6366f1",
    "#0ea5e9",
    "#10b981",
    "#f59e0b",
    "#ec4899",
    "#8b5cf6",
    "#14b8a6",
    "#f97316"
];

$contador = 0;

while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {

    $categoria = trim($fila["categoria"] ?? "");

    if ($categoria === "") {
        $categoria = "Sin categoría";
    }

    $color = trim($fila["color"] ?? "");

    if (!preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $color)) {
        $color = $colores[$contador % count($colores)];
    }

    $fila["color"] = $color;

    $grupos[$categoria][] = $fila;

    $contador++;
}

$db->close();

// ==================================================
// GENERACIÓN DEL CALENDARIO
// ==================================================

$meses = [
    1 => "Enero",
    2 => "Febrero",
    3 => "Marzo",
    4 => "Abril",
    5 => "Mayo",
    6 => "Junio",
    7 => "Julio",
    8 => "Agosto",
    9 => "Septiembre",
    10 => "Octubre",
    11 => "Noviembre",
    12 => "Diciembre"
];

$dias = [];

$fecha = clone $inicio;

while ($fecha <= $final) {

    $clases = [];

    if ($fecha->format("N") >= 6) {
        $clases[] = "finsemana";
    }

    if ($fecha->format("j") == 1) {
        $clases[] = "primerdia";
    }

    if ($fecha->format("Y-m-d") === $hoy) {
        $clases[] = "hoy";
    }

    $dias[] = [
        "fecha" => $fecha->format("Y-m-d"),
        "numero" => $fecha->format("j"),
        "clases" => implode(" ", $clases)
    ];

    $fecha->modify("+1 day");
}

?>
<!doctype html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Planificación del proyecto</title>

    <style>

        :root {
            --ancho-dia: 22px;
            --alto-fila: 36px;
            --ancho-tarea: 320px;
            --separacion: 5px;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            width: 100%;
            height: 100%;
            font-family: Ubuntu, Arial, sans-serif;
            background: #f1f5f9;
            color: #334155;
        }

        body {
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* CABECERA */

        header {
            padding: 22px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        header h1 {
            margin: 0;
            font-size: 23px;
            font-weight: 600;
            letter-spacing: -0.5px;
        }

        header p {
            margin: 6px 0 0;
            font-size: 12px;
            color: #64748b;
        }

        /* CONTROLES */

        .controles {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .control {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 12px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .control label {
            font-size: 11px;
            white-space: nowrap;
            color: #64748b;
        }

        .control output {
            min-width: 32px;
            text-align: right;
            font-size: 11px;
            font-variant-numeric: tabular-nums;
        }

        input[type="range"] {
            width: 85px;
            accent-color: #6366f1;
            cursor: pointer;
        }

        button {
            background: white;
            color: #334155;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 13px;
            font-family: inherit;
            font-size: 11px;
            cursor: pointer;
            transition: background 0.15s;
        }

        button:hover {
            background: #e2e8f0;
        }

        /* CONTENEDOR */

        .contenedor {
            flex: 1;
            min-height: 0;
            margin: 0 25px;
            overflow: auto;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 4px 20px #00000006;
        }

        table {
            border-collapse: separate;
            border-spacing: 0 var(--separacion);
            table-layout: fixed;
            width: calc(
                var(--ancho-tarea) +
                <?= $totalDias ?> * var(--ancho-dia)
            );
        }

        col.col-tarea {
            width: var(--ancho-tarea);
        }

        col.col-dia {
            width: var(--ancho-dia);
        }

        td, th {
            padding: 0;
            font-size: 11px;
            text-align: center;
        }

        /* CABECERA FIJA */

        thead {
            position: sticky;
            top: 0;
            z-index: 30;
            background: white;
        }

        thead td {
            background: #f8fafc;
            color: #64748b;
            padding: 8px 0;
        }

        thead .mes {
            font-size: 12px;
            font-weight: bold;
            color: #334155;
            border-bottom: 1px solid #e2e8f0;
            overflow: hidden;
            white-space: nowrap;
        }

        thead .numero-dia {
            font-size: 10px;
            overflow: hidden;
        }

        /* COLUMNA FIJA */

        .tarea {
            position: sticky;
            left: 0;
            z-index: 15;
            background: white;
            width: var(--ancho-tarea);
            padding: 5px 15px;
            text-align: left;
            border-right: 1px solid #e2e8f0;
        }

        thead .tarea {
            background: #f8fafc;
            z-index: 40;
            font-weight: bold;
            padding: 15px;
        }

        /* CATEGORÍAS */

        tr.grupo {
            height: 36px;
        }

        tr.grupo td {
            background: #e2e8f0;
        }

        tr.grupo .tarea {
            border-left: 4px solid var(--color);
            padding: 8px 12px;
        }

        .boton-grupo {
            display: flex;
            align-items: center;
            gap: 9px;
            width: 100%;
            border: none;
            background: transparent;
            padding: 0;
            text-align: left;
            font-weight: bold;
            font-size: 12px;
        }

        .boton-grupo:hover {
            background: transparent;
        }

        .flecha {
            font-size: 15px;
            transition: transform 0.2s;
        }

        .grupo.plegado .flecha {
            transform: rotate(-90deg);
        }

        .titulo-grupo {
            flex: 1;
        }

        .cantidad {
            font-size: 10px;
            font-weight: normal;
            color: #64748b;
        }

        /* PREVISUALIZACIÓN DE CATEGORÍAS */

        .resumen {
            position: relative;
            overflow: hidden;
            height: 36px;
        }

        .mini-barra {
            position: absolute;
            height: 4px;
            border-radius: 4px;
            opacity: 0.9;
            transition: left 0.15s, width 0.15s;
        }

        .grupo:not(.plegado) .mini-barra {
            display: none;
        }

        /* ACTIVIDADES */

        tr.actividad {
            height: var(--alto-fila);
        }

        tr.actividad.oculta {
            display: none;
        }

        .actividad .tarea {
            padding-left: 24px;
        }

        .contenido-tarea {
            display: flex;
            align-items: center;
            gap: 10px;
            overflow: hidden;
        }

        .indicador {
            width: 8px;
            height: 8px;
            min-width: 8px;
            border-radius: 50%;
            background: var(--color);
        }

        .nombre {
            flex: 1;
            min-width: 0;
            font-size: 12px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .duracion {
            font-size: 10px;
            color: #94a3b8;
            white-space: nowrap;
        }

        /* DÍAS */

        td.dia {
            position: relative;
            height: var(--alto-fila);
            background: #f8fafc;
            cursor: pointer;
        }

        tr.actividad:hover td.dia {
            background: #f1f5f9;
        }

        tr.actividad:hover .tarea {
            background: #f8fafc;
        }

        td.dia:hover {
            box-shadow: inset 0 0 0 1px #94a3b8;
        }

        td.dia.finsemana,
        thead td.finsemana {
            background: #edf0f5;
        }

        .primerdia {
            box-shadow: inset 1px 0 #cbd5e1;
        }

        /* PASTILLAS */

        .dia::after {
            content: "";
            position: absolute;
            top: 22%;
            bottom: 22%;
            left: 0;
            right: 0;
            pointer-events: none;
        }

        .dia.activo::after {
            background: var(--color);
        }

        .dia.inicio::after {
            border-radius: 100px 0 0 100px;
            left: 1px;
        }

        .dia.final::after {
            border-radius: 0 100px 100px 0;
            right: 1px;
        }

        .dia.inicio.final::after {
            border-radius: 100px;
        }

        .actividad.guardando .dia.activo::after {
            opacity: 0.45;
        }

        .actividad.guardando .dia {
            cursor: wait;
        }

        /* DÍA ACTUAL */

        tbody td.hoy::before {
            content: "";
            position: absolute;
            top: -3px;
            bottom: -3px;
            left: 50%;
            width: 2px;
            background: #ef4444;
            z-index: 5;
            pointer-events: none;
        }

        thead td.hoy {
            background: #ef4444;
            color: white;
            font-weight: bold;
            border-radius: 4px;
        }

        /* PIE DE PÁGINA */

        footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 27px;
            font-size: 11px;
            color: #64748b;
            gap: 15px;
        }

        #estado {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        #estado::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #10b981;
        }

        #estado.guardando::before {
            background: #f59e0b;
            animation: pulso 0.8s infinite alternate;
        }

        #estado.error::before {
            background: #ef4444;
        }

        @keyframes pulso {
            to {
                opacity: 0.3;
            }
        }

        /* SCROLL */

        ::-webkit-scrollbar {
            width: 9px;
            height: 9px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

    </style>

</head>

<body>

    <header>

        <div>
            <h1>Planificación del proyecto</h1>
            <p>Septiembre 2026 — Abril 2027</p>
        </div>

        <div class="controles">

            <div class="control">
                <label for="zoomHorizontal">Zoom H</label>

                <input
                    type="range"
                    id="zoomHorizontal"
                    min="5"
                    max="50"
                    value="22"
                >

                <output id="valorHorizontal">22px</output>
            </div>

            <div class="control">
                <label for="zoomVertical">Zoom V</label>

                <input
                    type="range"
                    id="zoomVertical"
                    min="18"
                    max="80"
                    value="36"
                >

                <output id="valorVertical">36px</output>
            </div>

            <button id="restablecer">Restablecer zoom</button>
            <button id="plegarTodo">Plegar todo</button>
            <button id="desplegarTodo">Desplegar todo</button>
            <button id="irHoy">Hoy</button>

        </div>

    </header>

    <div class="contenedor" id="contenedor">

        <table>

            <colgroup>
                <col class="col-tarea">
                <?php foreach ($dias as $dia): ?>
                    <col class="col-dia">
                <?php endforeach; ?>
            </colgroup>

            <thead>

                <tr>

                    <td rowspan="2" class="tarea">
                        Actividades del proyecto
                    </td>

                    <?php

                    $fecha = clone $inicio;

                    while ($fecha <= $final):

                        $mes = (int)$fecha->format("n");
                        $anio = $fecha->format("Y");

                    ?>

                        <td
                            class="mes"
                            colspan="<?= $fecha->format("t") ?>"
                        >
                            <?= $meses[$mes] ?> <?= $anio ?>
                        </td>

                    <?php

                        $fecha->modify("+1 month");

                    endwhile;

                    ?>

                </tr>

                <tr>

                    <?php foreach ($dias as $dia): ?>

                        <td
                            class="numero-dia <?= $dia["clases"] ?>"
                            data-fecha="<?= $dia["fecha"] ?>"
                            title="<?= $dia["fecha"] ?>"
                        >
                            <?= $dia["numero"] ?>
                        </td>

                    <?php endforeach; ?>

                </tr>

            </thead>

            <?php foreach ($grupos as $categoria => $tareas): ?>

                <?php

                    $grupoId = "grupo-".md5($categoria);
                    $colorGrupo = $tareas[0]["color"];

                ?>

                <tbody
                    class="categoria"
                    data-grupo="<?= $grupoId ?>"
                >

                    <tr
                        class="grupo"
                        style="--color:<?= $colorGrupo ?>"
                    >

                        <td class="tarea">

                            <button
                                class="boton-grupo"
                                aria-expanded="true"
                            >

                                <span class="flecha">▾</span>

                                <span class="titulo-grupo">
                                    <?= escapar($categoria) ?>
                                </span>

                                <span class="cantidad">
                                    <?= count($tareas) ?>
                                </span>

                            </button>

                        </td>

                        <td
                            class="resumen"
                            colspan="<?= $totalDias ?>"
                        ></td>

                    </tr>

                    <?php foreach ($tareas as $tarea): ?>

                        <tr
                            class="actividad"
                            data-id="<?= (int)$tarea["id"] ?>"
                            data-nombre="<?= escapar($tarea["nombre"]) ?>"
                            data-inicio="<?= escapar($tarea["inicio"]) ?>"
                            data-final="<?= escapar($tarea["final"]) ?>"
                            data-color="<?= escapar($tarea["color"]) ?>"
                            style="--color:<?= $tarea["color"] ?>"
                        >

                            <td class="tarea">

                                <div class="contenido-tarea">

                                    <span class="indicador"></span>

                                    <span
                                        class="nombre"
                                        title="<?= escapar($tarea["nombre"]) ?>"
                                    >
                                        <?= escapar($tarea["nombre"]) ?>
                                    </span>

                                    <span class="duracion"></span>

                                </div>

                            </td>

                            <?php foreach ($dias as $dia): ?>

                                <td
                                    class="dia <?= $dia["clases"] ?>"
                                    data-fecha="<?= $dia["fecha"] ?>"
                                ></td>

                            <?php endforeach; ?>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            <?php endforeach; ?>

        </table>

    </div>

    <footer>

        <span>
            <?= $contador ?> actividades ·
            <?= count($grupos) ?> categorías ·
            <?= $totalDias ?> días
        </span>

        <span id="estado" role="status">
            Todos los cambios guardados
        </span>

    </footer>

    <script>

        // ==========================================
        // CONFIGURACIÓN
        // ==========================================

        const INICIO_CALENDARIO = "2026-09-01";
        const FINAL_CALENDARIO = "2027-04-30";
        const TOTAL_DIAS = <?= $totalDias ?>;

        const raiz = document.documentElement;
        const contenedor = document.querySelector("#contenedor");
        const estado = document.querySelector("#estado");

        const grupos = document.querySelectorAll("tbody.categoria");
        const actividades = document.querySelectorAll("tr.actividad");

        const zoomHorizontal = document.querySelector("#zoomHorizontal");
        const zoomVertical = document.querySelector("#zoomVertical");

        let guardadosPendientes = 0;
        let ultimoError = "";

        // ==========================================
        // OPERACIONES CON FECHAS
        // ==========================================

        function timestamp(fecha) {

            return Date.parse(fecha + "T00:00:00Z");

        }

        function diferenciaDias(a, b) {

            return Math.round(
                (timestamp(b) - timestamp(a)) / 86400000
            );

        }

        function formatearFecha(fecha) {

            return fecha.split("-").reverse().join("/");

        }

        // ==========================================
        // DIBUJAR ACTIVIDAD
        // ==========================================

        function dibujarActividad(fila) {

            const inicio = fila.dataset.inicio;
            const final = fila.dataset.final;

            const celdas = Array.from(
                fila.querySelectorAll(".dia")
            );

            celdas.forEach(function(celda, indice) {

                const fecha = celda.dataset.fecha;

                const activa = fecha >= inicio && fecha <= final;

                celda.classList.toggle("activo", activa);

                celda.classList.toggle(
                    "inicio",
                    activa && (fecha === inicio || indice === 0)
                );

                celda.classList.toggle(
                    "final",
                    activa && (
                        fecha === final ||
                        indice === celdas.length - 1
                    )
                );

                celda.title =
                    fila.dataset.nombre + "\n" +
                    formatearFecha(fecha) + "\n\n" +
                    "Inicio: " + formatearFecha(inicio) + "\n" +
                    "Final: " + formatearFecha(final) + "\n\n" +
                    "Pulsa para modificar el extremo más cercano";

            });

            const duracion = diferenciaDias(inicio, final) + 1;

            fila.querySelector(".duracion").textContent =
                duracion + " d";

        }

        // ==========================================
        // INDICADOR DE GUARDADO
        // ==========================================

        function mostrarEstado() {

            estado.className = "";

            if (guardadosPendientes > 0) {

                estado.classList.add("guardando");
                estado.textContent = "Guardando cambios...";

            } else if (ultimoError) {

                estado.classList.add("error");
                estado.textContent = ultimoError;

            } else {

                estado.textContent = "Todos los cambios guardados";

            }

        }

        // ==========================================
        // GUARDAR EN SQLITE MEDIANTE FETCH
        // ==========================================

        async function guardarActividad(fila, inicio, final) {

            const respuesta = await fetch(window.location.href, {

                method: "POST",

                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },

                body: JSON.stringify({
                    accion: "actualizar",
                    id: Number(fila.dataset.id),
                    inicio: inicio,
                    final: final
                })

            });

            const datos = await respuesta.json();

            if (!respuesta.ok || !datos.ok) {

                throw new Error(
                    datos.error || "No se pudo guardar"
                );

            }

            return datos;

        }

        // ==========================================
        // MODIFICAR EXTREMO MÁS CERCANO
        // ==========================================

        async function modificarActividad(fila, fecha) {

            if (fila.classList.contains("guardando")) {
                return;
            }

            const inicioAnterior = fila.dataset.inicio;
            const finalAnterior = fila.dataset.final;

            let nuevoInicio = inicioAnterior;
            let nuevoFinal = finalAnterior;

            const distanciaInicio = Math.abs(
                diferenciaDias(inicioAnterior, fecha)
            );

            const distanciaFinal = Math.abs(
                diferenciaDias(finalAnterior, fecha)
            );

            if (fecha < inicioAnterior) {

                nuevoInicio = fecha;

            } else if (fecha > finalAnterior) {

                nuevoFinal = fecha;

            } else if (distanciaInicio <= distanciaFinal) {

                nuevoInicio = fecha;

            } else {

                nuevoFinal = fecha;

            }

            if (
                nuevoInicio === inicioAnterior &&
                nuevoFinal === finalAnterior
            ) {
                return;
            }

            // Actualización visual inmediata

            fila.dataset.inicio = nuevoInicio;
            fila.dataset.final = nuevoFinal;

            fila.classList.add("guardando");

            guardadosPendientes++;
            ultimoError = "";

            dibujarActividad(fila);
            actualizarResumen(fila.closest("tbody"));
            mostrarEstado();

            try {

                const datos = await guardarActividad(
                    fila,
                    nuevoInicio,
                    nuevoFinal
                );

                fila.dataset.inicio = datos.inicio;
                fila.dataset.final = datos.final;

            } catch (error) {

                // Si falla, recuperamos las fechas anteriores

                fila.dataset.inicio = inicioAnterior;
                fila.dataset.final = finalAnterior;

                ultimoError = "Error: " + error.message;

            } finally {

                fila.classList.remove("guardando");

                guardadosPendientes--;

                dibujarActividad(fila);
                actualizarResumen(fila.closest("tbody"));
                mostrarEstado();

            }

        }

        // ==========================================
        // PREVISUALIZACIÓN DE CATEGORÍAS
        // ==========================================

        function actualizarResumen(grupo) {

            const resumen = grupo.querySelector(".resumen");

            resumen.replaceChildren();

            const filas = Array.from(
                grupo.querySelectorAll(".actividad")
            );

            // Distribuir actividades en carriles,
            // evitando superposiciones cuando sea posible.

            const carriles = [];
            const barras = [];

            filas.sort(function(a, b) {

                return a.dataset.inicio.localeCompare(
                    b.dataset.inicio
                );

            });

            filas.forEach(function(fila) {

                let inicio = fila.dataset.inicio;
                let final = fila.dataset.final;

                if (
                    final < INICIO_CALENDARIO ||
                    inicio > FINAL_CALENDARIO
                ) {
                    return;
                }

                if (inicio < INICIO_CALENDARIO) {
                    inicio = INICIO_CALENDARIO;
                }

                if (final > FINAL_CALENDARIO) {
                    final = FINAL_CALENDARIO;
                }

                const posicion = diferenciaDias(
                    INICIO_CALENDARIO,
                    inicio
                );

                const duracion = diferenciaDias(
                    inicio,
                    final
                ) + 1;

                if (!Number.isFinite(duracion) || duracion <= 0) {
                    return;
                }

                let carril = carriles.findIndex(function(fin) {
                    return fin < inicio;
                });

                if (carril === -1) {

                    carril = carriles.length;
                    carriles.push(final);

                } else {

                    carriles[carril] = final;

                }

                const barra = document.createElement("div");

                barra.className = "mini-barra";

                barra.style.left =
                    (posicion / TOTAL_DIAS * 100) + "%";

                barra.style.width =
                    (duracion / TOTAL_DIAS * 100) + "%";

                barra.style.background = fila.dataset.color;

                barra.title =
                    fila.dataset.nombre + "\n" +
                    formatearFecha(fila.dataset.inicio) + " — " +
                    formatearFecha(fila.dataset.final);

                barras.push({
                    elemento: barra,
                    carril: carril
                });

            });

            const altoResumen = Math.max(
                36,
                carriles.length * 7 + 12
            );

            const plegado = grupo.querySelector(".grupo")
                .classList.contains("plegado");

            resumen.style.height =
                (plegado ? altoResumen : 36) + "px";

            barras.forEach(function(barra) {

                barra.elemento.style.top =
                    (6 + barra.carril * 7) + "px";

                resumen.appendChild(barra.elemento);

            });

        }

        // ==========================================
        // CATEGORÍAS PLEGABLES
        // ==========================================

        function guardarCategorias() {

            const plegadas = [];

            grupos.forEach(function(grupo) {

                if (
                    grupo.querySelector(".grupo")
                        .classList.contains("plegado")
                ) {
                    plegadas.push(grupo.dataset.grupo);
                }

            });

            localStorage.setItem(
                "gantt-categorias",
                JSON.stringify(plegadas)
            );

        }

        function plegarCategoria(grupo, plegado) {

            const cabecera = grupo.querySelector(".grupo");

            cabecera.classList.toggle("plegado", plegado);

            grupo.querySelector(".boton-grupo").setAttribute(
                "aria-expanded",
                String(!plegado)
            );

            grupo.querySelectorAll(".actividad").forEach(
                function(fila) {

                    fila.classList.toggle("oculta", plegado);

                }
            );

            actualizarResumen(grupo);

        }

        grupos.forEach(function(grupo) {

            grupo.querySelector(".boton-grupo").onclick = function() {

                const plegado = grupo.querySelector(".grupo")
                    .classList.contains("plegado");

                plegarCategoria(grupo, !plegado);

                guardarCategorias();

            };

        });

        document.querySelector("#plegarTodo").onclick = function() {

            grupos.forEach(function(grupo) {
                plegarCategoria(grupo, true);
            });

            guardarCategorias();

        };

        document.querySelector("#desplegarTodo").onclick = function() {

            grupos.forEach(function(grupo) {
                plegarCategoria(grupo, false);
            });

            guardarCategorias();

        };

        // ==========================================
        // ZOOM HORIZONTAL Y VERTICAL
        // ==========================================

        function aplicarZoom() {

            raiz.style.setProperty(
                "--ancho-dia",
                zoomHorizontal.value + "px"
            );

            raiz.style.setProperty(
                "--alto-fila",
                zoomVertical.value + "px"
            );

            raiz.style.setProperty(
                "--separacion",
                Math.max(2, zoomVertical.value / 8) + "px"
            );

            document.querySelector("#valorHorizontal").textContent =
                zoomHorizontal.value + "px";

            document.querySelector("#valorVertical").textContent =
                zoomVertical.value + "px";

            localStorage.setItem(
                "gantt-zoom-horizontal",
                zoomHorizontal.value
            );

            localStorage.setItem(
                "gantt-zoom-vertical",
                zoomVertical.value
            );

        }

        zoomHorizontal.oninput = function() {

            const anchoAnterior = parseFloat(
                getComputedStyle(raiz)
                    .getPropertyValue("--ancho-dia")
            );

            const posicion = contenedor.scrollLeft / anchoAnterior;

            aplicarZoom();

            contenedor.scrollLeft =
                posicion * Number(zoomHorizontal.value);

        };

        zoomVertical.oninput = aplicarZoom;

        document.querySelector("#restablecer").onclick = function() {

            zoomHorizontal.value = 22;
            zoomVertical.value = 36;

            aplicarZoom();

        };

        // ==========================================
        // IR AL DÍA ACTUAL
        // ==========================================

        document.querySelector("#irHoy").onclick = function() {

            const celda = document.querySelector(
                "thead .numero-dia.hoy"
            );

            if (!celda) {

                alert("El día actual está fuera del calendario");

                return;

            }

            const anchoTarea = parseFloat(
                getComputedStyle(raiz)
                    .getPropertyValue("--ancho-tarea")
            );

            const anchoDia = Number(zoomHorizontal.value);

            const indice = diferenciaDias(
                INICIO_CALENDARIO,
                celda.dataset.fecha
            );

            const espacioVisible =
                contenedor.clientWidth - anchoTarea;

            contenedor.scrollTo({

                left: Math.max(
                    0,
                    indice * anchoDia -
                    espacioVisible / 2 +
                    anchoDia / 2
                ),

                behavior: "smooth"

            });

        };

        // ==========================================
        // EVENTOS DE LAS CELDAS
        // ==========================================

        contenedor.addEventListener("click", function(evento) {

            const celda = evento.target.closest("td.dia");

            if (!celda) {
                return;
            }

            const fila = celda.closest(".actividad");

            modificarActividad(
                fila,
                celda.dataset.fecha
            );

        });

        // ==========================================
        // INICIALIZACIÓN
        // ==========================================

        zoomHorizontal.value =
            localStorage.getItem("gantt-zoom-horizontal") || 22;

        zoomVertical.value =
            localStorage.getItem("gantt-zoom-vertical") || 36;

        aplicarZoom();

        actividades.forEach(dibujarActividad);

        let plegadas = [];

        try {

            plegadas = JSON.parse(
                localStorage.getItem("gantt-categorias") || "[]"
            );

            if (!Array.isArray(plegadas)) {
                plegadas = [];
            }

        } catch (error) {

            plegadas = [];

        }

        grupos.forEach(function(grupo) {

            plegarCategoria(
                grupo,
                plegadas.includes(grupo.dataset.grupo)
            );

        });

    </script>

</body>
</html>
