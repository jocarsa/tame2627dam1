<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8">
    <style>
      table {
        border-collapse: collapse;
      }

      td, th {
        border: 1px solid brown;
        padding: 5px;
        min-width: 10px;
        font-size: 10px;
        text-align: center;
      }

      table thead {
        background: brown;
        color: white;
      }

      .activo {
        background: brown;
      }

      tbody td:first-child {
        min-width: 200px;
        text-align: left;
      }

      tbody td:not(:first-child) {
        cursor: pointer;
      }
    </style>
  </head>
  <body>

    <?php
      $inicio = new DateTime("2026-09-01");
      $final = new DateTime("2027-04-30");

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
    ?>

    <table>
      <thead>
        <tr>
          <td rowspan="2">Tarea</td>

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
              echo "<td>".$fecha->format("j")."</td>";
              $fecha->modify("+1 day");
            }
          ?>
        </tr>
      </thead>

      <tbody>
        <?php
          // Abro la base de datos
          $db = new SQLite3("gantt.db");

          // Petición a la base de datos
          $resultado = $db->query("SELECT * FROM tareas");

          while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {

            echo "<tr>";
            echo "<td>".htmlspecialchars($fila["nombre"])."</td>";

            $fecha = clone $inicio;

            while ($fecha <= $final) {

              $diaconstruido = $fecha->format("Y-m-d");

              if (
                $diaconstruido >= $fila["inicio"] &&
                $diaconstruido <= $fila["final"]
              ) {
                echo "<td class='activo' title='".$diaconstruido."'></td>";
              } else {
                echo "<td title='".$diaconstruido."'></td>";
              }

              $fecha->modify("+1 day");
            }

            echo "</tr>";
          }

          // Cierro la base de datos
          $db->close();
        ?>
      </tbody>
    </table>

    <script>
      let celdas = document.querySelectorAll(
        "tbody td:not(:first-child)"
      );

      celdas.forEach(function(celda) {
        celda.onclick = function() {
          celda.classList.toggle("activo");
        }
      });
    </script>

  </body>
</html>