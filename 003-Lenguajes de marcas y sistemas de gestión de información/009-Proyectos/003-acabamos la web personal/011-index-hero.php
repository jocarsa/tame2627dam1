<?php
$maxCategorias = 5; // Número máximo de categorías visibles en la cabecera.

$db = new SQLite3('posts.db');
function categorias($texto) {
    $resultado = [];
    foreach (explode(',', (string)$texto) as $categoria) {
        $categoria = trim($categoria);
        if ($categoria === '') continue;
        $clave = mb_strtolower($categoria, 'UTF-8');
        $resultado[$clave] = $categoria;
    }
    return $resultado;
}
function escapar($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}
$hoy = date('Y-m-d');
$consulta = $db->prepare('SELECT category FROM posts WHERE date < :hoy');
$consulta->bindValue(':hoy', $hoy, SQLITE3_TEXT);
$resultado = $consulta->execute();
$contadores = [];
$total = 0;
while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
    $total++;
    foreach (categorias($fila['category']) as $clave => $nombre) {
        $contadores[$clave] = ($contadores[$clave] ?? 0) + 1;
    }
}
arsort($contadores);
$seleccion = isset($_GET['categoria']) && is_string($_GET['categoria']) ? $_GET['categoria'] : '';
if (!isset($contadores[$seleccion])) $seleccion = '';

