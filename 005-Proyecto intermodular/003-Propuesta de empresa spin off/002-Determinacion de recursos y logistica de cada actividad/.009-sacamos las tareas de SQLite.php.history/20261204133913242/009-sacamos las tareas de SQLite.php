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

          $resultado = $db->query("SELECT * FROM clientes");	// Petición a la base de datos

          while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
              echo $fila['nombre'];
              echo "-";
              echo $fila['apellidos'];
              echo "<br>";
          }																										// Devuelvo el contenido


          $db->close();																				// Ahora cierro la base de datos
        ?>
        <tr>
          <td>Tarea 1</td>
          <?php
          	for($mes = 1;$mes <=4;$mes++){
            	for($dia = 1;$dia<=31;$dia++){
              	echo "<td></td>";
              }
            }
          ?>
        </tr>
        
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
