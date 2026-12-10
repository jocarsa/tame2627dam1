<!doctype html>
<html lang="es">
	<head>
  	<style>
    	html,body{width:100%;height:100%;padding:0px;margin:0px;}
      body{display:flex;}
      nav{flex:1;background:indigo;color:white;display:flex;flex-direction:column;gap:10px;padding:10px;}
      main{flex:6;background:aliceblue;}
      nav a{background:aliceblue;color:indigo;padding:10px;text-decoration:none;}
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
        </tbody>
      </table>
    </main>
  </body>
</html>