// SEO: configurar la URL pública definitiva del blog.
$urlBase = 'https://josevicentecarratala.com/';
// Fotografías del antiguo hero: detectar automáticamente las disponibles.
$carpetaHero = __DIR__ . '/img';
$imagenesHero = glob($carpetaHero . '/jose_vicente_carratala_sanchis_*.jpg') ?: [];
$imagenHero = $urlBase . 'img/' . rawurlencode($imagenesHero ? basename($imagenesHero[array_rand($imagenesHero)]) : 'jose_vicente_carratala_sanchis_28.jpg');
$autor = 'José Vicente Carratalá Sanchis';
$tituloSEO = $autor . ' - Desarrollador, profesor y diseñador en Valencia, España';
$descripcionSEO = 'Blog de José Vicente Carratalá Sanchis sobre programación, desarrollo web, Formación Profesional, bases de datos, Python, diseño 3D y desarrollo de software.';
$canonical = $urlBase;
$imagenSEO = 'https://josevicentecarratala.com/img/jose_vicente_carratala_sanchis_28.jpg';
if ($seleccion !== '') {
    $tituloSEO = ucfirst($seleccion) . ' - ' . $autor;
    $descripcionSEO = 'Artículos sobre ' . $seleccion . ' en el blog de ' . $autor . '.';
    $canonical .= '?categoria=' . rawurlencode($seleccion);
}
$datosSEO = [
    '@context' => 'https://schema.org',
    '@graph' => [
        ['@type'=>'Person', '@id'=>$urlBase.'#autor', 'name'=>$autor,
         'jobTitle'=>'Programador, profesor y diseñador', 'url'=>$urlBase,
         'sameAs'=>['https://github.com/jocarsa','https://www.linkedin.com/in/jvcarratala/','https://www.youtube.com/@VicenteCarratala','https://facebook.com/carratala','https://www.instagram.com/jvcarratala/']],
        ['@type'=>'WebSite','@id'=>$urlBase.'#website','url'=>$urlBase,'name'=>$autor,'inLanguage'=>'es-ES','publisher'=>['@id'=>$urlBase.'#autor']],
        ['@type'=>'Blog','@id'=>$urlBase.'#blog','url'=>$urlBase,'name'=>'Blog de '.$autor,'description'=>'Artículos sobre programación, desarrollo web, FP, bases de datos, Python y desarrollo de software.','inLanguage'=>'es-ES','author'=>['@id'=>$urlBase.'#autor'],'isPartOf'=>['@id'=>$urlBase.'#website']]
    ]
];
if ($seleccion !== '') {
    $datosSEO['@graph'][] = ['@type'=>'CollectionPage','url'=>$canonical,'name'=>$tituloSEO,'description'=>$descripcionSEO,'isPartOf'=>['@id'=>$urlBase.'#blog']];
}
?>
<!doctype html>
<html lang="es">
  <head>
    <title><?= escapar($tituloSEO) ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="<?= escapar($descripcionSEO) ?>">
    <meta name="author" content="<?= escapar($autor) ?>">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="<?= escapar($canonical) ?>">
    <meta name="theme-color" content="#20242c">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <!-- Open Graph -->
    <meta property="og:title" content="<?= escapar($tituloSEO) ?>">
    <meta property="og:description" content="<?= escapar($descripcionSEO) ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= escapar($canonical) ?>">
    <meta property="og:image" content="<?= escapar($imagenSEO) ?>">
    <meta property="og:site_name" content="<?= escapar($autor) ?>">
    <meta property="og:locale" content="es_ES">
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= escapar($tituloSEO) ?>">
    <meta name="twitter:description" content="<?= escapar($descripcionSEO) ?>">
    <meta name="twitter:image" content="<?= escapar($imagenSEO) ?>">
    <!-- Datos estructurados -->
    <script type="application/ld+json"><?= json_encode($datosSEO, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <style>
      *{padding:0px;margin:0px;font-size:14px;box-sizing:border-box;}
      body,html{padding:0px;margin:0px;background:#f0f1f3;font-family:ubuntu,sans-serif;color:#252830;}

      header{max-width:1200px;margin:auto;padding:40px 0px;display:flex;align-items:center;gap:20px;}
      header h1{font-size:20px;font-weight:500;letter-spacing:-0.5px;}

      .categorias{display:flex;flex-wrap:wrap;gap:8px;}
      .chip{display:inline-flex;align-items:center;gap:8px;padding:7px 12px;border:1px solid #d5d8de;border-radius:30px;background:white;color:#454b56;text-decoration:none;transition:background .2s,color .2s;}
      .chip span{font-size:11px;background:#edf0f4;padding:3px 7px;border-radius:20px;}
      .chip:hover,.chip.activo{background:#20242c;color:white;border-color:#20242c;}
      .chip:hover span,.chip.activo span{background:#ffffff25;color:white;}
      .chip:focus-visible{outline:2px solid cornflowerblue;outline-offset:3px;}
      main{width:1200px;margin:auto;display:grid;gap:20px;grid-template-columns:repeat(4,1fr);grid-auto-rows:285px;grid-auto-flow:dense;}

      article{padding:25px;border-radius:20px;min-width:0px;min-height:0px;overflow:hidden;background-color:white;box-shadow:0px 4px 15px rgba(0,0,0,0.05);display:flex;flex-direction:column;justify-content:flex-end;transition:transform 0.3s,box-shadow 0.3s;}

      article:not(:first-child){background-image:linear-gradient(to top,white 0%,rgba(255,255,255,0.9) 20%,rgba(255,255,255,0.9) 70%),var(--imagen);background-size:cover;background-position:center;}

      article:hover{transform:translateY(-5px);box-shadow:0px 10px 30px rgba(0,0,0,0.12);cursor:pointer;}

      article:first-child{grid-column:1 / -1;background-color:#20242c;background-image:linear-gradient(135deg,rgba(15,23,42,.88),rgba(15,23,42,.65)),var(--hero-imagen);background-size:cover;background-position:center;color:white;padding:40px;justify-content:center;cursor:default;overflow:auto;}
      article:first-child:hover{transform:none;}
      .social{display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin-top:20px;}
      .social a{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:8px;transition:transform .2s,background .2s;}
      .social img{width:26px;height:26px;object-fit:contain;filter:invert(1);}
      .social a:hover{transform:translateY(-3px);background:#ffffff20;}
      .social a:focus-visible{outline:2px solid cornflowerblue;outline-offset:3px;}
      @media(max-width:650px){.social{gap:8px;}.social a{width:30px;height:30px;}.social img{width:23px;height:23px;}}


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
  <script src="https://cdn.jsdelivr.net/npm/marked@15/marked.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dompurify@3/dist/purify.min.js"></script>
  </head>
  <body>
    <header>
      <h1>José Vicente Carratalá Sanchis</h1>
      <nav class="categorias" aria-label="Categorías del blog">
        <a class="chip <?= $seleccion === '' ? 'activo' : '' ?>" href="?" <?= $seleccion === '' ? 'aria-current="page"' : '' ?>>Todos <span><?= $total ?></span></a>
        <?php foreach (array_slice($contadores, 0, $maxCategorias, true) as $categoria => $cantidad): ?>
          <a class="chip <?= $seleccion === $categoria ? 'activo' : '' ?>" href="?categoria=<?= rawurlencode($categoria) ?>" <?= $seleccion === $categoria ? 'aria-current="page"' : '' ?>>
            <?= escapar($categoria) ?> <span><?= $cantidad ?></span>
          </a>
        <?php endforeach; ?>
      </nav>
    </header>
    <main>
      <article style="--hero-imagen:url('<?= escapar($imagenHero) ?>');">
        <h1>José Vicente Carratalá Sanchis</h1>
        <h2>Desarrollador, profesor y diseñador en Valencia</h2>
        <p>Soy José Vicente Carratalá Sanchis, y dedico mi día a día a construir puentes entre la programación, el diseño y la docencia. Trabajo en el desarrollo de soluciones de software de gestión empresarial, en la creación de contenidos didácticos para Formación Profesional y en proyectos visuales que van desde la web hasta la visualización 3D.<br>
        <br>
        En este blog comparto lo que aprendo mientras programo, imparto clase y diseño herramientas para que otras personas puedan aprender y trabajar mejor: fragmentos de código, reflexiones sobre desarrollo, pequeñas píldoras de productividad y experiencias reales en el aula y en empresa.</p>
        <nav class="social" aria-label="Redes sociales, contacto y proyectos">
            <a href="https://facebook.com/carratala" aria-label="Facebook de José Vicente Carratalá Sanchis"><img src="https://josevicentecarratala.com/logos/facebook.png" alt="Facebook" loading="lazy" decoding="async"></a>
            <a href="https://www.instagram.com/jvcarratala/" aria-label="Instagram de José Vicente Carratalá Sanchis"><img src="https://josevicentecarratala.com/logos/instagram.png" alt="Instagram" loading="lazy" decoding="async"></a>
            <a href="mailto:info@josevicentecarratala.com" aria-label="Enviar correo a José Vicente Carratalá Sanchis"><img src="https://josevicentecarratala.com/logos/email.png" alt="Email" loading="lazy" decoding="async"></a>
            <a href="https://github.com/jocarsa" aria-label="GitHub de José Vicente Carratalá Sanchis"><img src="https://josevicentecarratala.com/logos/github.png" alt="GitHub" loading="lazy" decoding="async"></a>
            <a href="https://josevicentecarratala.com" aria-label="Web principal de José Vicente Carratalá Sanchis"><img src="https://josevicentecarratala.com/logos/home.png" alt="Web" loading="lazy" decoding="async"></a>
            <a href="https://www.linkedin.com/in/jvcarratala/" aria-label="LinkedIn de José Vicente Carratalá Sanchis"><img src="https://josevicentecarratala.com/logos/linkedin.png" alt="LinkedIn" loading="lazy" decoding="async"></a>
            <a href="https://wa.me/34620891718" aria-label="WhatsApp de José Vicente Carratalá Sanchis"><img src="https://josevicentecarratala.com/logos/whatsapp.png" alt="WhatsApp" loading="lazy" decoding="async"></a>
            <a href="https://www.youtube.com/@VicenteCarratala" aria-label="YouTube de José Vicente Carratalá Sanchis"><img src="https://josevicentecarratala.com/logos/youtube.png" alt="YouTube" loading="lazy" decoding="async"></a>
            <a href="https://www.amazon.es/s?k=jose+vicente+carratala+sanchis&i=stripbooks&__mk_es_ES=%C3%85M%C3%85%C5%BD%C3%95%C3%91&crid=1005B2W4SHW3M&sprefix=jose+vicente+carratala+sanch%2Cstripbooks%2C268&ref=nb_sb_noss_1" aria-label="Amazon"><img src="https://josevicentecarratala.com/logos/amazon.png" alt="Amazon" loading="lazy" decoding="async"></a>

            <a href="https://comoprogramar.es/"><img src="https://josevicentecarratala.com/logos/comoprogramar.png" alt="Comoprogramar" loading="lazy" decoding="async"></a>
            <a href="https://cursoia.es/"><img src="https://josevicentecarratala.com/logos/cursoia.png" alt="Cursoia" loading="lazy" decoding="async"></a>
            <a href="https://screensaver.es/"><img src="https://josevicentecarratala.com/logos/screensaver.png" alt="Screensaver" loading="lazy" decoding="async"></a>
        </nav>
      </article>
      <?php
        $consulta = $db->prepare('SELECT * FROM posts WHERE date < :hoy ORDER BY date DESC');
        $consulta->bindValue(':hoy', $hoy, SQLITE3_TEXT);
        $resultado = $consulta->execute();
        $mostrados = 0;
        while ($mostrados < 100 && ($fila = $resultado->fetchArray(SQLITE3_ASSOC))) {
          if ($seleccion !== '' && !isset(categorias($fila['category'])[$seleccion])) continue;
          $mostrados++;
          $imagen = str_replace(
            "/var/www/html/blog/thumbnails/",
            "",
            $fila['image']
          );

          $imagen = implode("/",array_map("rawurlencode",explode("/",$imagen)));

          echo '
            <article 
            	style="--imagen:url(https://josevicentecarratala.com/thumbnails/'.$imagen.');"
              titulo="'.htmlspecialchars($fila['title'], ENT_QUOTES, "UTF-8").'"
              fecha = "'.htmlspecialchars($fila['date'], ENT_QUOTES, "UTF-8").'"
              contenido = "'.htmlspecialchars($fila['content']).'"
              imagen = "'.$imagen.'"
              >
              <h3>'.nl2br(htmlspecialchars($fila['title'])).'</h3>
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
      aside{position:fixed;inset:0;background:#0008;display:none;align-items:center;justify-content:center;z-index:100; padding:20px;}
      aside.abierto{display:flex;}
      aside section{position:relative;width:min(100%,1000px);max-height:90vh;overflow:auto;background:white;padding:40px;border-radius:20px;}
      #imagen-modal{width:min(100%,320px);aspect-ratio:1;background-size:cover;background-position:center;border-radius:16px;float:left;margin:0 30px 20px 0;}
      aside h3{font-size:30px;margin:0 30px 12px 0;line-height:1.2;}
      aside time{display:block;color:#777;margin-bottom:24px;}
      #contenido{line-height:1.8;overflow-wrap:anywhere;}
      #contenido *{font-size:inherit;}
      #contenido p,#contenido ul,#contenido ol,#contenido pre,#contenido blockquote,#contenido table{margin:0 0 16px;}
      #contenido ul,#contenido ol{padding-left:24px;}
      #contenido h1,#contenido h2,#contenido h3,#contenido h4{font-size:1.4em;margin:24px 0 12px;}
      #contenido pre{background:#20242c;color:white;padding:16px;border-radius:10px;overflow:auto;white-space:pre;}
      #contenido code{font-family:monospace;}
      #contenido img{max-width:100%;height:auto;}
      #contenido table{border-collapse:collapse;display:block;overflow:auto;}
      #contenido td,#contenido th{border:1px solid #ddd;padding:8px;}
      #contenido blockquote{border-left:4px solid #aaa;padding-left:16px;color:#666;}
      #cerrar{position:absolute;right:16px;top:12px;border:0;background:transparent;font-size:30px;cursor:pointer;}
      @media(max-width:650px){aside section{padding:24px;}#imagen-modal{float:none;width:100%;margin:0 0 20px;}}
    </style>
    <aside>
      <section role="dialog" aria-modal="true" aria-labelledby="titulo-modal">
        <button id="cerrar" aria-label="Cerrar">×</button>
        <div id="imagen-modal"></div>
        <h3 id="titulo-modal"></h3>
        <time></time>
        <div id="contenido"></div>
      </section>
    </aside>
    <script>
      const main = document.querySelector("main");
      const [presentacion,...articulos] = main.querySelectorAll("article");
      const azar = n => Math.floor(Math.random()*n);

      function distribuir(){
        const columnas = getComputedStyle(main).gridTemplateColumns.split(" ").length;
        const ancho = columnas === 4 && articulos.length ? 3 : columnas;
        let alto = columnas === 4 ? 1 : 2;
        presentacion.style.gridColumn = `1 / span ${ancho}`;
        do {
          presentacion.style.gridRow = `1 / span ${alto++}`;
        } while(presentacion.scrollHeight > presentacion.clientHeight + 1 && alto < 100);
        alto--;

        // Cada pieza empieza ocupando una celda libre.
        if(!articulos.length) return;
        const filas = Math.max(alto,Math.ceil((articulos.length*1.6+ancho*alto)/columnas));
        const libre = Array.from({length:filas},(_,y)=>Array.from({length:columnas},(_,x)=>!(y<alto && x<ancho)));
        const piezas = [];
        libre.forEach((fila,y)=>fila.forEach((v,x)=>{if(v) piezas.push({x,y,w:1,h:1});}));

        // Fusionar rectángulos vecinos hasta tener una pieza por artículo.
        while(piezas.length > articulos.length){
          const opciones = [];
          piezas.forEach((a,i)=>piezas.forEach((b,j)=>{
            if(a.y===b.y && a.h===b.h && a.x+a.w===b.x)
              opciones.push({i,j,x:a.x,y:a.y,w:a.w+b.w,h:a.h});
            if(a.x===b.x && a.w===b.w && a.y+a.h===b.y)
              opciones.push({i,j,x:a.x,y:a.y,w:a.w,h:a.h+b.h});
          }));
          if(!opciones.length) break;
          // Favorecer piezas compactas y evitar tarjetas gigantes.
          opciones.sort((a,b)=>a.w*a.h-b.w*b.h);
          const {i,j,...pieza} = opciones[azar(Math.min(12,opciones.length))];
          piezas.splice(Math.max(i,j),1);
          piezas.splice(Math.min(i,j),1,pieza);
        }
        // Si las fusiones quedan bloqueadas, usar una partición por filas.
        if(piezas.length !== articulos.length){
          piezas.length=0;
          presentacion.style.gridColumn=`1 / span ${columnas}`;
          let restantes=articulos.length, y=alto;
          while(restantes){
            const n=Math.min(restantes,columnas);
            let x=0;
            for(let i=0;i<n;i++){
              const w=i===n-1?columnas-x:1;
              piezas.push({x,y,w,h:1});x+=w;
            }
            restantes-=n;y++;
          }
        }
        piezas.sort((a,b)=>a.y-b.y || a.x-b.x);
        articulos.forEach((articulo,i)=>{
          const {x,y,w,h}=piezas[i];
          articulo.style.gridColumn=`${x+1} / span ${w}`;
          articulo.style.gridRow=`${y+1} / span ${h}`;
        });
      }
      distribuir();
      let temporizador;
      window.addEventListener("resize",()=>{
        clearTimeout(temporizador);
        temporizador=setTimeout(distribuir,200);
      });

      const modal=document.querySelector("aside");
      function cerrar(){modal.classList.remove("abierto");document.body.style.overflow="";}
      articulos.forEach(articulo=>{
        articulo.onclick=()=>{
          modal.querySelector("h3").textContent=articulo.getAttribute("titulo");
          modal.querySelector("time").textContent=articulo.getAttribute("fecha");
          modal.querySelector("#imagen-modal").style.backgroundImage=articulo.style.getPropertyValue("--imagen");
          const texto=articulo.getAttribute("contenido") || "";
          const contenido=modal.querySelector("#contenido");
          if(window.marked && window.DOMPurify){
            contenido.innerHTML=DOMPurify.sanitize(marked.parse(texto));
          }else{contenido.textContent=texto;}
          modal.classList.add("abierto");
          document.body.style.overflow="hidden";
          modal.querySelector("section").scrollTop=0;
        };
      });
      modal.onclick=e=>{if(e.target===modal) cerrar();};
      document.querySelector("#cerrar").onclick=cerrar;
      document.addEventListener("keydown",e=>{if(e.key==="Escape") cerrar();});
    </script>
  </body>
</html>
