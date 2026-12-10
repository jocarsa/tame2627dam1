<!doctype html>
<html lang="es">
	<head>
  	<style>
    	*{
  box-sizing:border-box;
}

html,body{
  width:100%;
  height:100%;
  padding:0;
  margin:0;
  font-family:Ubuntu,Arial,sans-serif;
  font-size:14px;
  color:#334155;
  background:#f1f5f9;
}

body{
  display:flex;
  overflow:hidden;
}

/* Menú lateral */

nav{
  width:240px;
  flex-shrink:0;
  background:linear-gradient(180deg,#4338ca,#312e81);
  color:white;
  display:flex;
  flex-direction:column;
  gap:10px;
  padding:20px;
  box-shadow:4px 0 20px rgba(0,0,0,0.08);
  z-index:10;
}

nav::before{
  content:"Administración";
  font-size:20px;
  font-weight:bold;
  padding:15px 10px 25px 10px;
  border-bottom:1px solid rgba(255,255,255,0.15);
  margin-bottom:15px;
}

nav a{
  background:rgba(255,255,255,0.08);
  color:#e0e7ff;
  padding:14px 16px;
  text-decoration:none;
  border-radius:8px;
  font-weight:500;
  transition:all 0.2s ease;
}

nav a:hover{
  background:rgba(255,255,255,0.18);
  color:white;
  transform:translateX(4px);
}

nav a:focus{
  background:white;
  color:#4338ca;
}

nav a[href="#conversaciones"]::before{
  content:"☷";
  margin-right:12px;
}

nav a[href="#mensajes"]::before{
  content:"✉";
  margin-right:12px;
}

/* Contenido principal */

main{
  flex:1;
  min-width:0;
  background:#f1f5f9;
  padding:30px;
  overflow:auto;
}

main::before{
  content:"Gestión de mensajes";
  display:block;
  font-size:26px;
  font-weight:bold;
  color:#1e293b;
  margin-bottom:8px;
}

main::after{
  content:"Panel de administración de conversaciones";
  display:block;
  font-size:12px;
  color:#94a3b8;
  text-align:right;
  margin-top:20px;
}

/* Tabla */

table{
  width:100%;
  font-size:13px;
  border-collapse:separate;
  border-spacing:0;
  background:white;
  border:1px solid #e2e8f0;
  border-radius:12px;
  box-shadow:0 4px 20px rgba(0,0,0,0.04);
}

/* Cabecera de la tabla */

table thead{
  background:#4338ca;
  color:white;
}

table th{
  padding:16px;
  text-align:left;
  font-weight:500;
  text-transform:uppercase;
  font-size:11px;
  letter-spacing:0.8px;
  position:sticky;
  top:0;
  background:#4338ca;
  z-index:2;
}

table th:first-child{
  border-top-left-radius:11px;
}

table th:last-child{
  border-top-right-radius:11px;
}

/* Celdas */

table td{
  padding:14px 16px;
  border-bottom:1px solid #e2e8f0;
  vertical-align:top;
  line-height:1.6;
  overflow-wrap:anywhere;
}

table tbody tr{
  transition:background 0.15s ease;
}

table tbody tr:nth-child(even){
  background:#f8fafc;
}

table tbody tr:hover{
  background:#eef2ff;
}

table tbody tr:last-child td{
  border-bottom:none;
}

table tbody tr:last-child td:first-child{
  border-bottom-left-radius:11px;
}

table tbody tr:last-child td:last-child{
  border-bottom-right-radius:11px;
}

/* Identificador */

table td:nth-child(1){
  width:65px;
  color:#94a3b8;
  font-family:monospace;
}

/* Emisor */

table td:nth-child(2){
  width:120px;
  font-weight:bold;
  color:#4338ca;
}

/* Fecha */

table td:nth-child(3){
  width:180px;
  color:#64748b;
  font-size:12px;
  white-space:nowrap;
}

/* Mensaje */

table td:nth-child(4){
  white-space:pre-wrap;
  overflow-wrap:anywhere;
  color:#334155;
}

/* Conversación */

table td:nth-child(5){
  width:120px;
  text-align:center;
  color:#6366f1;
  font-weight:bold;
}

/* Barras de desplazamiento */

::-webkit-scrollbar{
  width:8px;
  height:8px;
}

::-webkit-scrollbar-track{
  background:transparent;
}

::-webkit-scrollbar-thumb{
  background:#cbd5e1;
  border-radius:10px;
}

::-webkit-scrollbar-thumb:hover{
  background:#94a3b8;
}

/* Adaptación a pantallas pequeñas */

@media(max-width:800px){

  nav{
    width:180px;
    padding:12px;
  }

  nav::before{
    font-size:16px;
  }

  main{
    padding:15px;
  }

  table{
    min-width:650px;
  }

}

@media(max-width:600px){

  body{
    flex-direction:column;
  }

  nav{
    width:100%;
    flex-direction:row;
  }

  nav::before{
    display:none;
  }

  nav a{
    flex:1;
    text-align:center;
  }

  main::before{
    font-size:20px;
  }

}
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