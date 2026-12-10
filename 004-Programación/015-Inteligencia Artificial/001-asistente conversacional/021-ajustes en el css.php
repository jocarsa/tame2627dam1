<!doctype html>
<html lang="es">
	<head>
  	<style>
    	html,body{width:100%;height:100%;padding:0px;margin:0px;font-family:ubuntu,sans-serif;}
      body{display:flex;}
      nav{flex:1;background:indigo;color:white;display:flex;flex-direction:column;gap:10px;padding:10px;}
      main{flex:6;background:aliceblue;padding:10px;overflow-y:scroll;}
      nav a{background:aliceblue;color:indigo;padding:10px;text-decoration:none;}
      table{width:100%;font-size:10px;}
      table thead{background:indigo;color:aliceblue;}
    </style>
  </head>
  <body>
  	<nav>
    	<a href="#conversaciones">Conversaciones</a>
      <a href="#mensajes">Mensajes</a>
    </nav>
    <main>
    	<table>
      	<thead>
        	<tr>
          	<th>id</th>
            <th>emisor</th>
            <th>fecha</th>
            <th>mensaje</th>
            <th>conversacion</th>
          </tr>
        </thead>
        <tbody>
        <?php
          $db = new SQLite3('conversaciones.db');						// Abro la base de datos
          $peticion = "SELECT * FROM mensajes";							// Lo que le pido a la base de datos
          $resultado = $db->query($peticion);								// Petición a la base de datos
          while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
              echo '
                <tr>
                  <td>'.$fila['id'].'</td>
                  <td>'.$fila['emisor'].'</td>
                  <td>'.$fila['fecha'].'</td>
                  <td>'.$fila['mensaje'].'</td>
                  <td>'.$fila['id_conversacion'].'</td>
                </tr>
              ';
          }																				// Creo una tabla con los resultados
          $db->close();														// Ahora cierro la base de datos
        ?>
        </tbody>
      </table>
    </main>
  </body>
</html>