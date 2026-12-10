<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8">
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
        border-spacing: 0 8px;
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

      /* Cabecera */

      thead {
        position: sticky;
        top: 0;
        z-index: 20;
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

      /* Columna fija de tareas */

      .tarea {
        position: sticky;
        left: 0;
        z-index: 10;
        background: white;
        min-width: 300px;
        max-width: 300px;
        width: 300px;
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
        font-weight: 500;
      }

      .categoria {
        font-size: 10px;
        color: #94a3b8;
        margin-top: 4px;
      }

      /* Filas */

      tbody tr {
        height: 42px;
      }

      tbody td.dia {
        position: relative;
        background: #f8fafc;
        height: 42px;
        cursor: pointer;
      }

      tbody tr:hover td.dia {
        background: #f1f5f9;
      }

      tbody tr:hover .tarea {
        background: #f8fafc;
      }

      /* Fines de semana */

      tbody td.finsemana {
        background: #edf0f5;
      }

      thead td.finsemana {
        color: #94a3b8;
        background: #edf0f5;
      }

      /* Separación entre meses */

      .primerdia {
        border-left: 1px solid #cbd5e1;
      }

      /* Pastillas de actividades */

      .dia::after {
        content: "";
        position: absolute;
        top: 9px;
        bottom: 9px;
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

      td.hoy::before {
        content: "";
        position: absolute;
        top: -4px;
        bottom: -4px;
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

      /* Scrollbar */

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
      <h1>Planificación del proyecto</h1>
      <p>Septiembre 2026 — Abril 2027</p>
    </header>

    <?php

      $inicio = new DateTime("2026-09-01");
      $final = new DateTime("2027-04-30");

      $hoy = date("Y-m-d");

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

    <div class="contenedor">

      <table>

        <thead>

          <tr>

            <td rowspan="2" class="tarea">
              Actividad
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

            $db = new SQLite3("gantt.db");

            $resultado = $db->query("
              SELECT * FROM tareas
              ORDER BY inicio, id
            ");

            $contador = 0;

            while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {

              $color = $fila["color"] ?? "";

              if (!preg_match('/^#[0-9a-fA-F]{3}([0-9a-fA-F]{3})?$/', $color)) {
                $color = $colores[$contador % count($colores)];
              }

              echo "<tr style='--color:".$color."'>";

              echo "<td class='tarea'>";

              echo "<div class='nombre'>";
              echo htmlspecialchars($fila["nombre"]);
              echo "</div>";

              echo "<div class='categoria'>";
              echo htmlspecialchars($fila["categoria"] ?? "");
              echo "</div>";

              echo "</td>";

              $fecha = clone $inicio;

              while ($fecha <= $final) {

                $diaconstruido = $fecha->format("Y-m-d");

                $clases = ["dia"];

                if ($fecha->format("N") >= 6) {
                  $clases[] = "finsemana";
                }

                if ($fecha->format("j") == 1) {
                  $clases[] = "primerdia";
                }

                if ($diaconstruido == $hoy) {
                  $clases[] = "hoy";
                }

                if (
                  $diaconstruido >= $fila["inicio"] &&
                  $diaconstruido <= $fila["final"]
                ) {
                  $clases[] = "activo";
                }

                echo "<td
                  class='".implode(" ", $clases)."'
                  title='".$diaconstruido."'
                  data-fecha='".$diaconstruido."'
                ></td>";

                $fecha->modify("+1 day");

              }

              echo "</tr>";

              $contador++;

            }

            $db->close();

          ?>

        </tbody>

      </table>

    </div>

    <script>

      // Detectar los extremos de cada grupo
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

            if (
              !anterior ||
              !anterior.classList.contains("activo")
            ) {
              celda.classList.add("inicio");
            }

            if (
              !siguiente ||
              !siguiente.classList.contains("activo")
            ) {
              celda.classList.add("final");
            }

          }

        });

      }

      document.querySelectorAll("tbody tr").forEach(
        function(fila) {

          actualizarPastillas(fila);

          fila.querySelectorAll(".dia").forEach(
            function(celda) {

              celda.onclick = function() {

                celda.classList.toggle("activo");

                actualizarPastillas(fila);

              };

            }
          );

        }
      );

    </script>

  </body>
</html>