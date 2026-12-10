<?php

  $inicio = new DateTime("2026-09-01");
  $final = new DateTime("2027-04-30");

  $hoy = date("Y-m-d");
  $totalDias = $inicio->diff($final)->days + 1;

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

?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Diagrama de Gantt</title>

    <style>

      * {
        box-sizing: border-box;
      }

      html, body {
        margin: 0;
        padding: 0;
        font-family: Ubuntu, Arial, sans-serif;
        background: #f1f5f9;
        color: #334155;
      }

      /* Cabecera de la aplicación */

      header {
        padding: 25px 30px;
      }

      header h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
      }

      header p {
        margin: 8px 0 0;
        color: #64748b;
        font-size: 13px;
      }

      /* Contenedor del calendario */

      .contenedor {
        margin: 0 25px 25px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: auto;
        max-height: calc(100vh - 125px);
        box-shadow: 0 4px 20px #00000008;
      }

      table {
        border-collapse: separate;
        border-spacing: 0 6px;
        table-layout: fixed;
        width: max-content;
      }

      td, th {
        padding: 0;
        font-size: 11px;
        text-align: center;
        min-width: 22px;
        width: 22px;
      }

      /* Cabecera del calendario */

      thead {
        position: sticky;
        top: 0;
        z-index: 20;
        background: white;
      }

      thead td {
        background: #f8fafc;
        color: #64748b;
        padding: 8px 0;
      }

      thead tr:first-child td {
        font-size: 13px;
        font-weight: bold;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
      }

      thead tr:nth-child(2) td {
        font-size: 10px;
      }

      /* Columna fija de actividades */

      .tarea {
        position: sticky;
        left: 0;
        z-index: 10;
        background: white;
        min-width: 320px;
        max-width: 320px;
        width: 320px;
        padding: 8px 20px;
        text-align: left;
        border-right: 1px solid #e2e8f0;
      }

      thead .tarea {
        z-index: 30;
        background: #f8fafc;
        padding: 15px 20px;
      }

      .nombre {
        font-size: 12px;
        font-weight: 400;
        line-height: 1.4;
      }

      /* Categorías */

      tbody tr.grupo {
        height: 38px;
      }

      tbody tr.grupo td {
        background: #e2e8f0;
        color: #334155;
        border-top: 1px solid #cbd5e1;
        border-bottom: 1px solid #cbd5e1;
      }

      tbody tr.grupo .tarea {
        font-size: 12px;
        font-weight: bold;
        border-left: 5px solid var(--color);
        padding: 10px 15px;
      }

      tbody tr.grupo .relleno {
        background: #e2e8f0;
      }

      tbody tr.actividad .tarea {
        padding-left: 28px;
      }

      .indicador {
        display: inline-block;
        width: 8px;
        height: 8px;
        min-width: 8px;
        border-radius: 50%;
        background: var(--color);
      }

      .contenido-tarea {
        display: flex;
        align-items: center;
        gap: 10px;
      }

      /* Filas de actividades */

      tbody tr.actividad {
        height: 36px;
      }

      tbody td.dia {
        position: relative;
        background: #f8fafc;
        height: 36px;
        cursor: pointer;
      }

      tbody tr.actividad:hover td.dia {
        background: #f1f5f9;
      }

      tbody tr.actividad:hover .tarea {
        background: #f8fafc;
      }

      /* Fines de semana */

      tbody td.dia.finsemana {
        background: #edf0f5;
      }

      thead td.finsemana {
        color: #94a3b8;
        background: #edf0f5;
      }

      /* Separación entre meses */

      .primerdia {
        box-shadow: inset 1px 0 #cbd5e1;
      }

      /* Pastillas de actividades */

      .dia::after {
        content: "";
        position: absolute;
        top: 8px;
        bottom: 8px;
        left: 0;
        right: 0;
        background: transparent;
        pointer-events: none;
      }

      .dia.activo::after {
        background: var(--color);
      }

      /* Extremo izquierdo */

      .dia.inicio::after {
        border-radius: 20px 0 0 20px;
        left: 2px;
      }

      /* Extremo derecho */

      .dia.final::after {
        border-radius: 0 20px 20px 0;
        right: 2px;
      }

      /* Actividad de un único día */

      .dia.inicio.final::after {
        border-radius: 20px;
      }

      /* Día actual */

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
        border-radius: 5px;
      }

      /* Barra de desplazamiento */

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

      ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
      }

    </style>
  </head>

  <body>

    <header>
      <h1>Planificación del proyecto</h1>
      <p>Septiembre 2026 — Abril 2027</p>
    </header>

    <div class="contenedor">

      <table>

        <thead>

          <!-- Primera fila: meses -->

          <tr>

            <td rowspan="2" class="tarea">
              Actividades del proyecto
            </td>

            <?php

              $fecha = clone $inicio;

              while ($fecha <= $final) {

                $mes = (int)$fecha->format("n");
                $anio = $fecha->format("Y");
                $dias = $fecha->format("t");

                echo "<td colspan='".$dias."'>";
                  echo $meses[$mes]." ".$anio;
                echo "</td>";

                $fecha->modify("+1 month");

              }

            ?>

          </tr>

          <!-- Segunda fila: días -->

          <tr>

            <?php

              $fecha = clone $inicio;

              while ($fecha <= $final) {

                $clases = [];

                if ($fecha->format("N") >= 6) {
                  $clases[] = "finsemana";
                }

                if ($fecha->format("j") == 1) {
                  $clases[] = "primerdia";
                }

                if ($fecha->format("Y-m-d") == $hoy) {
                  $clases[] = "hoy";
                }

                echo "<td class='".implode(" ", $clases)."'>";
                  echo $fecha->format("j");
                echo "</td>";

                $fecha->modify("+1 day");

              }

            ?>

          </tr>

        </thead>

        <tbody>

          <?php

            // Abrimos la base de datos

            $db = new SQLite3("gantt.db");

            // Recuperamos las tareas agrupadas por categoría,
            // respetando el orden original de inserción.

            $resultado = $db->query("
              SELECT *
              FROM tareas
              ORDER BY (
                SELECT MIN(t2.id)
                FROM tareas AS t2
                WHERE t2.categoria IS tareas.categoria
              ), id
            ");

            $contador = 0;
            $categoriaAnterior = null;

            while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {

              // Obtenemos la categoría

              $categoria = trim($fila["categoria"] ?? "");

              if ($categoria == "") {
                $categoria = "Sin categoría";
              }

              // Obtenemos el color de la actividad

              $color = $fila["color"] ?? "";

              if (!preg_match(
                '/^#[0-9a-fA-F]{3}([0-9a-fA-F]{3})?$/',
                $color
              )) {
                $color = $colores[$contador % count($colores)];
              }

              // Creamos una cabecera cuando cambia la categoría

              if ($categoria !== $categoriaAnterior) {

                echo "<tr class='grupo' style='--color:".$color."'>";

                  echo "<td class='tarea'>";
                    echo htmlspecialchars($categoria);
                  echo "</td>";

                  echo "<td
                    class='relleno'
                    colspan='".$totalDias."'
                  ></td>";

                echo "</tr>";

                $categoriaAnterior = $categoria;

              }

              // Creamos la fila de la actividad

              echo "<tr
                class='actividad'
                style='--color:".$color."'
                data-id='".(int)$fila["id"]."'
              >";

                echo "<td class='tarea'>";

                  echo "<div class='contenido-tarea'>";

                    echo "<span class='indicador'></span>";

                    echo "<div class='nombre'>";
                      echo htmlspecialchars($fila["nombre"]);
                    echo "</div>";

                  echo "</div>";

                echo "</td>";

                // Recorremos todos los días del calendario

                $fecha = clone $inicio;

                while ($fecha <= $final) {

                  $diaconstruido = $fecha->format("Y-m-d");

                  $clases = ["dia"];

                  // Comprobamos si es fin de semana

                  if ($fecha->format("N") >= 6) {
                    $clases[] = "finsemana";
                  }

                  // Comprobamos si empieza un nuevo mes

                  if ($fecha->format("j") == 1) {
                    $clases[] = "primerdia";
                  }

                  // Comprobamos si es el día actual

                  if ($diaconstruido == $hoy) {
                    $clases[] = "hoy";
                  }

                  // Comprobamos si la actividad está activa

                  if (
                    $diaconstruido >= $fila["inicio"] &&
                    $diaconstruido <= $fila["final"]
                  ) {
                    $clases[] = "activo";
                  }

                  $titulo = htmlspecialchars(
                    $fila["nombre"]." — ".$fecha->format("d/m/Y"),
                    ENT_QUOTES,
                    "UTF-8"
                  );

                  echo "<td
                    class='".implode(" ", $clases)."'
                    title='".$titulo."'
                    data-fecha='".$diaconstruido."'
                  ></td>";

                  $fecha->modify("+1 day");

                }

              echo "</tr>";

              $contador++;

            }

            // Cerramos la base de datos

            $db->close();

          ?>

        </tbody>

      </table>

    </div>

    <script>

      // Detectamos los extremos de cada grupo
      // de días consecutivos.

      function actualizarPastillas(fila) {

        let celdas = Array.from(
          fila.querySelectorAll(".dia")
        );

        celdas.forEach(function(celda, indice) {

          celda.classList.remove("inicio", "final");

          if (celda.classList.contains("activo")) {

            let anterior = celdas[indice - 1];
            let siguiente = celdas[indice + 1];

            // Detectamos el comienzo de la pastilla

            if (
              !anterior ||
              !anterior.classList.contains("activo")
            ) {
              celda.classList.add("inicio");
            }

            // Detectamos el final de la pastilla

            if (
              !siguiente ||
              !siguiente.classList.contains("activo")
            ) {
              celda.classList.add("final");
            }

          }

        });

      }

      // Recorremos únicamente las filas de actividades

      document.querySelectorAll(
        "tbody tr.actividad"
      ).forEach(function(fila) {

        actualizarPastillas(fila);

        fila.querySelectorAll(".dia").forEach(
          function(celda) {

            celda.onclick = function() {

              celda.classList.toggle("activo");

              actualizarPastillas(fila);

            };

          }
        );

      });

    </script>

  </body>
</html>