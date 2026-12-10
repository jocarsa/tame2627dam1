<!doctype html>
<html>
  <head>
  	<style>
    	table {
          border-collapse: collapse;
      }

      td, th {
          border: 1px solid brown;
          padding: 10px;
          width:10px;
          font-size:10px;
      }
    	table thead{background:brown;color:white;}
      .activo{
      	background:brown;
      }
    </style>
  </head>
  <body>
    <table>
      <thead>
      	<tr>
          <td>Tarea</td>
          <?php
          	for($mes = 1;$mes <=4;$mes++){
              	echo "<td colspan=31>".$mes."</td>";
            }
          ?>
        </tr>
        <tr>
          <td>Tarea</td>
          <?php
          	for($mes = 1;$mes <=4;$mes++){
            	for($dia = 1;$dia<=31;$dia++){
              	echo "<td>".$dia."</td>";
              }
            }
          ?>
        </tr>
      </thead>
      <tbody>
      	<?php
          $db = new SQLite3('gantt.db');										// Abro la base de datos

          $resultado = $db->query("SELECT * FROM tareas");	// Petición a la base de datos

          while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
              echo '
              	<tr>
          				<td>'.$fila['nombre'].'</td>';
                  for($mes = 1;$mes <=4;$mes++){
                    for($dia = 1;$dia<=31;$dia++){
                    	if($fila['inicio'] == "2026-".str_pad($mes, 2, "0", STR_PAD_LEFT)."-".str_pad($dia, 2, "0", STR_PAD_LEFT)){
                      	echo "<td class='activo'></td>";
                      }else{
                      	echo "<td>"."2026-".str_pad($mes, 2, "0", STR_PAD_LEFT)."-".str_pad($dia, 2, "0", STR_PAD_LEFT)."</td>";
                      }
                    }
                  }
               echo '</tr>';
              }																										// Devuelvo el contenido

          $db->close();																				// Ahora cierro la base de datos
        ?>
        
        
        
      </tbody>
    </table>
    <script>
    	let celdas = document.querySelectorAll("tbody td");
      celdas.forEach(function(celda){
      	celda.onclick = function(){
        	celda.classList.add("activo")
        }
      })
    </script>
  </body>
</html>
