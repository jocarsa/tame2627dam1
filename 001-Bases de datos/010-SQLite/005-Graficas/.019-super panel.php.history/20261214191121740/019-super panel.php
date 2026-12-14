<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard</title>

    <style>

      *{
        box-sizing:border-box;
      }

      body{
        margin:0;
        padding:20px;
        background:#f0f0f0;
        font-family:Arial,sans-serif;
        color:#333;
      }

      main{
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:20px;
      }

      article{
        background:white;
        padding:20px;
        border:1px solid #dddddd;
        border-radius:10px;
        box-shadow:0 2px 5px #00000010;
        min-width:0;
      }

      article h3{
        margin:0;
        margin-bottom:20px;
        font-size:16px;
        font-weight:normal;
        color:#666;
      }

      canvas{
        display:block;
        width:100%;
        height:auto;
      }

      @media(max-width:1000px){
        main{
          grid-template-columns:1fr;
        }
      }

    </style>
  </head>

  <body>

    <main>

      <article>
        <h3>Distribución de valores</h3>
        <canvas id="tarta1"></canvas>
      </article>

      <article>
        <h3>Comparativa de valores</h3>
        <canvas id="barras1"></canvas>
      </article>

      <article>
        <h3>Representación lineal</h3>
        <canvas id="lineas1"></canvas>
      </article>

      <article>
        <h3>Distribución porcentual</h3>
        <canvas id="tarta2"></canvas>
      </article>

      <article>
        <h3>Comparativa de registros</h3>
        <canvas id="barras2"></canvas>
      </article>

      <article>
        <h3>Serie de valores</h3>
        <canvas id="lineas2"></canvas>
      </article>

    </main>

    <script>

      // ==========================================
      // CARGAMOS LOS DATOS DESDE SQLITE
      // ==========================================

      let datos =
        <?php

          $db = new SQLite3('datos.db');

          $resultado = $db->query(
            "SELECT * FROM datos ORDER BY id"
          );

          $contenido = [];

          while($fila = $resultado->fetchArray(SQLITE3_ASSOC)){
            $contenido[] = $fila;
          }

          echo json_encode(
            $contenido,
            JSON_HEX_TAG |
            JSON_HEX_AMP |
            JSON_HEX_APOS |
            JSON_HEX_QUOT
          );

          $db->close();

        ?>;

      // Convertimos los valores a números

      datos.forEach(function(dato){
        dato.valor = Number(dato.valor);
      })


      // ==========================================
      // CALCULAMOS LA SUMA
      // ==========================================

      function calcularSuma(datos){

        let suma = 0;

        datos.forEach(function(dato){
          suma += dato.valor;
        })

        return suma;

      }


      // ==========================================
      // CALCULAMOS EL VALOR MÁXIMO
      // ==========================================

      function calcularMaximo(datos){

        let maximo = 0;

        datos.forEach(function(dato){

          if(dato.valor > maximo){
            maximo = dato.valor;
          }

        })

        return maximo;

      }


      // ==========================================
      // DIBUJAMOS LA LEYENDA
      // ==========================================

      function dibujarLeyenda(contexto,datos,x,y,anchura){

        let suma = calcularSuma(datos);

        datos.forEach(function(dato){

          // Dibujamos el círculo de color

          contexto.beginPath();
          contexto.fillStyle = dato.color;

          contexto.arc(
            x,
            y,
            7,
            0,
            Math.PI*2
          );

          contexto.fill();

          // Calculamos el porcentaje relativo

          let porcentaje = suma > 0
            ? dato.valor/suma*100
            : 0;

          // Dibujamos la clave

          contexto.fillStyle = "black";
          contexto.font = "14px Arial";
          contexto.textAlign = "left";
          contexto.textBaseline = "middle";

          contexto.fillText(
            dato.clave,
            x+20,
            y,
            anchura-150
          );

          // Dibujamos el valor absoluto

          contexto.textAlign = "right";

          contexto.fillText(
            dato.valor,
            x+anchura-85,
            y
          );

          // Dibujamos el porcentaje relativo

          contexto.fillText(
            porcentaje.toFixed(2)+"%",
            x+anchura,
            y
          );

          // Bajamos a la siguiente fila

          y += 30;

        })

      }


      // ==========================================
      // GRÁFICA DE TARTA
      // ==========================================

      function graficaTarta(
        id,
        datos,
        grosor_linea = 4,
        radio_interior = 60
      ){

        let lienzo = document.getElementById(id);

        lienzo.width = 800;
        lienzo.height = Math.max(
          350,
          datos.length*30+40
        );

        let contexto = lienzo.getContext("2d");

        let centro_x = 225;
        let centro_y = 160;
        let radio = 128;

        let suma = calcularSuma(datos);

        if(suma <= 0){

          dibujarLeyenda(
            contexto,
            datos,
            480,
            30,
            300
          );

          return;

        }

        // Empezamos en el ángulo cero

        let angulo_inicio = 0;

        // Dibujamos las porciones

        datos.forEach(function(dato){

          let angulo =
            dato.valor/suma*Math.PI*2;

          let angulo_final =
            angulo_inicio+angulo;

          contexto.beginPath();

          contexto.fillStyle = dato.color;

          contexto.moveTo(
            centro_x,
            centro_y
          );

          contexto.lineTo(
            centro_x+Math.cos(angulo_inicio)*radio,
            centro_y+Math.sin(angulo_inicio)*radio
          );

          contexto.arc(
            centro_x,
            centro_y,
            radio,
            angulo_inicio,
            angulo_final
          );

          contexto.lineTo(
            centro_x,
            centro_y
          );

          contexto.fill();

          angulo_inicio = angulo_final;

        })


        // Dibujamos las líneas blancas

        angulo_inicio = 0;

        datos.forEach(function(dato){

          if(grosor_linea > 0){

            contexto.beginPath();

            contexto.strokeStyle = "white";
            contexto.lineWidth = grosor_linea;

            contexto.moveTo(
              centro_x,
              centro_y
            );

            contexto.lineTo(
              centro_x+Math.cos(angulo_inicio)*radio,
              centro_y+Math.sin(angulo_inicio)*radio
            );

            contexto.stroke();

          }

          angulo_inicio +=
            dato.valor/suma*Math.PI*2;

        })


        // Dibujamos los valores absolutos

        angulo_inicio = 0;

        datos.forEach(function(dato){

          let angulo =
            dato.valor/suma*Math.PI*2;

          let angulo_final =
            angulo_inicio+angulo;

          let angulo_medio =
            (angulo_inicio+angulo_final)/2;

          let radio_texto =
            (radio+radio_interior)/2;

          let x = centro_x+
            Math.cos(angulo_medio)*radio_texto;

          let y = centro_y+
            Math.sin(angulo_medio)*radio_texto;

          contexto.fillStyle = "white";
          contexto.font = "bold 16px Arial";
          contexto.textAlign = "center";
          contexto.textBaseline = "middle";

          if(dato.valor > 0){
            contexto.fillText(dato.valor,x,y);
          }

          angulo_inicio = angulo_final;

        })


        // Dibujamos el centro blanco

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


        // Dibujamos el centro gris

        contexto.beginPath();
        contexto.fillStyle = "grey";

        contexto.arc(
          centro_x,
          centro_y,
          Math.max(0,radio_interior-grosor_linea),
          0,
          Math.PI*2
        );

        contexto.fill();


        // Dibujamos la suma en el centro

        contexto.fillStyle = "white";
        contexto.font = "bold 30px Arial";
        contexto.textAlign = "center";
        contexto.textBaseline = "middle";

        contexto.fillText(
          suma,
          centro_x,
          centro_y
        );


        // Dibujamos la leyenda

        dibujarLeyenda(
          contexto,
          datos,
          480,
          30,
          300
        );

      }


      // ==========================================
      // DIBUJAMOS LOS EJES Y LA REJILLA
      // ==========================================

      function dibujarEjes(
        contexto,
        datos,
        izquierda,
        arriba,
        anchura,
        altura,
        divisiones
      ){

        let color_rejilla = "#eeeeee";
        let color_ejes = "#999999";

        let derecha = izquierda+anchura;
        let abajo = arriba+altura;

        let maximo = calcularMaximo(datos);

        let paso = Math.max(
          1,
          Math.ceil(maximo/divisiones)
        );

        let escala_maxima = paso*divisiones;

        // Dibujamos la rejilla horizontal

        for(let i = 0;i <= divisiones;i++){

          let y = abajo-i/divisiones*altura;

          let valor = i*paso;

          contexto.beginPath();

          contexto.strokeStyle = color_rejilla;
          contexto.lineWidth = 1;

          contexto.moveTo(izquierda,y);
          contexto.lineTo(derecha,y);

          contexto.stroke();

          // Dibujamos los valores de escala

          contexto.fillStyle = "grey";
          contexto.font = "12px Arial";
          contexto.textAlign = "right";
          contexto.textBaseline = "middle";

          contexto.fillText(
            valor,
            izquierda-10,
            y
          );

        }


        // Calculamos la separación horizontal

        let separacion = anchura/
          Math.max(1,datos.length);


        // Dibujamos la rejilla vertical

        for(let i = 0;i <= datos.length;i++){

          let x = izquierda+i*separacion;

          contexto.beginPath();

          contexto.strokeStyle = color_rejilla;
          contexto.lineWidth = 1;

          contexto.moveTo(x,arriba);
          contexto.lineTo(x,abajo);

          contexto.stroke();

        }


        // Dibujamos las claves en las abscisas

        datos.forEach(function(dato,indice){

          let x = izquierda+
            indice*separacion+
            separacion/2;

          contexto.fillStyle = "grey";
          contexto.font = "12px Arial";
          contexto.textAlign = "center";
          contexto.textBaseline = "top";

          contexto.fillText(
            dato.clave,
            x,
            abajo+10,
            Math.max(1,separacion-4)
          );

        })


        // Dibujamos los ejes

        contexto.beginPath();

        contexto.strokeStyle = color_ejes;
        contexto.lineWidth = 1;

        contexto.moveTo(izquierda,arriba);
        contexto.lineTo(izquierda,abajo);
        contexto.lineTo(derecha,abajo);

        contexto.stroke();


        // Devolvemos la escala máxima

        return escala_maxima;

      }


      // ==========================================
      // GRÁFICA DE BARRAS
      // ==========================================

      function graficaBarras(
        id,
        datos,
        grosor_linea = 4
      ){

        let lienzo = document.getElementById(id);

        lienzo.width = 800;
        lienzo.height = Math.max(
          350,
          datos.length*30+40
        );

        let contexto = lienzo.getContext("2d");

        // Parámetros de configuración

        let anchura_grafica = 400;
        let altura_grafica = 256;
        let izquierda = 50;
        let arriba = 30;
        let divisiones = 5;

        let abajo = arriba+altura_grafica;


        // Dibujamos los ejes y la rejilla

        let escala_maxima = dibujarEjes(
          contexto,
          datos,
          izquierda,
          arriba,
          anchura_grafica,
          altura_grafica,
          divisiones
        );


        // Calculamos la anchura de cada barra

        let anchura_barra = anchura_grafica/
          Math.max(1,datos.length);

        let posicion_x = izquierda;


        // Dibujamos las barras

        datos.forEach(function(dato){

          let altura_barra =
            dato.valor/escala_maxima*altura_grafica;

          let posicion_y =
            abajo-altura_barra;

          // Dibujamos el rectángulo

          contexto.fillStyle = dato.color;

          contexto.fillRect(
            posicion_x+grosor_linea/2,
            posicion_y,
            Math.max(0,anchura_barra-grosor_linea),
            altura_barra
          );


          // Dibujamos el valor absoluto

          contexto.fillStyle = altura_barra >= 24
            ? "white"
            : "black";

          contexto.font = "bold 16px Arial";
          contexto.textAlign = "center";
          contexto.textBaseline = "middle";

          contexto.fillText(
            dato.valor,
            posicion_x+anchura_barra/2,
            altura_barra >= 24
              ? posicion_y+15
              : posicion_y-10
          );

          posicion_x += anchura_barra;

        })


        // Dibujamos la leyenda

        dibujarLeyenda(
          contexto,
          datos,
          480,
          30,
          300
        );

      }


      // ==========================================
      // GRÁFICA DE LÍNEAS
      // ==========================================

      function graficaLineas(
        id,
        datos,
        grosor_linea = 3,
        radio_punto = 6,
        opacidad_area = 0.08
      ){

        let lienzo = document.getElementById(id);

        lienzo.width = 800;
        lienzo.height = Math.max(
          350,
          datos.length*30+40
        );

        let contexto = lienzo.getContext("2d");


        // Parámetros de configuración

        let grosor_contorno = 2;
        let anchura_grafica = 400;
        let altura_grafica = 256;
        let izquierda = 50;
        let arriba = 30;
        let divisiones = 5;
        let color_linea = "#666666";

        let abajo = arriba+altura_grafica;


        // Dibujamos los ejes y la rejilla

        let escala_maxima = dibujarEjes(
          contexto,
          datos,
          izquierda,
          arriba,
          anchura_grafica,
          altura_grafica,
          divisiones
        );


        // Calculamos la separación horizontal

        let separacion = anchura_grafica/
          Math.max(1,datos.length);


        // Calculamos las coordenadas de los puntos

        let puntos = [];

        datos.forEach(function(dato,indice){

          let x = izquierda+
            separacion/2+
            indice*separacion;

          let y = abajo-
            dato.valor/escala_maxima*altura_grafica;

          puntos.push({
            x:x,
            y:y,
            clave:dato.clave,
            valor:dato.valor,
            color:dato.color
          });

        })


        // Dibujamos el área debajo de la línea

        if(puntos.length > 0){

          contexto.beginPath();

          contexto.moveTo(
            puntos[0].x,
            abajo
          );

          puntos.forEach(function(punto){

            contexto.lineTo(
              punto.x,
              punto.y
            );

          })

          contexto.lineTo(
            puntos[puntos.length-1].x,
            abajo
          );

          contexto.closePath();

          contexto.fillStyle =
            "rgba(100,100,100,"+opacidad_area+")";

          contexto.fill();

        }


        // Dibujamos la línea

        if(puntos.length > 0 && grosor_linea > 0){

          contexto.beginPath();

          contexto.strokeStyle = color_linea;
          contexto.lineWidth = grosor_linea;
          contexto.lineJoin = "round";
          contexto.lineCap = "round";

          contexto.moveTo(
            puntos[0].x,
            puntos[0].y
          );

          puntos.forEach(function(punto){

            contexto.lineTo(
              punto.x,
              punto.y
            );

          })

          contexto.stroke();

        }


        // Dibujamos los puntos

        puntos.forEach(function(punto){

          contexto.beginPath();

          contexto.fillStyle = punto.color;

          contexto.arc(
            punto.x,
            punto.y,
            radio_punto,
            0,
            Math.PI*2
          );

          contexto.fill();


          // Dibujamos el contorno blanco

          if(grosor_contorno > 0){

            contexto.strokeStyle = "white";
            contexto.lineWidth = grosor_contorno;

            contexto.stroke();

          }


          // Dibujamos el valor absoluto

          contexto.fillStyle = punto.color;
          contexto.font = "bold 16px Arial";
          contexto.textAlign = "center";
          contexto.textBaseline = "bottom";

          contexto.fillText(
            punto.valor,
            punto.x,
            punto.y-radio_punto-4
          );

        })


        // Dibujamos la leyenda

        dibujarLeyenda(
          contexto,
          datos,
          480,
          30,
          300
        );

      }


      // ==========================================
      // GENERAMOS EL DASHBOARD
      // ==========================================

      graficaTarta("tarta1",datos,4,60);

      graficaBarras("barras1",datos,4);

      graficaLineas("lineas1",datos,3,6,0.08);

      graficaTarta("tarta2",datos,8,90);

      graficaBarras("barras2",datos,20);

      graficaLineas("lineas2",datos,4,8,0.20);

    </script>

  </body>
</html>