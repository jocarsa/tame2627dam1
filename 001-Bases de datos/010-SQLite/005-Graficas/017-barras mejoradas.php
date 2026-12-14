<!doctype html>
<html>
  <head>
    <style>

    </style>
  </head>
  <body>
    <canvas></canvas>
    <script>
      let lienzo = document.querySelector("canvas")
      lienzo.width = 800;
      lienzo.height = 350;
      let contexto = lienzo.getContext("2d")

      // Parámetros de configuración
      let grosor_linea = 4;
      let anchura_grafica = 400;
      let altura_grafica = 256;
      let margen_izquierdo = 50;
      let margen_superior = 20;
      let divisiones = 5;
      let color_rejilla = "#eeeeee";
      let color_ejes = "#999999";

      let datos =
        <?php
          $db = new SQLite3('datos.db');

          $resultado = $db->query("SELECT * FROM datos");
          $contenido = [];
          while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
            $contenido[] = $fila;
          }
          echo json_encode($contenido);
          $db->close();
        ?>;

      // Adaptamos la altura si hay muchos datos
      lienzo.height = Math.max(350, datos.length*30 + 40);

      // Calculamos la suma y el valor máximo
      let suma = 0;
      let maximo = 0;

      datos.forEach(function(dato){
        suma += dato.valor*1;

        if(dato.valor*1 > maximo){
          maximo = dato.valor*1;
        }
      })

      // Calculamos una escala redondeada
      let paso = Math.max(1,Math.ceil(maximo/divisiones));
      let escala_maxima = paso*divisiones;

      // Calculamos los límites de la gráfica
      let izquierda = margen_izquierdo;
      let derecha = izquierda + anchura_grafica;
      let arriba = margen_superior;
      let abajo = arriba + altura_grafica;

      // Dibujamos la rejilla horizontal y la escala
      for(let i = 0;i <= divisiones;i++){

        let y = abajo - i/divisiones*altura_grafica;
        let valor = i*paso;

        // Línea horizontal de la rejilla
        contexto.beginPath()
        contexto.strokeStyle = color_rejilla;
        contexto.lineWidth = 1;
        contexto.moveTo(izquierda,y)
        contexto.lineTo(derecha,y)
        contexto.stroke()

        // Valor numérico de la escala
        contexto.fillStyle = "grey";
        contexto.font = "12px Arial";
        contexto.textAlign = "right";
        contexto.textBaseline = "middle";
        contexto.fillText(valor,izquierda-10,y)

      }

      // Calculamos la anchura de cada barra
      let anchura_barra = anchura_grafica /
        Math.max(1,datos.length);

      // Dibujamos la rejilla vertical
      for(let i = 0;i <= datos.length;i++){

        let x = izquierda + i*anchura_barra;

        contexto.beginPath()
        contexto.strokeStyle = color_rejilla;
        contexto.lineWidth = 1;
        contexto.moveTo(x,arriba)
        contexto.lineTo(x,abajo)
        contexto.stroke()

      }

      // Dibujamos las barras
      let posicion_x = izquierda;

      datos.forEach(function(dato){

        // Calculamos la altura proporcional
        let altura_barra =
          dato.valor / escala_maxima * altura_grafica;

        let posicion_y = abajo - altura_barra;

        // Dibujamos el rectángulo de color
        contexto.fillStyle = dato.color;
        contexto.fillRect(
          posicion_x + grosor_linea/2,
          posicion_y,
          Math.max(0,anchura_barra-grosor_linea),
          altura_barra
        )

        // Dibujamos el valor absoluto
        contexto.fillStyle = altura_barra >= 24
          ? "white"
          : "black";

        contexto.font = "bold 16px Arial";
        contexto.textAlign = "center";
        contexto.textBaseline = "middle";

        contexto.fillText(
          dato.valor,
          posicion_x + anchura_barra/2,
          altura_barra >= 24
            ? posicion_y + 15
            : posicion_y - 10
        )

        // Dibujamos la clave debajo de la barra
        contexto.fillStyle = "grey";
        contexto.font = "12px Arial";
        contexto.textAlign = "center";
        contexto.textBaseline = "top";

        contexto.fillText(
          dato.clave,
          posicion_x + anchura_barra/2,
          abajo + 10,
          anchura_barra - 4
        )

        // Avanzamos hasta la siguiente barra
        posicion_x += anchura_barra;

      })

      // Dibujamos el eje de ordenadas (Y)
      contexto.beginPath()
      contexto.strokeStyle = color_ejes;
      contexto.lineWidth = 1;
      contexto.moveTo(izquierda,arriba)
      contexto.lineTo(izquierda,abajo)
      contexto.stroke()

      // Dibujamos el eje de abscisas (X)
      contexto.beginPath()
      contexto.strokeStyle = color_ejes;
      contexto.moveTo(izquierda,abajo)
      contexto.lineTo(derecha,abajo)
      contexto.stroke()

      // Dibujamos la leyenda de la gráfica
      let posicion_y = 30;

      datos.forEach(function(dato){

        // Dibujamos el círculo de color
        contexto.beginPath()
        contexto.fillStyle = dato.color;
        contexto.arc(480,posicion_y,7,0,Math.PI*2)
        contexto.fill()

        // Calculamos el porcentaje relativo
        let porcentaje = suma > 0
          ? dato.valor / suma * 100
          : 0;

        // Configuramos el texto
        contexto.fillStyle = "black";
        contexto.font = "14px Arial";
        contexto.textAlign = "left";
        contexto.textBaseline = "middle";

        // Dibujamos la clave
        contexto.fillText(dato.clave,500,posicion_y)

        // Dibujamos el valor absoluto
        contexto.textAlign = "right";
        contexto.fillText(dato.valor,690,posicion_y)

        // Dibujamos el porcentaje relativo
        contexto.fillText(
          porcentaje.toFixed(2)+"%",
          780,
          posicion_y
        )

        // Bajamos a la siguiente fila
        posicion_y += 30;

      })

    </script>
  </body>
</html>