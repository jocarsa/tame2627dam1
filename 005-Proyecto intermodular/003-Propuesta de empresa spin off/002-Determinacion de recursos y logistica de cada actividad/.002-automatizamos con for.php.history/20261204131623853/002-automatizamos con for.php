<!doctype html>
<html>
  <head>
  </head>
  <body>
    <table border=1>
      <thead>
        <tr>
          <td>Tarea</td>
          <?php
          	for($mes = 1;$mes <=12;$mes++){
            	for($dia = 1;$dia<=31;$dia++){
              	echo "<td>".$dia."</td>";
              }
            }
          ?>
        </tr>
      </thead>
      <tbody>
        <tr></tr>
      </tbody>
    </table>
  </body>
</html>
