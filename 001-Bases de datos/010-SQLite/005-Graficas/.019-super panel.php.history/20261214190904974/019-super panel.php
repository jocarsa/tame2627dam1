<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard empresarial</title>

    <style>
      *{
        box-sizing:border-box;
      }

      body{
        margin:0;
        font-family:Arial,sans-serif;
        background:#f1f5f9;
        color:#334155;
      }

      /* Estructura principal */

      body{
        display:grid;
        grid-template-columns:220px minmax(0,1fr);
        min-height:100vh;
      }

      /* Menú lateral */

      aside{
        background:#1e293b;
        color:white;
        padding:25px;
      }

      aside h1{
        font-size:24px;
        margin-bottom:5px;
      }

      aside p{
        font-size:12px;
        color:#94a3b8;
      }

      nav{
        display:flex;
        flex-direction:column;
        gap:8px;
        margin-top:40px;
      }

      nav a{
        color:#cbd5e1;
        text-decoration:none;
        padding:12px;
        border-radius:6px;
        transition:0.3s;
      }

      nav a:hover,
      nav a.activo{
        background:#334155;
        color:white;
      }

      /* Contenido principal */

      main{
        padding:30px;
        min-width:0;
      }

      header{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:30px;
      }

      header h2{
        margin:0;
        font-size:28px;
      }

      header p{
        color:#94a3b8;
        font-size:14px;
      }

      header span{
        background:white;
        padding:12px 20px;
        border-radius:8px;
        border:1px solid #e2e8f0;
      }

      /* Indicadores KPI */

      .indicadores{
        display:grid;
        grid-template-columns:repeat(4,minmax(0,1fr));
        gap:20px;
        margin-bottom:25px;
      }

      .indicador{
        background:white;
        padding:25px;
        border-radius:12px;
        border:1px solid #e2e8f0;
        box-shadow:0 3px 8px #00000005;
      }

      .indicador h3{
        margin:0;
        color:#94a3b8;
        font-size:12px;
        text-transform:uppercase;
        letter-spacing:1px;
      }

      .indicador strong{
        display:block;
        font-size:30px;
        margin:15px 0;
      }

      .indicador small{
        color:#10b981;
      }

      /* Grid de gráficas */

      .dashboard{
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:20px;
      }

      article{
        background:white;
        padding:25px;
        border-radius:12px;
        border:1px solid #e2e8f0;
        box-shadow:0 3px 8px #00000005;
        min-width:0;
        transition:0.3s;
      }

      article:hover{
        box-shadow:0 5px 20px #0000000c;
      }

      article h3{
        margin:0 0 5px 0;
        font-size:17px;
      }

      article p{
        margin:0 0 20px 0;
        font-size:12px;
        color:#94a3b8;
      }

      canvas{
        display:block;
        width:100%;
        height:auto;
      }

      footer{
        text-align:center;
        padding:30px;
        font-size:12px;
        color:#94a3b8;
      }

      /* Adaptación a dispositivos */

      @media(max-width:1200px){
        .indicadores{
          grid-template-columns:repeat(2,1fr);
        }
      }

      @media(max-width:900px){
        body{
          grid-template-columns:1fr;
        }

        aside{
          display:none;
        }

        .dashboard{
          grid-template-columns:1fr;
        }
      }

      @media(max-width:500px){
        main{
          padding:15px;
        }

        .indicadores{
          gap:10px;
        }

        .indicador{
          padding:15px;
        }

        .indicador strong{
          font-size:22px;
        }

        header span{
          display:none;
        }
      }

    </style>
  </head>

  <body>

    <aside>

      <h1>Analytics</h1>
      <p>Business Intelligence</p>

      <nav>
        <a href="#" class="activo">▦ Dashboard</a>
        <a href="#">◈ Facturación</a>
        <a href="#">◎ Clientes</a>
        <a href="#">▤ Productos</a>
        <a href="#">▥ Estadísticas</a>
        <a href="#">▧ Informes</a>
        <a href="#">⚙ Configuración</a>
      </nav>

    </aside>

    <main>

      <header>
        <div>
          <h2>Panel de control</h2>
          <p>Resumen de actividad empresarial</p>
        </div>

        <span>Ejercicio 2026</span>
      </header>

      <!-- Indicadores principales -->

      <section class="indicadores">

        <div class="indicador">
          <h3>Facturación</h3>
          <strong>128.450 €</strong>
          <small>▲ 12,5% respecto al periodo anterior</small>
        </div>

        <div class="indicador">
          <h3>Clientes</h3>
          <strong>1.284</strong>
          <small>▲ 8,2% respecto al periodo anterior</small>
        </div>

        <div class="indicador">
          <h3>Pedidos</h3>
          <strong>3.562</strong>
          <small>▲ 15,3% respecto al periodo anterior</small>
        </div>

        <div class="indicador">
          <h3>Beneficios</h3>
          <strong>32.840 €</strong>
          <small>▲ 6,4% respecto al periodo anterior</small>
        </div>

      </section>

      <!-- Grid de gráficas -->

      <section class="dashboard">

        <article>
          <h3>Evolución de la facturación</h3>
          <p>Ingresos mensuales en euros</p>
          <canvas id="facturacion"></canvas>
        </article>

        <article>
          <h3>Ventas por categoría</h3>
          <p>Distribución de los ingresos</p>
          <canvas id="categorias"></canvas>
        </article>

        <article>
          <h3>Ventas por país</h3>
          <p>Distribución geográfica de las ventas</p>
          <canvas id="paises"></canvas>
        </article>

        <article>
          <h3>Nuevos clientes</h3>
          <p>Evolución mensual de las altas</p>
          <canvas id="clientes"></canvas>
        </article>

        <article>
          <h3>Canales de adquisición</h3>
          <p>Procedencia de nuestros clientes</p>
          <canvas id="canales"></canvas>
        </article>

        <article>
          <h3>Rendimiento por departamento</h3>
          <p>Índice de productividad</p>
          <canvas id="departamentos"></canvas>
        </article>

      </section>

      <footer>
        Analytics · Panel de inteligencia empresarial · 2026
      </footer>

    </main>

    <script>

      // ==========================================
      // PALETA DE COLORES
      // ==========================================

      let colores = [
        "#6366f1",
        "#14b8a6",
        "#f59e0b",
        "#ec4899",
        "#38bdf8",
        "#8b5cf6",
        "#10b981",
        "#f97316"
      ];

      // ==========================================
      // DATOS SIMULADOS
      // ==========================================

      let facturacion = [
        {clave:"Ene",valor:4200},
        {clave:"Feb",valor:5500},
        {clave:"Mar",valor:4800},
        {clave:"Abr",valor:7000},
        {clave:"May",valor:6200},
        {clave:"Jun",valor:8800},
        {clave:"Jul",valor:7500},
        {clave:"Ago",valor:9500},
        {clave:"Sep",valor:8200},
        {clave:"Oct",valor:10200},
        {clave:"Nov",valor:11800},
        {clave:"Dic",valor:13500}
      ];

      let categorias = [
        {clave:"Software",valor:45000},
        {clave:"Servicios",valor:25000},
        {clave:"Hardware",valor:18000},
        {clave:"Formación",valor:12000}
      ];

      let paises = [
        {clave:"España",valor:850},
        {clave:"Francia",valor:620},
        {clave:"Italia",valor:480},
        {clave:"Portugal",valor:350},
        {clave:"Alemania",valor:220}
      ];

      let clientes = [
        {clave:"Ene",valor:25},
        {clave:"Feb",valor:38},
        {clave:"Mar",valor:31},
        {clave:"Abr",valor:58},
        {clave:"May",valor:47},
        {clave:"Jun",valor:64},
        {clave:"Jul",valor:80},
        {clave:"Ago",valor:92},
        {clave:"Sep",valor:76},
        {clave:"Oct",valor:98},
        {clave:"Nov",valor:110},
        {clave:"Dic",valor:125}
      ];

      let canales = [
        {clave:"Web",valor:400},
        {clave:"Redes sociales",valor:300},
        {clave:"Venta directa",valor:200},
        {clave:"Email",valor:100}
      ];

      let departamentos = [
        {clave:"Ventas",valor:90},
        {clave:"Diseño",valor:68},
        {clave:"Desarrollo",valor:82},
        {clave:"Soporte",valor:56},
        {clave:"Marketing",valor:74}
      ];

      // Asignamos colores automáticamente

      function asignarColores(datos){

        datos.forEach(function(dato,indice){

          if(!dato.color){
            dato.color = colores[indice%colores.length];
          }

        })

        return datos;

      }

      // ==========================================
      // FUNCIÓN PARA PREPARAR EL CANVAS
      // ==========================================

      function prepararCanvas(id,anchura,altura){

        let lienzo = document.getElementById(id);

        lienzo.width = anchura;
        lienzo.height = altura;

        return lienzo.getContext("2d");

      }

      // ==========================================
      // FUNCIÓN PARA DIBUJAR UNA TARTA
      // ==========================================

      function graficaTarta(id,datos){

        datos = asignarColores(datos);

        let contexto = prepararCanvas(
          id,
          700,
          Math.max(300,datos.length*35+40)
        );

        let centro_x = 140;
        let centro_y = 150;
        let radio = 130;
        let radio_interior = 70;
        let grosor_linea = 4;

        let suma = 0;

        datos.forEach(function(dato){
          suma += dato.valor*1;
        })

        if(suma <= 0){
          return;
        }

        let angulo_inicio = -Math.PI/2;

        // Dibujamos las porciones

        datos.forEach(function(dato){

          let angulo = dato.valor/suma*Math.PI*2;
          let angulo_final = angulo_inicio+angulo;

          contexto.beginPath();
          contexto.fillStyle = dato.color;

          contexto.moveTo(centro_x,centro_y);

          contexto.arc(
            centro_x,
            centro_y,
            radio,
            angulo_inicio,
            angulo_final
          );

          contexto.closePath();
          contexto.fill();

          contexto.strokeStyle = "white";
          contexto.lineWidth = grosor_linea;
          contexto.stroke();

          // Porcentaje dentro de la porción

          let angulo_medio =
            (angulo_inicio+angulo_final)/2;

          let x = centro_x+
            Math.cos(angulo_medio)*100;

          let y = centro_y+
            Math.sin(angulo_medio)*100;

          contexto.fillStyle = "white";
          contexto.font = "bold 15px Arial";
          contexto.textAlign = "center";
          contexto.textBaseline = "middle";

          if(dato.valor/suma >= 0.05){

            contexto.fillText(
              (dato.valor/suma*100).toFixed(0)+"%",
              x,
              y
            );

          }

          angulo_inicio = angulo_final;

        })

        // Círculo interior

        contexto.beginPath();
        contexto.fillStyle = "white";

        contexto.arc(
          centro_x,
          centro_y,
          radio_interior,
          0,
          Math.PI*2
        );

        contexto.fill();

        // Total en el centro

        contexto.fillStyle = "#334155";
        contexto.font = "bold 26px Arial";
        contexto.textAlign = "center";
        contexto.textBaseline = "middle";

        contexto.fillText(
          suma.toLocaleString("es-ES"),
          centro_x,
          centro_y-8
        );

        contexto.fillStyle = "#94a3b8";
        contexto.font = "13px Arial";

        contexto.fillText(
          "TOTAL",
          centro_x,
          centro_y+18
        );

        // Dibujamos la leyenda

        dibujarLeyenda(contexto,datos,300,40,380);

      }

      // ==========================================
      // FUNCIÓN PARA DIBUJAR LA LEYENDA
      // ==========================================

      function dibujarLeyenda(
        contexto,datos,x,y,anchura
      ){

        let suma = 0;

        datos.forEach(function(dato){
          suma += dato.valor*1;
        })

        datos.forEach(function(dato){

          contexto.beginPath();
          contexto.fillStyle = dato.color;

          contexto.arc(x,y,7,0,Math.PI*2);
          contexto.fill();

          contexto.fillStyle = "#475569";
          contexto.font = "14px Arial";
          contexto.textAlign = "left";
          contexto.textBaseline = "middle";

          contexto.fillText(
            dato.clave,
            x+18,
            y,
            anchura-165
          );

          contexto.textAlign = "right";

          contexto.fillText(
            Number(dato.valor).toLocaleString("es-ES"),
            x+anchura-80,
            y
          );

          let porcentaje = suma > 0
            ? dato.valor/suma*100
            : 0;

          contexto.fillStyle = "#94a3b8";

          contexto.fillText(
            porcentaje.toFixed(1)+"%",
            x+anchura,
            y
          );

          y += 35;

        })

      }

      // ==========================================
      // FUNCIÓN PARA CALCULAR LA ESCALA
      // ==========================================

      function calcularEscala(datos,divisiones){

        let maximo = 0;

        datos.forEach(function(dato){

          if(dato.valor*1 > maximo){
            maximo = dato.valor*1;
          }

        })

        let paso = Math.max(
          1,
          Math.ceil(maximo/divisiones)
        );

        return {
          paso:paso,
          maximo:paso*divisiones
        };

      }

      // ==========================================
      // FUNCIÓN PARA DIBUJAR EJES Y REJILLA
      // ==========================================

      function dibujarEjes(
        contexto,datos,limites,escala,divisiones
      ){

        let izquierda = limites.izquierda;
        let derecha = limites.derecha;
        let arriba = limites.arriba;
        let abajo = limites.abajo;

        let anchura = derecha-izquierda;
        let altura = abajo-arriba;

        // Rejilla horizontal

        for(let i = 0;i <= divisiones;i++){

          let y = abajo-i/divisiones*altura;

          contexto.beginPath();
          contexto.strokeStyle = "#e2e8f0";
          contexto.lineWidth = 1;

          contexto.moveTo(izquierda,y);
          contexto.lineTo(derecha,y);
          contexto.stroke();

          contexto.fillStyle = "#94a3b8";
          contexto.font = "12px Arial";
          contexto.textAlign = "right";
          contexto.textBaseline = "middle";

          contexto.fillText(
            (i*escala.paso).toLocaleString("es-ES"),
            izquierda-10,
            y
          );

        }

        let separacion = anchura/
          Math.max(1,datos.length);

        // Rejilla vertical y etiquetas

        datos.forEach(function(dato,indice){

          let x = izquierda+
            separacion/2+
            indice*separacion;

          contexto.beginPath();
          contexto.strokeStyle = "#f1f5f9";
          contexto.lineWidth = 1;

          contexto.moveTo(x,arriba);
          contexto.lineTo(x,abajo);
          contexto.stroke();

          contexto.fillStyle = "#64748b";
          contexto.font = "12px Arial";
          contexto.textAlign = "center";
          contexto.textBaseline = "top";

          contexto.fillText(
            dato.clave,
            x,
            abajo+12,
            Math.max(1,separacion-4)
          );

        })

        // Ejes de abscisas y ordenadas

        contexto.beginPath();
        contexto.strokeStyle = "#cbd5e1";
        contexto.lineWidth = 1;

        contexto.moveTo(izquierda,arriba);
        contexto.lineTo(izquierda,abajo);
        contexto.lineTo(derecha,abajo);

        contexto.stroke();

      }

      // ==========================================
      // FUNCIÓN PARA DIBUJAR BARRAS
      // ==========================================

      function graficaBarras(id,datos){

        datos = asignarColores(datos);

        let contexto = prepararCanvas(id,700,300);

        let limites = {
          izquierda:60,
          derecha:680,
          arriba:30,
          abajo:260
        };

        let divisiones = 5;

        let escala = calcularEscala(
          datos,
          divisiones
        );

        dibujarEjes(
          contexto,
          datos,
          limites,
          escala,
          divisiones
        );

        let anchura = limites.derecha-
          limites.izquierda;

        let altura = limites.abajo-
          limites.arriba;

        let separacion = anchura/
          Math.max(1,datos.length);

        let anchura_barra = separacion*0.65;

        datos.forEach(function(dato,indice){

          let altura_barra =
            dato.valor/escala.maximo*altura;

          let x = limites.izquierda+
            indice*separacion+
            (separacion-anchura_barra)/2;

          let y = limites.abajo-altura_barra;

          // Dibujamos la barra

          contexto.fillStyle = dato.color;

          contexto.beginPath();

          contexto.roundRect(
            x,
            y,
            anchura_barra,
            altura_barra,
            Math.min(5,altura_barra/2)
          );

          contexto.fill();

          // Dibujamos el valor absoluto

          contexto.fillStyle = dato.color;
          contexto.font = "bold 14px Arial";
          contexto.textAlign = "center";
          contexto.textBaseline = "bottom";

          contexto.fillText(
            dato.valor,
            x+anchura_barra/2,
            y-5
          );

        })

      }

      // ==========================================
      // FUNCIÓN PARA DIBUJAR LÍNEAS
      // ==========================================

      function graficaLineas(id,datos){

        datos = asignarColores(datos);

        let contexto = prepararCanvas(id,700,300);

        let limites = {
          izquierda:60,
          derecha:680,
          arriba:30,
          abajo:260
        };

        let divisiones = 5;

        let escala = calcularEscala(
          datos,
          divisiones
        );

        dibujarEjes(
          contexto,
          datos,
          limites,
          escala,
          divisiones
        );

        let anchura = limites.derecha-
          limites.izquierda;

        let altura = limites.abajo-
          limites.arriba;

        let separacion = anchura/
          Math.max(1,datos.length);

        let puntos = [];

        // Calculamos las coordenadas

        datos.forEach(function(dato,indice){

          puntos.push({

            x:limites.izquierda+
              separacion/2+
              indice*separacion,

            y:limites.abajo-
              dato.valor/escala.maximo*altura,

            valor:dato.valor,

            color:dato.color

          });

        })

        if(puntos.length == 0){
          return;
        }

        // Dibujamos el área inferior

        contexto.beginPath();

        contexto.moveTo(
          puntos[0].x,
          limites.abajo
        );

        puntos.forEach(function(punto){
          contexto.lineTo(punto.x,punto.y);
        })

        contexto.lineTo(
          puntos[puntos.length-1].x,
          limites.abajo
        );

        contexto.closePath();

        // Degradado de color

        let degradado = contexto.createLinearGradient(
          0,
          limites.arriba,
          0,
          limites.abajo
        );

        degradado.addColorStop(
          0,
          "rgba(99,102,241,0.25)"
        );

        degradado.addColorStop(
          1,
          "rgba(99,102,241,0.01)"
        );

        contexto.fillStyle = degradado;
        contexto.fill();

        // Dibujamos la línea

        contexto.beginPath();
        contexto.strokeStyle = "#6366f1";
        contexto.lineWidth = 3;
        contexto.lineJoin = "round";
        contexto.lineCap = "round";

        contexto.moveTo(
          puntos[0].x,
          puntos[0].y
        );

        puntos.forEach(function(punto){
          contexto.lineTo(punto.x,punto.y);
        })

        contexto.stroke();

        // Dibujamos los puntos

        puntos.forEach(function(punto){

          contexto.beginPath();
          contexto.fillStyle = punto.color;

          contexto.arc(
            punto.x,
            punto.y,
            5,
            0,
            Math.PI*2
          );

          contexto.fill();

          contexto.strokeStyle = "white";
          contexto.lineWidth = 2;
          contexto.stroke();

          // Dibujamos el valor

          contexto.fillStyle = "#475569";
          contexto.font = "bold 11px Arial";
          contexto.textAlign = "center";
          contexto.textBaseline = "bottom";

          contexto.fillText(
            punto.valor,
            punto.x,
            punto.y-10,
            Math.max(1,separacion-4)
          );

        })

      }

      // ==========================================
      // GENERAMOS TODAS LAS GRÁFICAS
      // ==========================================

      graficaLineas("facturacion",facturacion);

      graficaTarta("categorias",categorias);

      graficaBarras("paises",paises);

      graficaLineas("clientes",clientes);

      graficaTarta("canales",canales);

      graficaBarras("departamentos",departamentos);

    </script>

  </body>
</html>