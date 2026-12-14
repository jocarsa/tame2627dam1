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
      lienzo.width = 600;
      lienzo.height = 256;
      let contexto = lienzo.getContext("2d")

      // Parámetros de configuración
      let grosor_linea = 4;
      let anchura_grafica = 256;
      let altura_grafica = 220;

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
      lienzo.height = Math.max(256, datos.length*30 + 40);

      // Calculamos la suma y el valor máximo
      let suma = 0;
      let maximo = 0;

      datos.forEach(function(dato){
        suma += dato.valor*1;

        if(dato.valor*1 > maximo){
          maximo = dato.valor*1;
        }
      })

      // Calculamos la anchura de cada barra
      let anchura_barra = anchura_grafica / datos.length;

      // Dibujamos las barras
      let posicion_x = 0;

      datos.forEach(function(dato){

        // Calculamos la altura proporcional de la barra
        let altura_barra = maximo > 0
          ? dato.valor / maximo * altura_grafica
          : 0;

        // Calculamos la posición vertical
        let posicion_y = 256 - altura_barra;

        // Dibujamos el rectángulo de color
        contexto.fillStyle = dato.color;
        contexto.fillRect(
          posicion_x + grosor_linea/2,
          posicion_y,
          Math.max(0, anchura_barra - grosor_linea),
          altura_barra
        )

        // Dibujamos el valor absoluto
        contexto.fillStyle = altura_barra >= 24 ? "white" : "black";
        contexto.font = "bold 16px Arial";
        contexto.textAlign = "center";
        contexto.textBaseline = "middle";

        contexto.fillText(
          dato.valor,
          posicion_x + anchura_barra/2,
          altura_barra >= 24 ? posicion_y + 15 : posicion_y - 10
        )

        // Avanzamos hasta la siguiente barra
        posicion_x += anchura_barra;

      })

      // Dibujamos la leyenda de la gráfica
      let posicion_y = 30;

      datos.forEach(function(dato){

        // Dibujamos el círculo de color
        contexto.beginPath()
        contexto.fillStyle = dato.color
        contexto.arc(280,posicion_y,7,0,Math.PI*2)
        contexto.fill()

        // Calculamos el porcentaje relativo
        let porcentaje = suma > 0 ? dato.valor / suma * 100 : 0;

        // Configuramos el texto
        contexto.fillStyle = "black"
        contexto.font = "14px Arial"
        contexto.textAlign = "left"
        contexto.textBaseline = "middle"

        // Dibujamos la clave
        contexto.fillText(dato.clave,300,posicion_y)

        // Dibujamos el valor absoluto
        contexto.textAlign = "right"
        contexto.fillText(dato.valor,490,posicion_y)

        // Dibujamos el porcentaje relativo
        contexto.fillText(
          porcentaje.toFixed(2)+"%",
          580,
          posicion_y
        )

        // Bajamos a la siguiente fila
        posicion_y += 30;

      })

    </script>
  </body>
</html>