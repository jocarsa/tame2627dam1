<!doctype html>
<html lang="es">
  <head>
    <title>Jose Vicente Carratalá Sanchis - Desarrollador, profesor y diseñador en Valencia, España</title>
    <meta charset="utf-8">
    <style>
      *{padding:0px;margin:0px;font-size:14px;box-sizing:border-box;}
      body,html{padding:0px;margin:0px;background:#f0f1f3;font-family:ubuntu,sans-serif;color:#252830;}

      header{max-width:1200px;margin:auto;padding:40px 0px;}
      header h1{font-size:20px;font-weight:500;letter-spacing:-0.5px;}

      main{width:1200px;margin:auto;display:grid;gap:20px;grid-template-columns:repeat(4,1fr);}

      article{padding:25px;border-radius:20px;aspect-ratio:1/1;min-width:0px;overflow:hidden;background-color:white;background-position:center !important;background-size:cover !important;box-shadow:0px 4px 15px rgba(0,0,0,0.05);display:flex;flex-direction:column;justify-content:flex-end;transition:all 0.3s;}

      article:hover{transform:translateY(-5px);box-shadow:0px 10px 30px rgba(0,0,0,0.12);cursor:pointer;}

      article:first-child{grid-column:span 3;aspect-ratio:auto;background:#20242c;color:white;padding:40px;justify-content:center;cursor:default;}
      article:first-child:hover{transform:none;}

      article h1{font-size:36px;letter-spacing:-1.5px;line-height:1.1;margin-bottom:10px;}
      article h2{font-size:18px;font-weight:400;color:#aab8d0;margin-bottom:20px;}
      article p{font-size:14px;line-height:1.7;color:#e0e4eb;max-width:750px;}

      article h3{font-size:20px;font-weight:700;line-height:1.25;letter-spacing:-0.5px;margin-bottom:12px;display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden;}
      article time{font-size:11px;color:#555;padding:6px 12px;background:rgba(255,255,255,0.8);border-radius:20px;align-self:flex-start;}

      footer{max-width:1200px;margin:40px auto;padding:30px 0px;border-top:1px solid #d5d8de;color:#888;}

      @media(max-width:1240px){
        main{width:calc(100% - 40px);}
        header,footer{width:calc(100% - 40px);}
      }

      @media(max-width:900px){
        main{grid-template-columns:repeat(3,1fr);}
        article:first-child{grid-column:span 3;}
      }

      @media(max-width:650px){
        main{grid-template-columns:repeat(2,1fr);gap:12px;}
        article{padding:15px;border-radius:15px;}
        article:first-child{grid-column:span 2;padding:25px;}
        article h1{font-size:28px;}
        article h3{font-size:16px;}
      }

      @media(max-width:400px){
        main{grid-template-columns:1fr;}
        article:first-child{grid-column:span 1;}
      }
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