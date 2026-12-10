<!doctype html>
<html lang="es">
  <head>
    <title>Jose Vicente Carratalá Sanchis - Desarrollador, profesor y diseñador en Valencia, España</title>
    <meta charset="utf-8">
    <style>
    	*{padding:0px;margin:0px;font-size:14px;}
    	body,html{padding:0px;margin:0px;background:lightgray;font-family:ubuntu,sans-serif;}
      main{width:1200px;margin:auto;display:grid;gap:20px;grid-template-columns:repeat(4,1fr);}
      article{padding:20px;border-radius:20px;aspect-ratio: 1 / 1;}
      article:first-child {grid-column: span 3;aspect-ratio: auto;}
    </style>
  </head>
  <body>
    <header>
      <h1>José Vicente Carratalá Sanchis</h1>
    </header>
    <main>
    	<article style="grid-column: span 3;">
      	<h1>José Vicente Carratalá Sanchis</h1>
          <h2>Desarrollador, profesor y diseñador en Valencia</h2>
          <p>Soy José Vicente Carratalá Sanchis, y dedico mi día a día a construir puentes entre la programación, el diseño y la docencia. Trabajo en el desarrollo de soluciones de software de gestión empresarial, en la creación de contenidos didácticos para Formación Profesional y en proyectos visuales que van desde la web hasta la visualización 3D.<br>
            <br>
    En este blog comparto lo que aprendo mientras programo, imparto clase y diseño herramientas para que otras personas puedan aprender y trabajar mejor: fragmentos de código, reflexiones sobre desarrollo, pequeñas píldoras de productividad y experiencias reales en el aula y en empresa.</p>
        </article>
    	<?php
      	$db = new SQLite3('posts.db');						// Abro la base de datos
        $peticion = "SELECT * FROM posts LIMIT 20";		// Lo que le pido a la base de datos
        $resultado = $db->query($peticion);				// Petición a la base de datos
        while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
            echo '
            	<article style="background:url(blancotransparente.png),url(https://josevicentecarratala.com/thumbnails/'.str_replace(
                  "/var/www/html/blog/thumbnails/",
                  "",
                  $fila['image']
                  ).');background-size:cover;">
              	<h3>'.$fila['title'].'</h3>
                <time>'.$fila['date'].'</time>
              </article>
            ';
        }																				// Creo una tabla con los resultados
        $db->close();														// Ahora cierro la base de datos
      ?>
    </main>
    <footer>
    </footer>
  </body>
</html>