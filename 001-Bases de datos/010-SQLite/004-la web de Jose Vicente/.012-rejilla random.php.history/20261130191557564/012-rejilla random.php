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

      article{padding:25px;border-radius:20px;min-width:0px;min-height:0px;overflow:hidden;background-color:white;background-position:center;background-size:cover;box-shadow:0px 4px 15px rgba(0,0,0,0.05);display:flex;flex-direction:column;justify-content:flex-end;transition:transform 0.3s,box-shadow 0.3s;}

      article:hover{transform:translateY(-5px);box-shadow:0px 10px 30px rgba(0,0,0,0.12);cursor:pointer;}

      article:first-child{background:#20242c;color:white;padding:40px;justify-content:center;cursor:default;}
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
        article:first-child{min-height:0px;}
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
        $peticion = "SELECT * FROM posts LIMIT 20";       // Lo que le pido a la base de datos
        $resultado = $db->query($peticion);               // Petición a la base de datos

        while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
          $imagen = str_replace(
            "/var/www/html/blog/thumbnails/",
            "",
            $fila['image']
          );

          echo '
            <article style="background-image:url(blancotransparente.png),url(https://josevicentecarratala.com/thumbnails/'.htmlspecialchars($imagen,ENT_QUOTES).');">
              <h3>'.htmlspecialchars($fila['title']).'</h3>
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
    <script>
      function distribuir(){
        let main = document.querySelector("main");
        let articulos = [...main.querySelectorAll("article")];
        let columnas = getComputedStyle(main).gridTemplateColumns.split(" ").length;
        let cantidad = articulos.length - 1;

        // Tamaño de la presentación
        let ancho = columnas == 4 ? 3 : columnas;
        let alto = columnas == 4 ? 1 : 2;

        // Compruebo que la presentación tenga suficiente altura
        let presentacion = articulos[0];
        let alturaCelda = parseFloat(getComputedStyle(main).gridAutoRows);
        let espacio = parseFloat(getComputedStyle(main).gap);

        presentacion.style.gridColumn = "1 / span "+ancho;
        presentacion.style.gridRow = "1 / span "+alto;

        while(presentacion.scrollHeight > alturaCelda*alto+espacio*(alto-1)){
          alto++;
          presentacion.style.gridRow = "1 / span "+alto;
        }

        // Calculo el número total de filas
        let filas = Math.max(
          alto,
          Math.ceil((cantidad*1.8+ancho*alto)/columnas)
        );

        while(filas*columnas-ancho*alto < cantidad){
          filas++;
        }

        // Creo una cuadrícula vacía
        let cuadricula = [];

        for(let y = 0;y < filas;y++){
          cuadricula[y] = [];
          for(let x = 0;x < columnas;x++){
            cuadricula[y][x] = false;
          }
        }

        // Compruebo si un rectángulo cabe
        function cabe(x,y,w,h){
          if(x+w > columnas || y+h > filas){return false;}

          for(let yy = y;yy < y+h;yy++){
            for(let xx = x;xx < x+w;xx++){
              if(cuadricula[yy][xx]){return false;}
            }
          }

          return true;
        }

        // Marco las celdas ocupadas
        function ocupar(x,y,w,h){
          for(let yy = y;yy < y+h;yy++){
            for(let xx = x;xx < x+w;xx++){
              cuadricula[yy][xx] = true;
            }
          }
        }

        // Reservo el espacio de la presentación
        ocupar(0,0,ancho,alto);

        // Empiezo con tarjetas de una sola celda
        let piezas = [];

        for(let y = 0;y < filas;y++){
          for(let x = 0;x < columnas;x++){
            if(!cuadricula[y][x]){
              piezas.push({x:x,y:y,w:1,h:1});
            }
          }
        }

        // Fusiono tarjetas contiguas aleatoriamente
        function fusionar(limite){
          while(piezas.length > cantidad){
            let opciones = [];

            for(let i = 0;i < piezas.length;i++){
              for(let j = i+1;j < piezas.length;j++){
                let a = piezas[i];
                let b = piezas[j];

                // Fusion horizontal
                if(a.y == b.y && a.h == b.h &&
                  (a.x+a.w == b.x || b.x+b.w == a.x) &&
                  a.w+b.w <= limite){

                  opciones.push({
                    i:i,j:j,
                    x:Math.min(a.x,b.x),
                    y:a.y,
                    w:a.w+b.w,
                    h:a.h
                  });
                }

                // Fusion vertical
                if(a.x == b.x && a.w == b.w &&
                  (a.y+a.h == b.y || b.y+b.h == a.y) &&
                  a.h+b.h <= limite){

                  opciones.push({
                    i:i,j:j,
                    x:a.x,
                    y:Math.min(a.y,b.y),
                    w:a.w,
                    h:a.h+b.h
                  });
                }
              }
            }

            if(opciones.length == 0){break;}

            let opcion = opciones[Math.floor(Math.random()*opciones.length)];

            piezas.splice(opcion.j,1);
            piezas.splice(opcion.i,1);

            piezas.push({
              x:opcion.x,
              y:opcion.y,
              w:opcion.w,
              h:opcion.h
            });
          }
        }

        // Intento mantener tarjetas de un máximo de 2x2
        fusionar(2);

        // Si es necesario, permito tarjetas más grandes
        fusionar(Math.max(columnas,filas));

        // Si no hay suficientes fusiones, reconstruyo la cuadrícula
        if(piezas.length != cantidad && cantidad > 0){
          piezas = [];

          // Divido el espacio libre en rectángulos
          if(ancho < columnas){
            piezas.push({x:ancho,y:0,w:columnas-ancho,h:alto});
          }

          if(filas > alto){
            piezas.push({x:0,y:alto,w:columnas,h:filas-alto});
          }

          // Divido rectángulos hasta obtener el número de artículos
          while(piezas.length < cantidad){
            let opciones = [];

            piezas.forEach(function(pieza,i){
              if(pieza.w > 1 || pieza.h > 1){
                opciones.push(i);
              }
            });

            if(opciones.length == 0){break;}

            let indice = opciones[Math.floor(Math.random()*opciones.length)];
            let pieza = piezas.splice(indice,1)[0];

            if(pieza.w > 1 && (pieza.h == 1 || Math.random() < 0.5)){
              let corte = 1+Math.floor(Math.random()*(pieza.w-1));

              piezas.push({x:pieza.x,y:pieza.y,w:corte,h:pieza.h});
              piezas.push({x:pieza.x+corte,y:pieza.y,w:pieza.w-corte,h:pieza.h});
            }else{
              let corte = 1+Math.floor(Math.random()*(pieza.h-1));

              piezas.push({x:pieza.x,y:pieza.y,w:pieza.w,h:corte});
              piezas.push({x:pieza.x,y:pieza.y+corte,w:pieza.w,h:pieza.h-corte});
            }
          }
        }

        // Ordeno las piezas de arriba a abajo y de izquierda a derecha
        piezas.sort(function(a,b){
          return a.y-b.y || a.x-b.x;
        });

        // Aplico las posiciones a los artículos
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
    </script>
  </body>
</html>