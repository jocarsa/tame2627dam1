<!doctype html>
<html>
  <head>
  	<style>
    table {
    border-collapse: collapse;
}

td, th {
    border: 1px solid black;
    padding: 10px;
}
    	table thead{background:brown;color:white;}
      table *{padding:0px;margin:0px;}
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
        <tr>
          <td>Tarea 2</td>
          <?php
          	for($mes = 1;$mes <=4;$mes++){
            	for($dia = 1;$dia<=31;$dia++){
              	echo "<td></td>";
              }
            }
          ?>
        </tr>
        <tr>
          <td>Tarea 3</td>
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
  </body>
</html>
