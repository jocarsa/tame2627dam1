<!doctype html>
<html lang="es">
  <head>
    <title>Jose Vicente Carratalá Sanchis - Desarrollador, profesor y diseñador en Valencia, España</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
      *{padding:0px;margin:0px;font-size:14px;box-sizing:border-box;}
      body,html{padding:0px;margin:0px;background:#f0f1f3;font-family:ubuntu,sans-serif;color:#252830;}

      header{max-width:1200px;margin:auto;padding:40px 0px;}
      header h1{font-size:20px;font-weight:500;letter-spacing:-0.5px;}

      main{width:1200px;margin:auto;display:grid;gap:20px;grid-template-columns:repeat(4,1fr);grid-auto-rows:285px;grid-auto-flow:dense;}

      article{padding:25px;border-radius:20px;min-width:0px;min-height:0px;overflow:hidden;background-color:white;box-shadow:0px 4px 15px rgba(0,0,0,0.05);display:flex;flex-direction:column;justify-content:flex-end;transition:transform 0.3s,box-shadow 0.3s;}

      article:not(:first-child){background-image:linear-gradient(to top,white 0%,rgba(255,255,255,0.9) 20%,rgba(255,255,255,0.9) 70%),var(--imagen);background-size:cover;background-position:center;}

      article:hover{transform:translateY(-5px);box-shadow:0px 10px 30px rgba(0,0,0,0.12);cursor:pointer;}

      article:first-child{grid-column:span 3;background:#20242c;color:white;padding:40px;justify-content:center;cursor:default;overflow:auto;}
      article:first-child:hover{transform:none;}

      article h1{font-size:36px;letter-spacing:-1.5px;line-height:1.1;margin-bottom:10px;}
      article h2{font-size:18px;font-weight:400;color:#aab8d0;margin-bottom:20px;}
      article p{font-size:14px;line-height:1.7;color:#e0e4eb;max-width:750px;}

      article h3{font-size:22px;font-weight:700;line-height:1.25;letter-spacing:-0.5px;margin-bottom:12px;display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden;}
      article time{font-size:11px;color:#555;padding:6px 12px;background:rgba(255,255,255,0.8);border-radius:20px;align-self:flex-start;}

      footer{max-width:1200px;margin:40px auto;padding:30px 0px;border-top:1px solid #d5d8de;color:#888;}

      @media(max-width:1240px){
        main{width:calc(100% - 40px);grid-auto-rows:calc((100vw - 100px)/4);}
        header,footer{width:calc(100% - 40px);}
      }

      @media(max-width:900px){
        main{grid-template-columns:repeat(3,1fr);grid-auto-rows:calc((100vw - 80px)/3);}
        article:first-child{padding:30px;}
        article h1{font-size:30px;}
      }

      @media(max-width:650px){
        main{grid-template-columns:repeat(2,1fr);grid-auto-rows:calc((100vw - 52px)/2);gap:12px;}
        article{padding:15px;border-radius:15px;}
        article:first-child{padding:25px;}
        article h1{font-size:28px;}
        article h3{font-size:16px;}
      }

      @media(max-width:400px){
        main{grid-template-columns:1fr;grid-auto-rows:calc(100vw - 40px);}
        article:first-child{justify-content:flex-start;}
      }
    </style>
  </head>
  <body>
    <header>
      <h1>José Vicente Carratalá Sanchis</h1>
    </header>
    <main>
      <article>
        <h1>José Vicente Carratalá Sanchis</h1>
        <h2>Desarrollador, profesor y diseñador en Valencia</h2>
        <p>Soy José Vicente Carratalá Sanchis, y dedico mi día a día a construir puentes entre la programación, el diseño y la docencia. Trabajo en el desarrollo de soluciones de software de gestión empresarial, en la creación de contenidos didácticos para Formación Profesional y en proyectos visuales que van desde la web hasta la visualización 3D.<br>
        <br>
        En este blog comparto lo que aprendo mientras programo, imparto clase y diseño herramientas para que otras personas puedan aprender y trabajar mejor: fragmentos de código, reflexiones sobre desarrollo, pequeñas píldoras de productividad y experiencias reales en el aula y en empresa.</p>
      </article>
      <?php
        $db = new SQLite3('posts.db');                    // Abro la base de datos
        $peticion = "SELECT * FROM posts LIMIT 100";       // Lo que le pido a la base de datos
        $resultado = $db->query($peticion);               // Petición a la base de datos

        while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
          $imagen = str_replace(
            "/var/www/html/blog/thumbnails/",
            "",
            $fila['image']
          );

          $imagen = implode("/",array_map("rawurlencode",explode("/",$imagen)));

          echo '
            <article 
            	style="--imagen:url(https://josevicentecarratala.com/thumbnails/'.$imagen.');"
              titulo="'.$fila['title'].'"
              fecha = "'.$fila['date'].'"
              contenido = "'.htmlspecialchars($fila['content']).'"
              imagen = "'.$imagen.'"
              >
              <h3>'.htmlspecialchars(nl2br($fila['title'])).'</h3>
              <time>'.htmlspecialchars($fila['date']).'</time>
            </article>
          ';
        }

        $db->close();                                    // Cierro la base de datos
      ?>
    </main>
    <footer>
      José Vicente Carratalá Sanchis · <?= date("Y") ?>
    </footer>
    <style>
    	aside{background:rgba(0,0,0,0.5);position:fixed;width:100%;height:100%;top:0px;left:0px;display:none;}
      aside section{width:1200px;height:80%;background:white;padding:40px;border-radius:20px;margin:auto;margin-top:50px;}
    </style>
    <aside>
    	<section>
      	<img src="">
      	<h3>1</h3>
        <time>2</time>
        <p>3</p>
      </section>
    </aside>
    <script>
      function distribuir(){
        let main = document.querySelector("main");
        let articulos = [...main.querySelectorAll("article")];
        let columnas = getComputedStyle(main).gridTemplateColumns.split(" ").length;
        let cantidad = articulos.length-1;
        let presentacion = articulos[0];

        // Calculo el tamaño de la presentación
        let ancho = columnas == 4 && cantidad > 0 ? 3 : columnas;
        let alto = columnas == 4 ? 1 : 2;
        let alturaCelda = parseFloat(getComputedStyle(main).gridAutoRows);
        let espacio = parseFloat(getComputedStyle(main).rowGap);

        presentacion.style.gridColumn = "1 / span "+ancho;
        presentacion.style.gridRow = "1 / span "+alto;

        // Aumento la altura si el texto no cabe
        while(presentacion.scrollHeight > presentacion.clientHeight+1){
          alto++;
          presentacion.style.gridRow = "1 / span "+alto;
        }

        if(cantidad == 0){return;}

        // Calculo el número total de filas
        let filas = Math.max(
          alto,
          Math.ceil((cantidad*1.8+ancho*alto)/columnas)
        );

        while(filas*columnas-ancho*alto < cantidad){
          filas++;
        }

        // Creo las piezas iniciales
        let piezas = [];

        if(ancho < columnas){
          piezas.push({
            x:ancho,
            y:0,
            w:columnas-ancho,
            h:alto
          });
        }

        if(filas > alto){
          piezas.push({
            x:0,
            y:alto,
            w:columnas,
            h:filas-alto
          });
        }

        // Caso especial: solamente existe un artículo
        if(cantidad == 1){
          presentacion.style.gridColumn = "1 / span "+columnas;
          piezas = [{
            x:0,
            y:alto,
            w:columnas,
            h:Math.max(1,filas-alto)
          }];
        }

        // Divido las piezas hasta obtener tantos espacios como artículos
        while(piezas.length < cantidad){
          let opciones = [];

          for(let i = 0;i < piezas.length;i++){
            if(piezas[i].w > 1 || piezas[i].h > 1){
              opciones.push(i);
            }
          }

          if(opciones.length == 0){break;}

          // Priorizo las piezas más grandes
          opciones.sort(function(a,b){
            return piezas[b].w*piezas[b].h-piezas[a].w*piezas[a].h;
          });

          let indice = opciones[Math.floor(Math.random()*Math.min(3,opciones.length))];
          let pieza = piezas.splice(indice,1)[0];

          // Decido si divido horizontal o verticalmente
          let horizontal;

          if(pieza.w == 1){
            horizontal = false;
          }else if(pieza.h == 1){
            horizontal = true;
          }else if(pieza.w > pieza.h*2){
            horizontal = true;
          }else if(pieza.h > pieza.w*2){
            horizontal = false;
          }else{
            horizontal = Math.random() < 0.5;
          }

          if(horizontal){
            let corte = 1+Math.floor(Math.random()*(pieza.w-1));

            piezas.push({
              x:pieza.x,
              y:pieza.y,
              w:corte,
              h:pieza.h
            });

            piezas.push({
              x:pieza.x+corte,
              y:pieza.y,
              w:pieza.w-corte,
              h:pieza.h
            });
          }else{
            let corte = 1+Math.floor(Math.random()*(pieza.h-1));

            piezas.push({
              x:pieza.x,
              y:pieza.y,
              w:pieza.w,
              h:corte
            });

            piezas.push({
              x:pieza.x,
              y:pieza.y+corte,
              w:pieza.w,
              h:pieza.h-corte
            });
          }
        }

        // Ordeno las piezas de arriba a abajo y de izquierda a derecha
        piezas.sort(function(a,b){
          return a.y-b.y || a.x-b.x;
        });

        // Aplico las posiciones y dimensiones a cada artículo
        piezas.forEach(function(pieza,i){
          let articulo = articulos[i+1];

          if(articulo){
            articulo.style.gridColumn = (pieza.x+1)+" / span "+pieza.w;
            articulo.style.gridRow = (pieza.y+1)+" / span "+pieza.h;
          }
        });
      }

      // Distribuyo los artículos al cargar la página
      distribuir();

      // Redistribuyo cuando cambia el tamaño de la ventana
      let temporizador;

      window.addEventListener("resize",function(){
        clearTimeout(temporizador);
        temporizador = setTimeout(distribuir,200);
      });
      
      // Gestionamos el modal
      let modal = document.querySelector("aside")
      let contenido_modal = document.querySelector("aside section")
      
      let articulos = document.querySelectorAll("article")
      articulos.forEach(function(articulo){
      	articulo.onclick = function(){
        	modal.style.display = "block"
          // Busco el titulo y le pongo el titulo del articulo
          modal.querySelector("h3").textContent = articulo.getAttribute("titulo")
          // Busco la fecha y le pongo la fecha del artículo
          modal.querySelector("time").textContent = articulo.getAttribute("fecha")
          // Busco el contenido y le pongo el cotenido al modal
          modal.querySelector("p").textContent = articulo.getAttribute("contenido")
          // Busco la imagen y le pongo el contenido
          modal.querySelector("img").setAttribute(
          	"src",
            "https://josevicentecarratala.com/blog/thumbnails/"+articulo.getAttribute("imagen")
          )
          
        }
      })
      
      modal.onclick = function(){
      	modal.style.display = "none";
      }
      contenido_modal.onclick = function(e){
      	e.stopPropagation()
      }
      
    </script>
  </body>
</html>



